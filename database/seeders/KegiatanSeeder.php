<?php

namespace Database\Seeders;

use App\Imports\KegiatanImport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        Excel::import(new KegiatanImport, storage_path('app\seeders\kegiatan.xlsx'));
    }
}
