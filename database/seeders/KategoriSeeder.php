<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_kategori')->insert([
            ['kategori_kode' => 'KTG01', 'kategori_nama' => 'Cleanser'],
            ['kategori_kode' => 'KTG02', 'kategori_nama' => 'Toner'],
            ['kategori_kode' => 'KTG03', 'kategori_nama' => 'Serum'],
            ['kategori_kode' => 'KTG04', 'kategori_nama' => 'Moisturizer'],
            ['kategori_kode' => 'KTG05', 'kategori_nama' => 'Sunscreen'],
        ]);
    }
}
