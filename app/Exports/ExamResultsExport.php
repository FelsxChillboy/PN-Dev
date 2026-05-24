<?php

namespace App\Exports;

use App\Models\Exam;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExamResultsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $exam;

    public function __construct(Exam $exam)
    {
        $this->exam = $exam;
    }

    public function collection()
    {
        return $this->exam->attempts()
            ->with('user')
            ->where('status', 'completed')
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Peserta', 'Email', 'Mulai', 'Selesai', 'Benar', 'Salah',
            'Kosong', 'Skor',
        ];
    }

    public function map($attempt): array
    {
        return [
            $attempt->user->name,
            $attempt->user->email,
            $attempt->started_at?->format('d/m/Y H:i'),
            $attempt->finished_at?->format('d/m/Y H:i'),
            $attempt->total_correct,
            $attempt->total_incorrect,
            $attempt->total_unanswered,
            $attempt->score,
        ];
    }
}
