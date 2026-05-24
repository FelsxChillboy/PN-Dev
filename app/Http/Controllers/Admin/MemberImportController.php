<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MemberImportService;
use Illuminate\Http\Request;

class MemberImportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        return view('admin.members.import');
    }

    public function store(Request $request, MemberImportService $importService)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:51200',
        ]);

        $result = $importService->import($request->file('file'));

        return redirect()->route('admin.members.index')
            ->with('success', "Import selesai: {$result['imported']} data berhasil disimpan, {$result['skipped']} baris dilewati, {$result['failed']} gagal.")
            ->with('importErrors', $result['errors']);
    }
}
