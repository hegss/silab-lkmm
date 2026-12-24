<?php

namespace Database\Seeders;

use App\Models\Lab;
use App\Models\LabSchedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class LabScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/lab_schedules_si.csv');

        if (! file_exists($path)) {
            throw new RuntimeException("File CSV tidak ditemukan di: {$path}");
        }

        // Resolusi otomatis ID untuk LKMM 7 agar tidak error FK di PostgreSQL
        $lkmm7Id = Lab::where('name', 'LKMM 7')
            ->orWhere('code', 'LKMM-7')
            ->value('id');

        if (! $lkmm7Id) {
            throw new RuntimeException('Ruangan LKMM 7 belum ada di tabel labs. Jalankan seeder labs terlebih dahulu.');
        }

        $handle = fopen($path, 'r');
        $headers = fgetcsv($handle);
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($headers)) {
                continue;
            }

            $data = array_combine($headers, $row);
            $data['lab_id'] = $lkmm7Id;
            $data['day_of_week'] = (int) $data['day_of_week'];
            $data['assistant_quota'] = (int) $data['assistant_quota'];

            // Idempoten: aman dijalankan berulang kali tanpa duplikat
            LabSchedule::updateOrCreate(
                [
                    'lab_id'        => $data['lab_id'],
                    'class_code'    => $data['class_code'],
                    'spesific_date' => $data['spesific_date'],
                    'start_time'    => $data['start_time'],
                ],
                $data
            );

            $count++;
        }

        fclose($handle);
        $this->command?->info("Berhasil memproses {$count} jadwal praktikum SI (LKMM 7).");
    }
}
