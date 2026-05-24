<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ReImportController extends Controller
{
    public function index()
    {
        return view('admin.reimport.index');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');
        $path = $file->store('imports');
        $fullPath = storage_path('app/' . $path);

        $exitCode = Artisan::call('import:excel', ['file' => $fullPath]);
        $output = Artisan::output();

        if ($exitCode === 0) {
            return redirect()->route('admin.reimport.index')
                ->with('success', 'Import berhasil! ' . $output);
        }

        return redirect()->route('admin.reimport.index')
            ->withErrors(['msg' => 'Import gagal. ' . $output]);
    }
}
