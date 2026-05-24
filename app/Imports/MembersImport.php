<?php

namespace App\Imports;

use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;
use Throwable;

class MembersImport implements OnEachRow, WithHeadingRow, WithChunkReading, WithValidation, SkipsOnFailure, SkipsOnError
{
    use Importable, SkipsFailures;

    public int $imported = 0;
    public int $skipped = 0;
    public int $failed = 0;

    public function headingRow(): int
    {
        return 1;
    }

    public function headingRowFormatter(): string
    {
        return 'slug';
    }

    public function onRow(Row $row): void
    {
        $rowIndex = $row->getIndex();
        $row = $row->toArray();

        $memberNumber = $this->safeTrim($row['member_number'] ?? '');
        $nik = $this->safeTrim($row['nik'] ?? '');

        if ($memberNumber === '' && $nik === '') {
            $this->skipped++;
            return;
        }

        $data = [
            'member_number' => $memberNumber,
            'nik' => $nik,
            'name' => $this->safeTrim($row['name'] ?? ''),
            'birth_place' => $this->safeTrim($row['birth_place'] ?? ''),
            'birth_date' => $this->parseDate($row['birth_date'] ?? null),
            'gender' => $this->parseGender($row['gender'] ?? null),
            'phone' => $this->safeTrim($row['phone'] ?? ''),
            'email' => $this->safeTrim($row['email'] ?? ''),
            'address' => $this->safeTrim($row['address'] ?? ''),
            'join_date' => $this->parseDate($row['join_date'] ?? null),
            'position' => $this->safeTrim($row['position'] ?? ''),
            'status' => $this->safeTrim($row['status'] ?? 'active') ?: 'active',
        ];

        if (Member::where('nik', $data['nik'])->orWhere('member_number', $data['member_number'])->exists()) {
            $this->skipped++;
            return;
        }

        Member::create($data);
        $this->imported++;
    }

    public function rules(): array
    {
        return [
            'member_number' => 'required|string|max:50',
            'nik' => 'required|string|max:25',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'birth_date' => 'nullable|date',
            'join_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'status' => 'nullable|in:active,inactive',
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function onError(Throwable $exception): void
    {
        $this->failed++;
    }

    protected function safeTrim(?string $value): string
    {
        return trim((string) $value);
    }

    protected function parseDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (Throwable $exception) {
            return null;
        }
    }

    protected function parseGender(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = Str::lower(trim((string) $value));

        return match ($normalized) {
            'l', 'male', 'pria' => 'male',
            'p', 'female', 'wanita' => 'female',
            default => null,
        };
    }
}
