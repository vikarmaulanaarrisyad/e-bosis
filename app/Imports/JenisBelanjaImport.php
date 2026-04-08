<?php

namespace App\Imports;

use App\Models\JenisBelanja;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JenisBelanjaImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new JenisBelanja([
            'kode_jenis_belanja' => $row['kode_jenis_belanja'],
            'nama_jenis_belanja' => $row['nama_jenis_belanja'],
        ]);
    }
}
