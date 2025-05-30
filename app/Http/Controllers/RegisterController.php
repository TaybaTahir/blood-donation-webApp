<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;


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
            'password' => ['required','min:8','regex:/^(?=.*[A-Z])(?=.*[!@#$%^&*()\-_=+{};:,<.>]).+$/'],
            'role' => 'required',
            'address' => 'required',
            'contact_no' => ['required', 'regex:/^\+92[0-9]{10}$/'],
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'blood_group' => 'required',
            'location_id' => 'required|exists:locations,id',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg',
            'weight' => 'nullable|numeric',
            'last_donation_date' => 'nullable|date',
            'reason' => 'nullable|string'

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

        $user->save();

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

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
    public function reset($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->password = Hash::make($request->password);
                $user->remember_token = Str::random(60);
                $user->save();
            }
        );

        return $status == Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
