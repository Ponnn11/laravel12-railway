<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // Get current date for the header
        $currentDate = Carbon::now()->translatedFormat('l, d F Y');
        
        // Featured news - latest published news (BERITA TERBARU)
        $featuredNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->first();

        // Latest news (exclude featured news if exists) - untuk kolom kiri
        $latestNewsQuery = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory();

        if ($featuredNews) {
            $latestNewsQuery->where('id', '!=', $featuredNews->id);
        }

        $latestNews = $latestNewsQuery->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(2)
            ->get();

        // Main News - DARI VIEW TERBANYAK (untuk kolom kanan)
        $mainNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->first();

        // Additional News - DARI VIEW TERBANYAK SETELAH UTAMA
        $additionalNewsQuery = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory();

        if ($mainNews) {
            $additionalNewsQuery->where('id', '!=', $mainNews->id);
        }

        $additionalNews = $additionalNewsQuery->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(2)
            ->get();

        // Popular Activities untuk section Terpopuler
        $popularActivities = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereHas('category', function($query) {
                $query->where('name', 'like', '%kegiatan%')
                      ->orWhere('name', 'like', '%activity%')
                      ->orWhere('name', 'like', '%event%');
            })
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        // If no popular activities found, use fallback
        if ($popularActivities->count() === 0) {
            $popularActivities = News::with(['category', 'category.parent'])
                ->published()
                ->withActiveCategory()
                ->orderBy('views', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get();
        }

        // Latest News Left Column untuk section Berita Terkini
        $latestNewsLeftQuery = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory();

        if ($mainNews) {
            $latestNewsLeftQuery->where('id', '!=', $mainNews->id);
        }

        $latestNewsLeft = $latestNewsLeftQuery->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->skip(2)
            ->take(2)
            ->get();

        // Latest News Right Column untuk section Berita Terkini
        $latestNewsRightQuery = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory();

        if ($mainNews) {
            $latestNewsRightQuery->where('id', '!=', $mainNews->id);
        }

        $latestNewsRight = $latestNewsRightQuery->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->skip(4)
            ->take(2)
            ->get();

        // Categories with most news (untuk section kategori)
        $categories = NewsCategory::withCount(['news' => function($query) {
                $query->published();
            }])
            ->where('status', 'active')
            ->orderBy('news_count', 'desc')
            ->take(4)
            ->get();

        // Get news for each category
        $categoriesWithNews = [];
        foreach ($categories as $category) {
            $categoryNews = News::with(['category', 'category.parent'])
                ->published()
                ->withActiveCategory()
                ->where('category_id', $category->id)
                ->orderBy('published_at', 'desc')
                ->orderBy('times_at', 'desc')
                ->take(6)
                ->get();
            
            $categoriesWithNews[$category->id] = $categoryNews;
        }

        return view('welcome', compact(
            'currentDate',
            'featuredNews',
            'latestNews', 
            'mainNews',
            'additionalNews',
            'popularActivities',
            'latestNewsLeft',
            'latestNewsRight',
            'categories',
            'categoriesWithNews'
        ));
    }

    /**
     * Display popular news
     */
    public function popular()
    {
        // Query untuk berita populer
        $query = News::with('category')
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc');

        // Hitung total berita
        $totalNewsCount = $query->count();
        $initialNewsCount = min(15, $totalNewsCount);

        // Ambil berita awal
        $initialNews = $query->take($initialNewsCount)->get();

        // Sidebar Popular (berita populer lainnya)
        $popularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Sidebar Recent (berita terbaru)
        $recentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(5)
            ->get();

        // Mobile Popular
        $mobilePopularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Mobile Recent
        $mobileRecentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(3)
            ->get();

        return view('allcategory', compact(
            'initialNews',
            'initialNewsCount',
            'totalNewsCount',
            'popularNews',
            'recentNews',
            'mobilePopularNews',
            'mobileRecentNews'
        ));
    }

    /**
     * Display latest news
     */
    public function latest()
    {
        // Query untuk berita terkini
        $query = News::with('category')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc');

        // Hitung total berita
        $totalNewsCount = $query->count();
        $initialNewsCount = min(15, $totalNewsCount);

        // Ambil berita awal
        $initialNews = $query->take($initialNewsCount)->get();

        // Sidebar Popular
        $popularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Sidebar Recent
        $recentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(5)
            ->get();

        // Mobile Popular
        $mobilePopularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Mobile Recent
        $mobileRecentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(3)
            ->get();

        return view('allcategory', compact(
            'initialNews',
            'initialNewsCount',
            'totalNewsCount',
            'popularNews',
            'recentNews',
            'mobilePopularNews',
            'mobileRecentNews'
        ));
    }

    /**
     * Display all news or news by category
     */
    public function allNews()
    {
        // Query utama untuk semua berita yang sudah dipublikasikan
        $query = News::with('category')
            ->where('status', 'published');

        // Hitung total berita
        $totalNewsCount = $query->count();

        // Set jumlah awal: maksimal 15, atau kurang kalau berita belum sampai 15
        $initialNewsCount = min(15, $totalNewsCount);

        // Ambil berita awal sesuai jumlah tersedia
        $initialNews = $query->orderBy('published_at', 'desc')
            ->take($initialNewsCount)
            ->get();

        // Sidebar Popular
        $popularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Sidebar Recent
        $recentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(5)
            ->get();

        // Mobile Popular
        $mobilePopularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Mobile Recent
        $mobileRecentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(3)
            ->get();

        return view('allcategory', compact(
            'initialNews',
            'initialNewsCount',
            'totalNewsCount',
            'popularNews',
            'recentNews',
            'mobilePopularNews',
            'mobileRecentNews'
        ));
    }

    /**
     * Display news by category - VERSI DINAMIS
     */
    public function newsByCategory(Request $request, $categorySlug)
    {
        // Bersihkan angka di akhir slug, misal "politik-dan-ekonomi-2" -> "politik-dan-ekonomi"
        $baseSlug = preg_replace('/-\d+$/', '', $categorySlug);

        // Ambil semua kategori yang slug-nya mirip
        $categories = NewsCategory::where('slug', 'like', "{$baseSlug}%")
            ->where('status', 'active')
            ->get();

        if ($categories->isEmpty()) {
            abort(404, 'Kategori tidak ditemukan');
        }

        $categoryIds = $categories->pluck('id')->toArray();

        $query = News::with('category')
            ->where('status', 'published')
            ->whereIn('category_id', $categoryIds);

        // Hitung total berita dan sesuaikan initial count
        $totalNewsCount = $query->count();
        $initialNewsCount = min(15, $totalNewsCount);

        $initialNews = $query->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take($initialNewsCount)
            ->get();

        // Sidebar Popular
        $popularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Sidebar Recent
        $recentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(5)
            ->get();

        // Mobile Popular & Recent
        $mobilePopularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('views', 'desc')
            ->take(3)
            ->get();

        $mobileRecentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        $mainCategory = $categories->firstWhere('slug', $baseSlug) ?? $categories->first();

        return view('allcategory', compact(
            'initialNews',
            'initialNewsCount',
            'totalNewsCount',
            'categories',
            'mainCategory',
            'popularNews',
            'recentNews',
            'mobilePopularNews',
            'mobileRecentNews'
        ));
    }

    /**
     * Handle multiple categories with similar slugs
     */
    private function handleMultipleCategories($categories, $originalSlug)
    {
        $initialNewsCount = 15;
        
        // Gabungkan semua category_id
        $categoryIds = $categories->pluck('id')->toArray();
        
        \Log::info("Handling multiple categories. IDs: " . implode(', ', $categoryIds));
        
        $query = News::with('category')
            ->where('status', 'published')
            ->whereIn('category_id', $categoryIds);

        $totalNewsCount = $query->count();
        
        $initialNews = $query->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take($initialNewsCount)
            ->get();

        \Log::info("Found {$totalNewsCount} total news across {$categories->count()} categories");

        // Get popular news for sidebar (filtered by categories)
        $popularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Get recent news for sidebar (filtered by categories)
        $recentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(5)
            ->get();

        // Get mobile popular news (filtered by categories)
        $mobilePopularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Get mobile recent news (filtered by categories)
        $mobileRecentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereIn('category_id', $categoryIds)
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(3)
            ->get();

        return view('allcategory', compact(
            'initialNews', 
            'initialNewsCount', 
            'totalNewsCount',
            'categories', // Kirim multiple categories ke view
            'popularNews',
            'recentNews',
            'mobilePopularNews',
            'mobileRecentNews'
        ));
    }

    /**
     * Get news for single category
     */
    private function getCategoryNews($category)
    {
        $initialNewsCount = 15;
        
        $query = News::with('category')
            ->where('status', 'published')
            ->where('category_id', $category->id);

        $totalNewsCount = $query->count();
        
        $initialNews = $query->orderBy('published_at', 'desc')
            ->take($initialNewsCount)
            ->get();

        // Get popular news for sidebar (filtered by category)
        $popularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->where('category_id', $category->id)
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        // Get recent news for sidebar (filtered by category)
        $recentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(5)
            ->get();

        // Get mobile popular news (filtered by category)
        $mobilePopularNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->where('category_id', $category->id)
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Get mobile recent news (filtered by category)
        $mobileRecentNews = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(3)
            ->get();

        return view('allcategory', compact(
            'initialNews', 
            'initialNewsCount', 
            'totalNewsCount',
            'category',
            'popularNews',
            'recentNews',
            'mobilePopularNews',
            'mobileRecentNews'
        ));
    }

    public function loadMoreNews(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $offset = (15) + (($page - 1) * $perPage); // Start from after initial 15
        
        $news = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->skip($offset)
            ->take($perPage)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'category' => $item->category->name,
                    'category_url' => route('news.category', $item->category->slug),
                    'url' => route('news.show', $item->slug),
                    'image' => $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                    'date' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : '',
                    'time' => $item->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') : '' . ' WIB',
                    'views' => $item->views
                ];
            });
        
        return response()->json([
            'news' => $news,
            'hasMore' => $news->count() === $perPage
        ]);
    }

    public function show($slug)
    {
        $news = News::with(['category', 'category.parent'])
            ->where('slug', $slug)
            ->published()
            ->withActiveCategory()
            ->firstOrFail();

        // Increment views dengan protection - hanya sekali per session
        $viewCounted = $news->incrementViews();

        // Log untuk debugging (opsional)
        if ($viewCounted) {
            \Log::info("View counted for news: {$news->id} - {$news->title}");
        }

        // Related news (same category)
        $relatedNews = News::where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->take(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews', 'viewCounted'));
    }

    public function category($categorySlug)
    {
        $category = NewsCategory::where('slug', $categorySlug)
            ->where('status', 'active')
            ->firstOrFail();

        $news = News::with(['category', 'category.parent'])
            ->where('category_id', $category->id)
            ->published()
            ->withActiveCategory()
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->paginate(10);

        return view('news.category', compact('category', 'news'));
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $news = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
            })
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->paginate(10)
            ->appends(['q' => $search]);

        return view('news.search', compact('news', 'search'));
    }

    public function kegiatan()
    {
        $news = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereHas('category', function($query) {
                $query->where('name', 'like', '%kegiatan%');
            })
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->paginate(12);

        return view('news.category-list', [
            'news' => $news,
            'title' => 'Kegiatan',
            'categoryName' => 'Kegiatan'
        ]);
    }

    public function berita()
    {
        $news = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereHas('category', function($query) {
                $query->where('name', 'like', '%berita%');
            })
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->paginate(12);

        return view('news.category-list', [
            'news' => $news,
            'title' => 'Berita',
            'categoryName' => 'Berita'
        ]);
    }

    public function pelayanan()
    {
        $news = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereHas('category', function($query) {
                $query->where('name', 'like', '%pelayanan%');
            })
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->paginate(12);

        return view('news.category-list', [
            'news' => $news,
            'title' => 'Pelayanan',
            'categoryName' => 'Pelayanan'
        ]);
    }

    public function relawan()
    {
        $news = News::with(['category', 'category.parent'])
            ->published()
            ->withActiveCategory()
            ->whereHas('category', function($query) {
                $query->where('name', 'like', '%relawan%');
            })
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->paginate(12);

        return view('news.category-list', [
            'news' => $news,
            'title' => 'Relawan',
            'categoryName' => 'Relawan'
        ]);
    }

    /**
     * API untuk load more news
     */
    public function apiNews(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $skip = ($page - 1) * $perPage;

        $news = News::with('category')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->skip($skip)
            ->take($perPage)
            ->get()
            ->map(function($item) {
                return [
                    'title' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'image' => $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                    'category' => $item->category->name,
                    'category_url' => route('news.category', $item->category->slug),
                    'date' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : '',
                    'time' => $item->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') : '' . ' WIB',
                    'views' => $item->views
                ];
            });

        return response()->json([
            'news' => $news,
            'hasMore' => $news->count() === $perPage
        ]);
    }

    /**
     * API untuk load more news by category
     */
    public function apiNewsByCategory(Request $request, $categorySlug)
    {
        // Bersihkan angka duplikat di akhir slug
        $baseSlug = preg_replace('/-\d+$/', '', $categorySlug);

        // Ambil semua kategori yang punya slug mirip
        $categories = NewsCategory::where('slug', 'like', "{$baseSlug}%")
            ->where('status', 'active')
            ->get();

        if ($categories->isEmpty()) {
            return response()->json(['news' => [], 'hasMore' => false]);
        }

        $categoryIds = $categories->pluck('id')->toArray();

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $skip = ($page - 1) * $perPage;

        $news = News::with('category')
            ->where('status', 'published')
            ->whereIn('category_id', $categoryIds)
            ->orderBy('published_at', 'desc')
            ->skip($skip)
            ->take($perPage)
            ->get()
            ->map(function($item) {
                return [
                    'title' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'image' => $item->featured_image
                        ? asset('storage/' . $item->featured_image)
                        : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1000&q=80',
                    'category' => $item->category->name,
                    'category_url' => route('news.category', $item->category->slug),
                    'date' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : '',
                    'time' => $item->times_at
                        ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') . ' WIB'
                        : '',
                    'views' => $item->views
                ];
            });

        return response()->json([
            'news' => $news,
            'hasMore' => $news->count() === $perPage
        ]);
    }

    /**
     * API untuk load more news by multiple categories
     */
    public function apiNewsByMultipleCategories(Request $request)
    {
        $categorySlugs = explode(',', $request->get('categories', ''));
        
        // Cari semua kategori berdasarkan slugs
        $categories = NewsCategory::whereIn('slug', $categorySlugs)
            ->where('status', 'active')
            ->get();
        
        $categoryIds = $categories->pluck('id')->toArray();
        
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $skip = ($page - 1) * $perPage;

        $news = News::with('category')
            ->where('status', 'published')
            ->whereIn('category_id', $categoryIds)
            ->orderBy('published_at', 'desc')
            ->skip($skip)
            ->take($perPage)
            ->get()
            ->map(function($item) {
                return [
                    'title' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'image' => $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                    'category' => $item->category->name,
                    'category_url' => route('news.category', $item->category->slug),
                    'date' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : '',
                    'time' => $item->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') : '' . ' WIB',
                    'views' => $item->views
                ];
        });

        return response()->json([
            'news' => $news,
            'hasMore' => $news->count() === $perPage
        ]);
    }

    /**
     * API untuk load more popular news
     */
    public function apiPopularNews(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $skip = (15) + (($page - 1) * $perPage); // Start from after initial 15

        $news = News::with('category')
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->orderBy('published_at', 'desc')
            ->skip($skip)
            ->take($perPage)
            ->get()
            ->map(function($item) {
                return [
                    'title' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'image' => $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                    'category' => $item->category->name,
                    'category_url' => route('news.category', $item->category->slug),
                    'date' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : '',
                    'time' => $item->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') : '' . ' WIB',
                    'views' => $item->views
                ];
            });

        return response()->json([
            'news' => $news,
            'hasMore' => $news->count() === $perPage
        ]);
    }

    /**
     * API untuk load more latest news
     */
    public function apiLatestNews(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $skip = (15) + (($page - 1) * $perPage); // Start from after initial 15

        $news = News::with('category')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->orderBy('times_at', 'desc')
            ->skip($skip)
            ->take($perPage)
            ->get()
            ->map(function($item) {
                return [
                    'title' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'image' => $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                    'category' => $item->category->name,
                    'category_url' => route('news.category', $item->category->slug),
                    'date' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : '',
                    'time' => $item->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') : '' . ' WIB',
                    'views' => $item->views
                ];
            });

        return response()->json([
            'news' => $news,
            'hasMore' => $news->count() === $perPage
        ]);
    }
}