<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Hospital;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'user_type' => 'required|in:hospital,receiver',
            'blood_group' => 'required_if:user_type,receiver|nullable|string',
            'address' => 'required_if:user_type,hospital|nullable|string',
            'state' => 'required_if:user_type,hospital|nullable|string',
            'image' => 'nullable|image|max:3072'
        ]);

        //dd($request->all());

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->user_type = $request->user_type;
        $user->blood_group = $request->user_type == 'receiver' ? $request->blood_group : null;
        $user->save();

        if ($request->user_type == 'hospital') {
            $hospital = new Hospital();
            $hospital->user_id = $user->id;
            $hospital->address = $request->address;
            $hospital->state = $request->state;

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('public/hospitals');
                $hospital->image_path = $path;
            }

            if ($hospital->save()) {
                return redirect()->route('login')->with('msg', 'Hospital Registration successful');
            }else{
                return back()->with('msg', 'Registration failed');
            }

        }

        return redirect()->route('login')->with('msg', 'Registration successful');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}

