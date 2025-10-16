<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{

    /**
     * Display news page
     */
    public function vnews(Request $request)
    {
        /* ---------- data utama ---------- */
        $search = $request->get('search');
        $status = $request->get('status');
        $date = $request->get('date');
        $category_id = $request->get('category_id');

        $query = News::with(['category', 'category.parent']);

        // filter judul
        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        // filter status
        if ($status && in_array($status, ['published', 'draft', 'archived'])) {
            $query->where('status', $status);
        }

        // filter tanggal
        if ($date) {
            $query->whereDate('published_at', $date);
        }

        // filter kategori
        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        $news = $query->latest()->paginate(10)->appends($request->only(['search', 'status', 'date', 'category_id']));

        /* ---------- stats ---------- */
        $totalNews = News::count();
        $publishedNews = News::where('status', 'published')->count();
        $draftNews = News::where('status', 'draft')->count();
        $archivedNews = News::where('status', 'archived')->count();

        // Ambil kategori utama beserta sub kategorinya
        $categories = NewsCategory::with(['subcategories' => function($query) {
            $query->where('status', 'active');
        }])
        ->where('status', 'active')
        ->whereNull('parent_id')
        ->orderBy('name')
        ->get();

        /* ---------- aktivitas otomatis ---------- */
        $recentActivities = News::with(['category', 'category.parent'])
            ->latest()
            ->limit(7)
            ->get()
            ->map(function ($news) {
                /* 1. Baru diarsipkan */
                if ($news->status === 'archived' || Cache::has('news.archived.'.$news->id)) {
                    $icon = 'ban';
                    $color = 'yellow';
                    $text = 'Berita "'.$news->title.'" diarsipkan';
                }
                /* 2. Baru ditambahkan */
                elseif (Cache::has('news.fresh.'.$news->id)) {
                    $icon = 'plus';
                    $color = 'green';
                    $text = 'Berita "'.$news->title.'" telah ditambahkan';
                }
                /* 3. Baru dipublish */
                elseif ($news->status === 'published' && Cache::has('news.published.'.$news->id)) {
                    $icon = 'check';
                    $color = 'blue';
                    $text = 'Berita "'.$news->title.'" telah dipublikasikan';
                }
                /* 4. Default - diperbarui */
                else {
                    $icon = 'edit';
                    $color = 'blue';
                    $text = 'Berita "'.$news->title.'" telah diperbarui';
                }

                // Tambahkan info kategori dalam teks
                if ($news->category) {
                    if ($news->category->parent_id) {
                        $text .= ' (Kategori: ' . $news->category->parent->name . ' → ' . $news->category->name . ')';
                    } else {
                        $text .= ' (Kategori: ' . $news->category->name . ')';
                    }
                }

                return [
                    'icon' => $icon,
                    'color' => $color,
                    'text' => $text,
                    'time' => $news->updated_at->diffForHumans()
                ];
            });

        return view('clients.news.vnews', compact(
            'news',
            'totalNews',
            'publishedNews',
            'draftNews',
            'archivedNews',
            'recentActivities',
            'categories'
        ));
    }

    /**
     * Store a newly created news
     */
   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255|unique:news,title',
        'content' => 'required|string',
        'excerpt' => 'nullable|string|max:500',
        'category_id' => 'required|exists:categories,id',
        'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'status' => 'required|in:draft,published,archived',
        'published_at' => 'nullable|date',
        'times_at' => 'nullable|date_format:H:i',
        'author' => 'required|string|max:255',
    ]);

    try {
        // Cek apakah kategori aktif
        $category = NewsCategory::find($request->category_id);
        if (!$category) {
            throw new \Exception('Kategori tidak ditemukan.');
        }

        if ($category->status !== 'active' && $request->status === 'published') {
            throw new \Exception('Tidak dapat mempublikasikan berita ke kategori yang tidak aktif.');
        }

        $data = $request->only(['title', 'content', 'excerpt', 'category_id', 'status', 'author', 'published_at']);

        // Handle times_at - PERBAIKAN
        if ($request->has('times_at') && $request->times_at) {
            // Format times_at ke format database (H:i:s)
            $data['times_at'] = $request->times_at . ':00';
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('news-images', 'public');
            $data['featured_image'] = $imagePath;
        }

        // Handle published_at dan times_at berdasarkan status
        if ($request->status === 'published') {
            // Jika status published dan published_at tidak diisi, gunakan tanggal sekarang
            if (empty($request->published_at)) {
                $data['published_at'] = now();
            }
            // Jika status published dan times_at tidak diisi, gunakan waktu sekarang
            if (empty($request->times_at)) {
                $data['times_at'] = now()->format('H:i:s');
            }
        } else {
            // Jika status bukan published, set published_at dan times_at menjadi null
            $data['published_at'] = null;
            $data['times_at'] = null;
        }

        // Generate slug dari title
        $data['slug'] = \Str::slug($request->title);

        $news = News::create($data);
        
        // Set cache untuk aktivitas
        Cache::put('news.fresh.' . $news->id, true, now()->addMinutes(10));
        if ($request->status === 'published') {
            Cache::put('news.published.' . $news->id, true, now()->addMinutes(10));
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Berita berhasil ditambahkan.',
                'data' => $news->load(['category', 'category.parent'])
            ]);
        }

        return redirect()->route('clients.news.vnews')
                         ->with('success', 'Berita berhasil ditambahkan.');

    } catch (\Exception $e) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }

        return redirect()->back()
                         ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    /**
     * Show the form for editing the specified news
     */
    public function edit(News $news)
    {
        $news->load(['category', 'category.parent']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $news->id,
                'title' => $news->title,
                'slug' => $news->slug,
                'content' => $news->content,
                'excerpt' => $news->excerpt,
                'category_id' => $news->category_id,
                'status' => $news->status,
                'published_at' => $news->published_at ? $news->published_at->format('Y-m-d') : '',
                'times_at' => $news->times_at ? (\Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i')) : '',
                'featured_image' => $news->featured_image,
                'author' => $news->author,
                'views' => $news->views,
                'category' => $news->category,
                'category_type' => $news->category->parent_id ? 'subcategory' : 'category',
                'parent_category_id' => $news->category->parent_id ?? '',
                'category_name' => $news->category->name,
                'parent_category_name' => $news->category->parent->name ?? '',
                'reading_time' => $news->reading_time,
                'status_text' => $news->status === 'published' ? 'Published' : ($news->status === 'draft' ? 'Draft' : 'Arsip'),
                'formatted_time' => $news->formatted_time,
                'full_published_datetime' => $news->full_published_datetime ? $news->full_published_datetime->format('Y-m-d H:i') : null
            ]
        ]);
    }

    /**
     * Update the specified news
     */
   public function update(Request $request, News $news)
{
    $request->validate([
        'title' => 'required|string|max:255|unique:news,title,' . $news->id,
        'content' => 'required|string',
        'excerpt' => 'nullable|string|max:500',
        'category_id' => 'required|exists:categories,id',
        'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'status' => 'required|in:draft,published,archived',
        'published_at' => 'nullable|date',
        'times_at' => 'nullable|date_format:H:i',
        'author' => 'required|string|max:255',
    ]);

    try {
        // Cek apakah kategori aktif jika status published
        $category = NewsCategory::find($request->category_id);
        if (!$category) {
            throw new \Exception('Kategori tidak ditemukan.');
        }

        if ($category->status !== 'active' && $request->status === 'published') {
            throw new \Exception('Tidak dapat mempublikasikan berita ke kategori yang tidak aktif.');
        }

        $data = $request->only(['title', 'content', 'excerpt', 'category_id', 'status', 'author', 'published_at']);
        
        // Handle times_at - PERBAIKAN
        if ($request->has('times_at') && $request->times_at) {
            // Format times_at ke format database (H:i:s)
            $data['times_at'] = $request->times_at . ':00';
        } else {
            $data['times_at'] = null;
        }
        
        // Update slug jika title berubah
        if ($news->title !== $request->title) {
            $data['slug'] = \Str::slug($request->title);
        }
        
        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            
            $imagePath = $request->file('featured_image')->store('news-images', 'public');
            $data['featured_image'] = $imagePath;
        }

        // Handle published_at dan times_at berdasarkan status
        if ($request->status === 'published') {
            // Jika status berubah menjadi published dan published_at tidak diisi
            if (empty($request->published_at) && $news->status !== 'published') {
                $data['published_at'] = now();
            }
            // Jika published_at diisi, gunakan nilai yang diinput
            elseif (!empty($request->published_at)) {
                $data['published_at'] = $request->published_at;
            }
            // Jika status tetap published dan published_at tidak diubah, pertahankan nilai lama
            else {
                $data['published_at'] = $news->published_at;
            }

            // Handle times_at
            if (empty($request->times_at) && $news->status !== 'published') {
                $data['times_at'] = now()->format('H:i:s');
            } elseif (empty($request->times_at) && $news->status === 'published') {
                // Jika status tetap published dan times_at tidak diubah, pertahankan nilai lama
                $data['times_at'] = $news->times_at;
            }
            
            // Set cache untuk aktivitas publish
            if ($news->status !== 'published') {
                Cache::put('news.published.' . $news->id, true, now()->addMinutes(10));
            }
        } else {
            // Jika status bukan published, set published_at dan times_at menjadi null
            $data['published_at'] = null;
            $data['times_at'] = null;
            
            // Set cache untuk aktivitas archive
            if ($request->status === 'archived') {
                Cache::put('news.archived.' . $news->id, true, now()->addMinutes(10));
            }
        }

        $news->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Berita berhasil diperbarui.',
                'data' => $news->load(['category', 'category.parent'])
            ]);
        }

        return redirect()->route('clients.news.vnews')
                         ->with('success', 'Berita berhasil diperbarui.');

    } catch (\Exception $e) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }

        return redirect()->back()
                         ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified news
     */
    public function destroy(News $news)
    {
        try {
            // Delete featured image if exists
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }

            Cache::put('news.deleted.' . $news->id, true, now()->addMinutes(10));
            $news->delete();    

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Berita berhasil dihapus.'
                ]);
            }

            return redirect()->route('clients.news.vnews')
                             ->with('success', 'Berita berhasil dihapus.');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Toggle news status between published and draft
     */
    public function toggleStatus(News $news)
    {
        try {
            // Cek apakah kategori berita masih aktif
            if ($news->category->status !== 'active' && $news->status === 'draft') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat mempublikasikan berita karena kategorinya tidak aktif.'
                ], 422);
            }

            $oldStatus = $news->status;
            
            if ($news->status === 'published') {
                $news->update([
                    'status' => 'draft', 
                    'published_at' => null,
                    'times_at' => null
                ]);
                $message = 'Berita berhasil diubah ke status Draft.';
            } else {
                $news->update([
                    'status' => 'published', 
                    'published_at' => now(),
                    'times_at' => now()->format('H:i:s')
                ]);
                Cache::put('news.published.' . $news->id, true, now()->addMinutes(10));
                $message = 'Berita berhasil dipublikasikan.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id' => $news->id,
                    'status' => $news->status,
                    'status_text' => $news->status === 'published' ? 'Published' : 'Draft',
                    'old_status' => $oldStatus
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Archive news
     */
    public function archive(News $news)
    {
        try {
            $news->update(['status' => 'archived']);
            Cache::put('news.archived.' . $news->id, true, now()->addMinutes(10));

            return response()->json([
                'success' => true,
                'message' => 'Berita berhasil diarsipkan.',
                'data' => [
                    'id' => $news->id,
                    'status' => $news->status,
                    'status_text' => 'Arsip'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get news by category
     */
    public function getNewsByCategory(NewsCategory $category)
    {
        try {
            $news = $category->news()
                ->with(['category', 'category.parent'])
                ->where('status', 'published')
                ->latest()
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => [
                    'category' => $category,
                    'news' => $news
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Increment news views
     */
    public function incrementViews(News $news)
    {
        try {
            $news->increment('views');

            return response()->json([
                'success' => true,
                'message' => 'Views berhasil diupdate.',
                'data' => [
                    'id' => $news->id,
                    'views' => $news->views
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get popular news
     */
    public function getPopularNews($limit = 5)
    {
        try {
            $news = News::where('status', 'published')
                ->orderBy('views', 'desc')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get latest news
     */
    public function getLatestNews($limit = 5)
    {
        try {
            $news = News::where('status', 'published')
                ->latest()
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update news status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'news_ids' => 'required|array',
            'news_ids.*' => 'exists:news,id',
            'status' => 'required|in:published,draft,archived'
        ]);

        try {
            $newsItems = News::whereIn('id', $request->news_ids)->get();
            
            foreach ($newsItems as $news) {
                $oldStatus = $news->status;
                
                if ($request->status === 'published') {
                    $news->update([
                        'status' => 'published',
                        'published_at' => $news->published_at ?? now(),
                        'times_at' => $news->times_at ?? now()->format('H:i:s')
                    ]);
                } elseif ($request->status === 'draft') {
                    $news->update([
                        'status' => 'draft',
                        'published_at' => null,
                        'times_at' => null
                    ]);
                } else {
                    $news->update(['status' => 'archived']);
                }

                // Set cache untuk aktivitas
                if ($request->status === 'published' && $oldStatus !== 'published') {
                    Cache::put('news.published.' . $news->id, true, now()->addMinutes(10));
                } elseif ($request->status === 'archived' && $oldStatus !== 'archived') {
                    Cache::put('news.archived.' . $news->id, true, now()->addMinutes(10));
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Status ' . count($newsItems) . ' berita berhasil diubah.',
                'data' => [
                    'updated_count' => count($newsItems)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search news with filters
     */
    public function search(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|min:2',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:published,draft,archived',
            'date' => 'nullable|date'
        ]);

        try {
            $query = News::with(['category', 'category.parent']);

            if ($request->search) {
                $query->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('content', 'like', '%' . $request->search . '%');
            }

            if ($request->category_id) {
                $query->where('category_id', $request->category_id);
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($request->date) {
                $query->whereDate('published_at', $request->date);
            }

            $news = $query->latest()->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}