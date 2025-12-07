<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;

        return view('nav.profile', compact('user', 'student'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $student = $user->student;

        $request->validate([
            'email' => 'required|email',
            'password' => 'nullable|min:4',
        ]);

        // update USER
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = $request->password; // plaintext system
        }
        $user->save();

        // update STUDENT
        $student->phone = $request->phone;
        $student->birthday = $request->birthday;

        $student->house_no = $request->house_no;
        $student->street = $request->street;
        $student->barangay = $request->barangay;
        $student->city = $request->city;
        $student->province = $request->province;
        $student->zip = $request->zip;

        $student->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
