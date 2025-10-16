<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsCategory extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'parent_id'
    ];

    /**
     * Relasi dengan model News
     */
    public function news()
    {
        return $this->hasMany(News::class, 'category_id');
    }

    /**
     * Get the parent category
     */
    public function parent()
    {
        return $this->belongsTo(NewsCategory::class, 'parent_id');
    }

    /**
     * Get the subcategories
     */
    public function subcategories()
    {
        return $this->hasMany(NewsCategory::class, 'parent_id');
    }

    /**
     * Scope untuk kategori aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope untuk mendapatkan hanya kategori utama
     */
    public function scopeMainCategories($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope untuk mendapatkan hanya sub kategori
     */
    public function scopeSubCategories($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * Scope untuk kategori dengan sub kategori
     */
    public function scopeWithSubcategories($query)
    {
        return $query->with(['subcategories' => function($q) {
            $q->withCount('news');
        }]);
    }

    /**
     * Scope untuk mencari berdasarkan nama atau deskripsi
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
    }

    /**
     * Cek apakah kategori memiliki parent (sub kategori)
     */
    public function getIsSubcategoryAttribute()
    {
        return !is_null($this->parent_id);
    }

    /**
     * Cek apakah kategori memiliki sub kategori
     */
    public function getHasSubcategoriesAttribute()
    {
        return $this->subcategories()->count() > 0;
    }

    /**
     * Get all news including from subcategories (recursive)
     */
    public function getAllNewsAttribute()
    {
        $categoryIds = $this->getAllSubcategoryIds()->push($this->id);
        return News::whereIn('category_id', $categoryIds)->get();
    }

    /**
     * Get all subcategory IDs recursively
     */
    public function getAllSubcategoryIds()
    {
        $ids = collect();
        
        foreach ($this->subcategories as $subcategory) {
            $ids->push($subcategory->id);
            $ids = $ids->merge($subcategory->getAllSubcategoryIds());
        }
        
        return $ids;
    }

    /**
     * Get the full category hierarchy path
     */
    public function getFullPathAttribute()
    {
        $path = collect([$this->name]);
        $parent = $this->parent;

        while ($parent) {
            $path->prepend($parent->name);
            $parent = $parent->parent;
        }

        return $path->join(' > ');
    }

    /**
     * Get category depth level
     */
    public function getDepthLevelAttribute()
    {
        $level = 0;
        $parent = $this->parent;

        while ($parent) {
            $level++;
            $parent = $parent->parent;
        }

        return $level;
    }

    /**
     * Get only active subcategories
     */
    public function activeSubcategories()
    {
        return $this->subcategories()->active();
    }

    /**
     * Count all news including subcategories
     */
    public function getTotalNewsCountAttribute()
    {
        return $this->getAllNews()->count();
    }

    /**
     * Count published news including subcategories
     */
    public function getTotalPublishedNewsCountAttribute()
    {
        $categoryIds = $this->getAllSubcategoryIds()->push($this->id);
        return News::whereIn('category_id', $categoryIds)
                  ->where('status', 'published')
                  ->count();
    }

    /**
     * Check if category can be deleted
     */
    public function getCanBeDeletedAttribute()
    {
        return $this->news()->count() === 0 && $this->subcategories()->count() === 0;
    }

    /**
     * Check if category can have subcategories
     */
    public function getCanHaveSubcategoriesAttribute()
    {
        // Hanya kategori utama yang bisa memiliki sub kategori
        // Atau batasi depth level jika diperlukan
        return is_null($this->parent_id) && $this->depth_level < 3; // Maksimal 3 level
    }

    /**
     * Generate slug otomatis dengan penanganan duplikat
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = $category->generateUniqueSlug($category->name);
        });

        static::updating(function ($category) {
            if ($category->isDirty('name')) {
                $category->slug = $category->generateUniqueSlug($category->name);
            }
        });

        // Event ketika kategori dihapus
        static::deleting(function ($category) {
            // Hapus semua sub kategori jika kategori utama dihapus
            if ($category->subcategories()->count() > 0) {
                $category->subcategories()->delete();
            }
        });
    }

    /**
     * Generate unique slug dengan penanganan duplikat
     */
    private function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        // Cek apakah slug sudah ada
        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Custom validation rule untuk unique name berdasarkan parent_id
     */
    public static function checkUniqueName($name, $parentId = null, $ignoreId = null)
    {
        $query = static::where('name', $name);
        
        // Untuk kategori utama (parent_id null), nama harus unik
        // Untuk sub kategori, nama harus unik dalam parent yang sama
        if (is_null($parentId)) {
            $query->whereNull('parent_id');
        } else {
            $query->where('parent_id', $parentId);
        }
        
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        
        return !$query->exists();
    }

    /**
     * Get breadcrumb trail for category
     */
    public function getBreadcrumbAttribute()
    {
        $breadcrumb = collect();
        $current = $this;

        while ($current) {
            $breadcrumb->prepend([
                'id' => $current->id,
                'name' => $current->name,
                'slug' => $current->slug
            ]);
            $current = $current->parent;
        }

        return $breadcrumb;
    }

    /**
     * Get category tree recursively
     */
    public static function getCategoryTree($parentId = null)
    {
        return static::withCount(['news', 'subcategories'])
            ->where('parent_id', $parentId)
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'status' => $category->status,
                    'news_count' => $category->news_count,
                    'subcategories_count' => $category->subcategories_count,
                    'subcategories' => static::getCategoryTree($category->id),
                    'is_subcategory' => !is_null($category->parent_id),
                    'can_be_deleted' => $category->can_be_deleted
                ];
            });
    }

    /**
     * Get flat list of categories with hierarchy indication
     */
    public static function getFlatList($parentId = null, $level = 0)
    {
        $categories = static::where('parent_id', $parentId)
            ->orderBy('name')
            ->get();

        $result = collect();

        foreach ($categories as $category) {
            $result->push([
                'id' => $category->id,
                'name' => str_repeat('— ', $level) . $category->name,
                'slug' => $category->slug,
                'level' => $level,
                'is_subcategory' => !is_null($category->parent_id)
            ]);

            $result = $result->merge(static::getFlatList($category->id, $level + 1));
        }

        return $result;
    }

    /**
     * Update category status and cascade to subcategories if needed
     */
    public function updateStatus($status, $cascade = false)
    {
        $this->update(['status' => $status]);

        if ($cascade && $status === 'inactive' && $this->has_subcategories) {
            $this->subcategories()->update(['status' => 'inactive']);
        }

        return $this;
    }

    /**
     * Move subcategories to another parent
     */
    public function moveSubcategoriesTo($newParentId)
    {
        return $this->subcategories()->update(['parent_id' => $newParentId]);
    }

    /**
     * Convert to subcategory
     */
    public function convertToSubcategory($parentId)
    {
        // Pastikan parent_id berbeda dengan id sendiri
        if ($parentId != $this->id) {
            return $this->update(['parent_id' => $parentId]);
        }

        return false;
    }

    /**
     * Convert to main category
     */
    public function convertToMainCategory()
    {
        return $this->update(['parent_id' => null]);
    }
}