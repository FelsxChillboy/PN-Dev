@extends('layouts.app')

@section('title', 'Ujian Online - PAC PAGAR NUSA KEMANG')

@section('content')
{{-- Hero --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-900 via-blue-900 to-purple-900 text-white mb-10">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-400 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-14 md:py-16 md:px-12 text-center">
        <div class="flex justify-center mb-4">
            <div class="p-3 bg-white/10 rounded-2xl backdrop-blur-sm">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold mb-3">Ujian Online</h1>
        <p class="text-lg text-blue-200 max-w-xl mx-auto">Ukur kemampuan dan pengetahuan pencak silat Anda</p>
    </div>
</div>

{{-- Available Exams --}}
@if($exams->count())
    <h2 class="text-xl font-bold text-gray-900 mb-5 flex items-center">
        <div class="w-1 h-6 bg-blue-900 rounded-full mr-3"></div>
        Ujian Tersedia
    </h2>
    <div class="grid md:grid-cols-2 gap-6 mb-12">
        @foreach($exams as $exam)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                <div class="h-2 bg-gradient-to-r from-blue-900 to-indigo-700"></div>
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">{{ $exam->title }}</h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-800 border border-blue-200">
                            {{ $exam->questions_count ?? $exam->questions?->count() ?? 0 }} Soal
                        </span>
                    </div>
                    @if($exam->description)
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">{{ $exam->description }}</p>
                    @endif
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500 mb-5">
                        <span class="inline-flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $exam->duration_minutes }} menit</span>
                        </span>
                        @if($exam->category)
                            <span class="inline-flex items-center space-x-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>{{ $exam->category }}</span>
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('exams.start', $exam) }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-gradient-to-r from-blue-900 to-blue-800 text-white font-medium rounded-lg hover:from-blue-800 hover:to-blue-700 transition-all shadow-sm hover:shadow">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Mulai Ujian
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-xl p-10 text-center shadow-sm border border-gray-100 mb-12">
        <div class="p-4 bg-gray-50 rounded-full inline-flex mb-4">
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-500">Belum ada ujian tersedia</h3>
        <p class="text-gray-400 text-sm mt-1">Silakan cek kembali nanti.</p>
    </div>
@endif

{{-- History --}}
@if($myAttempts->isNotEmpty())
    <h2 class="text-xl font-bold text-gray-900 mb-5 flex items-center">
        <div class="w-1 h-6 bg-green-700 rounded-full mr-3"></div>
        Riwayat Ujian
    </h2>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ujian</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Skor</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($myAttempts as $a)
                        @php $passed = ($a->score ?? 0) >= 70; @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $a->exam->title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $a->finished_at?->format('d/m/Y H:i') ?: '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-bold {{ $passed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $a->score }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($passed)
                                    <span class="inline-flex items-center text-green-700 text-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Lulus
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-red-600 text-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Tidak Lulus
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('exams.result', $a) }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                    Detail
                                    <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
