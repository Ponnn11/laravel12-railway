<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMI Banten - Palang Merah Indonesia Provinsi Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('PMIII.png') }}" type="image/png"/>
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
                    <img src="{{ asset('SuaraSahabat.png') }}" alt="Logo PMI Banten" width="40" height="40" loading="eager">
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
                    <div class="hero-content">
                        <h2>GAMBAR IKLAN DISINI</h2>
                    </div>
                </div>
            </a>
        </div>

        <div class="news-grid">
            <div>
                <div class="card">
                    <div class="aspect-ratio-container aspect-4x3 mb-4">
                        <a href="/kegiatan/pelatihan-pertolongan-pertama-untuk-relawan-baru">
                            <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Pelatihan Pertolongan Pertama untuk Relawan Baru" 
                                 loading="lazy">
                        </a>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <a href="/kegiatan" class="category-tag">Kegiatan</a>
                        <a href="/kegiatan/pelatihan-pertolongan-pertama-untuk-relawan-baru" class="news-link">
                        </a>
                    </div>
                    <a href="/kegiatan/pelatihan-pertolongan-pertama-untuk-relawan-baru">
                        <h2 class="news-title">
                            Pelatihan Pertolongan Pertama untuk 150 Relawan Baru PMI Banten
                        </h2>
                        <p class="news-meta">Selasa, 30 September 2025 | 13:52 WIB</p>
                    </a>
                </div>
                <div class="card">
                    <a href="/berita" class="category-tag">Berita</a>
                    <a href="/berita/pmi-banten-terima-bantuan-ambulance-dari-pemprov">
                        <h2 class="news-title">
                            PMI Banten Terima Bantuan 2 Unit Ambulance dari Pemprov Banten
                        </h2>
                        <p class="news-meta">Selasa, 30 September 2025 | 10:45 WIB</p>
                    </a>
                </div>

                <div class="card">
                    <a href="/pelayanan" class="category-tag">Pelayanan</a>
                    <a href="/pelayanan/pelayanan-donor-darah-keliling-di-kota-serang">
                        <h2 class="news-title">
                            Pelayanan Donor Darah Keliling di 5 Kecamatan Kota Serang
                        </h2>
                        <p class="news-meta">Senin, 29 September 2025 | 19:15 WIB</p>
                    </a>
                </div>
            </div>
            <div>
                <div class="card">
                    <div class="relative">
                        <a href="/berita" class="category-tag category-tag-yellow absolute top-3 left-3 z-10">Berita Utama</a>
                        <div class="aspect-ratio-container aspect-video mb-4">
                            <a href="/berita/pmi-banten-turunkan-tim-tanggap-darurat-banjir-bandang">
                                <img src="https://images.unsplash.com/photo-1582213782116-5d4bbceb06b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                     alt="PMI Banten Turunkan Tim Tanggap Darurat Banjir Bandang" 
                                     loading="eager">
                            </a>
                        </div>
                    </div>
                    <a href="/berita/pmi-banten-turunkan-tim-tanggap-darurat-banjir-bandang">
                        <h1 class="news-title" style="font-size: 20px;">
                            PMI Banten Turunkan Tim Tanggap Darurat Banjir Bandang di Pandeglang
                        </h1>
                        <p class="news-meta" style="font-size: 14px;">
                            Tim relawan PMI Banten memberikan bantuan darurat kepada 500 keluarga terdampak banjir bandang di Kecamatan Menes, Pandeglang.
                        </p>
                        <p class="news-meta">Rabu, 1 Oktober 2025 | 16:00 WIB</p>
                    </a>
                </div>

                <div class="flex-card">
                    <div class="flex-card-img">
                        <a href="/kegiatan/sosialisasi-kesiapsiagaan-bencana-di-sekolah-sekolah">
                            <img src="https://images.unsplash.com/photo-1532634922-8fe0b757fb13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Sosialisasi Kesiapsiagaan Bencana di Sekolah-sekolah" 
                                 loading="lazy">
                        </a>
                    </div>
                    <div class="flex-card-content">
                        <a href="/kegiatan" class="category-tag">Kegiatan</a>
                        <a href="/kegiatan/sosialisasi-kesiapsiagaan-bencana-di-sekolah-sekolah">
                            <h2 class="news-title">
                                Sosialisasi Kesiapsiagaan Bencana di 10 Sekolah Menengah Banten
                            </h2>
                            <p class="news-meta">Rabu, 1 Oktober 2025 | 15:30 WIB</p>
                        </a>
                    </div>
                </div>

                <div class="flex-card">
                    <div class="flex-card-img">
                        <a href="/pelayanan/penyaluran-bantuan-sembako-untuk-keluarga-prasejahtera">
                            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Penyaluran Bantuan Sembako untuk Keluarga Prasejahtera" 
                                 loading="lazy">
                        </a>
                    </div>
                    <div class="flex-card-content">
                        <a href="/pelayanan" class="category-tag">Pelayanan</a>
                        <a href="/pelayanan/penyaluran-bantuan-sembako-untuk-keluarga-prasejahtera">
                            <h2 class="news-title">
                                Penyaluran Bantuan Sembako untuk 300 Keluarga Prasejahtera di Kabupaten Lebak
                            </h2>
                            <p class="news-meta">Selasa, 30 September 2025 | 17:30 WIB</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Kegiatan Terpopuler</h2>
                <div class="section-divider"></div>
                <a href="/kegiatan" class="section-link">Lihat Semua</a>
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
                <a href="/kegiatan/pelatihan-pertolongan-pertama-untuk-relawan-baru" class="popular-item">
                    <span class="popular-number">1</span>
                    <p class="popular-text">
                        Pelatihan Pertolongan Pertama untuk 150 Relawan Baru PMI Banten
                    </p>
                </a>
                <a href="/kegiatan/sosialisasi-kesiapsiagaan-bencana-di-sekolah-sekolah" class="popular-item">
                    <span class="popular-number">2</span>
                    <p class="popular-text">
                        Sosialisasi Kesiapsiagaan Bencana di 10 Sekolah Menengah Banten
                    </p>
                </a>
                <a href="/kegiatan/penyaluran-bantuan-sembako-untuk-keluarga-prasejahtera" class="popular-item">
                    <span class="popular-number">3</span>
                    <p class="popular-text">
                        Penyaluran Bantuan Sembako untuk 300 Keluarga Prasejahtera di Kabupaten Lebak
                    </p>
                </a>
                <a href="/kegiatan/pelayanan-donor-darah-keliling-di-kota-serang" class="popular-item">
                    <span class="popular-number">4</span>
                    <p class="popular-text">
                        Pelayanan Donor Darah Keliling di 5 Kecamatan Kota Serang
                    </p>
                </a>
            </div>
            
            <div class="mt-4 text-center md-hidden">
                <a href="/kegiatan" class="mobile-link-button">
                    Lihat Semua Kegiatan
                </a>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Berita Terkini</h2>
                <div class="section-divider"></div>
                <a href="/berita" class="section-link">Lihat Semua</a>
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
                    <div class="flex-card">
                        <div class="flex-card-content">
                            <a href="/berita" class="category-tag">Berita</a>
                            <a href="/berita/pengukuhan-pengurus-pmi-banten-masa-bakti-2025-2030">
                                <h2 class="news-title">
                                    Pengukuhan Pengurus PMI Banten Masa Bakti 2025-2030
                                </h2>
                                <p class="news-meta">Rabu, 1 Oktober 2025 | 17:00 WIB</p>
                            </a>
                        </div>
                        <div class="flex-card-img ml-4">
                            <a href="/berita/pengukuhan-pengurus-pmi-banten-masa-bakti-2025-2030">
                                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                     alt="Pengukuhan Pengurus PMI Banten Masa Bakti 2025-2030" 
                                     loading="lazy">
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex-card">
                        <div class="flex-card-content">
                            <a href="/pelayanan" class="category-tag">Pelayanan</a>
                            <a href="/pelayanan/pelayanan-ambulance-24-jam-pmi-banten">
                                <h2 class="news-title">
                                    Pelayanan Ambulance 24 Jam PMI Banten Telah Menolong 1.200 Warga
                                </h2>
                                <p class="news-meta">Rabu, 1 Oktober 2025 | 16:30 WIB</p>
                            </a>
                        </div>
                        <div class="flex-card-img ml-4">
                            <a href="/pelayanan/pelayanan-ambulance-24-jam-pmi-banten">
                                <img src="https://images.unsplash.com/photo-1584467735871-8db9ac8d0eaa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                     alt="Pelayanan Ambulance 24 Jam PMI Banten" 
                                     loading="lazy">
                            </a>
                        </div>
                    </div>
                </div>
                
                <div>
                    <div class="flex-card">
                        <div class="flex-card-content">
                            <a href="/kegiatan" class="category-tag">Kegiatan</a>
                            <a href="/kegiatan/kerja-sama-pmi-banten-dengan-pt-jaya-konstruksi">
                                <h2 class="news-title">
                                    Kerja Sama PMI Banten dengan PT Jaya Konstruksi untuk Program CSR
                                </h2>
                                <p class="news-meta">Rabu, 1 Oktober 2025 | 10:30 WIB</p>
                            </a>
                        </div>
                        <div class="flex-card-img ml-4">
                            <a href="/kegiatan/kerja-sama-pmi-banten-dengan-pt-jaya-konstruksi">
                                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                     alt="Kerja Sama PMI Banten dengan PT Jaya Konstruksi" 
                                     loading="lazy">
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex-card">
                        <div class="flex-card-content">
                            <a href="/relawan" class="category-tag">Relawan</a>
                            <a href="/relawan/rekrutmen-relawan-pmi-banten-tahun-2025">
                                <h2 class="news-title">
                                    Rekrutmen 500 Relawan PMI Banten Tahun 2025 Dibuka
                                </h2>
                                <p class="news-meta">Rabu, 1 Oktober 2025 | 07:00 WIB</p>
                            </a>
                        </div>
                        <div class="flex-card-img ml-4">
                            <a href="/relawan/rekrutmen-relawan-pmi-banten-tahun-2025">
                                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                     alt="Rekrutmen Relawan PMI Banten Tahun 2025" 
                                     loading="lazy">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <a href="/allnews" class="link-button">
                    Lihat Semua Berita
                </a>
            </div>
        </section>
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
            
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('open');
            });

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