@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Anggota</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['members'] }}</div>
            </div>
            <div class="p-3 bg-blue-50 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
        <div class="text-xs text-green-600 mt-2">Total anggota terdaftar</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Berita</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['posts'] }}</div>
            </div>
            <div class="p-3 bg-green-50 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </div>
        <div class="text-xs text-green-600 mt-2">Total publikasi</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Bank Soal</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['questions'] }}</div>
            </div>
            <div class="p-3 bg-purple-50 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="text-xs text-purple-600 mt-2">Total pertanyaan</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Ujian</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['exams'] }}</div>
            </div>
            <div class="p-3 bg-yellow-50 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>
        <div class="text-xs text-yellow-600 mt-2">Total ujian tersedia</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Peserta Ujian</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['examAttempts'] }}</div>
            </div>
            <div class="p-3 bg-indigo-50 rounded-lg">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
        </div>
        <div class="text-xs text-indigo-600 mt-2">Ujian terselesaikan</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">User</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['users'] }}</div>
            </div>
            <div class="p-3 bg-red-50 rounded-lg">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
        </div>
        <div class="text-xs text-red-600 mt-2">Akun terdaftar</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Kategori</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['categories'] }}</div>
            </div>
            <div class="p-3 bg-teal-50 rounded-lg">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
        </div>
        <div class="text-xs text-teal-600 mt-2">Grup berita</div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 font-medium">Galeri</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['galleries'] }}</div>
            </div>
            <div class="p-3 bg-pink-50 rounded-lg">
                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>
        <div class="text-xs text-pink-600 mt-2">Foto & media</div>
    </div>
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    {{-- Member Status Chart --}}
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <h2 class="font-semibold text-gray-900 mb-4">Status Anggota</h2>
        <div class="relative">
            <canvas id="memberStatusChart" class="max-h-64"></canvas>
        </div>
    </div>

    {{-- Overview Chart --}}
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <h2 class="font-semibold text-gray-900 mb-4">Overview Konten</h2>
        <div class="relative">
            <canvas id="contentOverviewChart" class="max-h-64"></canvas>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h2 class="font-semibold text-gray-900">Anggota Terbaru</h2>
        </div>
        <div class="p-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="py-2 pr-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="py-2 pr-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Anggota</th>
                        <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestMembers as $m)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                        <td class="py-2.5 pr-4">
                            <span class="font-medium text-gray-900">{{ $m->name }}</span>
                        </td>
                        <td class="py-2.5 pr-4 text-gray-500">{{ $m->member_number }}</td>
                        <td class="py-2.5">
                            @if($m->status === 'active')
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-green-50 text-green-700 rounded-full">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-red-50 text-red-700 rounded-full">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h2 class="font-semibold text-gray-900">Ujian Terakhir</h2>
        </div>
        <div class="p-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="py-2 pr-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                        <th class="py-2 pr-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ujian</th>
                        <th class="py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Skor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentExams as $a)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                        <td class="py-2.5 pr-4">
                            <span class="font-medium text-gray-900">{{ $a->user->name }}</span>
                        </td>
                        <td class="py-2.5 pr-4 text-gray-500">{{ $a->exam->title }}</td>
                        <td class="py-2.5 text-center">
                            <span class="inline-flex items-center justify-center w-10 h-7 text-sm font-bold {{ $a->score >= 70 ? 'text-green-700 bg-green-50' : 'text-red-700 bg-red-50' }} rounded-md">
                                {{ $a->score }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-8 text-center text-gray-400">Belum ada ujian yang terselesaikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Member Status Chart
    const memberCtx = document.getElementById('memberStatusChart');
    if (memberCtx) {
        new Chart(memberCtx, {
            type: 'doughnut',
            data: {
                labels: ['Aktif', 'Tidak Aktif'],
                datasets: [{
                    data: [{{ $memberByStatus['Aktif'] ?? 0 }}, {{ $memberByStatus['Tidak Aktif'] ?? 0 }}],
                    backgroundColor: ['#059669', '#ef4444'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            font: { size: 12 }
                        }
                    }
                },
                cutout: '65%',
            }
        });
    }

    // Content Overview Chart
    const contentCtx = document.getElementById('contentOverviewChart');
    if (contentCtx) {
        new Chart(contentCtx, {
            type: 'bar',
            data: {
                labels: ['Anggota', 'Berita', 'Bank Soal', 'Ujian', 'Galeri', 'Kategori'],
                datasets: [{
                    label: 'Jumlah',
                    data: [
                        {{ $stats['members'] }},
                        {{ $stats['posts'] }},
                        {{ $stats['questions'] }},
                        {{ $stats['exams'] }},
                        {{ $stats['galleries'] }},
                        {{ $stats['categories'] }}
                    ],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(234, 179, 8, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(20, 184, 166, 0.8)',
                    ],
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { size: 11 }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }
});
</script>
@endpush
