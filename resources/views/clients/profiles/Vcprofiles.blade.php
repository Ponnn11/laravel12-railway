<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 @vite (['resources/css/vprofiles.css', 'resources/css/vstyle.css', 'resources/js/vprofiles.js'])
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
</head>
<body class="">


@include('clients.layouts.partials.header')
@include('clients.layouts.partials.sidebar')

    <!-- Main Content -->
    <main class="main-content">
        <div class="content">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1 class="page-title">Profil Admin</h1>
                    <p class="page-subtitle">Kelola informasi profil dan akun Anda</p>
                </div>
                <div>
                    <button id="edit-profile-btn" class="btn btn-primary">
                        <i class="fas fa-edit btn-icon"></i>
                        Edit Profil
                    </button>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="profile-layout">
                <!-- Left Column - Profile Info -->
                <div>
                    <div class="profile-card">
                        <!-- Profile Photo -->
                        <div class="profile-avatar-section">
                            <div style="position: relative;">
                                <img src="{{ $client->avatar ? asset('storage/' . $client->avatar) : 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80' }}"
     alt="Profile Photo" class="profile-avatar">
                            </div>
                            <h2 class="profile-name">{{ $client->name }}</h2>
<span class="profile-badge">
    <i class="fas fa-shield-alt profile-badge-icon"></i> {{ $client->is_admin ? 'Administrator' : 'Client' }}
</span>
                        </div>
                        
                        <!-- Profile Stats -->
                        <div class="profile-stats">
                            <div class="profile-stat">
                                <div class="profile-stat-content">
                                    <span class="profile-stat-label">Berita Diterbitkan</span>
                                    <span class="profile-stat-value">37</span>
                                </div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-content">
                                    <span class="profile-stat-label">Bergabung Sejak</span>
                                   <span class="profile-stat-value" style="color: #918700ff; font-size: 14px;">
    {{ \Carbon\Carbon::parse($client->created_at)->translatedFormat('M Y') }}
</span>
                                </div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-content">
                                    <span class="profile-stat-label">Status</span>
                                    <span class="profile-stat-value" style="color: #10b981; font-size: 14px;">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Profile Details -->
                <div>
                    <div class="profile-details">
                        <!-- Tabs -->
                        <div class="profile-tabs">
                            <div class="profile-tab active" data-tab="info">
                                <i class="fas fa-info-circle profile-tab-icon"></i> Informasi Pribadi
                            </div>
                            <div class="profile-tab" data-tab="account">
                                <i class="fas fa-user-shield profile-tab-icon"></i> Akun & Keamanan
                            </div>
                            <div class="profile-tab" data-tab="activity">
                                <i class="fas fa-history profile-tab-icon"></i> Aktivitas
                            </div>
                        </div>
                        
                        <!-- Tab Content -->
                        <div class="profile-tab-content">
                            <!-- Info Tab -->
                            <div id="info-tab" class="tab-content">
                                <h3 class="tab-title">Informasi Pribadi</h3>
                                <div class="info-grid">
                                    <div class="info-item">
                                    <label class="info-label">Nama Lengkap</label>
                                    <p class="info-value">{{ $client->name }}</p>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Email</label>
                                    <p class="info-value">{{ $client->email }}</p>
                                </div>
                                    <div class="info-item">
                                        <label class="info-label">No. Telepon</label>
                                        <p class="info-value">{{ $client->phone }}</p>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Jabatan</label>
                                        <p class="info-value">{{ $client->position }}</p>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Alamat</label>
                                    <p class="info-value">{{ $client->address }}</p>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Tentang Saya</label>
                                    <p class="info-value">{{ $client->about }}</p>
                                </div>
                            </div>
                            
                            <!-- Account Tab -->
                            <div id="account-tab" class="tab-content hidden">
                                <h3 class="tab-title">Akun & Keamanan</h3>
                                <div class="info-item">
                                    <label class="info-label">Username</label>
                                    <p class="info-value">{{ $client->name }}</p>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Peran</label>
                                    <p class="info-value">{{ $client->position }}</p>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Status Akun</label>
                                    <p class="info-value" style="color: #10b981; font-weight: 500;">Aktif</p>
                                </div>
                                 @php
if (!function_exists('passwordLastChanged')) {
    function passwordLastChanged(\App\Models\Client $client): string {
        $when = cache("pwd_chg_{$client->id}") ?? $client->updated_at;
        return $when->diffForHumans();
    }
}
@endphp
                                <div style="padding-top: 16px;">
                                    <h4 style="font-size: 16px; font-weight: 600; color: #3b82f6; margin-bottom: 8px;">Keamanan</h4>
                                    <div class="security-item">
                                        <div class="security-info">
                                            <p class="security-title">Kata Sandi</p>
                                            <p class="security-description">
                                                Terakhir diubah {{ passwordLastChanged(auth('client')->user()) }}
                                            </p>
                                        </div>
                                        <span class="security-action">Ubah</span>
                                    </div>
                                    {{-- 
                                    <div class="security-item">
                                        <div class="security-info">
                                            <p class="security-title">Autentikasi Dua Faktor</p>
                                            <p class="security-description">Tidak aktif</p>
                                        </div>
                                        <span class="security-action">Aktifkan</span>
                                    </div>--}}
                                </div>
                            </div>
                            
                            <!-- Activity Tab -->
                            <div id="activity-tab" class="tab-content hidden">
                                <h3 class="tab-title">Aktivitas Terbaru</h3>
                                <div class="activity-item">
                                    <div class="activity-icon green">
                                        <i class="fas fa-check" style="font-size: 12px;"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">Berita "Donor Darah PMI Banten" telah diterbitkan</p>
                                        <p class="activity-time">2 jam yang lalu</p>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="activity-icon blue">
                                        <i class="fas fa-edit" style="font-size: 12px;"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">Berita "Pelatihan Pertolongan Pertama" dalam draft</p>
                                        <p class="activity-time">5 jam yang lalu</p>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="activity-icon yellow">
                                        <i class="fas fa-user" style="font-size: 12px;"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">Pengguna baru "Budi Santoso" ditambahkan</p>
                                        <p class="activity-time">1 hari yang lalu</p>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="activity-icon purple">
                                        <i class="fas fa-cog" style="font-size: 12px;"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">Pengaturan sistem diperbarui</p>
                                        <p class="activity-time">2 hari yang lalu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<!-- Edit Profile Modal -->
<div id="edit-profile-modal" class="modal">
    <div class="modal-content">
        <div style="margin-bottom: 16px;">
            <h3 class="modal-title">Edit Profil</h3>
            <p class="modal-text">Perbarui informasi profil Anda</p>
        </div>

        <form id="edit-profile-form" action="{{ route('clients.profiles.vcprofiles.index') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Avatar -->
            <div class="form-group">
                <label for="avatar" class="form-label">Avatar</label>
                <input type="file" id="avatar" name="avatar" class="form-input" accept="image/*">
                @if($client->avatar)
                    <div style="margin-top: 8px;">
                        <img src="{{ asset('storage/' . $client->avatar) }}" alt="Avatar" width="100" style="border-radius: 8px;">
                    </div>
                @endif
            </div>

            <!-- Nama -->
            <div class="form-group">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}" class="form-input" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" class="form-input" required>
            </div>

            <!-- No Telepon -->
            <div class="form-group">
                <label for="phone" class="form-label">No. Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $client->phone) }}" class="form-input">
            </div>

            <!-- Jabatan -->
            <div class="form-group">
                <label for="position" class="form-label">Jabatan</label>
                <input type="text" id="position" name="position" value="{{ old('position', $client->position) }}" class="form-input"
                    @if($client->position !== 'Administrator') readonly @endif>
            </div>
            @if($client->position !== 'Administrator')
<small class="form-text text-muted">Hanya Administrator yang dapat mengubah jabatan.</small>
@endif

            <!-- Alamat -->
            <div class="form-group">
                <label for="address" class="form-label">Alamat</label>
                <textarea id="address" name="address" rows="2" class="form-input">{{ old('address', $client->address) }}</textarea>
            </div>

            <!-- Tentang Saya -->
            <div class="form-group">
                <label for="about" class="form-label">Tentang Saya</label>
                <textarea id="about" name="about" rows="3" class="form-input">{{ old('about', $client->about) }}</textarea>
            </div>

            <!-- Password (opsional) -->
            <div class="form-group">
                <label for="password" class="form-label">Password Baru <small>(kosongkan jika tidak diubah)</small></label>
                <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password">
            </div>

            <!-- Tombol Aksi -->
            <div class="form-actions">
                <button type="button" id="cancel-edit" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

    <!-- Logout Confirmation Modal -->
    <div id="logout-modal" class="modal">
        <div class="modal-content">
            <div style="margin-bottom: 16px;">
                <h3 class="modal-title">Konfirmasi Logout</h3>
                <p class="modal-text">Apakah Anda yakin ingin keluar dari sistem?</p>
            </div>
            <div class="form-actions">
                <button id="cancel-logout" class="btn btn-secondary">
                    Batal
                </button>
                <button id="confirm-logout" class="btn btn-danger">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast success hidden">
        <div class="toast-icon">
            <i class="fas fa-check"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Berhasil</div>
            <div class="toast-message">Profil berhasil diperbarui</div>
        </div>
        <button class="toast-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="toast-progress"></div>
    </div>

    <!-- Mobile overlay -->
    <div id="mobile-overlay" class="mobile-overlay hidden"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dark mode toggle functionality
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            const storedDarkMode = localStorage.getItem('dark_mode');
            
            if (storedDarkMode === '1') {
                darkModeToggle.checked = true;
                document.body.classList.add('dark-mode');
            } else {
                darkModeToggle.checked = false;
                document.body.classList.remove('dark-mode');
            }
            
            darkModeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.body.classList.add('dark-mode');
                    localStorage.setItem('dark_mode', '1');
                } else {
                    document.body.classList.remove('dark-mode');
                    localStorage.setItem('dark_mode', '0');
                }
            });
            
            // Sidebar toggle functionality
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            const mobileMenuButton = document.querySelector('.mobile-menu-button');
            const mobileOverlay = document.getElementById('mobile-overlay');
            const logoutButton = document.getElementById('logout-button');
            const logoutModal = document.getElementById('logout-modal');
            const cancelLogout = document.getElementById('cancel-logout');
            const confirmLogout = document.getElementById('confirm-logout');
            
            // Check if sidebar state is stored in localStorage
            const storedSidebarState = localStorage.getItem('sidebar_collapsed');
            let sidebarExpanded = storedSidebarState !== 'true';
            
            // Apply initial sidebar state
            if (!sidebarExpanded) {
                collapseSidebar();
            }
            
            // Toggle sidebar on desktop
            sidebarToggle.addEventListener('click', function() {
                sidebarExpanded = !sidebarExpanded;
                localStorage.setItem('sidebar_collapsed', !sidebarExpanded);
                
                if (sidebarExpanded) {
                    expandSidebar();
                } else {
                    collapseSidebar();
                }
            });
            
            // Toggle mobile menu
            mobileMenuButton.addEventListener('click', function() {
                sidebar.classList.toggle('mobile-open');
                mobileOverlay.classList.toggle('hidden');
            });
            
            // Close mobile menu when clicking overlay
            mobileOverlay.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                mobileOverlay.classList.add('hidden');
            });
            
            // User dropdown functionality
            const userMenuButton = document.querySelector('.user-menu-button');
            const userDropdown = document.querySelector('.user-dropdown-menu');
            
            userMenuButton.addEventListener('click', function() {
                userDropdown.style.display = userDropdown.style.display === 'block' ? 'none' : 'block';
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                    userDropdown.style.display = 'none';
                }
            });
            
            // Profile tabs functionality
            const profileTabs = document.querySelectorAll('.profile-tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            profileTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Remove active class from all tabs
                    profileTabs.forEach(t => t.classList.remove('active'));
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all tab contents
                    tabContents.forEach(content => content.classList.add('hidden'));
                    // Show selected tab content
                    document.getElementById(`${tabId}-tab`).classList.remove('hidden');
                });
            });
            
            // Edit profile modal functionality
            const editProfileBtn = document.getElementById('edit-profile-btn');
            const editProfileModal = document.getElementById('edit-profile-modal');
            const cancelEdit = document.getElementById('cancel-edit');
            const editProfileForm = document.getElementById('edit-profile-form');
            const toast = document.getElementById('toast');
            const toastClose = document.querySelector('.toast-close');
            
            editProfileBtn.addEventListener('click', function() {
                editProfileModal.style.display = 'flex';
            });
            
            cancelEdit.addEventListener('click', function() {
                editProfileModal.style.display = 'none';
            });
            
            editProfileForm.addEventListener('submit', function(e) {
                
                // Show success toast
                showToast('Profil berhasil diperbarui', 'success');
                
                // Close modal
                editProfileModal.style.display = 'none';
                
                @if(session('success'))
    showToast("{{ session('success') }}", 'success');
@endif
                // In a real application, you would send the form data to the server here
                // and update the profile information on the page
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
            
            // Toast functionality
            toastClose.addEventListener('click', function() {
                hideToast();
            });
            
            function showToast(message, type = 'success') {
                const toastMessage = toast.querySelector('.toast-message');
                toastMessage.textContent = message;
                
                // Set toast type
                toast.className = `toast ${type} hidden`;
                
                toast.classList.remove('hidden');
                setTimeout(function() {
                    toast.classList.add('show');
                }, 100);
                
                // Auto hide after 3 seconds
                setTimeout(function() {
                    hideToast();
                }, 3000);
            }
            
            function hideToast() {
                toast.classList.remove('show');
                setTimeout(function() {
                    toast.classList.add('hidden');
                }, 3000);
            }
            
            // Helper functions for sidebar
            function collapseSidebar() {
                sidebar.classList.remove('sidebar-expanded');
                sidebar.classList.add('collapsed');
                mainContent.classList.remove('content-expanded');
                mainContent.classList.add('collapsed');
                sidebarToggle.innerHTML = '<i class="fas fa-chevron-right"></i>';
            }
            
            function expandSidebar() {
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('sidebar-expanded');
                mainContent.classList.remove('collapsed');
                mainContent.classList.add('content-expanded');
                sidebarToggle.innerHTML = '<i class="fas fa-chevron-left"></i>';
            }
        });
    </script>
</body>
</html>