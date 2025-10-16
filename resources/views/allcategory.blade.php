<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if(isset($category))
            {{ $category->name }} - Berita Suara Banten
        @elseif(isset($categories) && $categories->count() > 0)
            {{ $categories->first()->name }} - Berita Suara Banten
        @else
            Berita Suara Banten - Suara Banten Indonesia Provinsi Banten
        @endif
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" as="image">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://images.unsplash.com">
    @vite (['resources/css/allnews.css',  'resources/css/navigation.css', 'resources/css/footer.css'])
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
        <!-- Regional Links & Date -->
        <div class="regional-links">
            <div style="display: flex; gap: 12px;">
                <a href="/">BERITA SUARA SAHABAT</a>
                <span>/</span>
                @if(isset($category))
                    <a href="#" class="active">{{ strtoupper($category->name) }}</a>
                @elseif(isset($categories) && $categories->count() > 0)
                    <a href="#" class="active">{{ strtoupper($categories->first()->name) }}</a>
                @else
                    <a href="#" class="active">SEMUA BERITA</a>
                @endif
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
                />
            </form>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                @if(isset($category))
                    {{ $category->name }}
                @elseif(isset($categories) && $categories->count() > 0)
                    {{ $categories->first()->name }}
                @else
                    Semua Berita
                @endif
            </h1>
            <p class="page-subtitle">
                @if(isset($category))
                    Informasi terkini seputar {{ strtolower($category->name) }} dan berita terbaru
                @elseif(isset($categories) && $categories->count() > 0)
                    Informasi terkini seputar {{ strtolower($categories->first()->name) }} dan berita terbaru
                @else
                    Informasi terkini seputar berita dan informasi terbaru
                @endif
            </p>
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

                        @foreach($mobilePopularNews as $index => $news)
                        <a href="{{ route('news.show', $news->slug) }}" class="popular-item">
                            <span class="popular-number">{{ $index + 1 }}</span>
                            <div>
                                <p class="popular-text">
                                    {{ $news->title }}
                                </p>
                                <div class="popular-meta">
                                    <span><i class="far fa-eye"></i> {{ $news->views }}</span>
                                    <span><i class="far fa-calendar"></i> {{ $news->published_at ? $news->published_at->translatedFormat('d M') : '' }}</span>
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

                        @foreach($mobileRecentNews as $news)
                        <div class="sidebar-news-item">
                            <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80' }}" 
                                 alt="{{ $news->title }}" 
                                 class="sidebar-news-img">
                            <div class="sidebar-news-content">
                                <a href="{{ route('news.show', $news->slug) }}" class="sidebar-news-title">
                                    {{ $news->title }}
                                </a>
                                <div class="sidebar-news-meta">
                                    <span><i class="far fa-clock"></i> {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB</span>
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
                <!-- All News Section -->
                <div class="all-news-section">
                    <div class="all-news-header">
                        <h2 class="all-news-title">
                            @if(isset($category))
                                {{ $category->name }}
                            @elseif(isset($categories) && $categories->count() > 0)
                                {{ $categories->first()->name }}
                            @else
                                Semua Berita
                            @endif
                        </h2>
                        <div class="news-count">
                            <span id="news-count">{{ $initialNewsCount }}</span> dari {{ $totalNewsCount }} Berita
                        </div>
                    </div>

                    <!-- News Grid -->
                    <div class="news-grid" id="news-container">
                        @foreach($initialNews as $news)
                        <div class="card">
                            <div class="aspect-ratio-container aspect-4x3 overflow-hidden">
                                <a href="{{ route('news.show', $news->slug) }}">
                                    <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                         alt="{{ $news->title }}" 
                                         class="img-cover"
                                         loading="lazy">
                                </a>
                                @if($news->views > 1000)
                                    <span class="trending-badge"><i class="fas fa-fire"></i> Trending</span>
                                @endif
                            </div>
                            <div class="card-content">
                                <a href="{{ route('category.show', $news->category->slug) }}" class="category-tag">{{ $news->category->name }}</a>
                                <a href="{{ route('news.show', $news->slug) }}">
                                    <h2 class="news-title">
                                        {{ $news->title }}
                                    </h2>
                                    <div class="news-meta">
                                        <span><i class="far fa-calendar"></i> {{ $news->published_at ? $news->published_at->translatedFormat('d M Y') : '' }}</span>
                                        <span><i class="far fa-clock"></i> {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Load More Button -->
                    @if($initialNewsCount < $totalNewsCount)
                    <div class="load-more-container">
                        <button id="load-more-btn" class="load-more-btn">
                            <i class="fas fa-plus"></i>
                            Tampilkan Lebih Banyak
                        </button>
                    </div>
                    @endif
                </div>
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

                        @foreach($popularNews as $index => $news)
                        <a href="{{ route('news.show', $news->slug) }}" class="popular-item">
                            <span class="popular-number">{{ $index + 1 }}</span>
                            <div>
                                <p class="popular-text">
                                    {{ $news->title }}
                                </p>
                                <div class="popular-meta">
                                    <span><i class="far fa-eye"></i> {{ $news->views }}</span>
                                    <span><i class="far fa-calendar"></i> {{ $news->published_at ? $news->published_at->translatedFormat('d M') : '' }}</span>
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

                        @foreach($recentNews as $news)
                        <div class="sidebar-news-item">
                            <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80' }}" 
                                 alt="{{ $news->title }}" 
                                 class="sidebar-news-img">
                            <div class="sidebar-news-content">
                                <a href="{{ route('news.show', $news->slug) }}" class="sidebar-news-title">
                                    {{ $news->title }}
                                </a>
                                <div class="sidebar-news-meta">
                                    <span><i class="far fa-clock"></i> {{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('footer')

    <script>
        // Konfigurasi pagination
        const ITEMS_PER_LOAD = 10;
        let currentPage = 1;
        let displayedItems = {{ $initialNewsCount }};
        let isLoading = false;
        const totalNewsCount = {{ $totalNewsCount }};

        // Tentukan endpoint API berdasarkan apakah ada kategori atau tidak
        const apiEndpoint = @if(isset($categories) && $categories->count() > 1)
            '/api/news/multiple-categories?categories={{ $categories->pluck("slug")->implode(",") }}'
        @elseif(isset($category))
            '/api/news/category/{{ $category->slug }}'
        @else
            '/api/news'
        @endif;

        // Fungsi untuk membuat elemen berita
        function createNewsElement(news) {
            const trendingBadge = news.views > 1000 ? 
                `<span class="trending-badge">
                    <i class="fas fa-fire"></i> Trending
                </span>` : '';

            return `
                <div class="card">
                    <div class="aspect-ratio-container aspect-4x3 overflow-hidden">
                        <a href="${news.url}">
                            <img src="${news.image}" 
                                 alt="${news.title}" 
                                 class="img-cover"
                                 loading="lazy">
                        </a>
                        ${trendingBadge}
                    </div>
                    <div class="card-content">
                        <a href="${news.category_url}" class="category-tag">${news.category}</a>
                        <a href="${news.url}">
                            <h2 class="news-title">
                                ${news.title}
                            </h2>
                            <div class="news-meta">
                                <span><i class="far fa-calendar"></i> ${news.date}</span>
                                <span><i class="far fa-clock"></i> ${news.time}</span>
                            </div>
                        </a>
                    </div>
                </div>
            `;
        }

        // Fungsi untuk memuat lebih banyak berita
        async function loadMoreNews() {
            if (isLoading) return;
            
            isLoading = true;
            const loadMoreBtn = document.getElementById('load-more-btn');
            const newsCountElement = document.getElementById('news-count');
            const loadMoreContainer = document.querySelector('.load-more-container');
            
            try {
                loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
                loadMoreBtn.disabled = true;
                
                const response = await fetch(`${apiEndpoint}?page=${currentPage}&per_page=${ITEMS_PER_LOAD}`);
                const data = await response.json();
                
                if (data.news && data.news.length > 0) {
                    const newsContainer = document.getElementById('news-container');
                    
                    data.news.forEach(news => {
                        newsContainer.innerHTML += createNewsElement(news);
                    });
                    
                    displayedItems += data.news.length;
                    newsCountElement.textContent = displayedItems;
                    currentPage++;
                    
                    // Update tombol load more
                    const remainingItems = totalNewsCount - displayedItems;
                    if (remainingItems > 0) {
                        loadMoreBtn.disabled = false;
                        loadMoreBtn.innerHTML = `<i class="fas fa-plus"></i> Tampilkan Lebih Banyak`;
                    } else {
                        // Sembunyikan tombol jika tidak ada berita lagi
                        loadMoreContainer.style.display = 'none';
                    }
                } else {
                    // Sembunyikan tombol jika tidak ada berita lagi
                    loadMoreContainer.style.display = 'none';
                }
            } catch (error) {
                console.error('Error loading more news:', error);
                loadMoreBtn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Gagal memuat';
                loadMoreBtn.disabled = false;
                
                // Reset tombol setelah 3 detik
                setTimeout(() => {
                    loadMoreBtn.innerHTML = `<i class="fas fa-plus"></i> Tampilkan Lebih Banyak`;
                }, 3000);
            } finally {
                isLoading = false;
            }
        }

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
            
            // Load more functionality
            const loadMoreBtn = document.getElementById('load-more-btn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', loadMoreNews);
            }
        });
                // Enhanced navigation scroll functionality
            document.addEventListener('DOMContentLoaded', function() {
            const navMenu = document.querySelector('.nav-menu');
            const navContainer = document.querySelector('.nav-container');
            
            if (navMenu && navContainer) {
                // Create wrapper and indicators if they don't exist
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

                // Indicator click handlers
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

                // Drag scroll functionality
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

                // Touch events for mobile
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

                // Wheel scroll
                navMenu.addEventListener('wheel', (e) => {
                    e.preventDefault();
                    const delta = Math.max(-1, Math.min(1, (e.deltaY || -e.detail)));
                    
                    navMenu.scrollBy({
                        left: delta * 60,
                        behavior: 'smooth'
                    });
                    
                    setTimeout(updateScrollIndicators, 300);
                }, { passive: false });
                
                // Update indicators on scroll
                navMenu.addEventListener('scroll', updateScrollIndicators);
                
                // Check scrollability on load and resize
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