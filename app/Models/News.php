<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'category_id',
        'author',
        'status',
        'published_at',
        'times_at',
        'views',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    protected $appends = [
        'reading_time',
        'status_text',
        'category_hierarchy',
        'is_using_subcategory',
        'full_published_datetime',
        'formatted_time'
    ];

    /**
     * Auto generate slug from title dengan penanganan duplikat
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        
        // Generate slug dengan penanganan duplikat
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $count = 1;

        // Cek apakah slug sudah ada (kecuali untuk model ini sendiri)
        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? null)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $this->attributes['slug'] = $slug;
    }

    /**
     * Handle times_at attribute - PERBAIKAN
     */
    public function setTimesAtAttribute($value)
    {
        if ($value) {
            // Jika value sudah dalam format H:i:s, simpan langsung
            if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
                $this->attributes['times_at'] = $value;
            } 
            // Jika value dalam format H:i, tambahkan :00
            elseif (preg_match('/^\d{2}:\d{2}$/', $value)) {
                $this->attributes['times_at'] = $value . ':00';
            }
            // Jika value adalah Carbon instance, format ke H:i:s
            elseif ($value instanceof Carbon) {
                $this->attributes['times_at'] = $value->format('H:i:s');
            }
            // Untuk kasus lainnya, set null
            else {
                $this->attributes['times_at'] = null;
            }
        } else {
            $this->attributes['times_at'] = null;
        }
    }

    /**
     * Get times_at attribute dengan format yang aman - PERBAIKAN
     */
    public function getTimesAtAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Jika value sudah dalam format yang benar, return langsung
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
            return $value;
        }

        // Coba parse value sebagai waktu
        try {
            return Carbon::parse($value)->format('H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Relasi ke kategori
     */
    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    /**
     * Scope untuk berita published
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    /**
     * Scope untuk berita draft
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope untuk berita archived
     */
    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    /**
     * Scope untuk berita popular
     */
    public function scopePopular($query, $limit = 5)
    {
        return $query->published()
                    ->orderBy('views', 'desc')
                    ->limit($limit);
    }

    /**
     * Scope untuk berita terbaru
     */
    public function scopeLatestNews($query, $limit = 5)
    {
        return $query->published()
                    ->orderBy('published_at', 'desc')
                    ->limit($limit);
    }

    /**
     * Scope untuk berita dengan kategori aktif
     */
    public function scopeWithActiveCategory($query)
    {
        return $query->whereHas('category', function($q) {
            $q->where('status', 'active');
        });
    }

    /**
     * Scope untuk berita dengan kategori utama
     */
    public function scopeWithMainCategory($query)
    {
        return $query->whereHas('category', function($q) {
            $q->whereNull('parent_id');
        });
    }

    /**
     * Scope untuk berita dengan sub kategori
     */
    public function scopeWithSubCategory($query)
    {
        return $query->whereHas('category', function($q) {
            $q->whereNotNull('parent_id');
        });
    }

    /**
     * Scope untuk berita berdasarkan kategori parent
     */
    public function scopeByParentCategory($query, $parentCategoryId)
    {
        return $query->whereHas('category', function($q) use ($parentCategoryId) {
            $q->where('parent_id', $parentCategoryId);
        });
    }

    /**
     * Scope untuk berita berdasarkan kategori (baik utama maupun sub)
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Publish berita
     */
    public function publish()
    {
        $this->update([
            'status' => 'published',
            'published_at' => $this->published_at ?? now(),
            'times_at' => $this->times_at ?? now()->format('H:i:s')
        ]);
    }

    /**
     * Archive berita
     */
    public function archive()
    {
        $this->update(['status' => 'archived']);
    }

    /**
     * Draft berita
     */
    public function setDraft()
    {
        $this->update([
            'status' => 'draft',
            'published_at' => null,
            'times_at' => null
        ]);
    }

    /**
     * Increment views
     */
public function incrementViews()
{
    $ipAddress = request()->ip();
    $userAgent = request()->userAgent();
    $sessionId = session()->getId();
    
    // Create unique identifier for this view
    $viewIdentifier = 'news_view_' . md5($ipAddress . $userAgent . $this->id);
    
    // Check if this view already counted in session (24 jam)
    if (session()->has($viewIdentifier)) {
        $lastViewed = session($viewIdentifier);
        $hoursSinceLastView = now()->diffInHours($lastViewed);
        
        if ($hoursSinceLastView < 24) {
            return false; // Already counted within 24 hours
        }
    }
    
    // Update session dengan timestamp baru
    session([$viewIdentifier => now()]);
    
    // Increment the view count
    $this->timestamps = false;
    $this->increment('views');
    $this->timestamps = true;
    
    return true;
}

/**
 * Enhanced version dengan database tracking (lebih akurat)
 */
public function incrementViewsEnhanced()
{
    $ipAddress = request()->ip();
    $userAgent = request()->userAgent();
    $sessionId = session()->getId();
    
    // Cek apakah sudah ada view dari IP/session ini dalam 24 jam terakhir
    $cacheKey = 'news_view_' . md5($ipAddress . $sessionId . $this->id);
    
    if (cache()->has($cacheKey)) {
        return false; // Already counted within 24 hours
    }
    
    // Set cache untuk 24 jam
    cache()->put($cacheKey, true, now()->addHours(24));
    
    // Increment the view count
    $this->timestamps = false;
    $this->increment('views');
    $this->timestamps = true;
    
    // Log untuk analytics (opsional)
    $this->logView($ipAddress, $userAgent, $sessionId);
    
    return true;
}

/**
 * Log view untuk analytics mendalam (opsional)
 */
protected function logView($ipAddress, $userAgent, $sessionId)
{
    // Simpan di cache atau database untuk analytics
    $viewLog = [
        'news_id' => $this->id,
        'ip_address' => $ipAddress,
        'user_agent' => $userAgent,
        'session_id' => $sessionId,
        'viewed_at' => now(),
        'url' => request()->url(),
        'referer' => request()->header('referer')
    ];
    
    // Simpan di cache untuk batch processing nanti
    $viewLogs = cache()->get('news_view_logs', []);
    $viewLogs[] = $viewLog;
    cache()->put('news_view_logs', $viewLogs, now()->addHours(24));
}

/**
 * Get unique views count (berdasarkan IP unik)
 */
public function getUniqueViewsAttribute()
{
    // Ini contoh implementasi, butuh table terpisah untuk tracking yang akurat
    return $this->views; // Fallback ke total views
}

/**
 * Check if current user has viewed this news
 */
public function getHasViewedAttribute()
{
    $ipAddress = request()->ip();
    $sessionId = session()->getId();
    $cacheKey = 'news_view_' . md5($ipAddress . $sessionId . $this->id);
    
    return cache()->has($cacheKey);
}

    /**
     * Get reading time
     */
    public function getReadingTimeAttribute()
    {
        if (empty($this->content)) {
            return '1 min read';
        }

        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200); // 200 words per minute
        return $minutes . ' min read';
    }

    /**
     * Get status text
     */
    public function getStatusTextAttribute()
    {
        $statuses = [
            'draft' => 'Draft',
            'published' => 'Published',
            'archived' => 'Arsip'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get category hierarchy
     */
    public function getCategoryHierarchyAttribute()
    {
        if (!$this->category) {
            return null;
        }

        if ($this->category->parent_id) {
            return $this->category->parent->name . ' → ' . $this->category->name;
        }

        return $this->category->name;
    }

    /**
     * Check if news is using subcategory
     */
    public function getIsUsingSubcategoryAttribute()
    {
        return $this->category && $this->category->parent_id !== null;
    }

    /**
     * Get full published datetime (combined published_at date and times_at time)
     */
    public function getFullPublishedDatetimeAttribute()
    {
        if (!$this->published_at) {
            return null;
        }

        // Jika times_at ada, gabungkan dengan published_at
        if ($this->times_at) {
            try {
                $date = $this->published_at->format('Y-m-d');
                $time = $this->getFormattedTimeAttribute();
                return Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $time);
            } catch (\Exception $e) {
                return $this->published_at;
            }
        }

        // Jika times_at tidak ada, gunakan waktu dari published_at
        return $this->published_at;
    }

    /**
     * Get formatted time - PERBAIKAN
     */
    public function getFormattedTimeAttribute()
    {
        if (!$this->times_at) {
            return $this->published_at ? $this->published_at->format('H:i') : null;
        }

        try {
            // Coba parse times_at sebagai waktu
            if (preg_match('/^(\d{2}):(\d{2}):(\d{2})$/', $this->times_at, $matches)) {
                return $matches[1] . ':' . $matches[2]; // Return HH:MM
            }
            
            // Fallback: coba parse dengan Carbon
            return Carbon::createFromFormat('H:i:s', $this->times_at)->format('H:i');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get parent category (if using subcategory)
     */
    public function getParentCategoryAttribute()
    {
        if ($this->category && $this->category->parent_id) {
            return $this->category->parent;
        }

        return null;
    }

    /**
     * Get full category path dengan breadcrumb
     */
    public function getFullCategoryPathAttribute()
    {
        if (!$this->category) {
            return [];
        }

        $path = [];
        
        if ($this->category->parent_id) {
            $path[] = [
                'id' => $this->category->parent->id,
                'name' => $this->category->parent->name,
                'type' => 'category'
            ];
            $path[] = [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'type' => 'subcategory'
            ];
        } else {
            $path[] = [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'type' => 'category'
            ];
        }

        return $path;
    }

    /**
     * Check if news can be published
     */
    public function getCanBePublishedAttribute()
    {
        return $this->category && $this->category->status === 'active';
    }

    /**
     * Check if news can be edited
     */
    public function getCanBeEditedAttribute()
    {
        return $this->status !== 'archived' || auth()->user()->hasRole('admin');
    }

    /**
     * Check if news can be deleted
     */
    public function getCanBeDeletedAttribute()
    {
        return $this->status !== 'published' || auth()->user()->hasRole('admin');
    }

    /**
     * Get featured image URL
     */
    public function getFeaturedImageUrlAttribute()
    {
        if (!$this->featured_image) {
            return asset('images/default-news.jpg');
        }

        return Storage::disk('public')->url($this->featured_image);
    }

    /**
     * Get excerpt with fallback
     */
    public function getExcerptFallbackAttribute()
    {
        if (!empty($this->excerpt)) {
            return $this->excerpt;
        }

        // Generate excerpt from content
        $cleanedContent = strip_tags($this->content);
        return Str::limit($cleanedContent, 150);
    }

    /**
     * Boot method untuk events
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-set published_at dan times_at ketika status diubah ke published
        static::updating(function ($news) {
            if ($news->isDirty('status') && $news->status === 'published') {
                if (!$news->published_at) {
                    $news->published_at = now();
                }
                if (!$news->times_at) {
                    $news->times_at = now()->format('H:i:s');
                }
            }
        });

        // Validasi sebelum publish
        static::saving(function ($news) {
            if ($news->isDirty('status') && $news->status === 'published') {
                if (!$news->category || $news->category->status !== 'active') {
                    throw new \Exception('Tidak dapat mempublikasikan berita ke kategori yang tidak aktif.');
                }
            }
        });
    }

    /**
     * Get related news (berita terkait dalam kategori yang sama)
     */
    public function relatedNews($limit = 5)
    {
        return static::where('category_id', $this->category_id)
                    ->where('id', '!=', $this->id)
                    ->published()
                    ->latest()
                    ->limit($limit)
                    ->get();
    }

    /**
     * Get news by category dengan hierarki
     */
    public static function getByCategoryWithHierarchy($categoryId, $limit = 10)
    {
        $category = NewsCategory::find($categoryId);
        
        if (!$category) {
            return collect();
        }

        // Jika kategori utama, include semua sub kategorinya
        if ($category->parent_id === null) {
            $categoryIds = $category->subcategories->pluck('id')->push($categoryId);
            return static::whereIn('category_id', $categoryIds)
                        ->published()
                        ->latest()
                        ->limit($limit)
                        ->get();
        }

        // Jika sub kategori, ambil hanya berita di sub kategori tersebut
        return static::where('category_id', $categoryId)
                    ->published()
                    ->latest()
                    ->limit($limit)
                    ->get();
    }

    /**
     * Search news dengan scope yang luas
     */
    public static function searchWithFilters($searchTerm, $categoryId = null, $status = null, $date = null)
    {
        $query = static::with(['category', 'category.parent']);

        if ($searchTerm) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'like', "%{$searchTerm}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($date) {
            $query->whereDate('published_at', $date);
        }

        return $query->latest()->get();
    }
}