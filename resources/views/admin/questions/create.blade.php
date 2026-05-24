@extends('layouts.admin')

@section('title', 'Tambah Soal')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h1 class="text-lg font-semibold text-gray-900">Tambah Soal</h1>
                    <p class="text-sm text-gray-500">Buat soal ujian baru</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.questions.store') }}" class="p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Soal <span class="text-red-500">*</span></label>
                <textarea name="question" rows="3" required
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('question') border-red-300 @enderror"
                          placeholder="Tulis pertanyaan soal">{{ old('question') }}</textarea>
                @error('question') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">Pilihan Jawaban <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-50 text-red-600 font-bold text-sm flex-shrink-0 mt-1">A</span>
                        <input type="text" name="option_a" value="{{ old('option_a') }}" required
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="Pilihan A">
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 text-blue-600 font-bold text-sm flex-shrink-0 mt-1">B</span>
                        <input type="text" name="option_b" value="{{ old('option_b') }}" required
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="Pilihan B">
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-50 text-green-600 font-bold text-sm flex-shrink-0 mt-1">C</span>
                        <input type="text" name="option_c" value="{{ old('option_c') }}" required
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="Pilihan C">
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-50 text-yellow-600 font-bold text-sm flex-shrink-0 mt-1">D</span>
                        <input type="text" name="option_d" value="{{ old('option_d') }}" required
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="Pilihan D">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jawaban Benar <span class="text-red-500">*</span></label>
                <div class="relative max-w-xs">
                    <select name="correct_index" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all appearance-none bg-white">
                        <option value="0" {{ old('correct_index') == '0' ? 'selected' : '' }}>A</option>
                        <option value="1" {{ old('correct_index') == '1' ? 'selected' : '' }}>B</option>
                        <option value="2" {{ old('correct_index') == '2' ? 'selected' : '' }}>C</option>
                        <option value="3" {{ old('correct_index') == '3' ? 'selected' : '' }}>D</option>
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>

            <div class="flex items-center space-x-3 pt-4 border-t border-gray-100">
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-200 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
                <a href="{{ route('admin.questions.index') }}" class="inline-flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
