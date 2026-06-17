<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;
        
        if (!$profile) {
            $profile = \App\Models\Profilmahasiswa::create([
                'user_id' => $user->id,
                'angkatan' => date('Y'),
            ]);
        }

        return view('profile.show', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'nim' => 'nullable|string|max:50|unique:profilmahasiswas,nim,' . ($profile ? $profile->id : 'null'),
            'jurusan' => 'nullable|string|max:255',
            'angkatan' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Update User info
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Profile data
        $profileData = [
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'angkatan' => $request->angkatan,
            'alamat' => $request->alamat,
        ];

        // Handle Photo Upload
        if ($request->hasFile('foto')) {
            // Delete old photo if it exists
            if ($profile && $profile->foto && File::exists(public_path($profile->foto))) {
                File::delete(public_path($profile->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            
            // Ensure public directory exists
            $path = public_path('uploads/profiles');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $file->move($path, $filename);
            $profileData['foto'] = 'uploads/profiles/' . $filename;
        }

        if ($profile) {
            $profile->update($profileData);
        } else {
            $user->profilmahasiswa()->create($profileData);
        }

        return redirect()->route('profile.show')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
