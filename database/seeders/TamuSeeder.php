<?php

namespace Database\Seeders;

use App\Models\Tamu;
use Illuminate\Database\Seeder;

class TamuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'H.M. Zeinal Arifin',      'no_induk' => '001', 'alamat' => 'Ina Swiss'],
            ['nama' => 'Drs. H. Moh. Yuslam',      'no_induk' => '002', 'alamat' => 'Dinda Catering'],
            ['nama' => 'Prof. Ir. Abdullah, MS, PhD','no_induk' => '003', 'alamat' => 'Ketua IKAMI'],
            ['nama' => 'Drs. Achmad Mirza',         'no_induk' => '004', 'alamat' => 'Khoja Resto'],
            ['nama' => 'Ahmad Soleh Haekal',         'no_induk' => '005', 'alamat' => 'TB. Zam-Zam'],
            ['nama' => 'Much. Husein Baharun',       'no_induk' => '006', 'alamat' => 'Peci MHB & Notaris'],
            ['nama' => 'Rifki Azady',                'no_induk' => '007', 'alamat' => 'Fatimah Zahra'],
            ['nama' => 'M. Imaduddin',               'no_induk' => '008', 'alamat' => 'Najla Kitchen & Pembina DIGIMI'],
            ['nama' => 'Dr. Dina Kamaliyah',         'no_induk' => '009', 'alamat' => 'Shifra Aesthetic Center'],
            ['nama' => 'Lukman Hakim',               'no_induk' => '010', 'alamat' => 'Retro Fitnes'],
            ['nama' => 'Ust. M. Ali Nurdin, S.Pd',  'no_induk' => '011', 'alamat' => 'KS SMP Ma\'had Islam'],
            ['nama' => 'Ust. Zainal Arifin',         'no_induk' => '012', 'alamat' => 'KS SD Ma\'had Islam'],
            ['nama' => 'Bu Noor Su\'udah',            'no_induk' => '013', 'alamat' => 'KS TK Ma\'had Islam'],
        ];

        foreach ($data as $row) {
            Tamu::create($row);
        }
    }
}
