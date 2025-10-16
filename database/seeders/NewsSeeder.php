<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = DB::table('categories')->pluck('id');

        if ($categories->isEmpty()) {
            $this->command->warn('Tidak ada kategori tersedia. Pastikan CategoriesSeeder dijalankan terlebih dahulu.');
            return;
        }

        $news = [
            [
                'title'           => 'Donor Darah Massal di Serang',
                'slug'            => Str::slug('Donor Darah Massal di Serang'),
                'content'         => '<p>PMI Banten mengadakan kegiatan donor darah massal di Kota Serang pada hari Sabtu. Kegiatan ini mendapat antusiasme besar dari masyarakat.</p>',
                'excerpt'         => 'Kegiatan donor darah massal di Serang mendapat sambutan hangat.',
                'featured_image'  => 'images/news/donor-darah-serang.jpg',
                'category_id'     => $categories->random(),
                'author'          => 'Relawan PMI',
                'status'          => 'published',
                'published_at'    => now()->subDays(3),
                'views'           => rand(50, 300),
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'title'           => 'Bencana Alam di Pandeglang, PMI Turun Tangan',
                'slug'            => Str::slug('Bencana Alam di Pandeglang, PMI Turun Tangan'),
                'content'         => '<p>Tim PMI Banten langsung turun ke lokasi bencana untuk memberikan bantuan darurat kepada korban.</p>',
                'excerpt'         => 'PMI Banten memberikan bantuan darurat di Pandeglang.',
                'featured_image'  => 'images/news/bencana-pandeglang.jpg',
                'category_id'     => $categories->random(),
                'author'          => 'Tim Relawan',
                'status'          => 'published',
                'published_at'    => now()->subDays(1),
                'views'           => rand(100, 500),
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'title'           => 'Pelatihan Kesiapsiagaan Bencana untuk Remaja',
                'slug'            => Str::slug('Pelatihan Kesiapsiagaan Bencana untuk Remaja'),
                'content'         => '<p>PMI mengadakan pelatihan untuk pelajar SMA guna meningkatkan kesiapsiagaan dalam menghadapi bencana alam.</p>',
                'excerpt'         => 'Pelatihan kesiapsiagaan bencana untuk pelajar SMA.',
                'featured_image'  => 'images/news/pelatihan-remaja.jpg',
                'category_id'     => $categories->random(),
                'author'          => 'Admin PMI',
                'status'          => 'draft',
                'published_at'    => null,
                'views'           => 0,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ];

        DB::table('news')->insert($news);
    }
}