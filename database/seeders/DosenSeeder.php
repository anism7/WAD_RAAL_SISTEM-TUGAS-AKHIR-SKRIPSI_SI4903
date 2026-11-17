<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Seed data dosen pembimbing.
     */
    public function run(): void
    {
        $dosen = [
            [
                'nidn'      => '081277238276',
                'nama'      => 'Prof. Suyanto, S.Kom., M.Kom.',
                'jabatan'   => 'Rektor',
                'kepakaran' => 'Artificial Intelligence',
            ],
            [
                'nidn'      => '081276535312',
                'nama'      => 'Rahmat Mulyana, S.Kom., M.Kom.',
                'jabatan'   => 'Dosen',
                'kepakaran' => 'Sistem Basis Data',
            ],
        ];

        foreach ($dosen as $item) {
            Dosen::updateOrCreate(['nidn' => $item['nidn']], $item);
        }
    }
}
