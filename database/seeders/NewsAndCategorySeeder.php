<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsAndCategorySeeder extends Seeder
{
    public function run(): void
    {
        // NONAKTIFKAN foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // RESET tabel
        News::truncate();
        NewsCategory::truncate();

        // AKTIFKAN kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Hapus folder lama
        if (Storage::disk('public')->exists('news-images')) {
            Storage::disk('public')->deleteDirectory('news-images');
        }
        Storage::disk('public')->makeDirectory('news-images');

        // 1. Kategori utama (wilayah)
        $mainCategories = collect([
            'Banten', 'Serang', 'Pandeglang', 'Lebak'
        ])->map(function ($name) {
            return NewsCategory::create([
                'name'        => $name,
                'description' => "Berita dan kegiatan PMI di wilayah $name",
                'status'      => 'active',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        });

        // 2. Sub kategori untuk setiap wilayah
        $subCategories = collect();
        $subCategoryNames = [
            'Fiksi',
            'Inovasi', 
            'Politik Dan Ekonomi',
            'Hukum Dan Kebijakan Publik',
            'Sosial Dan Budaya',
            'Kesehatan Dan Pendidikan',
            'Lingkungan',
            'Keislaman',
            'Kemahasiswaan',
            'Internasional'
        ];

        $mainCategories->each(function ($mainCategory) use (&$subCategories, $subCategoryNames) {
            $subs = collect($subCategoryNames)->map(function ($name) use ($mainCategory) {
                return NewsCategory::create([
                    'name'        => $name,
                    'description' => "Berita $name di wilayah $mainCategory->name",
                    'parent_id'   => $mainCategory->id,
                    'status'      => 'active',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            });
            $subCategories = $subCategories->merge($subs);
        });

        // Gabungkan ID kategori
        $allCategoryIds = $mainCategories->pluck('id')
            ->merge($subCategories->pluck('id'));

        // 3. Buat 50 berita
        for ($i = 1; $i <= 50; $i++) {
            $status = collect(['published', 'draft', 'archived'])->random();
            $publishedAt = $status === 'published' ? now()->subDays(rand(0, 30)) : null;

            // Pilih kategori acak
            $selectedCategoryId = $allCategoryIds->random();
            $category = NewsCategory::find($selectedCategoryId);
            $wilayah = $category->parent_id ? NewsCategory::find($category->parent_id)->name : $category->name;

            $title = "Berita PMI {$wilayah} ke-$i: " . fake()->sentence(3);

            // Ambil gambar acak dari internet (via picsum.photos)
            $imageUrl = "https://picsum.photos/800/450?random=" . $i;
            $imageName = 'news-' . Str::random(8) . '.jpg';
            $imagePath = 'news-images/' . $imageName;

            try {
                $imageContent = Http::get($imageUrl)->body();
                Storage::disk('public')->put($imagePath, $imageContent);
            } catch (\Exception $e) {
                $this->command->warn("Gagal mengunduh gambar untuk berita ke-$i. Gunakan placeholder.");
                $imagePath = 'news-images/placeholder.jpg';
            }

            News::create([
                'title'        => $title,
                'slug'         => Str::slug($title),
                'content'      => $this->generateContent($wilayah, $i, $category),
                'excerpt'      => "Kutipan singkat untuk berita PMI {$wilayah} ke-$i",
                'category_id'  => $selectedCategoryId,
                'status'       => $status,
                'published_at' => $publishedAt,
                'author'       => fake()->name(),
                'views'        => rand(10, 500),
                'featured_image' => $imagePath, // ← tambahkan kolom ini di tabel news
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        $this->command->info('Seeder selesai!');
        $this->command->info('Kategori Utama: ' . $mainCategories->count());
        $this->command->info('Sub Kategori: ' . $subCategories->count());
        $this->command->info('Total 50 berita dibuat dengan gambar dari internet.');
    }

    private function generateContent(string $wilayah, int $index, $category): string
    {
        $categoryName = $category->parent_id ? "{$category->name}" : "Umum";

        return "<p>Isi konten berita PMI {$wilayah} ke-{$index}.</p>
                <p>Kategori: {$categoryName}</p>
                <p>Palang Merah Indonesia Cabang {$wilayah} terus berkomitmen dalam melaksanakan kegiatan kemanusiaan.</p>
                <p>Berita ini mencakup berbagai kegiatan PMI di wilayah {$wilayah} dalam bidang kemanusiaan, kesehatan, dan penanggulangan bencana.</p>";
    }
}