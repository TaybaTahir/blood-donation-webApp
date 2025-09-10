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
//    private function getCompatibleBloodGroups($recipientBloodGroup)
//    {
//        $compatibility = [
//            'A+' => ['A+', 'A-', 'O+', 'O-'],
//            'A-' => ['A-', 'O-'],
//            'B+' => ['B+', 'B-', 'O+', 'O-'],
//            'B-' => ['B-', 'O-'],
//            'AB+' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
//            'AB-' => ['A-', 'B-', 'AB-', 'O-'],
//            'O+' => ['O+', 'O-'],
//            'O-' => ['O-'],
//        ];
//
//        return $compatibility[$recipientBloodGroup] ?? [];
//    }

//view request form
    public function showRequestForm(Request $request)
    {

        $donorIds = $request->input('selected_donors');

        if (empty($donorIds)) {
            return redirect()->back()->with('error', 'Please select at least one donor.');
        }
        $user = auth()->user();
//        $compatibility = $this->getCompatibleBloodGroups($user->blood_group);

        return view('recipients.request_form', [
            'selectedDonorIds' => $donorIds,
//            'compatibleBloodGroups' => $compatibility,
        ]);    }

//submit request
    public function submitRequest(Request $request)
    {
        \Log::info('Request Data:', $request->all());

        if ($request->expectsJson() && $request->input('confirmation') === true) {
            $request->merge(['confirmation' => '1']); //
        }

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'contact_no'      => ['required', 'regex:/^\+92[0-9]{10}$/'],
            'blood_group'     => 'required|string',
            'needed_by'       => 'required|date',
            'urgency'         => 'required|string',
            'location'        => 'required|string',
            'hospital'        => 'required|string',
            'reason'          => 'required|string',
            'required_units' => 'required|integer|min:1',
            'confirmation' => 'nullable|boolean',
            'selected_donors' => 'nullable|array',
            'selected_donors.*' => 'exists:users,id',
        ]);


        $recipient = $request->expectsJson()
            ? auth('sanctum')->user()
            : auth()->user();

        if (!$recipient) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->back()->with('error', 'You must be logged in.');
        }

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
            'confirmation'   => $validated['confirmation'] ?? false,
            'required_units' => $validated['required_units'],
        ]);
        $bloodRequest->load('recipient');
        $recipient->status = 'Pending';
        $recipient->save();

        if (!empty($validated['selected_donors'])) {
            $bloodRequest->donors()->attach($validated['selected_donors'], ['status' => 'pending']);

            $donors = User::whereIn('id', $validated['selected_donors'])->get();
            foreach ($donors as $donor) {
                $donor->notify(new BloodRequestNotification($bloodRequest));
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 200,
                'message' => 'Request submitted successfully.',
                'request_id' => $bloodRequest->id
            ]);
        }

        return redirect()
            ->route('home')
            ->with('success', 'Request submitted successfully.');
    }

//Donors respond
    public function handleResponse($requestId, $donorId, Request $request)
    {
        $bloodRequest = BloodRequest::findOrFail($requestId);
        $donor = User::findOrFail($donorId);
        $responseType = $request->query('response');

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
