@extends('layouts.admin')

@section('page_title', 'Detail Evaluasi')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
        <h2 class="font-semibold text-gray-900">Detail Evaluasi</h2>
        <a href="{{ route('admin.evaluations.index') }}" class="inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-800 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="p-6 max-w-3xl">
        {{-- Peserta Info --}}
        <div class="flex items-center space-x-4 mb-8 p-4 bg-gray-50 rounded-xl">
            <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center">
                <span class="text-xl font-bold text-blue-700">{{ substr($evaluation->peserta_nama, 0, 1) }}</span>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $evaluation->peserta_nama }}</h3>
                <p class="text-sm text-gray-500">{{ $evaluation->peserta_email }}</p>
            </div>
        </div>

        {{-- Ratings --}}
        @php
            $positions = [
                'Panitia' => ['rate' => 'rate_panitia', 'feedback' => 'feedback_panitia', 'color' => 'blue'],
                'Pos 1 - Pemberangkatan' => ['rate' => 'rate_pos1', 'feedback' => 'feedback_pos1', 'color' => 'green'],
                'Pos 2 - Sejarah' => ['rate' => 'rate_pos2', 'feedback' => 'feedback_pos2', 'color' => 'purple'],
                'Pos 3 - Senaman' => ['rate' => 'rate_pos3', 'feedback' => 'feedback_pos3', 'color' => 'yellow'],
                'Pos 4 - Fisik' => ['rate' => 'rate_pos4', 'feedback' => 'feedback_pos4', 'color' => 'pink'],
                'Pos 5 - Mental' => ['rate' => 'rate_pos5', 'feedback' => 'feedback_pos5', 'color' => 'indigo'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($positions as $label => $fields)
                @php
                    $rate = $evaluation->{$fields['rate']};
                    $feedback = $evaluation->{$fields['feedback']};
                    $isGood = ($rate ?? 0) >= 7;
                @endphp
                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-medium text-gray-900 text-sm">{{ $label }}</h4>
                        @if($rate)
                            <span class="inline-flex items-center justify-center w-10 h-8 text-sm font-bold rounded-lg {{ $isGood ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                {{ $rate }}<span class="text-xs text-gray-400 ml-0.5">/10</span>
                            </span>
                        @else
                            <span class="text-sm text-gray-400">-</span>
                        @endif
                    </div>
                    @if($feedback)
                        <p class="text-sm text-gray-600 leading-relaxed">"{{ $feedback }}"</p>
                    @else
                        <p class="text-sm text-gray-400 italic">Tidak ada feedback</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
