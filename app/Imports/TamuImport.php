<?php

namespace App\Imports;

use App\Models\Tamu;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TamuImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $nama = trim((string) ($row['nama'] ?? ''));
            if ($nama === '') {
                continue;
            }

            $noInduk = trim((string) ($row['no_induk'] ?? ''));
            $alamat = trim((string) ($row['alamat'] ?? ''));
            $kelas = trim((string) ($row['kelas'] ?? ''));

            $data = [
                'nama' => $nama,
                'no_induk' => $noInduk === '' ? null : $noInduk,
                'kelas' => $kelas === '' ? null : $kelas,
                'alamat' => $alamat === '' ? null : $alamat,
            ];

            if ($data['no_induk'] && Tamu::where('no_induk', $data['no_induk'])->exists()) {
                $this->skipped++;
                continue;
            }

            Tamu::create($data);
            $this->imported++;
        }
    }
}
