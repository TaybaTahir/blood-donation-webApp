<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;
use App\Models\BloodRequest;
use App\Notifications\BloodRequestNotification;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class RecipientController extends Controller
{
    public function index()
    {
        $recipients = User::where('role', '2')
            ->with(['location','receivedDonations'])->orderByRaw("FIELD(status, 'Pending', 'Donated', 'Received')")
            ->paginate(10);

            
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
            'contact_no' => ['required', 'regex:/^\+92[0-9]{10}$/'],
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

        $dateThreshold = Carbon::now()->subDays(90)->toDateString();

        $query = User::where('role', 1)
            ->whereDate('last_donation_date', '<=', $dateThreshold)
            ->where('status', 'pending');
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
}



