<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        // Retrieve and show user profile information
        $user = Auth::user();
        return view('layouts.index', compact('user'));
    }

    public function edit()
    {
        // Show the profile edit form
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        // Validate and update user profile
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_picture' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',

        ]);


        if ($request->hasFile('profile_picture')) {

            if ($user->profile_picture) {
                Storage::delete($user->profile_picture);
            }


            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->update(['profile_picture' => $profilePicturePath]);
        }


        $user->update($request->except('profile_picture'));

        return view('layouts.index')->with('success', 'Profile updated successfully');
    }

}
