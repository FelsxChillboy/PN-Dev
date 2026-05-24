<?php

namespace Database\Seeders;

use App\Models\Management;
use Illuminate\Database\Seeder;

class ManagementSeeder extends Seeder
{
    public function run(): void
    {
        $pengurus = [
            ['name' => 'Hasan Munadi, S.Pd', 'position' => 'Ketua', 'ekta' => '86120408000298', 'display_order' => 1],
            ['name' => 'Moh Fachry Thiflu Dzaki, S.Sos', 'position' => 'Wakil Ketua', 'ekta' => '86120408000291', 'display_order' => 2],
            ['name' => 'Misbahul Muniruddin, S.Pd', 'position' => 'Sekretaris', 'ekta' => '86160208000036', 'display_order' => 3],
            ['name' => 'Muhammad Ibnu Mundzir', 'position' => 'Wakil Sekretaris', 'ekta' => '86300408000001', 'display_order' => 4],
            ['name' => 'AMELDA', 'position' => 'Bendahara', 'ekta' => '86120406000293', 'display_order' => 5],
            ['name' => 'Kaniska Fauziah', 'position' => 'Wakil Bendahara', 'ekta' => '86120406000259', 'display_order' => 6],
        ];

        foreach ($pengurus as $data) {
            Management::create($data);
        }
    }
}
