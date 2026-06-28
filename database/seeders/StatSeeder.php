<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            [
                'key'       => 'mahasiswa',
                'label'     => 'Mahasiswa',
                'value'     => 1500,
                'icon'      => null,
                'color'     => 'blue',
                'order'     => 1,
                'is_active' => true,
            ],
            [
                'key'       => 'dosen',
                'label'     => 'Dosen',
                'value'     => 45,
                'icon'      => null,
                'color'     => 'blue',
                'order'     => 2,
                'is_active' => true,
            ],
            [
                'key'       => 'alumni',
                'label'     => 'Alumni',
                'value'     => 5000,
                'icon'      => null,
                'color'     => 'blue',
                'order'     => 3,
                'is_active' => true,
            ],
            [
                'key'       => 'prodi',
                'label'     => 'Prodi',
                'value'     => 3,
                'icon'      => null,
                'color'     => 'blue',
                'order'     => 4,
                'is_active' => true,
            ],
        ];

        foreach ($stats as $stat) {
            DB::table('stats')->updateOrInsert(
                ['key' => $stat['key']],
                $stat
            );
        }
    }
}
