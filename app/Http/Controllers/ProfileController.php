<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//View Profile*****************************************
class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'contact_no' => ['required', 'regex:/^\+92[0-9]{10}$/'],
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg',
            'weight' => 'nullable|numeric',
            'last_donation_date' => 'nullable|date',
            'location_id' => 'required|exists:locations,id',
        ]);

        $user = auth()->user();

        $user->name = $request->name;
        $user->dob = $request->dob;
        $user->contact_no = $request->contact_no;
        $user->blood_group = $request->blood_group;
        $user->gender = $request->gender;
        $user->address = $request->address;
        $user->location_id = $request->input('location_id');
        $user->last_donation_date = $request->input('last_donation_date');
        $user->weight = $request->input('weight');

        if ($request->hasFile('profile_pic')) {
            if ($user->profile_pic && file_exists(public_path($user->profile_pic))) {
                unlink(public_path($user->profile_pic));
            }
            $file = $request->file('profile_pic');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profile_pictures'), $filename);

            // Save path in database
            $user->profile_pic = 'uploads/profile_pictures/' . $filename;
        }

        $user->save();


        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}
