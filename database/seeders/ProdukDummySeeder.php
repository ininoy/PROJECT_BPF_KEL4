<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->delete();

        $faker = \Faker\Factory::create('id_ID');

        $daftarProduk = [
            'Hijab' => [
                'Pashmina Ceruty Babydoll',
                'Hijab Segi Empat Voal Premium',
                'Bergo Maryam Instan',
                'Khimar Syari Pet Antem',
                'Pashmina Kaos Rayon',
            ],
            'Busana Anak' => [
                'Gamis Anak Katun Jepang',
                'Setelan Tunik & Celana Anak',
                'Dress Pesta Anak Tile',
                'Baju Koko Set Anak Perempuan',
                'Kaftan Anak Motif Bunga',
            ],
            'Busana Wanita Dewasa' => [
                'Gamis Syari Elegan',
                'Tunik Linen Oversize',
                'Blouse Wanita Lengan Balon',
                'Midi Dress Crinkle Airflow',
                'One Set Kulot Rayon',
            ],
        ];

        foreach ($daftarProduk as $kategori => $items) {
            foreach ($items as $namaProduk) {
                DB::table('products')->insert([
                    'nama_baju'  => $namaProduk,
                    'kategori'   => $kategori,
                    'harga'      => $faker->numberBetween(50000, 350000),
                    'stok'       => $faker->numberBetween(5, 100),
                    'gambar'     => 'https://placehold.co/640x480?text=' . urlencode($namaProduk),
                    'is_hot'     => $faker->boolean(40),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
