<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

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
        $bloodGroup = $request->input('blood_group'); // Get selected blood group
        $location = $request->input('location_id'); // Get selected location (city)

        // Query donors based on selected filters (blood group and location)
        $donors = User::where('role', 1) // Assuming role 1 is for donors
        ->when($bloodGroup, function ($query, $bloodGroup) {
            return $query->where('blood_group', $bloodGroup);
        })
            ->when($location, function ($query, $location) {
                return $query->where('location_id', $location); // Ensure this matches your database structure
            })
            ->get();

        // Get latitude and longitude for the selected location (city)
        $locationData = \App\Models\Location::find($location);
        $latitude = $locationData ? $locationData->latitude : null;
        $longitude = $locationData ? $locationData->longitude : null;

        // Pass donors and location data to the view
        return view('recipients.findDonors', compact('donors', 'latitude', 'longitude'));
    }

    public function destroy($id)
    {
        $recipient = User::findOrFail($id);
        $recipient->delete();
        return redirect()->route('recipient')->with('success', 'Recipient deleted successfully!');
    }


}


