@extends('layouts.admin')

@section('page_title', 'Anggota')

@php
    $beltColors = [
        'merah' => 'bg-red-100 text-red-800',
        'kuning' => 'bg-yellow-100 text-yellow-800',
        'putih' => 'bg-gray-100 text-gray-800',
        'biru' => 'bg-blue-100 text-blue-800',
        'hijau' => 'bg-green-100 text-green-800',
        'coklat' => 'bg-amber-100 text-amber-800',
        'hitam' => 'bg-gray-800 text-white',
    ];
@endphp

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-semibold text-gray-900">Daftar Anggota</h2>
            <p class="text-sm text-gray-500 mt-0.5">Total {{ $members->total() }} anggota terdaftar</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.members.export') }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-purple-700 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export
            </a>
            <a href="{{ route('admin.members.import.form') }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Import
            </a>
            <a href="{{ route('admin.members.create') }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-900 rounded-lg hover:bg-blue-800 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/30">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Anggota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Angkatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sabuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($members as $member)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-3.5 text-sm font-mono text-gray-500">{{ $member->member_number }}</td>
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            @if($member->photo)
                                <img src="{{ str_starts_with($member->photo, 'http') ? $member->photo : Storage::url($member->photo) }}" alt="" class="w-8 h-10 object-cover rounded border border-gray-200">
                            @endif
                            <span class="font-medium text-gray-900">{{ $member->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $member->batch ?: '-' }}</td>
                    <td class="px-6 py-3.5">
                        @if($member->belt_level)
                            @php $beltClass = $beltColors[strtolower($member->belt_level)] ?? 'bg-gray-100 text-gray-800'; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full {{ $beltClass }}">{{ $member->belt_level }}</span>
                        @else
                            <span class="text-sm text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $member->email ?: '-' }}</td>
                    <td class="px-6 py-3.5">
                        @if($member->status === 'active')
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium bg-green-50 text-green-700 rounded-full">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium bg-red-50 text-red-700 rounded-full">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        <a href="{{ route('admin.members.edit', $member) }}" class="inline-flex items-center px-2.5 py-1 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($members->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
            {{ $members->links() }}
        </div>
    @endif
</div>
@endsection