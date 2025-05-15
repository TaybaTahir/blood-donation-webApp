<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;
use App\Models\BloodRequest;
use App\Notifications\BloodRequestNotification;
use Illuminate\Support\Facades\Mail;

class RecipientController extends Controller
{
    public function index()
    {
        $recipients = User::where('role', '2')->get();
        return view('recipients.index', compact('recipients'));
    }

    public function edit($id)
    {
        $recipient = User::findOrFail($id);
        return view('recipients.edit', compact('recipient'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'contact_no' => 'required|string|max:15',
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'reason' => 'nullable|string'
        ]);
        $recipient = User::findOrFail($id);

        $recipient->name = $request->name;
        $recipient->dob = $request->dob;
        $recipient->contact_no = $request->contact_no;
        $recipient->blood_group = $request->blood_group;
        $recipient->gender = $request->gender;
        $recipient->address = $request->address;
        $recipient->location_id = $request->location_id;
        $recipient->reason = $request->reason;

        $recipient->save();
        return redirect()->route('recipient')->with('success', 'Recipient updated successfully!');

    }

    public function findDonors(Request $request)
    {

        $bloodGroup = $request->input('blood_group');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $radius = 20; // in KM

        $query = User::where('role', 1);

        if ($bloodGroup) {
            $query->where('blood_group', $bloodGroup);
        }

        if ($latitude && $longitude) {
            $haversine = "(6371 * acos(
                cos(radians(?)) *
                cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) *
                sin(radians(latitude))
            ))";

            $query->select('*')
                ->selectRaw("$haversine AS distance", [$latitude, $longitude, $latitude])
                ->having('distance', '<=', $radius)
                ->orderBy('distance');
        }

        $donors = $query->get();

        return view('recipients.findDonors', compact('donors', 'latitude', 'longitude', 'bloodGroup'));
    }
    public function destroy($id)
    {
        $recipient = User::findOrFail($id);
        $recipient->delete();
        return redirect()->route('recipient')->with('success', 'Recipient deleted successfully!');
    }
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
            'name' => 'required|string|max:255',
            'contact_no' => 'required|string|max:11',
            'blood_group' => 'required|string',
            'needed_by' => 'required|date',
            'urgency' => 'required|string',
            'location' => 'required|string',
            'reason' => 'required|string',
            'confirmation' => 'accepted',
            'selected_donors' => 'nullable|array', // Marked as nullable
            'selected_donors.*' => 'exists:users,id',
        ]);

        $recipient_id = auth()->user()->id;

        $bloodRequest = BloodRequest::create([
            'recipient_id' => $recipient_id,
            'name' => $validated['name'],
            'contact_no' => $validated['contact_no'],
            'blood_group' => $validated['blood_group'],
            'needed_by' => $validated['needed_by'],
            'urgency' => $validated['urgency'],
            'location' => $validated['location'],
            'reason' => $validated['reason'],
        ]);

        if (!empty($validated['selected_donors'])) {
            $bloodRequest->donors()->attach($validated['selected_donors']);

            $donors = User::whereIn('id', $validated['selected_donors'])->get();

            foreach ($donors as $donor) {
                $donor->notify(new BloodRequestNotification($bloodRequest));
            }

            return redirect()->route('recipients.findDonors')->with('success', 'Request submitted successfully.');
        }
    }
    public function handleResponse(Request $request, $requestId, $donorId)
    {
        $response = $request->query('response'); // 'accept' or 'reject'

        $bloodRequest = BloodRequest::findOrFail($requestId);
        $donor = User::findOrFail($donorId);
        $recipient = User::findOrFail($bloodRequest->user_id); // The recipient who created the request

        // Send email to recipient
        Mail::to($recipient->email)->send(new DonationResponseMail($donor, $response, $bloodRequest));

        // Store database notification
        $recipient->notify(new DonationResponseMail($donor, $response, $bloodRequest));

        return view('donation.response_thankyou', [
            'response' => $response
        ]);
    }
}


