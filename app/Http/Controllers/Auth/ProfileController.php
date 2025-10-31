<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('auth.profile', ['user' => Auth::user()]);
    }

    public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'nullable|string|max:255',
        'profile_photo' => 'nullable|image|max:2048',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    // Update nama jika ada
    if($request->filled('name')){
        $user->name = $request->name;
    }

    // Update password jika ada
    if($request->filled('password')){
        $user->password = Hash::make($request->password);
    }

    // Update foto profil jika ada file
    if($request->hasFile('profile_photo')){
        $path = $request->file('profile_photo')->store('profile_photos','public');
        $user->profile_photo = '/storage/'.$path;

        // jika request via AJAX (fetch)
        if($request->ajax()){
            $user->save();
            return response()->json(['success'=>true,'photo_url'=>$user->profile_photo]);
        }
    }

    $user->save();

    return redirect()->route('profile.edit')->with('success','Profil berhasil diperbarui.');
}



}
