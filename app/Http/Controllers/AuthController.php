<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        // 1. Validate the incoming request data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Check if the user exists in the database
        $user = User::where('email', $request->email)->first();

        // 3. Verify the user exists and the password matches the hashed password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // 4. Generate a secure Sanctum token for the Flutter app
        $token = $user->createToken('flutter-token')->plainTextToken;

        // 5. Send back the user details and the token
        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);
    }

    // 1. Show the Web Signup Form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // 2. Handle the Web Signup Submission
    // 2. Handle the Web Signup Submission
    public function webRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            // Custom user-friendly messages
            'email.unique' => 'An account with this email already exists. Try logging in!',
            'password.confirmed' => 'The passwords do not match.',
            'password.min' => 'Your password needs to be at least 8 characters long.'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('web.items.index')->with('success', 'Account created successfully!');
    }

    // 1. Show the Web Login Form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2. Handle the Web Login Submission
    public function webLogin(Request $request)
    {
        // 1. Validate incoming data format
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:6',
        ], [
            // Custom user-friendly validation messages
            'email.required' => 'Please type in your email address.',
            'email.email' => 'That does not look like a valid email address.',
            'password.required' => 'Password field cannot be empty.',
        ]);

        // 2. Attempt to check credentials against database records
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('web.items.index')->with('success', 'Welcome back!');
        }

        // 3. If authentication fails, bounce back with an explicit message
        return back()->withErrors([
            'auth_error' => 'Invalid email or password. Please try again.',
        ])->onlyInput('email');
    }
    // 3. Handle Web Logout
    public function webLogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('web.login.form')->with('success', 'Logged out successfully!');
    }
}
