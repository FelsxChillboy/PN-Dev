@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Soal Ujian</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $exam->title }}</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.exams.index') }}"
           class="inline-flex items-center gap-1.5 text-gray-600 hover:text-gray-800 text-sm font-medium px-3 py-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/></svg>
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Soal yang sudah ditambahkan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center justify-between">
            <span>Soal dalam Ujian</span>
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-50 text-blue-600 text-xs font-bold">{{ $exam->questions->count() }}</span>
        </h2>

        @if($exam->questions->isEmpty())
            <div class="flex flex-col items-center gap-2 py-8">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-gray-400 text-sm">Belum ada soal ditambahkan.</p>
                <p class="text-gray-400 text-xs">Gunakan panel sebelah kanan untuk menambah soal.</p>
            </div>
        @else
            <ol class="space-y-2">
                @foreach($exam->questions as $idx => $q)
                    <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors group">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center mt-0.5">{{ $idx + 1 }}</span>
                            <span class="text-sm text-gray-700 truncate">{{ Str::limit($q->question, 80) }}</span>
                        </div>
                        <form method="POST" action="{{ route('admin.exams.removeQuestion', [$exam, $q]) }}" class="flex-shrink-0" onsubmit="return confirm('Hapus soal ini dari ujian?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-gray-400 hover:text-red-500 transition-colors p-1 opacity-0 group-hover:opacity-100"
                                    title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    {{-- Tambah soal --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Tambah Soal</h2>

        @if($availableQuestions->isEmpty())
            <div class="flex flex-col items-center gap-2 py-8">
                <svg class="w-10 h-10 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-gray-400 text-sm">Semua soal sudah ditambahkan.</p>
                <p class="text-gray-400 text-xs">Buat soal baru di menu "Soal" untuk menambah lebih banyak.</p>
            </div>
        @else
            <form method="POST" action="{{ route('admin.exams.addQuestion', $exam) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Soal</label>
                    <select name="question_id" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                        @foreach($availableQuestions as $q)
                            <option value="{{ $q->id }}">[{{ $q->id }}] {{ Str::limit($q->question, 90) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambahkan Soal
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
