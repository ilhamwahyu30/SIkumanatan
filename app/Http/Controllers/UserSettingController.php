<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class UserSettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('user.setting', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string|min:6',
            'password' => 'nullable|confirmed|min:6',
            'photo_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update nama dan email
        $user->name = $request->name;
        $user->email = $request->email;

        // Kalau ada password baru, wajib isi password lama dulu
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Password lama tidak sesuai!');
            }

            $user->password = Hash::make($request->password);
        }

        // Kalau ada upload foto KTP
        if ($request->hasFile('photo_ktp')) {
            // Hapus foto lama kalau ada
            if ($user->foto_ktp) {
                Storage::delete('public/' . $user->foto_ktp);
            }

            // Simpan foto baru
            $fotoPath = $request->file('photo_ktp')->store('photo_ktp', 'public');
            $user->foto_ktp = $fotoPath;
        }

        $user->save();

        return back()->with('success', 'Data berhasil diperbarui!');
    }
}
