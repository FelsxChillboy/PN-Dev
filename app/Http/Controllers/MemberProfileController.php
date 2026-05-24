<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MemberProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            return redirect()->route('home')->withErrors(['msg' => 'Data anggota tidak ditemukan. Hubungi admin.']);
        }

        $examAttempts = $user->examAttempts()
            ->with('exam')
            ->where('status', 'completed')
            ->latest()
            ->get();

        return view('member.profile', compact('user', 'member', 'examAttempts'));
    }

    public function edit()
    {
        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            return redirect()->route('home')->withErrors(['msg' => 'Data anggota tidak ditemukan. Hubungi admin.']);
        }

        return view('member.profile-edit', compact('user', 'member'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            return redirect()->route('home')->withErrors(['msg' => 'Data anggota tidak ditemukan.']);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo && !str_starts_with($member->photo, 'http')) {
                Storage::disk('public')->delete($member->photo);
            }
            $data['photo'] = $request->file('photo')->store('members/photos', 'public');
        }

        $member->update($data);

        return redirect()->route('member.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function downloadCertificate()
    {
        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            return back()->withErrors(['msg' => 'Data anggota tidak ditemukan.']);
        }

        $pdf = Pdf::loadView('member.certificate-pdf', compact('member'));

        $filename = 'sertifikat-' . str_replace(' ', '-', $member->name) . '.pdf';

        return $pdf->download($filename);
    }
}
