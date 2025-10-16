<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Lanjutan - "{{ $searchQuery ?? '' }}" | Suara Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" as="image">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://images.unsplash.com">
    @vite (['resources/css/search.css', 'resources/css/navigation.css', 'resources/css/footer.css'])

</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="/" class="logo-container">
                    <img src="{{ asset('SuaraSahabat.png') }}" alt="Logo PMI Banten" width="32" height="32" loading="eager">
                    <div class="logo-text">
                        <span>SUARA BANTEN</span>
                        <span>Berimbang, Indepeden dan Bersahabat</span>
                    </div>
                </a>
                
                <!-- Search and Controls -->
                <div class="header-controls">
                    <!-- Search - Tampil di desktop -->
                    <div class="search-container">
                        <form method="get" action="/search" class="search-form">
                            <i class="fa fa-search" style="color: var(--meta-color);"></i>
                            <input
                                type="search"
                                placeholder="Cari Berita"
                                name="q"
                                value="{{ $searchQuery ?? '' }}"
                            />
                        </form>
                    </div>
                    
                    <!-- Dark Mode Toggle -->
                    <label class="dark-mode-toggle">
                        <input id="dark-mode-toggle" type="checkbox">
                        <span class="dark-mode-slider"></span>
                    </label>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="mobile-menu-button">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
        @include('navigation')
    </header>

    <!-- Main Content -->
    <main class="main-content container">
        <!-- Search Header -->
        <div class="search-header">
            <div class="container">
                <h1 class="page-title" style="color: white; margin-bottom: 0.5rem;">Pencarian Lanjutan</h1>
                <div class="search-info">
                    @if(isset($searchQuery) && !empty($searchQuery))
                    Menampilkan hasil untuk: <span class="search-query">"{{ $searchQuery }}"</span>
                    @else
                    Temukan berita dengan filter yang lebih spesifik
                    @endif
                </div>
            </div>
        </div>

        <!-- Regional Links & Date -->
        <div class="regional-links">
            <div style="display: flex; gap: 12px;">
                <a href="/">PENCARIAN LANJUTAN SUARA BANTEN</a>
            </div>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <!-- Mobile Search -->
        <div class="mobile-search-container">
            <form method="get" action="/search" class="mobile-search-form">
                <i class="fa fa-search" style="color: var(--meta-color); margin-right: 8px;"></i>
                <input
                    type="search"
                    placeholder="Cari berita..."
                    name="q"
                    value="{{ $searchQuery ?? '' }}"
                />
            </form>
        </div>

        <!-- Mobile Sidebar Tabs -->
        <div class="mobile-sidebar-tabs">
            <div class="tabs-container">
                <button class="tab-button active" data-tab="popular">Terpopuler</button>
                <button class="tab-button" data-tab="recent">Terkini</button>
            </div>
            
            <div id="popular-tab" class="tab-content active">
                <div class="sidebar-section">
                    <h2 class="sidebar-title">
                        <i class="fas fa-fire"></i>
                        Berita Terpopuler
                    </h2>
                    <div class="popular-grid">
                        @php
                            $mobilePopularNews = \App\Models\News::with('category')
                                ->where('status', 'published')
                                ->orderBy('views', 'desc')
                                ->take(3)
                                ->get();
                        @endphp

                        @foreach($mobilePopularNews as $index => $newsItem)
                        <a href="{{ route('news.show', $newsItem->slug) }}" class="popular-item">
                            <span class="popular-number">{{ $index + 1 }}</span>
                            <div>
                                <p class="popular-text">
                                    {{ $newsItem->title }}
                                </p>
                                <div class="popular-meta">
                                    <span><i class="far fa-eye"></i> {{ $newsItem->views }}</span>
                                    <span><i class="far fa-calendar"></i> {{ $newsItem->published_at ? $newsItem->published_at->translatedFormat('d M') : '' }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div id="recent-tab" class="tab-content">
                <div class="sidebar-section">
                    <h2 class="sidebar-title">
                        <i class="fas fa-clock"></i>
                        Berita Terkini
                    </h2>
                    <div class="sidebar-news-list">
                        @php
                            $mobileRecentNews = \App\Models\News::with('category')
                                ->where('status', 'published')
                                ->orderBy('published_at', 'desc')
                                ->take(3)
                                ->get();
                        @endphp

                        @foreach($mobileRecentNews as $newsItem)
                        <div class="sidebar-news-item">
                            <img src="{{ $newsItem->featured_image ? asset('storage/' . $newsItem->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80' }}" 
                                 alt="{{ $newsItem->title }}" 
                                 class="sidebar-news-img">
                            <div class="sidebar-news-content">
                                <a href="{{ route('news.show', $newsItem->slug) }}" class="sidebar-news-title">
                                    {{ $newsItem->title }}
                                </a>
                                <div class="sidebar-news-meta">
                                    <span><i class="far fa-clock"></i> {{ $newsItem->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $newsItem->times_at)->format('H:i') : '' }} WIB</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="layout-grid">
            <!-- Main Content Area -->
            <div class="main-content-area">
                <!-- Advanced Search Form -->
                <form method="GET" action="{{ route('search.advanced') }}" class="search-form-advanced">
                    <div class="form-group">
                        <label class="form-label">Kata Kunci</label>
                        <input 
                            type="text" 
                            name="q" 
                            value="{{ $searchQuery ?? '' }}" 
                            placeholder="Masukkan kata kunci pencarian..."
                            class="form-input"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            @php
                                // Mengelompokkan kategori utama dan subkategori
                                $mainCategories = $categories->where('parent_id', null);
                                $subCategories = $categories->where('parent_id', '!=', null);
                            @endphp
                            
                            @foreach($mainCategories as $mainCat)
                                <option value="{{ $mainCat->slug }}" 
                                        class="category-option main-category"
                                        {{ (isset($category) && $category == $mainCat->slug) ? 'selected' : '' }}>
                                    {{ $mainCat->name }}
                                </option>
                                
                                @foreach($subCategories->where('parent_id', $mainCat->id) as $subCat)
                                    <option value="{{ $subCat->slug }}" 
                                            class="category-option sub-category"
                                            {{ (isset($category) && $category == $subCat->slug) ? 'selected' : '' }}>
                                        &nbsp;&nbsp;&nbsp;{{ $subCat->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Urutkan Berdasarkan</label>
                        <select name="sort" class="form-select">
                            <option value="newest" {{ (isset($sort) && $sort == 'newest') ? 'selected' : '' }}>Terbaru</option>
                            <option value="oldest" {{ (isset($sort) && $sort == 'oldest') ? 'selected' : '' }}>Terlama</option>
                            <option value="popular" {{ (isset($sort) && $sort == 'popular') ? 'selected' : '' }}>Terpopuler</option>
                            <option value="relevance" {{ (isset($sort) && $sort == 'relevance') ? 'selected' : '' }}>Relevansi</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i>
                        Cari Berita
                    </button>
                </form>

                <!-- Results Section -->
                @if(isset($news) && $news->count() > 0)
                    <div class="all-news-section">
                        <div class="all-news-header">
                            <h2 class="all-news-title">Hasil Pencarian</h2>
                            <div class="news-count">
                                @php
                                    $currentCount = $news->count();
                                    $totalCount = $news->total();
                                @endphp
                                <span id="news-count">{{ $currentCount }}</span> dari {{ $totalCount }} Berita Ditemukan
                            </div>
                        </div>

                        <div class="news-grid" id="news-container">
                        @foreach($news as $newsItem)
                            <div class="card search-result-item">
                                <div class="aspect-ratio-container aspect-4x3 overflow-hidden">
                                    <a href="{{ route('news.show', $newsItem->slug ?? '#') }}">
                                        <img src="{{ ($newsItem->featured_image && !filter_var($newsItem->featured_image, FILTER_VALIDATE_URL)) ? asset('storage/' . $newsItem->featured_image) : ($newsItem->featured_image ?? 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80') }}" 
                                            alt="{{ $newsItem->title ?? 'Judul tidak tersedia' }}" 
                                            class="img-cover"
                                            loading="lazy">
                                    </a>
                                    @if(
                                        optional($newsItem->published_at)->isAfter(now()->subDays(28)) &&
                                        ($newsItem->views ?? 0) >= 500
                                    )
                                        <span class="trending-badge"><i class="fas fa-fire"></i> Trending</span>
                                    @endif
                                </div>
                                <div class="card-content">
                                    @if(isset($newsItem->category) && !empty($newsItem->category->slug ?? ''))
                                    <a href="{{ route('category.show', $newsItem->category->slug) }}" class="category-tag">
                                        {{ $newsItem->category->name ?? 'Uncategorized' }}
                                    </a>
                                    @endif
                                    
                                    <a href="{{ route('news.show', $newsItem->slug ?? '#') }}">
                                        <h2 class="news-title">
                                            {!! \App\Http\Controllers\SearchController::highlightText($newsItem->title ?? 'Judul tidak tersedia', $searchQuery) !!}
                                        </h2>
                                        <div class="news-meta">
                                            <span><i class="far fa-calendar"></i> 
                                                @if(isset($newsItem->published_at) && $newsItem->published_at)
                                                    {{ $newsItem->published_at->translatedFormat('d M Y') }}
                                                @else
                                                    Tanggal tidak tersedia
                                                @endif
                                            </span>
                                            <span><i class="far fa-clock"></i> 
                                                @if(isset($newsItem->times_at) && $newsItem->times_at)
                                                    {{ \Carbon\Carbon::createFromFormat('H:i:s', $newsItem->times_at)->format('H:i') }} WIB
                                                @else
                                                    --:-- WIB
                                                @endif
                                            </span>
                                        </div>
                                        <p class="search-excerpt">
                                            {!! \App\Http\Controllers\SearchController::highlightText(
                                                Str::limit($newsItem->excerpt ?? Str::limit(strip_tags($newsItem->content ?? ''), 200), 150), 
                                                $searchQuery
                                            ) !!}
                                        </p>
                                        <div class="search-meta-extended">
                                            <span><i class="far fa-eye"></i> {{ $newsItem->views ?? 0 }} dilihat</span>
                                            @if(isset($newsItem->category) && $newsItem->category)
                                            <span><i class="far fa-folder"></i> {{ $newsItem->category->name ?? 'Uncategorized' }}</span>
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                        <!-- Pagination -->
                        @if($news->hasPages())
                        <div class="pagination-wrapper">
                            <div class="pagination-container">
                                <!-- Custom Pagination -->
                                <nav aria-label="Page navigation">
                                    <ul class="pagination">
                                        {{-- Previous Page Link --}}
                                        @if ($news->onFirstPage())
                                            <li class="page-item disabled">
                                                <span class="page-link">
                                                    <i class="fas fa-chevron-left"></i>
                                                    <span>Sebelumnya</span>
                                                </span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $news->previousPageUrl() }}&q={{ urlencode($searchQuery) }}{{ isset($category) ? '&category=' . $category : '' }}{{ isset($sort) ? '&sort=' . $sort : '' }}" rel="prev">
                                                    <i class="fas fa-chevron-left"></i>
                                                    <span>Sebelumnya</span>
                                                </a>
                                            </li>
                                        @endif

                                        {{-- Pagination Elements --}}
                                        @php
                                            $currentPage = $news->currentPage();
                                            $lastPage = $news->lastPage();
                                            $startPage = max($currentPage - 2, 1);
                                            $endPage = min($currentPage + 2, $lastPage);
                                        @endphp

                                        {{-- First Page Link --}}
                                        @if ($startPage > 1)
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $news->url(1) }}&q={{ urlencode($searchQuery) }}{{ isset($category) ? '&category=' . $category : '' }}{{ isset($sort) ? '&sort=' . $sort : '' }}" data-page="1">1</a>
                                            </li>
                                            @if ($startPage > 2)
                                                <li class="page-item disabled">
                                                    <span class="page-link">...</span>
                                                </li>
                                            @endif
                                        @endif

                                        {{-- Array Of Links --}}
                                        @for ($page = $startPage; $page <= $endPage; $page++)
                                            @if ($page == $currentPage)
                                                <li class="page-item active">
                                                    <span class="page-link">{{ $page }}</span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $news->url($page) }}&q={{ urlencode($searchQuery) }}{{ isset($category) ? '&category=' . $category : '' }}{{ isset($sort) ? '&sort=' . $sort : '' }}" data-page="{{ $page }}">{{ $page }}</a>
                                                </li>
                                            @endif
                                        @endfor

                                        {{-- Last Page Link --}}
                                        @if ($endPage < $lastPage)
                                            @if ($endPage < $lastPage - 1)
                                                <li class="page-item disabled">
                                                    <span class="page-link">...</span>
                                                </li>
                                            @endif
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $news->url($lastPage) }}&q={{ urlencode($searchQuery) }}{{ isset($category) ? '&category=' . $category : '' }}{{ isset($sort) ? '&sort=' . $sort : '' }}" data-page="{{ $lastPage }}">{{ $lastPage }}</a>
                                            </li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($news->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $news->nextPageUrl() }}&q={{ urlencode($searchQuery) }}{{ isset($category) ? '&category=' . $category : '' }}{{ isset($sort) ? '&sort=' . $sort : '' }}" rel="next">
                                                    <span>Selanjutnya</span>
                                                    <i class="fas fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        @else
                                            <li class="page-item disabled">
                                                <span class="page-link">
                                                    <span>Selanjutnya</span>
                                                    <i class="fas fa-chevron-right"></i>
                                                </span>
                                            </li>
                                        @endif
                                    </ul>
                                </nav>
                                
                                <!-- Pagination Info -->
                                <div class="pagination-info">
                                    Menampilkan {{ $news->firstItem() }} - {{ $news->lastItem() }} dari {{ $news->total() }} hasil
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                @elseif(isset($searchQuery))
                    <!-- No Results -->
                    <div class="no-results">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h2>Tidak ada hasil ditemukan</h2>
                        <p>Maaf, tidak ada berita yang sesuai dengan pencarian "<strong>{{ $searchQuery }}</strong>"</p>
                        
                        <div class="search-suggestions">
                            <p>Coba cari dengan kata kunci lain:</p>
                            <div>
                                <a href="{{ route('search.advanced') }}?q=berita terbaru" class="suggestion-item">Berita Terbaru</a>
                                <a href="{{ route('search.advanced') }}?q=kegiatan" class="suggestion-item">Kegiatan</a>
                                <a href="{{ route('search.advanced') }}?q=informasi" class="suggestion-item">Informasi</a>
                                <a href="{{ route('search.advanced') }}?q=banten" class="suggestion-item">Banten</a>
                            </div>
                        </div>
                        
                        <div style="margin-top: 2rem;">
                            <a href="{{ route('all.news') }}" class="link-button">
                                <i class="fas fa-newspaper"></i>
                                Lihat Semua Berita
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Terpopuler Section -->
                <div class="sidebar-section">
                    <h2 class="sidebar-title">
                        <i class="fas fa-fire"></i>
                        Berita Terpopuler
                    </h2>
                    <div class="popular-grid">
                        @php
                            $popularNews = \App\Models\News::with('category')
                                ->where('status', 'published')
                                ->orderBy('views', 'desc')
                                ->take(5)
                                ->get();
                        @endphp

                        @foreach($popularNews as $index => $newsItem)
                        <a href="{{ route('news.show', $newsItem->slug) }}" class="popular-item">
                            <span class="popular-number">{{ $index + 1 }}</span>
                            <div>
                                <p class="popular-text">
                                    {{ $newsItem->title }}
                                </p>
                                <div class="popular-meta">
                                    <span><i class="far fa-eye"></i> {{ $newsItem->views }}</span>
                                    <span><i class="far fa-calendar"></i> {{ $newsItem->published_at ? $newsItem->published_at->translatedFormat('d M') : '' }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Terkini Section -->
                <div class="sidebar-section">
                    <h2 class="sidebar-title">
                        <i class="fas fa-clock"></i>
                        Berita Terkini
                    </h2>
                    <div class="sidebar-news-list">
                        @php
                            $recentNews = \App\Models\News::with('category')
                                ->where('status', 'published')
                                ->orderBy('published_at', 'desc')
                                ->take(5)
                                ->get();
                        @endphp

                        @foreach($recentNews as $newsItem)
                        <div class="sidebar-news-item">
                            <img src="{{ $newsItem->featured_image ? asset('storage/' . $newsItem->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80' }}" 
                                 alt="{{ $newsItem->title }}" 
                                 class="sidebar-news-img">
                            <div class="sidebar-news-content">
                                <a href="{{ route('news.show', $newsItem->slug) }}" class="sidebar-news-title">
                                    {{ $newsItem->title }}
                                </a>
                                <div class="sidebar-news-meta">
                                    <span><i class="far fa-clock"></i> {{ $newsItem->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $newsItem->times_at)->format('H:i') : '' }} WIB</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Related Categories -->
                <div class="sidebar-section">
                    <h2 class="sidebar-title">
                        <i class="fas fa-tags"></i>
                        Kategori Terkait
                    </h2>
                    <div class="category-tags">
                        @php
                            $relatedCategories = \App\Models\NewsCategory::withCount(['news' => function($query) use ($searchQuery) {
                                $query->where('status', 'published');
                                
                                if (!empty($searchQuery)) {
                                    $query->where(function($q) use ($searchQuery) {
                                        $q->where('title', 'LIKE', "%{$searchQuery}%")
                                          ->orWhere('content', 'LIKE', "%{$searchQuery}%");
                                    });
                                }
                            }])
                            ->having('news_count', '>', 0)
                            ->orderBy('news_count', 'desc')
                            ->take(8)
                            ->get();
                        @endphp

                        @if($relatedCategories->count() > 0)
                            @foreach($relatedCategories as $category)
                            <a href="{{ route('category.show', $category->slug) }}@if(!empty($searchQuery))?q={{ urlencode($searchQuery) }}@endif" class="category-tag">
                                {{ $category->name }}
                                <span class="tag-count">{{ $category->news_count }}</span>
                            </a>
                            @endforeach
                        @else
                            <p class="text-sm text-gray-500">Tidak ada kategori terkait</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('footer')

    <script>
        // Dark mode toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            const storedDarkMode = localStorage.getItem('dark_mode');
            
            // Apply dark mode immediately to prevent flash
            if (storedDarkMode === '1') {
                document.documentElement.classList.add('dark');
                darkModeToggle.checked = true;
            }
            
            darkModeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('dark_mode', '1');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('dark_mode', '0');
                }
            });
            
            // Mobile menu functionality
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('open');
                });
            }
            
            // Mobile sidebar tabs functionality
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Add active class to clicked button
                    button.classList.add('active');
                    
                    // Show corresponding content
                    const tabId = button.getAttribute('data-tab');
                    document.getElementById(`${tabId}-tab`).classList.add('active');
                });
            });

            // Pagination loading state
            const paginationLinks = document.querySelectorAll('.pagination .page-link');
            paginationLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!this.closest('.page-item').classList.contains('disabled')) {
                        this.closest('.pagination').classList.add('pagination-loading');
                    }
                });
            });

            // Preload critical images for LCP
            function preloadImage(url) {
                const img = new Image();
                img.src = url;
            }
            
            // Preload the main LCP image
            preloadImage('https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');
        });

        // Navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navMenu = document.querySelector('.nav-menu');
            const navContainer = document.querySelector('.nav-container');
            const leftIndicator = document.querySelector('.scroll-indicator.left');
            const rightIndicator = document.querySelector('.scroll-indicator.right');
            
            if (navMenu && navContainer) {

                if (!navMenu.parentElement.classList.contains('nav-menu-wrapper')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'nav-menu-wrapper';
                    navMenu.parentNode.insertBefore(wrapper, navMenu);
                    wrapper.appendChild(navMenu);
                    
                    const leftIndicator = document.createElement('div');
                    leftIndicator.className = 'scroll-indicator left';
                    leftIndicator.innerHTML = '<i class="fas fa-chevron-left"></i>';
                    
                    const rightIndicator = document.createElement('div');
                    rightIndicator.className = 'scroll-indicator right';
                    rightIndicator.innerHTML = '<i class="fas fa-chevron-right"></i>';
                    
                    wrapper.appendChild(leftIndicator);
                    wrapper.appendChild(rightIndicator);
                }
                
                const indicators = {
                    left: document.querySelector('.scroll-indicator.left'),
                    right: document.querySelector('.scroll-indicator.right')
                };
                
                function updateScrollIndicators() {
                    const scrollLeft = navMenu.scrollLeft;
                    const scrollWidth = navMenu.scrollWidth;
                    const clientWidth = navMenu.clientWidth;
                    

                    if (scrollLeft > 10) {
                        indicators.left.classList.add('visible');
                    } else {
                        indicators.left.classList.remove('visible');
                    }
                    
                    if (scrollLeft < scrollWidth - clientWidth - 10) {
                        indicators.right.classList.add('visible');
                    } else {
                        indicators.right.classList.remove('visible');
                    }
                }

                indicators.left.addEventListener('click', () => {
                    navMenu.scrollBy({
                        left: -200,
                        behavior: 'smooth'
                    });
                });
                
                indicators.right.addEventListener('click', () => {
                    navMenu.scrollBy({
                        left: 200,
                        behavior: 'smooth'
                    });
                });
                

                let isDown = false;
                let startX;
                let scrollLeft;
                let velocity = 0;
                let lastX = 0;
                let animationFrame;
                let lastTime = 0;
                

                navMenu.addEventListener('mousedown', (e) => {
                    isDown = true;
                    navMenu.classList.add('grabbing');
                    startX = e.pageX - navMenu.offsetLeft;
                    scrollLeft = navMenu.scrollLeft;
                    lastX = e.pageX;
                    lastTime = performance.now();
                    
                    cancelAnimationFrame(animationFrame);
                    velocity = 0;
                });
                
                navMenu.addEventListener('mouseleave', () => {
                    if (isDown) {
                        isDown = false;
                        navMenu.classList.remove('grabbing');
                        startMomentumScroll();
                    }
                });
                
                navMenu.addEventListener('mouseup', () => {
                    if (isDown) {
                        isDown = false;
                        navMenu.classList.remove('grabbing');
                        startMomentumScroll();
                    }
                });
                
                navMenu.addEventListener('mousemove', (e) => {
                    if (!isDown) return;
                    e.preventDefault();
                    
                    const x = e.pageX - navMenu.offsetLeft;
                    const walk = (x - startX) * 1.5; 
                    navMenu.scrollLeft = scrollLeft - walk;
                    

                    const currentTime = performance.now();
                    const deltaTime = currentTime - lastTime;
                    if (deltaTime > 0) {
                        velocity = (lastX - e.pageX) / deltaTime;
                        lastX = e.pageX;
                        lastTime = currentTime;
                    }
                });
                
                navMenu.addEventListener('touchstart', (e) => {
                    isDown = true;
                    navMenu.classList.add('grabbing');
                    startX = e.touches[0].pageX - navMenu.offsetLeft;
                    scrollLeft = navMenu.scrollLeft;
                    lastX = e.touches[0].pageX;
                    lastTime = performance.now();
                    
                    cancelAnimationFrame(animationFrame);
                    velocity = 0;
                }, { passive: true });
                
                navMenu.addEventListener('touchend', () => {
                    if (isDown) {
                        isDown = false;
                        navMenu.classList.remove('grabbing');
                        startMomentumScroll();
                    }
                });
                
                navMenu.addEventListener('touchmove', (e) => {
                    if (!isDown) return;
                    
                    const x = e.touches[0].pageX - navMenu.offsetLeft;
                    const walk = (x - startX) * 1.5;
                    navMenu.scrollLeft = scrollLeft - walk;
                    
                    const currentTime = performance.now();
                    const deltaTime = currentTime - lastTime;
                    if (deltaTime > 0) {
                        velocity = (lastX - e.touches[0].pageX) / deltaTime;
                        lastX = e.touches[0].pageX;
                        lastTime = currentTime;
                    }
                }, { passive: true });
                
                function startMomentumScroll() {
                    cancelAnimationFrame(animationFrame);
                    
                    function momentumScroll() {
                        if (Math.abs(velocity) > 0.01) {
                            navMenu.scrollLeft -= velocity * 16;
                            velocity *= 0.95; 
                            animationFrame = requestAnimationFrame(momentumScroll);
                        } else {
                            velocity = 0;
                        }
                        updateScrollIndicators();
                    }
                    
                    animationFrame = requestAnimationFrame(momentumScroll);
                }
                

                navMenu.addEventListener('wheel', (e) => {
                    e.preventDefault();
                    const delta = Math.max(-1, Math.min(1, (e.deltaY || -e.detail)));
                    
                    navMenu.scrollBy({
                        left: delta * 60,
                        behavior: 'smooth'
                    });
                    
                
                    setTimeout(updateScrollIndicators, 300);
                }, { passive: false });
                
                
                navMenu.addEventListener('scroll', updateScrollIndicators);
                
                
                function checkScrollability() {
                    if (navMenu.scrollWidth > navMenu.clientWidth) {
                        navContainer.classList.add('scrollable');
                        setTimeout(updateScrollIndicators, 100);
                    } else {
                        navContainer.classList.remove('scrollable');
                        indicators.left.classList.remove('visible');
                        indicators.right.classList.remove('visible');
                    }
                }
                
                checkScrollability();
                window.addEventListener('resize', checkScrollability);

                updateScrollIndicators();
            }
        });
    </script>
</body>
</html>