<?php

namespace App\Http\Controllers;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ This line is required
use Carbon\Carbon;


class DonateController extends Controller
{

public function create()
{
    $user = auth()->user();


    return view('donate.index', compact('user'));
}




public function store(Request $request)
{
    $user = Auth::user();

    

    // Validate user inputs (you can keep your validation rules here)
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'contact_no' => ['required', 'regex:/^\+92[0-9]{10}$/'],
        'dob' => 'required|date',
       'blood_group' => 'required|string|max:5',
        'weight' => 'nullable|numeric',
        'last_donation_date' => 'nullable|date',
        'location_id' => 'required|exists:locations,id',
        'health_confirmed' => 'required|accepted',
    ]);

    // Update user profile
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'contact_no' => $request->contact_no,
        'blood_group' => $request->blood_group,
        'dob' => $request->dob,
        'weight' => $request->weight,
        'location_id' => $request->location_id,
        'last_donation_date' => now(),
        'status' => 'pending',
    ]);

    

    return redirect()->route('home')->with('success', 'Donation submitted. You are now pending approval.');
}




}
