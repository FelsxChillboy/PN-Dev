<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Management;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function profil()
    {
        $managements = Management::active()->ordered()->get();

        return view('profil', compact('managements'));
    }

    public function contact()
    {
        return view('kontak');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        try {
            Mail::raw($data['message'], function ($msg) use ($data) {
                $msg->to(config('mail.from.address'))
                    ->subject('Pesan Kontak dari ' . $data['name'])
                    ->replyTo($data['email'], $data['name']);
            });
        } catch (\Exception $e) {
            Log::warning('Gagal kirim email kontak: ' . $e->getMessage());
            Log::info('Pesan kontak dari ' . $data['name'] . ' (' . $data['email'] . '): ' . $data['message']);
        }

        return back()->with('success', 'Pesan Anda sudah terkirim.');
    }
}
