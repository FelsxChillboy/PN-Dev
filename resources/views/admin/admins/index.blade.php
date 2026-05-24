@extends('layouts.admin')

@section('page_title', 'Kelola Admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-semibold text-gray-900">Daftar Admin</h2>
            <p class="text-sm text-gray-500 mt-0.5">Total {{ count($admins) }} admin</p>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-900 rounded-lg hover:bg-blue-800 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Admin
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/30">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($admins as $admin)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $admin->id }}</td>
                    <td class="px-6 py-3.5">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-semibold text-blue-700">{{ substr($admin->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-gray-900">{{ $admin->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $admin->email }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $admin->phone ?: '-' }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $admin->position ?: '-' }}</td>
                    <td class="px-6 py-3.5 text-right">
                        <a href="{{ route('admin.admins.edit', $admin) }}" class="inline-flex items-center px-2.5 py-1 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
