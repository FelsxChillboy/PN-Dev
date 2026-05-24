<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class SertifikatController extends Controller
{
    public function index()
    {
        return view('sertifikat.index');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'nomor' => 'required|string|max:255',
        ]);

        $nomor = $request->input('nomor');

        $member = Member::where('member_number', $nomor)
            ->orWhere('nik', $nomor)
            ->first();

        if (!$member) {
            return back()->withErrors(['nomor' => 'Sertifikat tidak ditemukan.'])->withInput();
        }

        return view('sertifikat.result', compact('member'));
    }
}
