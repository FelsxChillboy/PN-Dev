@extends('layouts.app')

@section('title', 'Ujian - ' . $attempt->exam->title)

@section('content')
{{-- Header --}}
<div class="sticky top-16 z-30 bg-white/95 backdrop-blur-sm border-b border-gray-200 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-3 mb-6 shadow-sm">
    <div class="max-w-4xl mx-auto flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="p-2 bg-indigo-50 rounded-lg">
                <svg class="w-5 h-5 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-gray-900 truncate max-w-xs sm:max-w-md">{{ $attempt->exam->title }}</h1>
                <p class="text-xs text-gray-500">{{ $attempt->exam->questions->count() }} Soal</p>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            {{-- Progress --}}
            <div class="hidden sm:flex items-center space-x-2">
                <span class="text-sm text-gray-500">Terjawab:</span>
                <span class="text-sm font-semibold text-gray-700" id="answeredCount">0</span>
                <span class="text-sm text-gray-400">/</span>
                <span class="text-sm font-semibold text-gray-700">{{ $attempt->exam->questions->count() }}</span>
            </div>
            {{-- Timer --}}
            <div id="timer" class="flex items-center space-x-2 px-4 py-2 rounded-xl font-mono text-lg font-bold tabular-nums bg-gray-100 text-gray-800">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span id="timerDisplay">{{ $attempt->exam->duration_minutes }}:00</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto">
    {{-- Progress Bar --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-700">Progress Pengerjaan</span>
            <span class="text-sm text-gray-500" id="progressText">0%</span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
            <div id="progressBar" class="bg-gradient-to-r from-blue-900 to-indigo-700 h-2.5 rounded-full transition-all duration-500" style="width: 0%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('exams.submit', $attempt) }}" id="examForm">
        @csrf
        <div class="space-y-4">
            @foreach($attempt->exam->questions as $index => $q)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-blue-200 transition-colors question-card" data-qid="{{ $q->id }}">
                    <div class="flex items-start space-x-4">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-800 font-bold text-sm flex-shrink-0">{{ $index + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 mb-4 leading-relaxed">{{ $q->question }}</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach(['A', 'B', 'C', 'D'] as $i => $label)
                                    @php $optionKey = 'option_' . strtolower($label); @endphp
                                    <label class="flex items-start space-x-3 p-3 rounded-lg border border-gray-200 cursor-pointer transition-all hover:border-blue-300 hover:bg-blue-50/50 option-label" data-qid="{{ $q->id }}" data-val="{{ $i }}">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="{{ $i }}" class="mt-0.5 text-blue-900 focus:ring-blue-900 option-radio" data-qid="{{ $q->id }}">
                                        <span class="text-sm text-gray-700"><span class="font-semibold text-gray-800">{{ $label }}.</span> {{ $q->$optionKey }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500">
                <svg class="w-4 h-4 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pastikan semua jawaban sudah terisi sebelum mengumpulkan.
            </p>
            <button type="submit" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all shadow-sm hover:shadow-md"
                    onclick="return confirm('Yakin ingin mengumpulkan jawaban? Jawaban yang sudah dikumpulkan tidak dapat diubah.')">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Kumpulkan Jawaban
            </button>
        </div>
    </form>
</div>

<script>
    const durationMinutes = {{ $attempt->exam->duration_minutes }};
    const startTime = new Date('{{ $attempt->started_at->format('Y-m-d H:i:s') }}').getTime();
    const endTime = startTime + durationMinutes * 60 * 1000;
    const totalQuestions = {{ $attempt->exam->questions->count() }};
    const timerEl = document.getElementById('timerDisplay');
    const timerContainer = document.getElementById('timer');

    function updateTimer() {
        const now = new Date().getTime();
        const diff = endTime - now;

        if (diff <= 0) {
            timerEl.textContent = '00:00';
            document.getElementById('examForm').submit();
            return;
        }

        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        timerEl.textContent =
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        // Warning colors
        const totalSec = durationMinutes * 60;
        const remainingSec = diff / 1000;
        const pct = remainingSec / totalSec;
        if (pct < 0.1) {
            timerContainer.className = 'flex items-center space-x-2 px-4 py-2 rounded-xl font-mono text-lg font-bold tabular-nums bg-red-100 text-red-800 animate-pulse';
        } else if (pct < 0.25) {
            timerContainer.className = 'flex items-center space-x-2 px-4 py-2 rounded-xl font-mono text-lg font-bold tabular-nums bg-yellow-100 text-yellow-800';
        } else {
            timerContainer.className = 'flex items-center space-x-2 px-4 py-2 rounded-xl font-mono text-lg font-bold tabular-nums bg-gray-100 text-gray-800';
        }
    }

    // Track answered questions
    document.querySelectorAll('.option-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const qid = this.dataset.qid;
            document.querySelectorAll(`.option-label[data-qid="${qid}"]`).forEach(el => {
                el.classList.remove('border-blue-500', 'bg-blue-50');
            });
            if (this.checked) {
                this.closest('.option-label').classList.add('border-blue-500', 'bg-blue-50');
            }
            updateProgress();
        });
    });

    function updateProgress() {
        const answered = document.querySelectorAll('.option-radio:checked').length;
        const pct = Math.round((answered / totalQuestions) * 100);
        document.getElementById('answeredCount').textContent = answered;
        document.getElementById('progressText').textContent = pct + '%';
        document.getElementById('progressBar').style.width = pct + '%';
    }

    setInterval(updateTimer, 1000);
    updateTimer();
</script>
@endsection
