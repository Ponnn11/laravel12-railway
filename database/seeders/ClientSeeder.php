<?php

namespace Database\Seeders;

use App\Models\Client;   // pastikan model Client sudah ada
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Administrator
        Client::create([
            'name'              => 'Ahmad Fauzi',
            'email'             => 'admin@pmibanten.id',
            'email_verified_at' => now(),
            'password'          => Hash::make('rahasia123'), // ganti sesuai kebutuhan
            'avatar'            => 'avatars/admin.jpg',      // pastikan file ada di storage/app/public/avatars
            'is_admin'          => true,
            'phone'             => '081234567890',
            'position'          => 'Admin Sistem',
            'address'           => 'Jl. Pajajaran No. 123, Serang, Banten',
            'about'             => 'Saya adalah administrator sistem untuk website PMI Banten. Bertanggung jawab dalam mengelola konten berita, pengguna, dan menjaga keamanan sistem.',
            'remember_token'    => Str::random(10),
        ]);

        // 2. Akun Client biasa
        Client::create([
            'name'              => 'Budi Santoso',
            'email'             => 'budi@gmail.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('rahasia123'),
            'avatar'            => null,
            'is_admin'          => false,
            'phone'             => '081234567891',
            'position'          => 'Relawan',
            'address'           => 'Jl. Raya Banten No. 45, Cilegon',
            'about'             => 'Saya relawan PMI Banten aktif sejak 2020.',
            'remember_token'    => Str::random(10),
        ]);

        // Opsional: tambahkan Client::factory()->count(10)->create(); jika sudah punya factory
    }
}