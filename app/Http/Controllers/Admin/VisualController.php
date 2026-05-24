<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visual;
use Illuminate\Http\Request;

class VisualController extends Controller
{
    public function index()
    {
        $visuals = Visual::orderBy('key')->get()->groupBy('key');
        return view('admin.visuals.index', compact('visuals'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'visuals' => 'required|array',
            'visuals.*' => 'nullable|string|max:65535',
        ]);

        foreach ($data['visuals'] as $key => $value) {
            Visual::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return redirect()->route('admin.visuals.index')
            ->with('success', 'Visual berhasil diperbarui.');
    }
}
