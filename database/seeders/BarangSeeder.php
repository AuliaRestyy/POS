<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_barang')->insert([

            // Cleanser
            ['kategori_id'=>1,'barang_kode'=>'BRG001','barang_nama'=>'Gentle Cleanser','harga_beli'=>20000,'harga_jual'=>35000],
            ['kategori_id'=>1,'barang_kode'=>'BRG002','barang_nama'=>'Brightening Cleanser','harga_beli'=>22000,'harga_jual'=>40000],
            ['kategori_id'=>1,'barang_kode'=>'BRG003','barang_nama'=>'Acne Cleanser','harga_beli'=>25000,'harga_jual'=>45000],

            // Toner
            ['kategori_id'=>2,'barang_kode'=>'BRG004','barang_nama'=>'Hydrating Toner','harga_beli'=>30000,'harga_jual'=>50000],
            ['kategori_id'=>2,'barang_kode'=>'BRG005','barang_nama'=>'Exfoliating Toner','harga_beli'=>32000,'harga_jual'=>55000],
            ['kategori_id'=>2,'barang_kode'=>'BRG006','barang_nama'=>'Soothing Toner','harga_beli'=>28000,'harga_jual'=>48000],

            // Serum
            ['kategori_id'=>3,'barang_kode'=>'BRG007','barang_nama'=>'Vitamin C Serum','harga_beli'=>50000,'harga_jual'=>85000],
            ['kategori_id'=>3,'barang_kode'=>'BRG008','barang_nama'=>'Niacinamide Serum','harga_beli'=>48000,'harga_jual'=>80000],
            ['kategori_id'=>3,'barang_kode'=>'BRG009','barang_nama'=>'Retinol Serum','harga_beli'=>55000,'harga_jual'=>90000],

            // Moisturizer
            ['kategori_id'=>4,'barang_kode'=>'BRG010','barang_nama'=>'Calming Moisturizer','harga_beli'=>35000,'harga_jual'=>60000],
            ['kategori_id'=>4,'barang_kode'=>'BRG011','barang_nama'=>'Matcha Moisturizer','harga_beli'=>40000,'harga_jual'=>70000],
            ['kategori_id'=>4,'barang_kode'=>'BRG012','barang_nama'=>'Aloe Vera Moisturizer','harga_beli'=>30000,'harga_jual'=>50000],

            // Sunscreen
            ['kategori_id'=>5,'barang_kode'=>'BRG013','barang_nama'=>'SPF 30 Sunscreen','harga_beli'=>32000,'harga_jual'=>55000],
            ['kategori_id'=>5,'barang_kode'=>'BRG014','barang_nama'=>'SPF 50 Sunscreen','harga_beli'=>35000,'harga_jual'=>60000],
            ['kategori_id'=>5,'barang_kode'=>'BRG015','barang_nama'=>'Tone Up Sunscreen','harga_beli'=>38000,'harga_jual'=>65000],
        ]);
    }
}
