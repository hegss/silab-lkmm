<?php

namespace Database\Seeders;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Buat Akun Default (Password semua: password)
        // laboran
        User::factory()->create([
            'name' => 'Test Kepala Lab',
            'identity_number' => 'ADM001',
            'email' => 'admin@lab.test',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // aslab
        User::factory()->create([
            'name' => 'Gias',
            'identity_number' => '202333500804',
            'email' => 'aslab@lab.test',
            'role' => 'asisten',
            'password' => Hash::make('password'),
        ]);

        // Mahasiswa Uji Coba
        User::factory()->create([
            'name' => 'Test Mahasiswa',
            'identity_number' => '202333500000',
            'email' => 'mahasiswa@lab.test',
            'role' => 'mahasiswa',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat Ruangan Lab
        $lab1 = Lab::create([
            'code' => 'LKMM-1',
            'campus_loc' => 'Kampus A',
            'name' => 'LKMM 1',
            'room_location' => 'Kampus A, Gedung Wisma, Lantai 2',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab2 = Lab::create([
            'code' => 'LKMM-2',
            'campus_loc' => 'Kampus A',
            'name' => 'LKMM 2',
            'room_location' => 'Kampus A, Gedung Wisma, Lantai 2',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab3 = Lab::create([
            'code' => 'LKMM-3',
            'campus_loc' => 'Kampus A',
            'name' => 'LKMM 3',
            'room_location' => 'Kampus A, Gedung A, Lantai 4',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab4 = Lab::create([
            'code' => 'LKMM-4',
            'campus_loc' => 'Kampus A',
            'name' => 'LKMM 4',
            'room_location' => 'Kampus A, Gedung Wisma, Lantai 1',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab5 = Lab::create([
            'code' => 'LKMM-5',
            'campus_loc' => 'Kampus A',
            'name' => 'LKMM 5',
            'room_location' => 'Kampus A, Gedung Wisma, Lantai 2',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab6 = Lab::create([
            'code' => 'LKMM-6',
            'campus_loc' => 'Kampus A',
            'name' => 'LKMM 6',
            'room_location' => 'Kampus A, Gedung Wisma, Lantai 1',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab7 = Lab::create([
            'code' => 'LKMM-7',
            'campus_loc' => 'Kampus B',
            'name' => 'LKMM 7',
            'room_location' => 'Kampus B, Gedung 4, R 4.1.5',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab8 = Lab::create([
            'code' => 'LKMM-8',
            'campus_loc' => 'Kampus B',
            'name' => 'LKMM 8',
            'room_location' => 'Kampus B, Gedung 7, R 7.5.2',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        $lab9 = Lab::create([
            'code' => 'LKMM-9',
            'campus_loc' => 'Kampus B',
            'name' => 'LKMM 9',
            'room_location' => 'Kampus B, Gedung 7, R 7.5.6',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan',
        ]);

        // 3. Generate otomatis 10 PC untuk Lab 1 agar nanti Denah Visual langsung terlihat
        for ($i = 1; $i <= 10; $i++) {
            Computer::create([
                'lab_id' => $lab1->id,
                'seat_number' => $i,
                'pc_code' => 'LKMM-1-PC'.str_pad($i, 2, '0', STR_PAD_LEFT), // Contoh: LKMM-1-PC01, LKMM-1-PC02, ...
                'processor' => 'Intel Core i5-12400',
                'ram' => '16GB DDR4',
                'storage' => '512GB NVMe SSD',
                'os' => 'Windows 11 Pro',
                'status' => $i === 4 ? 'broken' : 'normal', // PC nomor 4 kita set rusak buat bahan tes
            ]);
        }
    }
}
