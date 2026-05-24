<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Management;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManagementController extends Controller
{
    public function index()
    {
        $managements = Management::orderBy('display_order')->get();

        return view('admin.management.index', compact('managements'));
    }

    public function create()
    {
        return view('admin.management.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'ekta' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('management/photos', 'public');
        }

        Management::create($data);

        return redirect()->route('admin.management.index')->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(Management $management)
    {
        return view('admin.management.edit', compact('management'));
    }

    public function update(Request $request, Management $management)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'ekta' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($management->photo && !str_starts_with($management->photo, 'http')) {
                Storage::disk('public')->delete($management->photo);
            }
            $data['photo'] = $request->file('photo')->store('management/photos', 'public');
        }

        $management->update($data);

        return redirect()->route('admin.management.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Management $management)
    {
        if ($management->photo && !str_starts_with($management->photo, 'http')) {
            Storage::disk('public')->delete($management->photo);
        }
        $management->delete();

        return redirect()->route('admin.management.index')->with('success', 'Pengurus berhasil dihapus.');
    }
}
