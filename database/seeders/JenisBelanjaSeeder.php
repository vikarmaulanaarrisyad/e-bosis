<?php

namespace Database\Seeders;

use App\Imports\JenisBelanjaImport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;

class JenisBelanjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Excel::import(new JenisBelanjaImport, storage_path('app\seeders\jenis_belanja.xlsx'));
    }
}
