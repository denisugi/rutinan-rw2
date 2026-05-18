<?php

namespace Database\Seeders;

use App\Models\Resident;
use Illuminate\Database\Seeder;

class ResidentSeeder extends Seeder
{
    public function run(): void
    {
        $warga = [
            ['name' => 'Budi Santoso', 'phone' => '081234567890', 'address' => 'Jl. Pucanglaban No. 1'],
            ['name' => 'Siti Aminah', 'phone' => '081234567891', 'address' => 'Jl. Pucanglaban No. 2'],
            ['name' => 'Ahmad Dahlan', 'phone' => '081234567892', 'address' => 'Jl. Pucanglaban No. 3'],
            ['name' => 'Dewi Lestari', 'phone' => '081234567893', 'address' => 'Jl. Pucanglaban No. 4'],
            ['name' => 'Eko Prasetyo', 'phone' => '081234567894', 'address' => 'Jl. Pucanglaban No. 5'],
            ['name' => 'Fitri Handayani', 'phone' => '081234567895', 'address' => 'Jl. Pucanglaban No. 6'],
            ['name' => 'Gunawan Wijaya', 'phone' => '081234567896', 'address' => 'Jl. Pucanglaban No. 7'],
            ['name' => 'Hesti Rahayu', 'phone' => '081234567897', 'address' => 'Jl. Pucanglaban No. 8'],
            ['name' => 'Indra Gunawan', 'phone' => '081234567898', 'address' => 'Jl. Pucanglaban No. 9'],
            ['name' => 'Joko Widodo', 'phone' => '081234567899', 'address' => 'Jl. Pucanglaban No. 10'],
            ['name' => 'Kartika Sari', 'phone' => '082234567890', 'address' => 'Jl. Pucanglaban No. 11'],
            ['name' => 'Lukman Hakim', 'phone' => '082234567891', 'address' => 'Jl. Pucanglaban No. 12'],
        ];

        foreach ($warga as $w) {
            Resident::create($w);
        }
    }
}