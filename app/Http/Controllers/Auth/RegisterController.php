<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignupRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyEmail;
use Illuminate\Container\Attributes\Storage;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.signup');
    }

    public function signupAction(SignupRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['password'] = Hash::make($validated['password']);
            $validated['verification_token'] = Str::random(64);
            $user = User::create($validated);
            Mail::to($user->email)->send(new VerifyEmail($user));

            return response()->json([
                'status' => 'success',
                'message' => 'Registered successfully. Please verify your email to login.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginAction(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']], $request->remember)) {
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->with('error', 'Please verify your email before login.');
            }

            return redirect()->route('home')->with('success', 'Welcome back!');
        }

        return back()->with('error', 'Invalid credentials. Please try again.');
    }

    public function verifyEmail($token)
    {
        $user = User::where('verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid verification link.');
        }
        $user->is_active = true;
        $user->verification_token = null; // clear token
        $user->save();
        return redirect()->route('login')->with('success', 'Your email is verified! You can now login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully!');
    }

    //profile
    public function profile(Request $request)
    {
        $users =Auth::user();
        return view('profile', compact('users'));
    }
    public function update(Request $request)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'email'  => 'required|email',
        'number' => 'nullable|string|max:20',
        'dob'    => 'nullable|date',
        'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // validate image
    ]);

    $user = Auth::user();
        // Store the new image_url
       if ($request->hasFile('image_url')) {
    $file = $request->image_url;
    $file_name = time().'_'.$file->getClientOriginalName();

    // Correct way - use storeAs() instead of store()
    $path = $request->file('image_url')->storeAs('profile_images', $file_name, 'public');

    $user->image_url = $path;
}

    $user->name   = $request->name;
    $user->email  = $request->email;
    $user->number = $request->number;
    $user->dob    = $request->dob;

    $user->save();

    return response()->json([
        'status'  => 'success',
        'message' => 'Profile updated successfully!',
        'user'    => $user,
    ]);
}
}
