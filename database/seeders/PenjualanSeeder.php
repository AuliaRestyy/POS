<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('t_penjualan')->insert([
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX001',
                'pembeli'=>'Ghefira',
                'penjualan_tanggal'=>now()
            ],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX002',
                'pembeli'=>'Nabila',
                'penjualan_tanggal'=>now()
            ],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX003',
                'pembeli'=>'Icha',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX004',
                'pembeli'=>'Fidela',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX005',
                'pembeli'=>'Nahda',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX006',
                'pembeli'=>'Tiara',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX007',
                'pembeli'=>'Nasywa',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX008',
                'pembeli'=>'Angely',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX009',
                'pembeli'=>'Kamila',
                'penjualan_tanggal'=>now()],
            [
                'user_id'=>1,
                'penjualan_kode'=>'TRX010',
                'pembeli'=>'Shei',
                'penjualan_tanggal'=>now()],
        ]);
    }
}
