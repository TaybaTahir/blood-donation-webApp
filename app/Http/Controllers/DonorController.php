<?php

namespace App\Http\Controllers;

use App\Notifications\DonationMadeNotification;
use App\Models\donation;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\Notification;

class DonorController extends Controller
{
    public function index()
    {
        $donors = User::where('role', '1')->get();
        return view('donors.index', compact('donors'));
    }

    public function edit($id)
    {
        $donor = User::findOrFail($id);
        return view('donors.edit', compact('donor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'contact_no' => 'required|string|max:15',
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
            'weight' => 'nullable|numeric',
            'last_donation_date' => 'nullable|date',
            'location_id' => 'required|exists:locations,id',
        ]);

        $donor = User::findOrFail($id);

        $donor->name = $request->name;
        $donor->dob = $request->dob;
        $donor->contact_no = $request->contact_no;
        $donor->blood_group = $request->blood_group;
        $donor->gender = $request->gender;
        $donor->address = $request->address;
        $donor->weight = $request->weight;
        $donor->last_donation_date = $request->last_donation_date;
        $donor->location_id = $request->location_id;

        $donor->save();

        return redirect()->route('donor')->with('success', 'Donor updated successfully!');
    }

    public function destroy($id)
    {
        $donor = User::findOrFail($id);
        $donor->delete();

        return redirect()->route('donor')->with('success', 'Donor removed from the donor list.');
    }

    public function donated(Request $request)
    {
        // Get the authenticated user (donor)
        $user = auth()->user();

        // Create a new donation record
        $donation = new Donation();
        $donation->user_id = $user->id;
        $donation->donation_date = now();
        $donation->blood_group = $user->blood_group;
        $donation->location = $user->location;
        $donation->status = 'Donated'; // Status of the donation
        $donation->save();

        // Fetch all admins (users with role 0)
        $admins = User::where('role', '0')->get(); // Assuming 'role' column is used for admin users

        // Notify each admin about the new donation
        foreach ($admins as $admin) {
            $admin->notify(new DonationMadeNotification($donation));
        }

        // Redirect to the dashboard with a success message
        return redirect()->route('home')->with('success', 'Donation made successfully.');
    }


}

