<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - Suara Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" as="image">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://images.unsplash.com">
    @vite (['resources/css/content.css', 'resources/css/navigation.css', 'resources/css/footer.css'])
    
    <!-- Meta tags for SEO -->
    <meta name="description" content="{{ $news->excerpt ?: Str::limit(strip_tags($news->content), 160) }}">
    <meta name="keywords" content="{{ $news->category->name }}, berita, suara banten">
    
    <!-- Open Graph tags -->
    <meta property="og:title" content="{{ $news->title }}">
    <meta property="og:description" content="{{ $news->excerpt ?: Str::limit(strip_tags($news->content), 160) }}">
    <meta property="og:image" content="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
    
    <!-- Twitter Card tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $news->title }}">
    <meta name="twitter:description" content="{{ $news->excerpt ?: Str::limit(strip_tags($news->content), 160) }}">
    <meta name="twitter:image" content="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="/" class="logo-container">
                    <img src="{{ asset('SuaraSahabat.png') }}" alt="Logo Suara Banten" width="32" height="32" loading="eager">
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

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="/">Beranda</a>
            <span>></span>
            <a href="{{ route('category.show', $news->category->slug) }}">{{ $news->category->name }}</a>
            <span>></span>
            <span>Detail Berita</span>
        </div>

        <!-- Article Content -->
        <div class="article-container">
            <article class="article">
                <header class="article-header">
                    <span class="article-category">{{ $news->category->name }}</span>
                    <h1 class="article-title">{{ $news->title }}</h1>
                    <div class="article-meta">
                        <div class="article-meta-item">
                            <i class="far fa-calendar"></i>
                            <span>{{ $news->published_at ? $news->published_at->translatedFormat('l, d F Y') : 'Tanggal tidak tersedia' }}</span>
                        </div>
                        <div class="article-meta-item">
                            <i class="far fa-clock"></i>
                            <span>{{ $news->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $news->times_at)->format('H:i') : '' }} WIB</span>
                        </div>
                        <div class="article-meta-item">
                            <i class="far fa-eye"></i>
                            <span>{{ $news->views }} dilihat</span>
                        </div>
                        <div class="article-meta-item">
                            <i class="far fa-user"></i>
                            <span>Tim Media Suara Banten</span>
                        </div>
                    </div>
                </header>

                @if($news->featured_image)
                <div class="article-featured-image">
                    <div class="aspect-ratio-container aspect-video">
                        <img src="{{ asset('storage/' . $news->featured_image) }}" 
                             alt="{{ $news->title }}" 
                             loading="eager">
                    </div>
                    @if($news->image_caption)
                    <p class="article-image-caption">{{ $news->image_caption }}</p>
                    @endif
                </div>
                @endif

                <div class="article-content">
                    @if($news->excerpt)
                    {!! $news->excerpt !!}
                    @endif
                    
                    {!! $news->content !!}
                </div>

                <!-- Article Actions -->
                <div class="article-actions">
                    <div class="social-share">
                        <span class="share-text">Bagikan:</span>
                        <div class="share-buttons">
                            <button class="share-btn" title="Bagikan ke Facebook" onclick="shareOnFacebook()">
                                <i class="fab fa-facebook-f"></i>
                            </button>
                            <button class="share-btn" title="Bagikan ke Twitter" onclick="shareOnTwitter()">
                                <i class="fab fa-twitter"></i>
                            </button>
                            <button class="share-btn" title="Bagikan ke WhatsApp" onclick="shareOnWhatsApp()">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                            <button class="share-btn" title="Salin Tautan" onclick="copyLink()">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                    <div class="article-navigation">
                        <button class="nav-btn" id="prev-article" onclick="goToPreviousArticle()">
                            <i class="fas fa-chevron-left"></i>
                            Sebelumnya
                        </button>
                        <button class="nav-btn" id="next-article" onclick="goToNextArticle()">
                            Selanjutnya
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </article>

            <!-- Related News -->
            @if($relatedNews->count() > 0)
            <section class="related-news">
                <div class="section-header">
                    <h2 class="section-title">Berita Terkait</h2>
                </div>
                <div class="related-grid">
                    @foreach($relatedNews as $related)
                    <a href="{{ route('news.show', $related->slug) }}" class="related-card">
                        <div class="aspect-ratio-container aspect-4x3 overflow-hidden">
                            <img src="{{ $related->featured_image ? asset('storage/' . $related->featured_image) : 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" 
                                 alt="{{ $related->title }}" 
                                 class="img-cover"
                                 loading="lazy">
                        </div>
                        <div class="related-card-content">
                            <span class="related-category">{{ $related->category->name }}</span>
                            <h3 class="related-title">{{ $related->title }}</h3>
                            <div class="related-meta">
                                <span><i class="far fa-calendar"></i> {{ $related->published_at ? $related->published_at->translatedFormat('d M Y') : '' }}</span>
                                <span><i class="far fa-clock"></i> {{ $related->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $related->times_at)->format('H:i') : '' }} WIB</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif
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
            
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('open');
            });
        });

        // Share functions
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('{{ $news->title }}');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
        }

        function shareOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('{{ $news->title }}');
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
        }

        function copyLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                // Show success message
                const btn = event.target.closest('.share-btn');
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.style.background = '#10b981';
                
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.style.background = '';
                }, 2000);
            });
        }

        // Article navigation functions (placeholder)
        function goToPreviousArticle() {
            // Implement navigation to previous article
            alert('Navigasi ke berita sebelumnya');
        }

        function goToNextArticle() {
            // Implement navigation to next article
            alert('Navigasi ke berita selanjutnya');
        }

        // Enhanced navigation scroll functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navMenu = document.querySelector('.nav-menu');
            const navContainer = document.querySelector('.nav-container');
            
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