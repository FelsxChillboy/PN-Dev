@extends('layouts.admin')

@section('page_title', 'Evaluasi')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
        <div>
            <h2 class="font-semibold text-gray-900">Evaluasi Peserta</h2>
            <p class="text-sm text-gray-500 mt-0.5">Total {{ $evaluations->total() }} evaluasi</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/30">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Panitia</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pos 1</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pos 2</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pos 3</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pos 4</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pos 5</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($evaluations as $e)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-4 py-3">
                        <span class="font-medium text-gray-900">{{ $e->peserta_nama }}</span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $e->peserta_email }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 text-xs font-bold rounded {{ ($e->rate_panitia ?? 0) >= 7 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">{{ $e->rate_panitia ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 text-xs font-bold rounded {{ ($e->rate_pos1 ?? 0) >= 7 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">{{ $e->rate_pos1 ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 text-xs font-bold rounded {{ ($e->rate_pos2 ?? 0) >= 7 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">{{ $e->rate_pos2 ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 text-xs font-bold rounded {{ ($e->rate_pos3 ?? 0) >= 7 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">{{ $e->rate_pos3 ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 text-xs font-bold rounded {{ ($e->rate_pos4 ?? 0) >= 7 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">{{ $e->rate_pos4 ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 text-xs font-bold rounded {{ ($e->rate_pos5 ?? 0) >= 7 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">{{ $e->rate_pos5 ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('admin.evaluations.show', $e) }}" class="inline-flex items-center px-2.5 py-1 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        <p class="text-gray-400">Belum ada data evaluasi.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($evaluations->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
            {{ $evaluations->links() }}
        </div>
    @endif
</div>
@endsection
