<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('is_active', true)->get();
        $myAttempts = ExamAttempt::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->with('exam')
            ->latest()
            ->get();

        return view('exams.index', compact('exams', 'myAttempts'));
    }

    public function start(Exam $exam)
    {
        if (!$exam->is_active) {
            return redirect()->route('exams.index')->withErrors(['msg' => 'Ujian tidak aktif.']);
        }

        if ($exam->questions()->count() === 0) {
            return redirect()->route('exams.index')->withErrors(['msg' => 'Ujian belum memiliki soal.']);
        }

        $existing = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', Auth::id())
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            return redirect()->route('exams.take', $existing);
        }

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => Auth::id(),
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('exams.take', $attempt);
    }

    public function take(ExamAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attempt->status === 'completed') {
            return redirect()->route('exams.result', $attempt);
        }

        $attempt->load('exam.questions');

        return view('exams.take', compact('attempt'));
    }

    public function submit(Request $request, ExamAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attempt->status === 'completed') {
            return redirect()->route('exams.result', $attempt);
        }

        $answers = $request->input('answers', []);

        $totalCorrect = 0;
        $totalIncorrect = 0;
        $totalUnanswered = 0;

        foreach ($attempt->exam->questions as $question) {
            $selected = $answers[$question->id] ?? null;

            if ($selected === null) {
                $totalUnanswered++;
                $isCorrect = null;
            } else {
                $isCorrect = ((int) $selected === (int) $question->correct_index);
                if ($isCorrect) {
                    $totalCorrect++;
                } else {
                    $totalIncorrect++;
                }
            }

            $attempt->answers()->create([
                'question_id' => $question->id,
                'selected_index' => $selected !== null ? (int) $selected : null,
                'is_correct' => $isCorrect,
            ]);
        }

        $totalQuestions = $attempt->exam->questions->count();
        $score = $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100) : 0;

        $attempt->update([
            'finished_at' => now(),
            'score' => $score,
            'total_correct' => $totalCorrect,
            'total_incorrect' => $totalIncorrect,
            'total_unanswered' => $totalUnanswered,
            'status' => 'completed',
        ]);

        return redirect()->route('exams.result', $attempt);
    }

    public function result(ExamAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        $attempt->load('exam.questions', 'answers');

        return view('exams.result', compact('attempt'));
    }
}
