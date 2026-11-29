<?php

namespace Database\Seeders;

use App\Models\Lab;
use Illuminate\Database\Seeder;

class LabSeeder extends Seeder
{
    /**
     * Seed sample laboratories idempotently.
     */
    public function run(): void
    {
        $labs = [
            [
                'code' => 'LAB.1',
                'name' => 'Laboratorium Komputer 1',
                'location' => 'Gedung Dago, Lantai 3',
                'capacity' => 40,
                'description' => 'Laboratorium praktikum pemrograman dasar, algoritma, dan struktur data.',
                'is_active' => true,
            ],
            [
                'code' => 'LAB.2',
                'name' => 'Laboratorium Komputer 2',
                'location' => 'Gedung Dago, Lantai 3',
                'capacity' => 36,
                'description' => 'Laboratorium pengembangan aplikasi web, basis data, dan rekayasa perangkat lunak.',
                'is_active' => true,
            ],
            [
                'code' => 'LAB.3',
                'name' => 'Laboratorium Komputer 3',
                'location' => 'Gedung Dago, Lantai 4',
                'capacity' => 32,
                'description' => 'Laboratorium jaringan komputer, sistem operasi, dan keamanan informasi.',
                'is_active' => true,
            ],
            [
                'code' => 'LAB.5',
                'name' => 'Laboratorium Komputer 5',
                'location' => 'Gedung Miracle, Lantai 5',
                'capacity' => 45,
                'description' => 'Laboratorium komputasi lanjut, kecerdasan buatan, dan workshop mahasiswa.',
                'is_active' => true,
            ],
        ];

        foreach ($labs as $lab) {
            Lab::updateOrCreate(
                ['code' => $lab['code']],
                $lab
            );
        }
    }
}
