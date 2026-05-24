<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:500',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'member',
        ]);

        Member::create([
            'user_id' => $user->id,
            'member_number' => 'MBR-' . strtoupper(Str::random(8)),
            'nik' => $data['email'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? '',
            'birth_place' => $data['birth_place'] ?? '',
            'birth_date' => $data['birth_date'] ?? null,
            'address' => $data['address'] ?? '',
            'join_date' => now(),
            'status' => 'active',
        ]);

        auth()->login($user);

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil! Selamat datang.');
    }
}
