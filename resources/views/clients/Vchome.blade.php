<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    @vite (['resources/css/vstyle.css'])
</head>
<body class="">
    @include('clients.layouts.partials.sidebar')
    @include('clients.layouts.partials.header')
    <!-- Main Content -->
    <main id="main-content" class="main-content fade-in">
        <div class="content-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-content">
                    <div class="page-title-section">
                        <h1 class="page-title">Dashboard</h1>
                        <p class="page-subtitle">Selamat datang di Panel Admin PMI Banten</p>
                    </div>
                    <div class="page-action">
                        <a href="/clients/news/vnews" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Berita
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-card-blue">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="stat-info">
                            <p class="stat-label">Total Berita</p>
                            <p class="stat-value">42</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-green">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <p class="stat-label">Diterbitkan</p>
                            <p class="stat-value">37</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-yellow">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-yellow">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="stat-info">
                            <p class="stat-label">Draft</p>
                            <p class="stat-value">5</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-purple">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="stat-info">
                            <p class="stat-label">Total Dilihat</p>
                            <p class="stat-value">1.2K</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="activity-card">
                <h2 class="activity-title">Aktivitas Terbaru</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon activity-icon-green">
                            <i class="fas fa-check text-sm"></i>
                        </div>
                        <div class="activity-content">
                            <p class="activity-text">Berita "Donor Darah PMI Banten" telah diterbitkan</p>
                            <p class="activity-time">2 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon activity-icon-blue">
                            <i class="fas fa-edit text-sm"></i>
                        </div>
                        <div class="activity-content">
                            <p class="activity-text">Berita "Pelatihan Pertolongan Pertama" dalam draft</p>
                            <p class="activity-time">5 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon activity-icon-yellow">
                            <i class="fas fa-comment text-sm"></i>
                        </div>
                        <div class="activity-content">
                            <p class="activity-text">3 komentar baru pada berita "Kegiatan Sosial PMI"</p>
                            <p class="activity-time">1 hari yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="logout-modal" class="modal">
        <div class="modal-content-logout">
            <div class="mb-4">
                <h3 class="modal-title">Konfirmasi Logout</h3>
                <p class="modal-text">Apakah Anda yakin ingin keluar dari sistem?</p>
            </div>
            <div class="modal-actions">
                <button id="cancel-logout" class="btn-secondary">
                    Batal
                </button>
                <button id="confirm-logout" class="btn-danger">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>

    <div id="toast" class="toast success hidden">
        <div class="toast-icon">
            <i class="fas fa-check"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Berhasil Logout</div>
            <div class="toast-message">Anda telah berhasil keluar dari sistem. Sampai jumpa!</div>
        </div>
        <button class="toast-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="toast-progress"></div>
    </div>

    <div id="mobile-overlay" class="mobile-overlay"></div>
    <script>
                // DOM Elements
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const mainContent = document.getElementById('main-content');
        const userMenuButton = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown');
        const logoutButton = document.getElementById('logout-button');
        const logoutModal = document.getElementById('logout-modal');
        const cancelLogout = document.getElementById('cancel-logout');
        const confirmLogout = document.getElementById('confirm-logout');
        const toast = document.getElementById('toast');
        const mobileOverlay = document.getElementById('mobile-overlay');

        // Dark Mode Toggle
        darkModeToggle.addEventListener('change', function() {
            document.body.classList.toggle('dark-mode');
            // Save preference to localStorage
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('darkMode', 'enabled');
            } else {
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            darkModeToggle.checked = true;
        }

        // Mobile Menu Toggle
        mobileMenuButton.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            mobileOverlay.classList.toggle('show');
        });

        // Close sidebar when clicking on overlay
        mobileOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            mobileOverlay.classList.remove('show');
        });

        // Sidebar Toggle (Collapse/Expand)
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            
            // Change icon based on state
            const icon = sidebarToggle.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
            }
        });

        // User Dropdown Toggle
        userMenuButton.addEventListener('click', function() {
            userDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                userDropdown.classList.remove('show');
            }
        });

        // Simplified Logout Process
        logoutButton.addEventListener('click', function() {
            logoutModal.classList.add('show');
        });

        cancelLogout.addEventListener('click', function() {
            logoutModal.classList.remove('show');
        });

        confirmLogout.addEventListener('click', function() {
            logoutModal.classList.remove('show');
            
            // Show toast notification
            toast.classList.remove('hidden');
            toast.classList.add('show');
            
            // Reset progress bar animation
            const progressBar = toast.querySelector('.toast-progress');
            progressBar.style.animation = 'none';
            void progressBar.offsetWidth; // Trigger reflow
            progressBar.style.animation = 'progress 3s linear';
            
            // Perform logout - simplified approach
            setTimeout(function() {
                // Create a form to submit logout request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('logout') }}";
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = "{{ csrf_token() }}";
                form.appendChild(csrfToken);
                
                // Submit the form
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        });

        // Close toast
        const toastClose = toast.querySelector('.toast-close');
        toastClose.addEventListener('click', function() {
            toast.classList.remove('show');
            setTimeout(function() {
                toast.classList.add('hidden');
            }, 3000);
        });
    </script>
</body>
</html>