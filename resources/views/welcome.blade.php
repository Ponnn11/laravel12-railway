<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMI Banten - Palang Merah Indonesia Provinsi Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <link rel="preload" href="https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" as="image">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://images.unsplash.com">
        @vite (['resources/css/home.css', 'resources/css/navigation.css', 'resources/css/footer.css'])

</head>
<body>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo-container">
                    <img src="{{ asset('SuaraSahabat.png') }}" alt="Logo PMI Banten" width="32" height="32" loading="eager">
                    <div class="logo-text">
                        <span>SUARA BANTEN</span>
                        <span>Berimbang, Indepeden dan Bersahabat</span>
                    </div>
                </a>

                <div class="header-controls">
                    <div class="search-container">
                        <form method="get" action="/search" class="search-form">
                            <i class="fa fa-search" style="color: var(--meta-color);"></i>
                            <input
                                type="search"
                                placeholder="Cari Berita"
                                name="q"
                            />
                        </form>
                    </div>

                    <label class="dark-mode-toggle">
                        <input id="dark-mode-toggle" type="checkbox">
                        <span class="dark-mode-slider"></span>
                    </label>

                    <button id="mobile-menu-button" class="mobile-menu-button">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
       @include('navigation')

    <main class="main-content container">
        <div class="regional-links">
            <div style="display: flex; gap: 12px;">
                <a href="/">SELAMAT DATANG DI SUARA BANTEN</a>
            </div>
            <span> {{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <div class="mb-6">
        <a href="#" target="_blank">
            <div class="hero-banner">
            <!-- ganti src & alt -->
            <img src="suara.png" alt="Iklan" class="hero-img">
            </div>
        </a>
        </div>

        <div class="news-grid">
            <div>
                <!-- Featured News - BERITA TERBARU -->
                @php
                    $featuredNews = \App\Models\News::with('category')
                        ->where('status', 'published')
                        ->orderBy('published_at', 'desc')
                        ->first();
                @endphp
                
                @if($featuredNews)
                <div class="card">
                    <div class="aspect-ratio-container aspect-4x3 mb-4">
                        <a href="{{ route('news.show', $featuredNews->slug) }}">
                            <img src="{{ $featuredNews->featured_image ? asset('storage/' . $featuredNews->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                 alt="{{ $featuredNews->title }}" 
                                 loading="lazy">
                        </a>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <a href="{{ route('news.category', $featuredNews->category->slug) }}" class="category-tag">{{ $featuredNews->category->name }}</a>
                        <a href="{{ route('news.show', $featuredNews->slug) }}" class="news-link">
                        </a>
                    </div>
                    <a href="{{ route('news.show', $featuredNews->slug) }}">
                        <h2 class="news-title">
                            {{ $featuredNews->title }}
                        </h2>
                        <p class="news-meta">
                            {{ $featuredNews->published_at ? $featuredNews->published_at->translatedFormat('l, d F Y') : '' }} | 
                            {{ $featuredNews->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $featuredNews->times_at)->format('H:i') : '' }} WIB
                        </p>
                    </a>
                </div>
                @else
                <!-- Fallback jika tidak ada berita -->
                <div class="card">
                    <div class="aspect-ratio-container aspect-4x3 mb-4">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Tidak ada berita" 
                                 loading="lazy">
                        </a>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <a href="#" class="category-tag">Berita</a>
                    </div>
                    <a href="#">
                        <h2 class="news-title">
                            Belum ada berita tersedia
                        </h2>
                        <p class="news-meta">{{ now()->translatedFormat('l, d F Y') }} | 00:00 WIB</p>
                    </a>
                </div>
                @endif

                <!-- Berita Terbaru -->
                @php
                    $latestNews = \App\Models\News::with('category')
                        ->where('status', 'published')
                        ->where('id', '!=', $featuredNews->id ?? 0)
                        ->orderBy('published_at', 'desc')
                        ->take(2)
                        ->get();
                @endphp

                @foreach($latestNews as $news)
                <div class="card">
                    <a href="{{ route('news.category', $news->category->slug) }}" class="category-tag">{{ $news->category->name }}</a>
                    <a href="{{ route('news.show', $news->slug) }}">
                        <h2 class="news-title">
                            {{ $news->title }}
                        </h2>
                        <p class="news-meta">
                            {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                            {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                        </p>
                    </a>
                </div>
                @endforeach
            </div>
            <div>
                <!-- Berita Utama - DARI VIEW TERBANYAK -->
                @php
                    $mainNews = \App\Models\News::with('category')
                        ->where('status', 'published')
                        ->orderBy('views', 'desc')
                        ->first();
                @endphp

                @if($mainNews)
                <div class="card relative">
                    <a href="{{ route('news.category', $mainNews->category->slug) }}" class="category-tag category-tag-yellow absolute top-3 left-3 z-10">Berita Utama</a>
                    <div class="aspect-ratio-container aspect-video mb-4">
                        <a href="{{ route('news.show', $mainNews->slug) }}">
                            <img src="{{ $mainNews->featured_image ? asset('storage/' . $mainNews->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                 alt="{{ $mainNews->title }}" 
                                 loading="eager">
                        </a>
                    </div>
                    <a href="{{ route('news.show', $mainNews->slug) }}">
                        <h1 class="news-title" style="font-size: 20px;">
                            {{ $mainNews->title }}
                        </h1>
                        <p class="news-meta" style="font-size: 14px;">
                            {{ Str::limit($mainNews->excerpt ?: Str::limit(strip_tags($mainNews->content), 150), 120) }}
                        </p>
                        <p class="news-meta">
                            {{ $mainNews->published_at ? $mainNews->published_at->translatedFormat('l, d F Y') : '' }} | 
                            {{ $mainNews->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $mainNews->times_at)->format('H:i') : '' }} WIB
                            | <i class="fas fa-eye"></i> {{ $mainNews->views }} views
                        </p>
                    </a>
                </div>
                @endif

                <!-- Flex Cards untuk berita tambahan - DARI VIEW TERBANYAK SETELAH UTAMA -->
                @php
                    $additionalNews = \App\Models\News::with('category')
                        ->where('status', 'published')
                        ->where('id', '!=', $mainNews->id ?? 0)
                        ->orderBy('views', 'desc')
                        ->take(2)
                        ->get();
                @endphp

                @foreach($additionalNews as $news)
                <div class="flex-card">
                    <div class="flex-card-img">
                        <a href="{{ route('news.show', $news->slug) }}">
                            <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1532634922-8fe0b757fb13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                 alt="{{ $news->title }}" 
                                 loading="lazy">
                        </a>
                    </div>
                    <div class="flex-card-content">
                        <a href="{{ route('news.category', $news->category->slug) }}" class="category-tag">{{ $news->category->name }}</a>
                        <a href="{{ route('news.show', $news->slug) }}">
                            <h2 class="news-title">
                                {{ $news->title }}
                            </h2>
                            <p class="news-meta">
                                {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                                {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                                | <i class="fas fa-eye"></i> {{ $news->views }}
                            </p>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Terpopuler</h2>
                <div class="section-divider"></div>
                <a href="{{ route('news.popular') }}" class="section-link">Lihat Semua</a>
            </div>
            <div class="section-decoration">
                <svg width="88" height="4" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#1e40af" d="M0 0h48v4H0z"></path>
                    <path fill="#3b82f6" d="M52 0h16v4H52z"></path>
                    <path fill="#60a5fa" d="M72 0h8v4h-8z"></path>
                    <path fill="#bfdbfe" d="M84 0h4v4h-4z"></path>
                </svg>
            </div>
            
            <div class="popular-grid">
                @php
                    $popularNews = \App\Models\News::with('category')
                        ->where('status', 'published')
                        ->orderBy('views', 'desc')
                        ->take(4)
                        ->get();
                @endphp

                @if($popularNews->count() > 0)
                    @foreach($popularNews as $index => $news)
                    <a href="{{ route('news.show', $news->slug) }}" class="popular-item">
                        <span class="popular-number">{{ $index + 1 }}</span>
                        <p class="popular-text">
                            {{ $news->title }}
                        </p>
                    </a>
                    @endforeach
                @else
                    <!-- Fallback jika tidak ada berita -->
                    @for($i = 1; $i <= 4; $i++)
                    <a href="#" class="popular-item">
                        <span class="popular-number">{{ $i }}</span>
                        <p class="popular-text">
                            Belum ada berita populer
                        </p>
                    </a>
                    @endfor
                @endif
            </div>
            
            <div class="mt-4 text-center md-hidden">
                <a href="{{ route('news.popular') }}" class="mobile-link-button">
                    Lihat Semua Terpopuler
                </a>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Berita Terkini</h2>
                <div class="section-divider"></div>
                <a href="{{ route('news.latest') }}" class="section-link">Lihat Semua</a>
            </div>
            <div class="section-decoration">
                <svg width="88" height="4" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#1e40af" d="M0 0h48v4H0z"></path>
                    <path fill="#3b82f6" d="M52 0h16v4H52z"></path>
                    <path fill="#60a5fa" d="M72 0h8v4h-8z"></path>
                    <path fill="#bfdbfe" d="M84 0h4v4h-4z"></path>
                </svg>
            </div>
            
            <div class="latest-news-grid">
                <div>
                    @php
                        $latestNewsLeft = \App\Models\News::with('category')
                            ->where('status', 'published')
                            ->where('id', '!=', $mainNews->id ?? 0)
                            ->orderBy('published_at', 'desc')
                            ->skip(2)
                            ->take(2)
                            ->get();
                    @endphp

                    @foreach($latestNewsLeft as $news)
                    <div class="flex-card">
                        <div class="flex-card-content">
                            <a href="{{ route('news.category', $news->category->slug) }}" class="category-tag">{{ $news->category->name }}</a>
                            <a href="{{ route('news.show', $news->slug) }}">
                                <h2 class="news-title">
                                    {{ $news->title }}
                                </h2>
                                <p class="news-meta">
                                    {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                                    {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                                </p>
                            </a>
                        </div>
                        <div class="flex-card-img ml-4">
                            <a href="{{ route('news.show', $news->slug) }}">
                                <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                     alt="{{ $news->title }}" 
                                     loading="lazy">
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div>
                    @php
                        $latestNewsRight = \App\Models\News::with('category')
                            ->where('status', 'published')
                            ->where('id', '!=', $mainNews->id ?? 0)
                            ->orderBy('published_at', 'desc')
                            ->skip(4)
                            ->take(2)
                            ->get();
                    @endphp

                    @foreach($latestNewsRight as $news)
                    <div class="flex-card">
                        <div class="flex-card-content">
                            <a href="{{ route('news.category', $news->category->slug) }}" class="category-tag">{{ $news->category->name }}</a>
                            <a href="{{ route('news.show', $news->slug) }}">
                                <h2 class="news-title">
                                    {{ $news->title }}
                                </h2>
                                <p class="news-meta">
                                    {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                                    {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                                </p>
                            </a>
                        </div>
                        <div class="flex-card-img ml-4">
                            <a href="{{ route('news.show', $news->slug) }}">
                                <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                     alt="{{ $news->title }}" 
                                     loading="lazy">
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="text-center">
                <a href="{{ route('news.latest') }}" class="link-button">
                    Lihat Semua Berita Terkini
                </a>
            </div>
        </section>

        @php
            // Mengambil 4 kategori dengan jumlah berita terbanyak
            $categories = \App\Models\NewsCategory::withCount(['news' => function($query) {
                $query->where('status', 'published');
            }])
            ->orderBy('news_count', 'desc')
            ->take(4)
            ->get();
            
            // Daftar layout untuk setiap kategori
            $categoryLayouts = [
                'category-layout-1',
                'category-layout-2',
                'category-layout-3',
                'category-layout-4'
            ];
        @endphp

        @foreach($categories as $index => $category)
        <section class="category-section {{ $categoryLayouts[$index] ?? 'category-layout-1' }}">
            <div class="category-header">
                <h2 class="category-title">{{ strtoupper($category->name) }}</h2>
                <div class="category-divider"></div>
                <a href="{{ route('news.category', $category->slug) }}" class="category-link">Lihat Semua</a>
            </div>
            <div class="category-decoration">
                <svg width="88" height="4" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#1e40af" d="M0 0h48v4H0z"></path>
                    <path fill="#3b82f6" d="M52 0h16v4H52z"></path>
                    <path fill="#60a5fa" d="M72 0h8v4h-8z"></path>
                    <path fill="#bfdbfe" d="M84 0h4v4h-4z"></path>
                </svg>
            </div>
            
            @php
                // Mengambil berita untuk kategori ini
                $categoryNews = \App\Models\News::with('category')
                    ->where('status', 'published')
                    ->where('category_id', $category->id)
                    ->orderBy('published_at', 'desc')
                    ->take(6)
                    ->get();
            @endphp
            
            @if($categoryNews->count() > 0)
                @if($index == 0)
                <!-- Layout 1: Grid dengan gambar besar di kiri -->
                @php
                    $featuredCategoryNews = $categoryNews->first();
                    $otherCategoryNews = $categoryNews->slice(1);
                @endphp
                
                <div class="category-grid">
                    <div class="category-featured">
                        <div class="category-featured-img">
                            <a href="{{ route('news.show', $featuredCategoryNews->slug) }}">
                                @if($featuredCategoryNews->featured_image)
                                <img src="{{ asset('storage/' . $featuredCategoryNews->featured_image) }}" 
                                     alt="{{ $featuredCategoryNews->title }}">
                                @else
                                <div class="img-placeholder" style="width: 100%; height: 100%;">
                                    {{ $category->name }}
                                </div>
                                @endif
                            </a>
                        </div>
                        <a href="{{ route('news.show', $featuredCategoryNews->slug) }}" class="category-featured-title">
                            {{ $featuredCategoryNews->title }}
                        </a>
                        <p class="category-featured-meta">
                            {{ $featuredCategoryNews->published_at ? $featuredCategoryNews->published_at->translatedFormat('l, d F Y') : '' }} | 
                            {{ $featuredCategoryNews->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $featuredCategoryNews->times_at)->format('H:i') : '' }} WIB
                        </p>
                    </div>
                    
                    <div class="category-list">
                        @foreach($otherCategoryNews as $news)
                        <div class="category-item">
                            <div class="category-item-img">
                                <a href="{{ route('news.show', $news->slug) }}">
                                    @if($news->featured_image)
                                    <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                         alt="{{ $news->title }}">
                                    @else
                                    <div class="img-placeholder" style="width: 100%; height: 100%;">
                                        {{ $category->name }}
                                    </div>
                                    @endif
                                </a>
                            </div>
                            <div class="category-item-content">
                                <a href="{{ route('news.show', $news->slug) }}" class="category-item-title">
                                    {{ $news->title }}
                                </a>
                                <p class="category-item-meta">
                                    {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                                    {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                @elseif($index == 1)
                <!-- Layout 2: Grid 2 kolom dengan gambar -->
                <div class="category-grid">
                    @foreach($categoryNews as $news)
                    <div class="category-item">
                        <div class="category-item-img">
                            <a href="{{ route('news.show', $news->slug) }}">
                                @if($news->featured_image)
                                <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                     alt="{{ $news->title }}">
                                @else
                                <div class="img-placeholder" style="width: 100%; height: 100%;">
                                    {{ $category->name }}
                                </div>
                                @endif
                            </a>
                        </div>
                        <a href="{{ route('news.show', $news->slug) }}" class="category-item-title">
                            {{ $news->title }}
                        </a>
                        <p class="category-item-meta">
                            {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                            {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                        </p>
                        <p class="category-item-excerpt">
                            {{ Str::limit($news->excerpt ?: Str::limit(strip_tags($news->content), 150), 120) }}
                        </p>
                    </div>
                    @endforeach
                </div>
                
                @elseif($index == 2)
                <!-- Layout 3: List dengan gambar kecil -->
                <div class="category-grid">
                    @foreach($categoryNews as $news)
                    <div class="category-item">
                        <div class="category-item-img">
                            <a href="{{ route('news.show', $news->slug) }}">
                                @if($news->featured_image)
                                <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                     alt="{{ $news->title }}">
                                @else
                                <div class="img-placeholder" style="width: 100%; height: 100%;">
                                    {{ $category->name }}
                                </div>
                                @endif
                            </a>
                        </div>
                        <div class="category-item-content">
                            <a href="{{ route('news.show', $news->slug) }}" class="category-item-title">
                                {{ $news->title }}
                            </a>
                            <p class="category-item-meta">
                                {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                                {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                @else
                <!-- Layout 4: Masonry Grid -->
                <div class="category-grid">
                    @foreach($categoryNews as $news)
                    <div class="category-item">
                        <div class="category-item-img">
                            <a href="{{ route('news.show', $news->slug) }}">
                                @if($news->featured_image)
                                <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                     alt="{{ $news->title }}">
                                @else
                                <div class="img-placeholder" style="width: 100%; height: 100%;">
                                    {{ $category->name }}
                                </div>
                                @endif
                            </a>
                        </div>
                        <a href="{{ route('news.show', $news->slug) }}" class="category-item-title">
                            {{ $news->title }}
                        </a>
                        <p class="category-item-meta">
                            {{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : '' }} | 
                            {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB
                        </p>
                        <p class="category-item-excerpt">
                            {{ Str::limit($news->excerpt ?: Str::limit(strip_tags($news->content), 150), 120) }}
                        </p>
                    </div>
                    @endforeach
                </div>
                @endif
                
                <div class="text-center mt-4">
                    <a href="{{ route('news.category', $category->slug) }}" class="link-button">
                        Lihat Semua {{ $category->name }}
                    </a>
                </div>
            @else
                <p class="text-center">Belum ada berita dalam kategori ini.</p>
            @endif
        </section>
        @endforeach
    </main>
@include('footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            const storedDarkMode = localStorage.getItem('dark_mode');
            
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

            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('open');
                });
            }

            function preloadImage(url) {
                const img = new Image();
                img.src = url;
            }
            
            preloadImage('https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');
        });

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