<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Clients\ProfileController;
use App\Http\Controllers\Clients\CategoriesController;
use App\Http\Controllers\Clients\NewsController;
use App\Http\Controllers\Clients\MemberController;
use App\Http\Controllers\Clients\ContactController;
use App\Http\Controllers\Clients\AboutController;
use App\Http\Controllers\Clients\RedaksiController;
use App\Http\Controllers\PublicContactController;
use App\Http\Controllers\PublicAboutController;
use App\Http\Controllers\PublicRedaksiController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Frontend\HomeController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/allnews', [HomeController::class, 'allNews'])->name('all.news');
Route::get('/news/{slug}', [HomeController::class, 'show'])->name('news.show');
Route::get('/category/{slug}', [CategoriesController::class, 'show'])->name('category.show');
// Routes untuk pencarian
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search/advanced', [SearchController::class, 'advancedSearch'])->name('search.advanced');

// Route untuk upload image dari TinyMCE
Route::post('/upload-image', [ImageUploadController::class, 'upload'])->name('upload.image');

// Route untuk berita populer
Route::get('/berita/terpopuler', [HomeController::class, 'popular'])->name('news.popular');

// Route untuk berita terkini
Route::get('/berita/terkini', [HomeController::class, 'latest'])->name('news.latest');
// ========== ROUTE UNTUK KATEGORI BERITA ==========
Route::prefix('kategori')->group(function () {
    Route::get('/{categorySlug}', [HomeController::class, 'newsByCategory'])->name('news.category');
});


// ========== API Routes untuk load more ==========
Route::get('/api/news', [HomeController::class, 'apiNews'])->name('api.news');
Route::get('/api/news/category/{categorySlug}', [HomeController::class, 'apiNewsByCategory'])->name('api.news.category');
Route::get('/api/news/multiple-categories', [HomeController::class, 'apiNewsByMultipleCategories'])->name('api.news.multiple-categories');


Route::get('content', fn () => view('content'));
Route::get('redaksi', fn () => view('redaksi'));

// Public Contact Routes
Route::get('/contact', [PublicContactController::class, 'index'])->name('public.contacts');
Route::post('/contact', [PublicContactController::class, 'store'])->name('public.contacts.store');

// Public About Routes
Route::get('/about', [PublicAboutController::class, 'index'])->name('public.about');
Route::post('/about', [PublicAboutController::class, 'store'])->name('public.about.store');

// ========== PUBLIC REDAKSI ROUTES ==========
Route::get('/redaksi', [PublicRedaksiController::class, 'index'])->name('public.redaksi');
Route::get('/redaksi/data', [PublicRedaksiController::class, 'getRedaksiData'])->name('public.redaksi.data');
Route::get('/redaksi/stats', [PublicRedaksiController::class, 'getStats'])->name('public.redaksi.stats');
Route::get('/redaksi/kategori/{kategori}', [PublicRedaksiController::class, 'getByKategori'])->name('public.redaksi.by-kategori');
Route::get('/redaksi/kategori', [PublicRedaksiController::class, 'getCategories'])->name('public.redaksi.categories');
Route::post('/redaksi/search', [PublicRedaksiController::class, 'search'])->name('public.redaksi.search');

Route::controller(AuthController::class)->group(function () {
    Route::get('/login',  'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout','logout')->name('logout');
});

/* ---------- CLIENT = ADMIN ---------- */
Route::prefix('clients')
    ->middleware(['auth:client'])
    ->name('clients.')
    ->group(function () {

    // Dashboard
    Route::view('vchome', 'clients.vchome')->name('vchome');

    // Self-profile
    Route::get('profiles/vcprofiles', [ProfileController::class, 'vcIndex'])
        ->name('profiles.vcprofiles.index');
    Route::put('profiles/vcprofiles', [ProfileController::class, 'vcUpdate'])
        ->name('profiles.vcprofiles.update');
    Route::resource('profiles', ProfileController::class)->except(['show']);
    Route::patch('profiles/{client}/restore', [ProfileController::class, 'restore'])
        ->name('profiles.restore');

    // Categories Routes
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/vcategories', [CategoriesController::class, 'vcategories'])->name('vcategories');
        Route::post('/', [CategoriesController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoriesController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoriesController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoriesController::class, 'destroy'])->name('destroy');
        Route::post('/{category}/toggle-status', [CategoriesController::class, 'toggleStatus'])->name('toggleStatus');
        
        // Route untuk mendapatkan sub kategori
        Route::get('/{parentId}/subcategories', [CategoriesController::class, 'getSubcategories'])->name('subcategories');
        
        // Route tambahan untuk categories
        Route::get('/api', [CategoriesController::class, 'indexApi'])->name('api');
        Route::get('/stats', [CategoriesController::class, 'getCategoryStats'])->name('stats');
        Route::get('/{category}/with-news', [CategoriesController::class, 'getCategoryWithNews'])->name('with-news');
        Route::post('/bulk-update-status', [CategoriesController::class, 'bulkUpdateStatus'])->name('bulk-update-status');
        Route::post('/search', [CategoriesController::class, 'search'])->name('search');
        Route::get('/parent-categories', [CategoriesController::class, 'getParentCategories'])->name('parent-categories');
        Route::post('/move-subcategories', [CategoriesController::class, 'moveSubcategories'])->name('move-subcategories');
        Route::post('/{category}/convert-type', [CategoriesController::class, 'convertType'])->name('convert-type');
    });

    // News Routes
    Route::prefix('news')->name('news.')->group(function () {
        Route::get('/vnews', [NewsController::class, 'vnews'])->name('vnews');
        Route::post('/', [NewsController::class, 'store'])->name('store');
        Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('edit');
        Route::put('/{news}', [NewsController::class, 'update'])->name('update');
        Route::delete('/{news}', [NewsController::class, 'destroy'])->name('destroy');
        Route::post('/{news}/toggle-status', [NewsController::class, 'toggleStatus'])->name('toggleStatus');
        Route::post('/{news}/archive', [NewsController::class, 'archive'])->name('archive');
        
        // Route tambahan untuk news
        Route::get('/category/{category}', [NewsController::class, 'getNewsByCategory'])->name('by-category');
        Route::post('/{news}/increment-views', [NewsController::class, 'incrementViews'])->name('increment-views');
        Route::get('/popular/{limit?}', [NewsController::class, 'getPopularNews'])->name('popular');
        Route::get('/latest/{limit?}', [NewsController::class, 'getLatestNews'])->name('latest');
        Route::post('/bulk-update-status', [NewsController::class, 'bulkUpdateStatus'])->name('bulk-update-status');
        Route::post('/search', [NewsController::class, 'search'])->name('search');
    });

    // Members Routes
    Route::prefix('member')->name('member.')->group(function () {
        Route::get('/vmember', [MemberController::class, 'vmember'])->name('vmember');
        Route::post('/', [MemberController::class, 'store'])->name('store');
        Route::put('/{client}', [MemberController::class, 'update'])->name('update');
        Route::delete('/{client}', [MemberController::class, 'destroy'])->name('destroy');
        Route::patch('/{client}/restore', [MemberController::class, 'restore'])->name('restore');
    });

    // Contacts Routes
    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');
        Route::post('/', [ContactController::class, 'store'])->name('store');
        Route::put('/{contact}', [ContactController::class, 'update'])->name('update');
        Route::delete('/{contact}', [ContactController::class, 'destroy'])->name('destroy');
        Route::patch('/{contact}/restore', [ContactController::class, 'restore'])->name('restore');
        
        // Route untuk view vkontak
        Route::get('/vkontak', [ContactController::class, 'index'])->name('vkontak');
    });

    // About Routes
    Route::prefix('about')->name('about.')->group(function () {
        Route::get('/', [AboutController::class, 'index'])->name('index');
        Route::post('/', [AboutController::class, 'store'])->name('store');
        Route::put('/{about}', [AboutController::class, 'update'])->name('update');
        Route::delete('/{about}', [AboutController::class, 'destroy'])->name('destroy');
        Route::patch('/{about}/restore', [AboutController::class, 'restore'])->name('restore');
        
        // Route untuk view vtentang
        Route::get('/vtentang', [AboutController::class, 'index'])->name('vtentang');
    });

// ========== REDAKSI ROUTES ========== 
Route::prefix('redaksi')->name('redaksi.')->group(function () {
    // Route untuk view vredaksi
    Route::get('/vredaksi', [RedaksiController::class, 'vredaksi'])->name('vredaksi');
    
    // CRUD Routes - TAMBAHKAN ROUTE INDEX
    Route::get('/', [RedaksiController::class, 'index'])->name('index');
    Route::post('/', [RedaksiController::class, 'store'])->name('store');
    Route::get('/{redaksi}/edit', [RedaksiController::class, 'edit'])->name('edit');
    Route::put('/{redaksi}', [RedaksiController::class, 'update'])->name('update');
    Route::delete('/{redaksi}', [RedaksiController::class, 'destroy'])->name('destroy');
    Route::patch('/{redaksi}/restore', [RedaksiController::class, 'restore'])->name('restore');
    
    // Additional Routes
    Route::post('/{redaksi}/toggle-status', [RedaksiController::class, 'toggleStatus'])->name('toggleStatus');
    Route::get('/stats', [RedaksiController::class, 'getStats'])->name('stats');
    Route::post('/bulk-update-status', [RedaksiController::class, 'bulkUpdateStatus'])->name('bulk-update-status');
    Route::post('/search', [RedaksiController::class, 'search'])->name('search');
    Route::get('/kategori/{kategori}', [RedaksiController::class, 'getByKategori'])->name('by-kategori');
});
});