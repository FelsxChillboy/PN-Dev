@extends('layouts.app')

@section('title', 'Hasil Ujian - ' . $attempt->exam->title)

@section('content')
{{-- Hero --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ ($attempt->score ?? 0) >= 70 ? 'from-green-800 via-emerald-700 to-green-900' : 'from-red-800 via-rose-700 to-red-900' }} text-white mb-10">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white/20 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-12 md:px-12 text-center">
        <div class="inline-flex p-3 bg-white/10 rounded-2xl backdrop-blur-sm mb-4">
            @if(($attempt->score ?? 0) >= 70)
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @else
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @endif
        </div>
        <h1 class="text-3xl md:text-4xl font-bold mb-2">
            {{ ($attempt->score ?? 0) >= 70 ? 'Selamat! Anda Lulus' : 'Belum Berhasil' }}
        </h1>
        <p class="text-lg opacity-80 max-w-lg mx-auto">{{ $attempt->exam->title }}</p>
    </div>
</div>

{{-- Score Summary --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 text-center">
        <div class="text-3xl font-bold {{ ($attempt->score ?? 0) >= 70 ? 'text-green-600' : 'text-red-600' }}">{{ $attempt->score ?? 0 }}</div>
        <div class="text-sm text-gray-500 mt-1">Skor Akhir</div>
        @if(($attempt->score ?? 0) >= 70)
            <div class="inline-flex items-center mt-2 px-2 py-0.5 bg-green-100 text-green-800 rounded-full text-xs font-semibold">LULUS</div>
        @else
            <div class="inline-flex items-center mt-2 px-2 py-0.5 bg-red-100 text-red-800 rounded-full text-xs font-semibold">TIDAK LULUS</div>
        @endif
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 text-center">
        <div class="text-3xl font-bold text-green-600">{{ $attempt->total_correct ?? 0 }}</div>
        <div class="text-sm text-gray-500 mt-1">Benar</div>
        <div class="mt-2 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
            @php $totalQ = ($attempt->total_correct ?? 0) + ($attempt->total_incorrect ?? 0) + ($attempt->total_unanswered ?? 0); @endphp
            <div class="h-full bg-green-500 rounded-full transition-all" style="width: {{ $totalQ > 0 ? (($attempt->total_correct ?? 0) / $totalQ * 100) : 0 }}%"></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 text-center">
        <div class="text-3xl font-bold text-red-600">{{ $attempt->total_incorrect ?? 0 }}</div>
        <div class="text-sm text-gray-500 mt-1">Salah</div>
        <div class="mt-2 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full bg-red-500 rounded-full transition-all" style="width: {{ $totalQ > 0 ? (($attempt->total_incorrect ?? 0) / $totalQ * 100) : 0 }}%"></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 text-center">
        <div class="text-3xl font-bold text-gray-400">{{ $attempt->total_unanswered ?? 0 }}</div>
        <div class="text-sm text-gray-500 mt-1">Kosong</div>
        <div class="mt-2 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full bg-gray-400 rounded-full transition-all" style="width: {{ $totalQ > 0 ? (($attempt->total_unanswered ?? 0) / $totalQ * 100) : 0 }}%"></div>
        </div>
    </div>
</div>

{{-- Question Review --}}
<h2 class="text-xl font-bold text-gray-900 mb-5 flex items-center">
    <div class="w-1 h-6 bg-blue-900 rounded-full mr-3"></div>
    Review Jawaban
</h2>

<div class="space-y-4">
    @foreach($attempt->exam->questions as $index => $q)
        @php
            $answer = $attempt->answers->firstWhere('question_id', $q->id);
            $isCorrect = $answer?->is_correct;
            $selected = $answer?->selected_index;
        @endphp
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden transition-all hover:shadow-md">
            {{-- Question header --}}
            <div class="flex items-center px-5 py-3 {{ $isCorrect === true ? 'bg-green-50 border-l-4 border-green-500' : ($isCorrect === false ? 'bg-red-50 border-l-4 border-red-500' : 'bg-gray-50 border-l-4 border-gray-400') }}">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-white/80 text-gray-800 font-bold text-xs flex-shrink-0 mr-3 shadow-sm">{{ $index + 1 }}</span>
                <p class="font-semibold text-gray-900 text-sm flex-1">{{ $q->question }}</p>
                @if($isCorrect === true)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Benar
                    </span>
                @elseif($isCorrect === false)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Salah
                    </span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                        Kosong
                    </span>
                @endif
            </div>
            {{-- Options --}}
            <div class="px-5 py-4 space-y-2">
                @foreach(['A', 'B', 'C', 'D'] as $i => $label)
                    @php
                        $optKey = 'option_' . strtolower($label);
                        $isSelected = ($selected === $i);
                        $isRightAnswer = ((int) $q->correct_index === $i);
                        $bgClass = 'border-gray-200';
                        $textClass = 'text-gray-700';
                        $icon = '';
                        if ($isRightAnswer) {
                            $bgClass = 'border-green-300 bg-green-50';
                            $textClass = 'text-green-800 font-semibold';
                            $icon = '✓';
                        } elseif ($isSelected && !$isCorrect) {
                            $bgClass = 'border-red-300 bg-red-50';
                            $textClass = 'text-red-700';
                            $icon = '✗';
                        }
                    @endphp
                    <div class="flex items-center justify-between px-4 py-2.5 rounded-lg border {{ $bgClass }} {{ $isRightAnswer || ($isSelected && !$isCorrect) ? 'bg-opacity-50' : '' }}">
                        <span class="text-sm {{ $textClass }}">
                            <span class="font-semibold mr-2">{{ $label }}.</span>
                            {{ $q->$optKey }}
                        </span>
                        @if($icon)
                            <span class="text-sm font-bold {{ $isRightAnswer ? 'text-green-600' : 'text-red-600' }}">{{ $icon }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

<div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
    <a href="{{ route('exams.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Daftar Ujian
    </a>
    <a href="{{ route('exams.start', $attempt->exam) }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-900 to-blue-800 text-white font-medium rounded-xl hover:from-blue-800 hover:to-blue-700 transition-all shadow-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        Coba Lagi
    </a>
</div>
@endsection
