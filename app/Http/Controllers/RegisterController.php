<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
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
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => ['required','min:8','regex:/^(?=.*[A-Z])(?=.*[!@#$%^&*()\-_=+{};:,<.>]).+$/'],
            'role' => 'required',
            'address' => 'required',
            'contact_no' => ['required', 'regex:/^(?:\+92|0)[0-9]{10}$/'],
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'blood_group' => 'required',
            'location_id' => 'required|exists:locations,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg',
            'last_donation_date' => 'nullable|date',
            'weight' => 'nullable|numeric',
            'required_units' => 'nullable|integer|min:1',
            'reason' => 'nullable|string',
            'hospital' => 'nullable|string',
            'needs_regular' => 'nullable|in:yes,no',
            'needs_frequency' => 'nullable|integer|min:1',
            'needed_date' => 'nullable|date',
            'medical_report' => 'nullable|file|mimes:pdf',
        ]);

        $user = new User;
        $user->name = $validate['name'];
        $user->email = $validate['email'];
        $user->password = Hash::make($validate['password']);
        $user->address = $validate['address'];
        $user->contact_no = $validate['contact_no'];
        $user->dob = $validate['dob'];
        $user->gender = $validate['gender'];
        $user->blood_group = $validate['blood_group'];
        $user->role = $validate['role'];
        $user->location_id = $validate['location_id'];
        $user->latitude = $validate['latitude'] ?? null;
        $user->longitude = $validate['longitude'] ?? null;

        if ($user->role == '1') { // Donor
            $user->weight = $validate['weight'] ?? null;
            $user->last_donation_date = $validate['last_donation_date'] ?? null;
        } elseif ($user->role == '2') { // Recipient
            $user->reason = $validate['reason'] ?? null;
            $user->required_units = $validate['required_units'] ?? null;
            $user->hospital = $validate['hospital'] ?? null;
            $user->needs_regular = ($validate['needs_regular'] ?? 'no') === 'yes' ? true : false;
            $user->needs_frequency = $validate['needs_frequency'] ?? null;
            $user->needed_date = $validate['needed_date'] ?? null;

            if ($request->hasFile('medical_report')) {
                $file = $request->file('medical_report');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/medical_reports'), $filename);
                $user->medical_report = 'uploads/medical_reports/' . $filename;
            }
        }

        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_pictures'), $filename);
            $user->profile_pic = 'uploads/profile_pictures/' . $filename;
        }

        $user->save();

        switch ($validate['role']) {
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
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User registered successfully.',
                'user' => $user
            ], 200);
        }


        return redirect()->route('login')->with('success', 'Registered Successfully.');
    }
//Login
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
            $request->session()->regenerate();

            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
//Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

//Forgot Password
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
//Reset Password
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
    public function apiLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid credentials']);
        }

        $token = $user->createToken('my-app-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }

}
