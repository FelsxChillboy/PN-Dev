@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Import Anggota</h1>

    <div class="bg-white p-4 rounded shadow">
        <form action="{{ route('admin.members.import') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm">File .xlsx / .csv</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="mt-1">
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Upload & Import</button>
        </form>

        @if(session('importErrors'))
            <div class="mt-4 text-sm text-red-600">
                <strong>Beberapa baris gagal diimpor:</strong>
                <pre>{{ print_r(session('importErrors'), true) }}</pre>
            </div>
        @endif
    </div>
@endsection