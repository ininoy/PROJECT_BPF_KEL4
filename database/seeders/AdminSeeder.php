<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@azahra.com'],
            [
                'name' => 'Admin Azahra',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'alamat' => 'Kantor Pusat Azahra',
            ]
        );

        Product::updateOrCreate(
            ['nama_baju' => 'Gamis Syari Elegan'],
            [
                'kategori' => 'Busana Wanita Dewasa',
                'harga' => 250000,
                'stok' => 15,
                'gambar' => 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=600&q=80',
                'is_hot' => true,
            ]
        );

        Product::updateOrCreate(
            ['nama_baju' => 'Setelan Gamis Anak'],
            [
                'kategori' => 'Busana Anak',
                'harga' => 145000,
                'stok' => 20,
                'gambar' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=600&q=80',
                'is_hot' => true,
            ]
        );

        Product::updateOrCreate(
            ['nama_baju' => 'Pashmina Silk Premium'],
            [
                'kategori' => 'Hijab',
                'harga' => 75000,
                'stok' => 30,
                'gambar' => 'https://images.unsplash.com/photo-1609505848912-b7c3b8b4beda?auto=format&fit=crop&w=600&q=80',
                'is_hot' => true,
            ]
        );
    }
}