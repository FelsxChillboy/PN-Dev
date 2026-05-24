<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Member::latest()->get();
    }

    public function headings(): array
    {
        return [
            'No Anggota', 'NIK', 'Nama', 'Tempat Lahir', 'Tanggal Lahir',
            'Jenis Kelamin', 'Telepon', 'Email', 'Alamat', 'Angkatan',
            'Tingkat Sabuk', 'Tanggal Daftar', 'Status',
        ];
    }

    public function map($member): array
    {
        return [
            $member->member_number,
            $member->nik,
            $member->name,
            $member->birth_place,
            $member->birth_date ? $member->birth_date->format('d/m/Y') : '',
            $member->gender === 'male' ? 'Laki-laki' : ($member->gender === 'female' ? 'Perempuan' : ''),
            $member->phone,
            $member->email,
            $member->address,
            $member->batch ?: '',
            $member->belt_level ?: '',
            $member->join_date ? $member->join_date->format('d/m/Y') : '',
            $member->status === 'active' ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}
