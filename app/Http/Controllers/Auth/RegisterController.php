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

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.signup');
    }

    public function signupAction(SignupRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);
        $validated['verification_token'] = Str::random(64);

         $user = User::create($validated);
        Mail::to($user->email)->send(new VerifyEmail($user));

         return redirect()->route('login')->with('success', 'Registered successfully. Please verify your email to login.');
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

        return redirect()->intended('dashboard')->with('success', 'Welcome back!');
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

}
