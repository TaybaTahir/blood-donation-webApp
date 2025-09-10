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
    //recipeint table view on admin dashboard
    public function index()
    {
        $recipients = User::where('role', '2')
            ->with(['location','receivedDonations'])
            ->whereIn('status', ['pending','partial', 'received'])
            ->orderByRaw("FIELD(approval_status, 'Pending','Partial', 'Rejected', 'Approved', 'N/A')")
            ->paginate(10);


        return view('recipients.index', compact('recipients'));
    }
//edit recipient
    public function edit($id)
    {
        $recipient = User::findOrFail($id);
        return view('recipients.edit', compact('recipient'));
    }
//update recipient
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
//find donors
    public function findDonors(Request $request)
    {


        $bloodGroup = $request->input('blood_group');
        $longitude = $request->input('longitude');
        $latitude = $request->input('latitude');
        $radius = $request->input('radius',20);
        $donors = User::findDonors($bloodGroup, $latitude, $longitude, $radius);


        if ($request->wantsJson()) {
            return response()->json([
                'status' => 200,
                'message' => 'List of Donors',
                'count' => count($donors),
                'data' => $donors->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'blood_group' => $user->blood_group,
                        'contact_no' => $user->contact_no,
                        'address' => $user->address,
                        'latitude' => $user->latitude,
                        'longitude' => $user->longitude,
                        'distance' => number_format($user->distance, 2),
                        'location' => [
                            'city' => $user->location?->city ?? '',
                        ],
                    ];
                }),
            ]);
        }

        return view('recipients.findDonors', compact('donors', 'latitude', 'longitude', 'bloodGroup', 'radius'));
    }
//delete recipient
    public function destroy($id)
    {
        $recipient = User::findOrFail($id);
        $recipient->delete();
        return redirect()->route('recipient')->with('success', 'Recipient deleted successfully!');
    }
// Admin approves a recipient for regular blood requests
    public function approve($id)
    {
        $recipient = User::findOrFail($id);

        if ($recipient->needs_regular && $recipient->approval_status === 'pending') {
            $recipient->approval_status = 'approved';
            $recipient->save();

//            Mail::to($recipient->email)->send(new RecipientApproved($recipient));
        }
        return redirect()->back()->with('success', 'Recipient request approved successfully.');
    }
// Admin rejects a recipient for regular blood requests

    public function reject($id)
    {
        $recipient = User::findOrFail($id);

        if ($recipient->approval_status === 'pending') {
            $recipient->approval_status = 'rejected';
            $recipient->save();

//            Mail::to($recipient->email)->send(new RecipientRejected($recipient));
        }
        return redirect()->back()->with('success', 'Recipient request rejected');
    }
}



