<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
            'contact_no' => 'required|string|max:15',
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        $user = auth()->user();

        $user->name = $request->name;
        $user->dob = $request->dob;
        $user->contact_no = $request->contact_no;
        $user->blood_group = $request->blood_group;
        $user->gender = $request->gender;
        $user->address = $request->address;

        // If a profile picture is uploaded, handle the upload
        if ($request->hasFile('profile_pic')) {
            // Check if user already has a profile picture and the file actually exists
            if ($user->profile_pic && file_exists(public_path($user->profile_pic))) {
                unlink(public_path($user->profile_pic)); // delete old image
            }

            // Save the new profile picture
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
