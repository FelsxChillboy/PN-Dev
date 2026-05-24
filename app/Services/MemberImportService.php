<?php

namespace App\Services;

use App\Imports\MembersImport;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\HeadingRowImport;

class MemberImportService
{
    public function import(UploadedFile $file): array
    {
        $import = new MembersImport();

        // Pastikan file memiliki header sebelum import besar-besaran.
        $headingRow = (new HeadingRowImport())->toArray($file)[0][0] ?? [];

        if (empty($headingRow)) {
            return [
                'imported' => 0,
                'skipped' => 0,
                'failed' => 0,
                'errors' => ['File tidak memiliki header valid.'],
            ];
        }

        $import->import($file, null, Excel::XLSX);

        return [
            'imported' => $import->imported,
            'skipped' => $import->skipped,
            'failed' => $import->failed + count($import->failures()),
            'errors' => collect($import->failures())->map(function ($f) {
                return 'Baris ' . $f->row() . ': ' . implode(', ', $f->errors());
            })->toArray(),
        ];
    }
}
