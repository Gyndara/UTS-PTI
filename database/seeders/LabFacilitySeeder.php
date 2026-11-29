<?php

namespace Database\Seeders;

use App\Models\Lab;
use App\Models\LabFacility;
use Illuminate\Database\Seeder;

class LabFacilitySeeder extends Seeder
{
    /**
     * Seed realistic facilities for each laboratory idempotently.
     */
    public function run(): void
    {
        $facilitiesByLabCode = [
            'LAB.1' => [
                ['name' => 'Komputer Desktop', 'quantity' => 40, 'description' => 'PC praktikum Intel Core i5, RAM 16 GB'],
                ['name' => 'Proyektor LCD', 'quantity' => 1, 'description' => 'Terpasang di depan ruangan'],
                ['name' => 'AC Split', 'quantity' => 2, 'description' => 'Pendingin ruangan utama'],
                ['name' => 'Whiteboard', 'quantity' => 1, 'description' => 'Papan tulis kaca ukuran besar'],
            ],
            'LAB.2' => [
                ['name' => 'Komputer Desktop', 'quantity' => 36, 'description' => 'PC praktikum web & basis data'],
                ['name' => 'Proyektor LCD', 'quantity' => 1, 'description' => 'Resolusi Full HD'],
                ['name' => 'AC Split', 'quantity' => 2, 'description' => 'Pendingin ruangan'],
                ['name' => 'Switch Jaringan', 'quantity' => 2, 'description' => 'Gigabit managed switch 24 port'],
            ],
            'LAB.3' => [
                ['name' => 'Komputer Desktop', 'quantity' => 32, 'description' => 'PC dual-NIC untuk simulasi jaringan'],
                ['name' => 'Router Praktikum', 'quantity' => 16, 'description' => 'Perangkat praktikum routing & switching'],
                ['name' => 'Proyektor LCD', 'quantity' => 1, 'description' => 'Layar presentasi dosen'],
                ['name' => 'Whiteboard', 'quantity' => 1, 'description' => 'Dilengkapi spidol dan penghapus'],
            ],
            'LAB.5' => [
                ['name' => 'Workstation GPU', 'quantity' => 45, 'description' => 'PC workstation komputasi lanjut'],
                ['name' => 'Proyektor LCD', 'quantity' => 2, 'description' => 'Dual screen display'],
                ['name' => 'AC Cassette', 'quantity' => 2, 'description' => 'Pendingin ruangan kapasitas besar'],
                ['name' => 'Sound System', 'quantity' => 1, 'description' => 'Speaker aktif dan mikrofon nirkabel'],
            ],
        ];

        foreach ($facilitiesByLabCode as $code => $items) {
            $lab = Lab::where('code', $code)->first();
            if (! $lab) {
                continue;
            }

            foreach ($items as $item) {
                LabFacility::updateOrCreate(
                    [
                        'lab_id' => $lab->id,
                        'name' => $item['name'],
                    ],
                    [
                        'quantity' => $item['quantity'],
                        'description' => $item['description'],
                    ]
                );
            }
        }
    }
}
