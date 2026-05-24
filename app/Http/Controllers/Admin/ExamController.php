<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExamResultsExport;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::withCount('attempts')->latest()->get();
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('admin.exams.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'duration_minutes' => 'required|integer|min:1|max:480',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Exam::create($data);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Ujian berhasil dibuat.');
    }

    public function edit(Exam $exam)
    {
        return view('admin.exams.edit', compact('exam'));
    }

    public function update(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'duration_minutes' => 'required|integer|min:1|max:480',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $exam->update($data);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()->route('admin.exams.index')
            ->with('success', 'Ujian berhasil dihapus.');
    }

    public function questions(Exam $exam)
    {
        $exam->load('questions');
        $availableQuestions = Question::whereDoesntHave('exams', function ($q) use ($exam) {
            $q->where('exam_id', $exam->id);
        })->get();

        return view('admin.exams.questions', compact('exam', 'availableQuestions'));
    }

    public function addQuestion(Request $request, Exam $exam)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'order' => 'integer|min:0',
        ]);

        $exam->questions()->attach($request->question_id, [
            'order' => $request->order ?? $exam->questions()->count(),
        ]);

        return back()->with('success', 'Soal ditambahkan ke ujian.');
    }

    public function removeQuestion(Exam $exam, Question $question)
    {
        $exam->questions()->detach($question->id);

        return back()->with('success', 'Soal dihapus dari ujian.');
    }

    public function results(Exam $exam)
    {
        $attempts = $exam->attempts()
            ->with('user')
            ->where('status', 'completed')
            ->latest()
            ->get();

        return view('admin.exams.results', compact('exam', 'attempts'));
    }

    public function exportResults(Exam $exam)
    {
        $filename = 'nilai-ujian-' . \Illuminate\Support\Str::slug($exam->title) . '.xlsx';
        return Excel::download(new ExamResultsExport($exam), $filename);
    }
}
