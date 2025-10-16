<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    @vite (['resources/css/redaksi.css', 'resources/css/navigation.css', 'resources/css/footer.css'])
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="/" class="logo-container">
                    <img src="{{ asset('PMIII.png') }}" alt="Logo PMI Banten" width="40" height="40" loading="eager">
                    <div class="logo-text">
                        <span>SUARA SAHABAT </span>
                        <span>Berimbang, Indepeden dan Bersahabat</span>
                    </div>
                </a>
                
                <!-- Search and Controls -->
                <div class="header-controls">
                    <!-- Search -->
                    <div class="search-container">
                        <form method="get" action="/search" class="search-form">
                            <i class="fa fa-search" style="color: var(--meta-color);"></i>
                            <input
                                type="search"
                                placeholder="Cari Kontak"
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
        <!-- Hero Section -->
        <section class="contact-hero fade-in">
            <div class="container">
                <h1>Hubungi PMI Banten</h1>
                <p>Tim profesional kami siap melayani dan membantu Anda dengan berbagai kebutuhan kemanusiaan</p>
            </div>
        </section>

        <!-- Redaksi Section -->
        <section class="redaksi-section fade-in">
            <div class="redaksi-container">
                <div class="redaksi-header">
                    <h2>KOLOM REDAKSI</h2>
                    <p>Struktur Tim Redaksi PMI Banten</p>
                </div>
                
                <div class="redaksi-list" id="redaksi-list">
                    <!-- Loading State -->
                    <div class="loading" id="loading-state">
                        <i class="fas fa-spinner"></i>
                        <p>Memuat data redaksi...</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

@include ('footer')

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
                
                // Close mobile menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                        mobileMenu.classList.remove('open');
                    }
                });
            }

            // Load redaksi data
            loadRedaksiData();
        });

        // Function to load redaksi data from API
        async function loadRedaksiData() {
            const redaksiList = document.getElementById('redaksi-list');
            const loadingState = document.getElementById('loading-state');

            try {
                // PERBAIKAN: Gunakan route yang benar untuk API data redaksi
                const response = await fetch('{{ route("public.redaksi.data") }}');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();

                if (result.success && result.data) {
                    displayRedaksiData(result.data);
                } else {
                    showEmptyState(result.message || 'Gagal memuat data redaksi');
                }
            } catch (error) {
                console.error('Error loading redaksi data:', error);
                showErrorState('Terjadi kesalahan saat memuat data: ' + error.message);
            } finally {
                if (loadingState) {
                    loadingState.style.display = 'none';
                }
            }
        }

        // Function to display redaksi data dengan pengelompokan kategori
        function displayRedaksiData(redaksiData) {
            const redaksiList = document.getElementById('redaksi-list');
            redaksiList.innerHTML = '';

            // Check if data is empty
            if (Object.keys(redaksiData).length === 0) {
                showEmptyState('Belum ada data redaksi');
                return;
            }

            // Loop through each category
            Object.keys(redaksiData).forEach(kategori => {
                const persons = redaksiData[kategori];
                
                // Skip empty categories
                if (persons.length === 0) return;

                // Create category section
                const categorySection = document.createElement('div');
                categorySection.className = 'category-section';
                
                // Create category title
                const categoryTitle = document.createElement('h3');
                categoryTitle.className = 'category-title';
                categoryTitle.innerHTML = `<i class="fas fa-users"></i> ${kategori}`;
                categorySection.appendChild(categoryTitle);

                // Create redaksi items for each person in the category
                persons.forEach(person => {
                    const redaksiItem = document.createElement('div');
                    redaksiItem.className = 'redaksi-item';
                    
                    redaksiItem.innerHTML = `
                        <div class="redaksi-role">${escapeHtml(person.jabatan)}</div>
                        <div class="redaksi-names">
                            <div class="redaksi-name">
                                ${escapeHtml(person.nama)}
                                ${person.keterangan ? 
                                    `<div class="redaksi-keterangan">${escapeHtml(person.keterangan)}</div>` : 
                                    ''
                                }
                            </div>
                        </div>
                    `;
                    
                    categorySection.appendChild(redaksiItem);
                });
                
                redaksiList.appendChild(categorySection);
            });

            // If no data found after processing
            if (redaksiList.children.length === 0) {
                showEmptyState('Tidak ada data redaksi yang aktif');
            }
        }

        // Function to show empty state
        function showEmptyState(message) {
            const redaksiList = document.getElementById('redaksi-list');
            redaksiList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h3>${escapeHtml(message)}</h3>
                    <p>Data akan ditampilkan di sini ketika tersedia</p>
                </div>
            `;
        }

        // Function to show error state
        function showErrorState(message) {
            const redaksiList = document.getElementById('redaksi-list');
            const loadingState = document.getElementById('loading-state');
            
            if (loadingState) {
                loadingState.style.display = 'none';
            }
            
            redaksiList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Terjadi Kesalahan</h3>
                    <p>${escapeHtml(message)}</p>
                    <button onclick="loadRedaksiData()" style="margin-top: 1rem; padding: 0.5rem 1rem; background: var(--blue-primary); color: white; border: none; border-radius: 4px; cursor: pointer;">
                        <i class="fas fa-redo"></i> Coba Lagi
                    </button>
                </div>
            `;
        }

        // Utility function to escape HTML
        function escapeHtml(unsafe) {
            if (!unsafe) return '';
            return unsafe
                .toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Enhanced navigation scroll functionality
document.addEventListener('DOMContentLoaded', function() {
    const navMenu = document.querySelector('.nav-menu');
    const navContainer = document.querySelector('.nav-container');
    const leftIndicator = document.querySelector('.scroll-indicator.left');
    const rightIndicator = document.querySelector('.scroll-indicator.right');
    
    if (navMenu && navContainer) {
        // Tambahkan wrapper jika belum ada
        if (!navMenu.parentElement.classList.contains('nav-menu-wrapper')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'nav-menu-wrapper';
            navMenu.parentNode.insertBefore(wrapper, navMenu);
            wrapper.appendChild(navMenu);
            
            // Tambahkan scroll indicators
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
        
        // Fungsi untuk update scroll indicators
        function updateScrollIndicators() {
            const scrollLeft = navMenu.scrollLeft;
            const scrollWidth = navMenu.scrollWidth;
            const clientWidth = navMenu.clientWidth;
            
            // Tampilkan/sembunyikan indicator kiri
            if (scrollLeft > 10) {
                indicators.left.classList.add('visible');
            } else {
                indicators.left.classList.remove('visible');
            }
            
            // Tampilkan/sembunyikan indicator kanan
            if (scrollLeft < scrollWidth - clientWidth - 10) {
                indicators.right.classList.add('visible');
            } else {
                indicators.right.classList.remove('visible');
            }
        }
        
        // Smooth scroll dengan klik indicator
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
        
        // Enhanced drag scroll functionality
        let isDown = false;
        let startX;
        let scrollLeft;
        let velocity = 0;
        let lastX = 0;
        let animationFrame;
        let lastTime = 0;
        
        // Mouse events
        navMenu.addEventListener('mousedown', (e) => {
            isDown = true;
            navMenu.classList.add('grabbing');
            startX = e.pageX - navMenu.offsetLeft;
            scrollLeft = navMenu.scrollLeft;
            lastX = e.pageX;
            lastTime = performance.now();
            
            // Cancel momentum scrolling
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
            const walk = (x - startX) * 1.5; // Scroll speed multiplier
            navMenu.scrollLeft = scrollLeft - walk;
            
            // Calculate velocity for momentum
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
        
        // Momentum scrolling
        function startMomentumScroll() {
            cancelAnimationFrame(animationFrame);
            
            function momentumScroll() {
                if (Math.abs(velocity) > 0.01) {
                    navMenu.scrollLeft -= velocity * 16; // Adjust momentum strength
                    velocity *= 0.95; // Friction
                    animationFrame = requestAnimationFrame(momentumScroll);
                } else {
                    velocity = 0;
                }
                updateScrollIndicators();
            }
            
            animationFrame = requestAnimationFrame(momentumScroll);
        }
        
        // Mouse wheel horizontal scroll dengan easing
        navMenu.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = Math.max(-1, Math.min(1, (e.deltaY || -e.detail)));
            
            navMenu.scrollBy({
                left: delta * 60,
                behavior: 'smooth'
            });
            
            // Update indicators setelah scroll
            setTimeout(updateScrollIndicators, 300);
        }, { passive: false });
        
        // Update indicators on scroll
        navMenu.addEventListener('scroll', updateScrollIndicators);
        
        // Check on load and resize
        function checkScrollability() {
            if (navMenu.scrollWidth > navMenu.clientWidth) {
                navContainer.classList.add('scrollable');
                // Initial check untuk indicators
                setTimeout(updateScrollIndicators, 100);
            } else {
                navContainer.classList.remove('scrollable');
                indicators.left.classList.remove('visible');
                indicators.right.classList.remove('visible');
            }
        }
        
        checkScrollability();
        window.addEventListener('resize', checkScrollability);
        
        // Inisialisasi indicators
        updateScrollIndicators();
    }
});
    </script>
</body>
</html>