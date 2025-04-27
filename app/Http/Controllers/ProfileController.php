<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        return view('profile.index');
    }
    public function edit(){
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|date',
            'contact_no' => 'required|string|max:15',
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
        ]);

        // Assuming you're updating the currently authenticated user
        $user = auth()->user();
        $user->update($request->all());

        // Redirect after successful update
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}
