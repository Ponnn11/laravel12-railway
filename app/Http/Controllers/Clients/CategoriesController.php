<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CategoriesController extends Controller
{
    /**
     * Display categories page
     */
  public function vcategories()
{
    // Gunakan withCount untuk menghitung jumlah berita per kategori
    $categories = NewsCategory::withCount([
            'news as total_news',
            'news as published_news' => function($query) {
                $query->where('status', 'published');
            },
            'news as draft_news' => function($query) {
                $query->where('status', 'draft');
            },
            'news as archived_news' => function($query) {
                $query->where('status', 'archived');
            },
            'subcategories'
        ])
        ->whereNull('parent_id') // Hanya kategori utama
        ->with(['subcategories' => function($query) {
            $query->withCount(['news as total_news',
                'news as published_news' => function($q) {
                    $q->where('status', 'published');
                },
                'news as draft_news' => function($q) {
                    $q->where('status', 'draft');
                },
                'news as archived_news' => function($q) {
                    $q->where('status', 'archived');
                }
            ]);
        }])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // **PERBAIKAN: Hitung total berita untuk setiap kategori utama (termasuk sub kategorinya)**
    foreach ($categories as $category) {
        // Dapatkan semua ID kategori (utama + semua sub kategorinya)
        $allCategoryIds = [$category->id];
        foreach ($category->subcategories as $subcategory) {
            $allCategoryIds[] = $subcategory->id;
        }

        // Hitung total berita dari kategori utama dan semua sub kategorinya
        $category->total_news_including_subcategories = News::whereIn('category_id', $allCategoryIds)->count();
        $category->published_news_including_subcategories = News::whereIn('category_id', $allCategoryIds)
            ->where('status', 'published')
            ->count();
        $category->draft_news_including_subcategories = News::whereIn('category_id', $allCategoryIds)
            ->where('status', 'draft')
            ->count();
        $category->archived_news_including_subcategories = News::whereIn('category_id', $allCategoryIds)
            ->where('status', 'archived')
            ->count();
    }

    // Total berita dari semua kategori
    $totalBerita = News::count();

    // Total sub kategori
    $totalSubcategories = NewsCategory::whereNotNull('parent_id')->count();

    /* ---------- aktivitas otomatis ---------- */
    $recentActivities = NewsCategory::withCount('news')
        ->latest()
        ->limit(7)
        ->get()
        ->map(function ($category) {
            /* 1. Baru dinonaktifkan */
            if ($category->status === 'inactive' || Cache::has('category.inactive.'.$category->id)) {
                $icon = 'ban';
                $color = 'yellow';
                $text = 'Kategori "'.$category->name.'" dinonaktifkan';
            }
            /* 2. Baru ditambahkan */
            elseif (Cache::has('category.fresh.'.$category->id)) {
                $icon = 'plus';
                $color = 'green';
                $text = 'Kategori "'.$category->name.'" telah ditambahkan';
            }
            /* 3. Baru diaktifkan */
            elseif ($category->status === 'active' && Cache::has('category.active.'.$category->id)) {
                $icon = 'check';
                $color = 'blue';
                $text = 'Kategori "'.$category->name.'" telah diaktifkan';
            }
            /* 4. Default - diperbarui */
            else {
                $icon = 'edit';
                $color = 'blue';
                $text = 'Kategori "'.$category->name.'" telah diperbarui';
            }

            // Tambahkan info jumlah berita dalam teks
            $text .= ' (' . $category->news_count . ' berita)';

            return [
                'icon' => $icon,
                'color' => $color,
                'text' => $text,
                'time' => $category->updated_at->diffForHumans()
            ];
        });

    // Get parent categories for dropdown
    $parentCategories = NewsCategory::whereNull('parent_id')
        ->where('status', 'active')
        ->orderBy('name')
        ->get(['id', 'name']);

    return view('clients.categories.vcategories', compact(
        'categories', 
        'totalBerita',
        'recentActivities',
        'parentCategories',
        'totalSubcategories'
    ));
}

    /**
     * Store a newly created category
     */
       public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive',
            'parent_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:category,subcategory'
        ]);

        try {
            // Validasi custom untuk unique name
            $parentId = null;
            if ($request->type === 'subcategory' && $request->parent_id) {
                $parentId = $request->parent_id;
            }

            if (!NewsCategory::checkUniqueName($request->name, $parentId)) {
                $message = $request->type === 'subcategory' 
                    ? 'Nama sub kategori sudah digunakan dalam kategori utama ini.'
                    : 'Nama kategori utama sudah digunakan.';

                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return redirect()->back()->with('error', $message);
            }

            $categoryData = [
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ];

            // Jika ini adalah sub kategori, tambahkan parent_id
            if ($request->type === 'subcategory' && $request->parent_id) {
                $categoryData['parent_id'] = $request->parent_id;
                
                // Validasi: pastikan parent category aktif
                $parentCategory = NewsCategory::find($request->parent_id);
                if ($parentCategory->status !== 'active' && $request->status === 'active') {
                    throw new \Exception('Tidak dapat membuat sub kategori aktif di bawah kategori utama yang tidak aktif.');
                }
            } else {
                $categoryData['parent_id'] = null;
            }

            $category = NewsCategory::create($categoryData);

            // Set cache untuk aktivitas
            Cache::put('category.fresh.' . $category->id, true, now()->addMinutes(10));
            if ($request->status === 'active') {
                Cache::put('category.active.' . $category->id, true, now()->addMinutes(10));
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $request->type === 'subcategory' ? 'Sub kategori berhasil ditambahkan.' : 'Kategori berhasil ditambahkan.',
                    'data' => $category->load('parent')
                ]);
            }

            return redirect()->route('clients.categories.vcategories')
                             ->with('success', $request->type === 'subcategory' ? 'Sub kategori berhasil ditambahkan.' : 'Kategori berhasil ditambahkan.');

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
     * Show the form for editing the specified category
     */
    public function edit(NewsCategory $category)
    {
        $category->loadCount(['news', 
            'news as published_news' => function($query) {
                $query->where('status', 'published');
            },
            'news as draft_news' => function($query) {
                $query->where('status', 'draft');
            },
            'news as archived_news' => function($query) {
                $query->where('status', 'archived');
            },
            'subcategories'
        ])->load('parent');

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    /**
     * Update the specified category
     */
     public function update(Request $request, NewsCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive',
            'parent_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:category,subcategory'
        ]);

        try {
            // Validasi custom untuk unique name
            $parentId = null;
            if ($request->type === 'subcategory' && $request->parent_id) {
                $parentId = $request->parent_id;
            }

            if (!NewsCategory::checkUniqueName($request->name, $parentId, $category->id)) {
                $message = $request->type === 'subcategory' 
                    ? 'Nama sub kategori sudah digunakan dalam kategori utama ini.'
                    : 'Nama kategori utama sudah digunakan.';

                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return redirect()->back()->with('error', $message);
            }

            $oldStatus = $category->status;
            
            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ];

            // Handle parent_id based on type
            if ($request->type === 'subcategory') {
                // Validasi: tidak bisa menjadikan diri sendiri sebagai parent
                if ($request->parent_id == $category->id) {
                    throw new \Exception('Tidak dapat menjadikan kategori sebagai parent dari dirinya sendiri.');
                }
                
                $updateData['parent_id'] = $request->parent_id;
                
                // Validasi: pastikan parent category aktif
                $parentCategory = NewsCategory::find($request->parent_id);
                if ($parentCategory->status !== 'active' && $request->status === 'active') {
                    throw new \Exception('Tidak dapat mengaktifkan sub kategori di bawah kategori utama yang tidak aktif.');
                }
            } else {
                $updateData['parent_id'] = null;
            }

            $category->update($updateData);

            // Set cache untuk aktivitas
            if ($oldStatus === 'inactive' && $request->status === 'active') {
                Cache::put('category.active.' . $category->id, true, now()->addMinutes(10));
                
                // Jika kategori diaktifkan, aktifkan juga berita yang terkait
                News::where('category_id', $category->id)
                    ->where('status', 'draft')
                    ->update(['status' => 'published']);
            } elseif ($oldStatus === 'active' && $request->status === 'inactive') {
                Cache::put('category.inactive.' . $category->id, true, now()->addMinutes(10));
                
                // Jika kategori dinonaktifkan, nonaktifkan juga sub kategorinya
                if ($category->parent_id === null) {
                    NewsCategory::where('parent_id', $category->id)
                        ->update(['status' => 'inactive']);
                }
            } else {
                Cache::put('category.updated.' . $category->id, true, now()->addMinutes(10));
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $request->type === 'subcategory' ? 'Sub kategori berhasil diperbarui.' : 'Kategori berhasil diperbarui.',
                    'data' => $category->load('parent')
                ]);
            }

            return redirect()->route('clients.categories.vcategories')
                             ->with('success', $request->type === 'subcategory' ? 'Sub kategori berhasil diperbarui.' : 'Kategori berhasil diperbarui.');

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
     * Remove the specified category
     */
    public function destroy(NewsCategory $category)
    {
        try {
            // Cek apakah kategori memiliki berita atau sub kategori
            $newsCount = $category->news()->count();
            $subcategoriesCount = $category->subcategories()->count();
            
            if ($newsCount > 0 || $subcategoriesCount > 0) {
                $message = 'Tidak dapat menghapus kategori karena masih memiliki ';
                $reasons = [];
                
                if ($newsCount > 0) {
                    $reasons[] = $newsCount . ' berita';
                }
                if ($subcategoriesCount > 0) {
                    $reasons[] = $subcategoriesCount . ' sub kategori';
                }
                
                $message .= implode(' dan ', $reasons) . ' terkait.';
                
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return redirect()->back()->with('error', $message);
            }

            // Set cache untuk aktivitas penghapusan
            Cache::put('category.deleted.' . $category->id, true, now()->addMinutes(10));
            
            $category->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori berhasil dihapus.'
                ]);
            }

            return redirect()->route('clients.categories.vcategories')
                             ->with('success', 'Kategori berhasil dihapus.');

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
     * Get subcategories for a parent category - UNTUK NEWS CONTROLLER
     */
    public function getSubcategories($parentId)
    {
        try {
            // Validasi: pastikan parent category exists
            $parentCategory = NewsCategory::find($parentId);
            if (!$parentCategory) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori utama tidak ditemukan.'
                ], 404);
            }

            $subcategories = NewsCategory::where('parent_id', $parentId)
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']);

            return response()->json([
                'success' => true,
                'data' => $subcategories,
                'parent_category' => [
                    'id' => $parentCategory->id,
                    'name' => $parentCategory->name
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
     * Get all active categories for dropdown (digunakan oleh NewsController)
     */
    public function getActiveCategories()
    {
        try {
            $categories = NewsCategory::with(['subcategories' => function($query) {
                $query->where('status', 'active');
            }])
            ->where('status', 'active')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get(['id', 'name']);

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle category status
     */
    public function toggleStatus(NewsCategory $category)
    {
        try {
            $oldStatus = $category->status;
            $newStatus = $category->status === 'active' ? 'inactive' : 'active';
            
            // Validasi: jika mengaktifkan sub kategori, pastikan parent aktif
            if ($newStatus === 'active' && $category->parent_id) {
                $parentCategory = NewsCategory::find($category->parent_id);
                if ($parentCategory->status !== 'active') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat mengaktifkan sub kategori karena kategori induknya tidak aktif.'
                    ], 422);
                }
            }

            $category->update(['status' => $newStatus]);

            // Set cache untuk aktivitas toggle status
            if ($newStatus === 'active') {
                Cache::put('category.active.' . $category->id, true, now()->addMinutes(10));
                
                // Aktifkan berita yang terkait
                News::where('category_id', $category->id)
                    ->where('status', 'draft')
                    ->update(['status' => 'published']);
            } else {
                Cache::put('category.inactive.' . $category->id, true, now()->addMinutes(10));
                
                // Nonaktifkan sub kategori jika ini kategori utama
                if ($category->parent_id === null) {
                    NewsCategory::where('parent_id', $category->id)
                        ->update(['status' => 'inactive']);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Status kategori berhasil diubah.',
                'data' => [
                    'id' => $category->id,
                    'status' => $category->status,
                    'status_text' => $category->status === 'active' ? 'Aktif' : 'Nonaktif'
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
     * Get category statistics
     */
    public function getCategoryStats()
    {
        $stats = NewsCategory::withCount(['news as total_news', 
                'news as published_news' => function($query) {
                    $query->where('status', 'published');
                },
                'news as draft_news' => function($query) {
                    $query->where('status', 'draft');
                },
                'news as archived_news' => function($query) {
                    $query->where('status', 'archived');
                },
                'subcategories'
            ])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get category detail with news
     */
    public function getCategoryWithNews(NewsCategory $category)
    {
        try {
            $news = $category->news()
                ->with('category')
                ->latest()
                ->paginate(10);

            // Get subcategories if it's a parent category
            $subcategories = [];
            if ($category->parent_id === null) {
                $subcategories = $category->subcategories()
                    ->withCount('news')
                    ->get();
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'category' => $category,
                    'news' => $news,
                    'subcategories' => $subcategories,
                    'stats' => [
                        'total_news' => $category->news()->count(),
                        'published_news' => $category->news()->where('status', 'published')->count(),
                        'draft_news' => $category->news()->where('status', 'draft')->count(),
                        'archived_news' => $category->news()->where('status', 'archived')->count(),
                    ]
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
     * Bulk update categories status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'status' => 'required|in:active,inactive'
        ]);

        try {
            $categories = NewsCategory::whereIn('id', $request->category_ids)->get();
            
            foreach ($categories as $category) {
                $oldStatus = $category->status;
                $category->update(['status' => $request->status]);

                // Set cache untuk aktivitas bulk update
                if ($request->status === 'active') {
                    Cache::put('category.active.' . $category->id, true, now()->addMinutes(10));
                } else {
                    Cache::put('category.inactive.' . $category->id, true, now()->addMinutes(10));
                }

                // Jika status berubah dari inactive ke active, update berita terkait
                if ($oldStatus === 'inactive' && $request->status === 'active') {
                    News::where('category_id', $category->id)
                        ->where('status', 'draft')
                        ->update(['status' => 'published']);
                }

                // Jika kategori utama dinonaktifkan, nonaktifkan juga sub kategorinya
                if ($request->status === 'inactive' && $category->parent_id === null) {
                    NewsCategory::where('parent_id', $category->id)
                        ->update(['status' => 'inactive']);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Status ' . count($categories) . ' kategori berhasil diubah.',
                'data' => [
                    'updated_count' => count($categories)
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
     * Search categories
     */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2'
        ]);

        try {
            $categories = NewsCategory::withCount(['news as total_news',
                    'news as published_news' => function($query) {
                        $query->where('status', 'published');
                    },
                    'subcategories'
                ])
                ->where(function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->query . '%')
                      ->orWhere('description', 'like', '%' . $request->query . '%');
                })
                ->with(['subcategories' => function($query) {
                    $query->withCount(['news as total_news',
                        'news as published_news' => function($q) {
                            $q->where('status', 'published');
                        }
                    ]);
                }, 'parent'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all parent categories (for dropdowns)
     */
    public function getParentCategories()
    {
        try {
            $parentCategories = NewsCategory::whereNull('parent_id')
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']);

            return response()->json([
                'success' => true,
                'data' => $parentCategories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Move subcategories to another parent
     */
    public function moveSubcategories(Request $request)
    {
        $request->validate([
            'subcategory_ids' => 'required|array',
            'subcategory_ids.*' => 'exists:categories,id',
            'new_parent_id' => 'required|exists:categories,id'
        ]);

        try {
            $subcategories = NewsCategory::whereIn('id', $request->subcategory_ids)
                ->whereNotNull('parent_id') // Pastikan hanya sub kategori
                ->get();

            foreach ($subcategories as $subcategory) {
                $subcategory->update(['parent_id' => $request->new_parent_id]);
                
                // Set cache untuk aktivitas
                Cache::put('category.updated.' . $subcategory->id, true, now()->addMinutes(10));
            }

            return response()->json([
                'success' => true,
                'message' => count($subcategories) . ' sub kategori berhasil dipindahkan.',
                'data' => [
                    'moved_count' => count($subcategories)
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
     * Convert category to subcategory or vice versa
     */
    public function convertType(Request $request, NewsCategory $category)
    {
        $request->validate([
            'type' => 'required|in:category,subcategory',
            'parent_id' => 'required_if:type,subcategory|exists:categories,id'
        ]);

        try {
            $updateData = [];
            
            if ($request->type === 'subcategory') {
                $updateData['parent_id'] = $request->parent_id;
            } else {
                $updateData['parent_id'] = null;
            }

            $category->update($updateData);

            // Set cache untuk aktivitas
            Cache::put('category.updated.' . $category->id, true, now()->addMinutes(10));

            return response()->json([
                'success' => true,
                'message' => $request->type === 'subcategory' ? 'Kategori berhasil diubah menjadi sub kategori.' : 'Sub kategori berhasil diubah menjadi kategori utama.',
                'data' => $category
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}