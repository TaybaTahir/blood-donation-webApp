<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\BloodRequestNotification;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RequestController extends Controller
{
    public function showRequestForm(Request $request)
    {

        $donorIds = $request->input('selected_donors');

        if (empty($donorIds)) {
            return redirect()->back()->with('error', 'Please select at least one donor.');
        }

        return view('recipients.request_form', ['selectedDonorIds' => $donorIds]);
    }

    public function submitRequest(Request $request)
    {
        \Log::info('Request Data:', $request->all());

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'contact_no' => ['required', 'regex:/^\+92[0-9]{10}$/'],
            'blood_group'     => 'required|string',
            'needed_by'       => 'required|date',
            'urgency'         => 'required|string',
            'location'        => 'required|string',
            'reason'          => 'required|string',
            'confirmation'    => 'accepted',
            'hospital' => 'required|string',
            'selected_donors' => 'nullable|array',
            'selected_donors.*' => 'exists:users,id',
        ]);

        $recipient = auth()->user();

        // 1) Create the blood request
        $bloodRequest = BloodRequest::create([
            'recipient_id' => $recipient->id,
            'name'         => $validated['name'],
            'contact_no'   => $validated['contact_no'],
            'blood_group'  => $validated['blood_group'],
            'needed_by'    => $validated['needed_by'],
            'urgency'      => $validated['urgency'],
            'location'     => $validated['location'],            
            'hospital'     => $validated['hospital'],
            'reason'       => $validated['reason'],
        ]);

        // 2) Reset the recipient's own status back to "Pending"
        $recipient->status = 'Pending';
        $recipient->save();

        // 3) Notify each selected donor
        if (! empty($validated['selected_donors'])) {
            $bloodRequest->donors()->attach($validated['selected_donors'], [
                'status' => 'pending'
            ]);

            $donors = User::whereIn('id', $validated['selected_donors'])->get();
            foreach ($donors as $donor) {
                $donor->notify(new BloodRequestNotification($bloodRequest));
            }
        }

        return redirect()
            ->route('home')
            ->with('success', 'Request submitted successfully.');
    }

    public function handleResponse($requestId, $donorId, Request $request)
    {
        $bloodRequest = BloodRequest::findOrFail($requestId);
        $donor = User::findOrFail($donorId);
        $responseType = $request->query('response'); // accept or reject

        if (!$bloodRequest->donors->contains($donor->id)) {
            $bloodRequest->donors()->attach($donor->id, ['status' => 'pending']);
        }

        $bloodRequest->donors()->updateExistingPivot($donor->id, [
            'status' => $responseType === 'accept' ? 'accepted' : 'rejected'
        ]);

        $recipient = $bloodRequest->recipient;
        $recipient->notify(new DonationResponseMail($bloodRequest, $donor, $responseType));
    }

}
