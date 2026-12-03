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
        // User::factory()->create([
        //     'name' => 'Test Kepala Lab',
        //     'identity_number' => 'ADM001',
        //     'email' => 'admin@lab.test',
        //     'role' => 'admin',
        //     'password' => Hash::make('password'),
        // ]);

        // aslab
        // User::factory()->create([
        //     'name' => 'Test Aslab',
        //     'identity_number' => '202333500804',
        //     'email' => 'aslab@lab.test',
        //     'role' => 'asisten',
        //     'password' => Hash::make('password'),
        // ]);

        // Mahasiswa Uji Coba
        // User::factory()->create([
        //     'name' => 'Test Mahasiswa',
        //     'identity_number' => '202333500000',
        //     'email' => 'mahasiswa@lab.test',
        //     'role' => 'mahasiswa',
        //     'password' => Hash::make('password'),
        // ]);

        // 2. Buat 2 Ruangan Lab Contoh
        $lab1 = Lab::create([
            'code' => 'LAB-01',
            'name' => 'Lab Teknik Informatika',
            'room_location' => 'Kampus A, Gedung Wisma, Lantai 2',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan'
        ]);

        $lab2 = Lab::create([
            'code' => 'LAB-02',
            'name' => 'Lab Sistem Informasi',
            'room_location' => 'Kampus B, Gedung 4, Lantai 1',
            'capacity' => 40,
            'status' => 'active',
            'description' => 'Lab dalam kondisi baik, bisa gunakan'
        ]);

        // 3. Generate otomatis 10 PC untuk Lab 1 agar nanti Denah Visual langsung terlihat
        for ($i = 1; $i <= 10; $i++) {
            Computer::create([
                'lab_id' => $lab1->id,
                'seat_number' => $i,
                'pc_code' => 'LAB01-PC' . str_pad($i, 2, '0', STR_PAD_LEFT), // Contoh: LAB01-PC01, LAB01-PC02, ...
                'processor' => 'Intel Core i5-12400',
                'ram' => '16GB DDR4',
                'storage' => '512GB NVMe SSD',
                'os' => 'Windows 11 Pro',
                'status' => $i === 4 ? 'broken' : 'normal' // PC nomor 4 kita set rusak buat bahan tes
            ]);
        }
    }
}
