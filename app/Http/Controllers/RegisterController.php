<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

// Correct import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ForgotPasswordMail;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required',
            'address' => 'required',
            'contact_no' => 'required',
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'blood_group' => 'required',
            'location_id' => 'required|exists:locations,id',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg',
            'weight' => 'nullable|numeric',
            'last_donation_date' => 'nullable|date',
            'reason' => 'nullable|text|max:500'

        ]);

        $user = new User;
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->address = $request->input('address');
        $user->contact_no = $request->input('contact_no');
        $user->dob = $request->input('dob');
        $user->gender = $request->input('gender');
        $user->blood_group = $request->input('blood_group');
        $user->role = $request->input('role');
        $user->location_id = $request->input('location_id');
        $user->latitude = $request->input('latitude');
        $user->longitude = $request->input('longitude');


        if ($request->role == '1') {
            $user->weight = $request->input('weight');
            $user->last_donation_date = $request->input('last_donation_date');
        } elseif ($request->role == '2') {
            $user->reason = $request->input('reason');
        }
        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_pictures'), $filename);
            $user->profile_pic = 'uploads/profile_pictures/' . $filename;
        }

        // Save user before assigning role
        $user->save();

        // Assign role based on the role input
        switch ($request->input('role')) {
            case '0':
                $user->assignRole('Admin');
                break;
            case '1':
                $user->assignRole('Donor');
                break;
            case '2':
                $user->assignRole('Recipient');
                break;
        }

        return redirect()->route('login')->with('success', 'Registered Successfully.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Regenerate session for security

            return redirect()->intended('/home'); // Redirect to intended URL or home
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout(); // Log the user out
        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken(); // Regenerate the CSRF token

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }


    public function forgot()
    {
        return view('auth.forgot-password');
    }

    public function reset()
    {
        return view('auth.reset-password');
    }

    public function resetSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
            'token' => 'required|exists:password_resets_tokens,token', // Ensure the token is valid
        ]);

        // Find the user by email
        $user = User::where('email', $request->email)->first();

        // Check if the token is valid
        $tokenData = DB::table('password_resets_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$tokenData) {
            return back()->withErrors(['token' => 'Invalid token or token has expired.']);
        }

        // Update the user's password
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the token after using it
        DB::table('password_resets_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been successfully reset.');
    }
}
