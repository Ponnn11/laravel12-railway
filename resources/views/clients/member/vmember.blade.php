<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite (['resources/css/vmember.css'])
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
                        <h1 class="page-title">
                            @if(auth('client')->user()->position === 'Administrator')
                                Data Client
                            @else
                                Profil Saya
                            @endif
                        </h1>
                        <p class="page-subtitle">
                            @if(auth('client')->user()->position === 'Administrator')
                                Kelola data client PMI Banten
                            @else
                                Kelola profil Anda
                            @endif
                        </p>
                    </div>
                    <div class="page-action">
                        @if(auth('client')->user()->position === 'Administrator')
                            <button id="add-client-btn" class="btn btn-primary">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Client
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Hanya untuk Administrator -->
            @if(auth('client')->user()->position === 'Administrator')
                @php
                    $total = $clients->count();
                    $admin = $clients->where('is_admin', true)->count();
                    $regular = $clients->where('is_admin', false)->count();
                    $deleted = $clients->whereNotNull('deleted_at')->count();
                @endphp

                <div class="stats-grid">
                    <div class="stat-card stat-card-blue">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-blue"><i class="fas fa-users"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Total Client</p>
                                <p class="stat-value">{{ $total }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card-green">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-green"><i class="fas fa-user-shield"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Admin</p>
                                <p class="stat-value">{{ $admin }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card-yellow">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-yellow"><i class="fas fa-user"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Client Regular</p>
                                <p class="stat-value">{{ $regular }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card-purple">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-purple"><i class="fas fa-archive"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Terhapus</p>
                                <p class="stat-value">{{ $deleted }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Clients Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">
                        @if(auth('client')->user()->position === 'Administrator')
                            Daftar Client
                        @else
                            Profil Saya
                        @endif
                    </h2>
                    @if(auth('client')->user()->position === 'Administrator')
                    <div class="table-actions">
                        <button class="btn btn-outline btn-sm" id="filter-btn">
                            <i class="fas fa-filter mr-2"></i>
                            Filter
                        </button>
                        <button class="btn btn-outline btn-sm" id="export-btn">
                            <i class="fas fa-download mr-2"></i>
                            Ekspor
                        </button>
                    </div>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="min-width: 200px;">Nama Client</th>
                                <th style="min-width: 180px;">Kontak</th>
                                @if(auth('client')->user()->position === 'Administrator')
                                <th style="min-width: 120px;">Posisi</th>
                                <th style="min-width: 120px;">Status Admin</th>
                                <th style="min-width: 120px;">Status Akun</th>
                                @endif
                                <th style="min-width: 140px;">Tanggal Dibuat</th>
                                @if(auth('client')->user()->position === 'Administrator')
                                <th style="min-width: 100px;">Aksi</th>
                                @else
                                <th style="min-width: 100px;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clients as $client)
                                <tr class="{{ $client->trashed() ? 'deleted-row' : '' }}">
                                    <td>
                                        <div class="client-name">
                                            <div class="client-avatar-name">
                                                @if($client->avatar)
                                                    <img src="{{ Storage::url($client->avatar) }}" alt="{{ $client->name }}" class="avatar-img">
                                                @else
                                                    <div class="avatar-placeholder">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong>{{ $client->name }}</strong>
                                                    @if($client->about)
                                                        <p class="client-about">{{ Str::limit($client->about, 40) }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <div class="email">{{ $client->email }}</div>
                                            @if($client->phone)
                                                <div class="phone">{{ $client->phone }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    @if(auth('client')->user()->position === 'Administrator')
                                    <td>
                                        @if($client->position)
                                            <span class="badge badge-info">
                                                {{ Str::limit($client->position, 20) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $client->is_admin ? 'success' : 'secondary' }}">
                                            {{ $client->is_admin ? 'Admin' : 'Regular' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($client->trashed())
                                            <span class="badge badge-danger">Terhapus</span>
                                        @else
                                            <span class="badge badge-success">Aktif</span>
                                        @endif
                                    </td>
                                    @endif
                                    <td>
                                        <span class="text-nowrap">{{ $client->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            @if(auth('client')->user()->position === 'Administrator')
                                                @if($client->trashed())
                                                    <button class="btn-icon btn-restore" 
                                                            data-id="{{ $client->id }}" 
                                                            data-name="{{ $client->name }}"
                                                            title="Pulihkan Client">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                @else
                                                    <button class="btn-icon btn-edit" 
                                                            data-id="{{ $client->id }}" 
                                                            data-name="{{ $client->name }}"
                                                            data-email="{{ $client->email }}"
                                                            data-phone="{{ $client->phone }}"
                                                            data-address="{{ $client->address }}"
                                                            data-position="{{ $client->position }}"
                                                            data-about="{{ $client->about }}"
                                                            data-is-admin="{{ $client->is_admin }}"
                                                            data-avatar="{{ $client->avatar ? Storage::url($client->avatar) : '' }}"
                                                            title="Edit Client">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn-icon btn-delete" 
                                                            data-id="{{ $client->id }}" 
                                                            data-name="{{ $client->name }}"
                                                            title="Hapus Client">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            @else
                                                <!-- Untuk non-Administrator, hanya tombol edit untuk profil sendiri -->
                                                <button class="btn-icon btn-edit" 
                                                        data-id="{{ $client->id }}" 
                                                        data-name="{{ $client->name }}"
                                                        data-email="{{ $client->email }}"
                                                        data-phone="{{ $client->phone }}"
                                                        data-address="{{ $client->address }}"
                                                        data-position="{{ $client->position }}"
                                                        data-about="{{ $client->about }}"
                                                        data-is-admin="{{ $client->is_admin }}"
                                                        data-avatar="{{ $client->avatar ? Storage::url($client->avatar) : '' }}"
                                                        title="Edit Profil">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth('client')->user()->position === 'Administrator' ? '7' : '4' }}" class="text-center empty-state-text">
                                        <i class="fas fa-users fa-2x mb-3 text-muted"></i>
                                        <p class="text-muted">
                                            @if(auth('client')->user()->position === 'Administrator')
                                                Belum ada client.
                                            @else
                                                Data profil tidak ditemukan.
                                            @endif
                                        </p>
                                        @if(auth('client')->user()->position === 'Administrator')
                                        <button id="add-client-empty" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Client Pertama
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    @if($clients->hasPages())
                        <div class="pagination">
                            <div class="pagination-info">
                                Menampilkan {{ $clients->firstItem() ?? 0 }}-{{ $clients->lastItem() ?? 0 }} dari {{ $clients->total() }} client
                            </div>
                            <div class="pagination-controls">
                                {{ $clients->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

           <!-- Recent Activity Section - Hanya untuk Administrator -->
@if(auth('client')->user()->position === 'Administrator')
<div class="activity-card">
    <h2 class="activity-title">Aktivitas Client Terbaru</h2>
    <div class="activity-list">
        @forelse($recentActivities as $activity)
            <div class="activity-item">
                <div class="activity-icon activity-icon-{{ $activity['color'] }}">
                    <i class="fas fa-{{ $activity['icon'] }} text-sm"></i>
                </div>
                <div class="activity-content">
                    <p class="activity-text">{{ $activity['text'] }}</p>
                    <p class="activity-time">
                        {{ $activity['time'] }}
                        @if(isset($activity['user']))
                            • oleh {{ $activity['user'] }}
                        @endif
                    </p>
                </div>
            </div>
        @empty
            <div class="activity-item">
                <div class="activity-content">
                    <p class="activity-text">Belum ada aktivitas client</p>
                    <p class="activity-time">Aktivitas akan tercatat otomatis saat ada perubahan data</p>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Refresh Activities Button -->
    <div class="activity-footer">
        <button onclick="window.location.reload()" class="btn btn-outline btn-sm">
            <i class="fas fa-sync-alt mr-2"></i>
            Refresh Aktivitas
        </button>
    </div>
</div>

@endif
{{-- Pastikan ini adalah penutup @if yang benar --}}
    <!-- Add/Edit Client Modal -->
    <div id="client-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Tambah Client Baru</h3>
                <button type="button" id="close-modal" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="client-form" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" name="client_id" id="client-id" value="">
                
                <!-- Avatar Preview Section -->
                <div class="form-group">
                    <label class="form-label">Preview Avatar</label>
                    <div class="avatar-preview-container">
                        <div class="avatar-preview">
                            <div id="avatar-placeholder-large" class="avatar-placeholder-large">
                                <i class="fas fa-user"></i>
                                <span>No Avatar</span>
                            </div>
                            <img id="avatar-preview-image" src="" alt="Avatar Preview" class="hidden">
                        </div>
                        <button type="button" id="remove-avatar" class="btn-danger btn-sm hidden">
                            <i class="fas fa-trash"></i> Hapus Avatar
                        </button>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="client-name" class="form-label">Nama Lengkap *</label>
                        <input type="text" id="client-name" name="name" class="form-input" required>
                        <span class="form-error" id="name-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="client-email" class="form-label">Email *</label>
                        <input type="email" id="client-email" name="email" class="form-input" required>
                        <span class="form-error" id="email-error"></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="client-password" class="form-label">Password *</label>
                        <input type="password" id="client-password" name="password" class="form-input">
                        <span class="form-error" id="password-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="client-password-confirmation" class="form-label">Konfirmasi Password *</label>
                        <input type="password" id="client-password-confirmation" name="password_confirmation" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="client-phone" class="form-label">Nomor Telepon</label>
                        <input type="tel" id="client-phone" name="phone" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="client-position" class="form-label">Posisi/Jabatan</label>
                        <input type="text" id="client-position" name="position" class="form-input"
                               {{ auth('client')->user()->position !== 'Administrator' ? 'disabled' : '' }}>
                        @if(auth('client')->user()->position !== 'Administrator')
                            <small class="form-help text-warning">Hanya Administrator yang dapat mengubah posisi</small>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label for="client-address" class="form-label">Alamat</label>
                    <textarea id="client-address" name="address" class="form-input form-textarea" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="client-about" class="form-label">Tentang</label>
                    <textarea id="client-about" name="about" class="form-input form-textarea" rows="2"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="client-avatar" class="form-label">Upload Avatar Baru</label>
                        <input type="file" id="client-avatar" name="avatar" class="form-input" accept="image/*">
                        <small class="form-help">Format: JPEG, PNG, JPG, GIF (Maks. 2MB)</small>
                    </div>

                    <div class="form-group">
                        <label for="client-is-admin" class="form-label">Status Admin</label>
                        <div class="checkbox-wrapper">
                            <input type="checkbox" id="client-is-admin" name="is_admin" value="1" class="form-checkbox"
                                   {{ auth('client')->user()->position !== 'Administrator' ? 'disabled' : '' }}>
                            <label for="client-is-admin" class="checkbox-label {{ auth('client')->user()->position !== 'Administrator' ? 'text-muted' : '' }}">
                                Jadikan sebagai Admin
                                @if(auth('client')->user()->position !== 'Administrator')
                                    <small class="text-warning">(Hanya Administrator yang dapat mengubah)</small>
                                @endif
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" id="cancel-form" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary" id="submit-btn">
                        <i class="fas fa-spinner fa-spin hidden" id="submit-spinner"></i>
                        <span id="submit-text">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Hapus Client</h3>
                <button type="button" class="modal-close" id="close-delete-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus client "<span id="delete-client-name"></span>"?</p>
                <p class="text-sm text-warning">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-actions">
                <button type="button" id="cancel-delete" class="btn-secondary">Batal</button>
                <button type="button" id="confirm-delete" class="btn-danger">
                    <i class="fas fa-spinner fa-spin hidden" id="delete-spinner"></i>
                    <span id="delete-text">Ya, Hapus</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Restore Confirmation Modal -->
    <div id="restore-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Pulihkan Client</h3>
                <button type="button" class="modal-close" id="close-restore-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin memulihkan client "<span id="restore-client-name"></span>"?</p>
            </div>
            <div class="modal-actions">
                <button type="button" id="cancel-restore" class="btn-secondary">Batal</button>
                <button type="button" id="confirm-restore" class="btn-primary">
                    <i class="fas fa-spinner fa-spin hidden" id="restore-spinner"></i>
                    <span id="restore-text">Ya, Pulihkan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Logout Modal -->
    <div id="logout-modal" class="modal">
        <div class="modal-content-logout">
            <div class="mb-4">
                <h3 class="modal-title">Konfirmasi Logout</h3>
                <p class="modal-text">Apakah Anda yakin ingin keluar dari sistem?</p>
            </div>
            <div class="modal-actions">
                <button id="cancel-logout" class="btn-secondary">Batal</button>
                <button id="confirm-logout" class="btn-danger">Ya, Keluar</button>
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
            <div class="toast-message" id="toast-message">Operasi berhasil dilakukan</div>
        </div>
        <button class="toast-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="toast-progress"></div>
    </div>

    <div id="mobile-overlay" class="mobile-overlay"></div>

    <script>
        // CSRF Token untuk AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const currentUserIsAdmin = {{ auth('client')->user()->position === 'Administrator' ? 'true' : 'false' }};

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
        
        // Client Management Elements
        const addClientBtn = document.getElementById('add-client-btn');
        const clientModal = document.getElementById('client-modal');
        const closeModal = document.getElementById('close-modal');
        const cancelForm = document.getElementById('cancel-form');
        const clientForm = document.getElementById('client-form');
        const modalTitle = document.getElementById('modal-title');
        const toastMessage = document.getElementById('toast-message');
        
        // Delete Modal Elements
        const deleteModal = document.getElementById('delete-modal');
        const closeDeleteModal = document.getElementById('close-delete-modal');
        const cancelDelete = document.getElementById('cancel-delete');
        const confirmDelete = document.getElementById('confirm-delete');
        const deleteClientName = document.getElementById('delete-client-name');

        // Restore Modal Elements
        const restoreModal = document.getElementById('restore-modal');
        const closeRestoreModal = document.getElementById('close-restore-modal');
        const cancelRestore = document.getElementById('cancel-restore');
        const confirmRestore = document.getElementById('confirm-restore');
        const restoreClientName = document.getElementById('restore-client-name');

        // Form Elements
        const clientIdInput = document.getElementById('client-id');
        const formMethodInput = document.getElementById('form-method');
        const submitBtn = document.getElementById('submit-btn');
        const submitSpinner = document.getElementById('submit-spinner');
        const submitText = document.getElementById('submit-text');

        // Avatar Elements
        const avatarInput = document.getElementById('client-avatar');
        const avatarPreview = document.getElementById('avatar-preview-image');
        const avatarPlaceholder = document.getElementById('avatar-placeholder-large');
        const removeAvatarBtn = document.getElementById('remove-avatar');
        let currentAvatarUrl = '';

        // Dark Mode Toggle
        darkModeToggle?.addEventListener('change', function() {
            document.body.classList.toggle('dark-mode');
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('darkMode', 'enabled');
            } else {
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            if (darkModeToggle) darkModeToggle.checked = true;
        }

        // Mobile Menu Toggle
        mobileMenuButton?.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            mobileOverlay.classList.toggle('show');
        });

        // Close sidebar when clicking on overlay
        mobileOverlay?.addEventListener('click', function() {
            sidebar.classList.remove('show');
            mobileOverlay.classList.remove('show');
        });

        // Sidebar Toggle (Collapse/Expand)
        sidebarToggle?.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            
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
        userMenuButton?.addEventListener('click', function() {
            userDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (userMenuButton && userDropdown && !userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                userDropdown.classList.remove('show');
            }
        });

        // Avatar Preview Functionality
        avatarInput?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file
                if (file.size > 2 * 1024 * 1024) {
                    showToast('Ukuran file maksimal 2MB', 'error');
                    this.value = '';
                    return;
                }

                // Validasi tipe file
                if (!file.type.match('image.*')) {
                    showToast('Hanya file gambar yang diizinkan', 'error');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('hidden');
                    avatarPlaceholder.classList.add('hidden');
                    removeAvatarBtn.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // Remove Avatar
        removeAvatarBtn?.addEventListener('click', function() {
            avatarInput.value = '';
            avatarPreview.src = '';
            avatarPreview.classList.add('hidden');
            avatarPlaceholder.classList.remove('hidden');
            removeAvatarBtn.classList.add('hidden');
            currentAvatarUrl = '';
        });

        // Reset avatar preview
        function resetAvatarPreview() {
            avatarInput.value = '';
            avatarPreview.src = '';
            avatarPreview.classList.add('hidden');
            avatarPlaceholder.classList.remove('hidden');
            removeAvatarBtn.classList.add('hidden');
            currentAvatarUrl = '';
        }

        // Client Modal Management
        addClientBtn?.addEventListener('click', function() {
            modalTitle.textContent = 'Tambah Client Baru';
            clientForm.reset();
            formMethodInput.value = 'POST';
            clientIdInput.value = '';
            
            // Reset avatar preview
            resetAvatarPreview();
            
            // Set password fields as required for new client
            document.getElementById('client-password').required = true;
            document.getElementById('client-password-confirmation').required = true;
            
            clientForm.action = "{{ route('clients.member.store') }}";
            clientModal.classList.add('show');
        });

        // Add client from empty state
        document.getElementById('add-client-empty')?.addEventListener('click', function() {
            addClientBtn.click();
        });

        closeModal?.addEventListener('click', function() {
            clientModal.classList.remove('show');
            resetAvatarPreview();
        });

        cancelForm?.addEventListener('click', function() {
            clientModal.classList.remove('show');
            resetAvatarPreview();
        });

        // Edit client buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const clientId = this.getAttribute('data-id');
                const clientName = this.getAttribute('data-name');
                const clientEmail = this.getAttribute('data-email');
                const clientPhone = this.getAttribute('data-phone');
                const clientAddress = this.getAttribute('data-address');
                const clientPosition = this.getAttribute('data-position');
                const clientAbout = this.getAttribute('data-about');
                const clientIsAdmin = this.getAttribute('data-is-admin');
                const clientAvatar = this.getAttribute('data-avatar');
                
                // Tentukan judul modal berdasarkan hak akses
                if (currentUserIsAdmin) {
                    modalTitle.textContent = 'Edit Client';
                } else {
                    modalTitle.textContent = 'Edit Profil Saya';
                }
                
                formMethodInput.value = 'PUT';
                clientIdInput.value = clientId;
                
                // Isi form dengan data client
                document.getElementById('client-name').value = clientName;
                document.getElementById('client-email').value = clientEmail;
                document.getElementById('client-phone').value = clientPhone || '';
                document.getElementById('client-address').value = clientAddress || '';
                document.getElementById('client-position').value = clientPosition || '';
                document.getElementById('client-about').value = clientAbout || '';
                document.getElementById('client-is-admin').checked = clientIsAdmin === '1';
                
                // Handle permission untuk form fields
                if (!currentUserIsAdmin) {
                    document.getElementById('client-position').disabled = true;
                    document.getElementById('client-is-admin').disabled = true;
                } else {
                    document.getElementById('client-position').disabled = false;
                    document.getElementById('client-is-admin').disabled = false;
                }
                
                // Handle avatar preview untuk edit
                if (clientAvatar) {
                    avatarPreview.src = clientAvatar;
                    avatarPreview.classList.remove('hidden');
                    avatarPlaceholder.classList.add('hidden');
                    removeAvatarBtn.classList.remove('hidden');
                    currentAvatarUrl = clientAvatar;
                } else {
                    resetAvatarPreview();
                }
                
                // Password tidak wajib untuk edit
                document.getElementById('client-password').required = false;
                document.getElementById('client-password-confirmation').required = false;
                
                clientForm.action = `/clients/member/${clientId}`;
                clientModal.classList.add('show');
            });
        });

        // Delete client buttons - hanya untuk Administrator
        if (currentUserIsAdmin) {
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function() {
                    const clientId = this.getAttribute('data-id');
                    const clientName = this.getAttribute('data-name');
                    
                    deleteClientName.textContent = clientName;
                    confirmDelete.setAttribute('data-id', clientId);
                    deleteModal.classList.add('show');
                });
            });

            // Restore client buttons - hanya untuk Administrator
            document.querySelectorAll('.btn-restore').forEach(button => {
                button.addEventListener('click', function() {
                    const clientId = this.getAttribute('data-id');
                    const clientName = this.getAttribute('data-name');
                    
                    restoreClientName.textContent = clientName;
                    confirmRestore.setAttribute('data-id', clientId);
                    restoreModal.classList.add('show');
                });
            });
        }

        // Delete Modal Handlers
        closeDeleteModal?.addEventListener('click', function() {
            deleteModal.classList.remove('show');
        });

        cancelDelete?.addEventListener('click', function() {
            deleteModal.classList.remove('show');
        });

        confirmDelete?.addEventListener('click', function() {
            const clientId = this.getAttribute('data-id');
            deleteClient(clientId);
        });

        // Restore Modal Handlers
        closeRestoreModal?.addEventListener('click', function() {
            restoreModal.classList.remove('show');
        });

        cancelRestore?.addEventListener('click', function() {
            restoreModal.classList.remove('show');
        });

        confirmRestore?.addEventListener('click', function() {
            const clientId = this.getAttribute('data-id');
            restoreClient(clientId);
        });

        // Client Form Submission
        clientForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Jika remove avatar ditekan dan sedang edit mode, tambahkan flag
            if (formMethodInput.value === 'PUT' && !currentAvatarUrl && avatarInput.value === '') {
                const formData = new FormData(this);
                formData.append('remove_avatar', 'true');
                submitClientForm(formData);
            } else {
                submitClientForm(new FormData(this));
            }
        });

        // Submit Client Form
        function submitClientForm(formData) {
            const method = formMethodInput.value;
            const url = clientForm.action;

            // Show loading state
            submitSpinner.classList.remove('hidden');
            submitText.textContent = 'Menyimpan...';
            submitBtn.disabled = true;

            fetch(url, {
                method: method === 'PUT' ? 'POST' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    clientModal.classList.remove('show');
                    resetAvatarPreview();
                    showToast(data.message || 'Client berhasil disimpan');
                    // Reload page after success
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                showToast(error.message, 'error');
            })
            .finally(() => {
                // Reset loading state
                submitSpinner.classList.add('hidden');
                submitText.textContent = 'Simpan';
                submitBtn.disabled = false;
            });
        }

        // Delete Client - hanya untuk Administrator
        function deleteClient(clientId) {
            const deleteSpinner = document.getElementById('delete-spinner');
            const deleteText = document.getElementById('delete-text');
            
            // Show loading state
            deleteSpinner.classList.remove('hidden');
            deleteText.textContent = 'Menghapus...';
            confirmDelete.disabled = true;

            fetch(`/clients/member/${clientId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    deleteModal.classList.remove('show');
                    showToast(data.message || 'Client berhasil dihapus');
                    // Reload page after success
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                showToast(error.message, 'error');
            })
            .finally(() => {
                // Reset loading state
                deleteSpinner.classList.add('hidden');
                deleteText.textContent = 'Ya, Hapus';
                confirmDelete.disabled = false;
            });
        }

        // Restore Client - hanya untuk Administrator
        function restoreClient(clientId) {
            const restoreSpinner = document.getElementById('restore-spinner');
            const restoreText = document.getElementById('restore-text');
            
            // Show loading state
            restoreSpinner.classList.remove('hidden');
            restoreText.textContent = 'Memulihkan...';
            confirmRestore.disabled = true;

            // Gunakan POST dengan _method PATCH
            fetch(`/clients/member/${clientId}/restore`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'PATCH'
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    restoreModal.classList.remove('show');
                    showToast(data.message || 'Client berhasil dipulihkan');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Restore error:', error);
                showToast(error.message || 'Terjadi kesalahan saat memulihkan', 'error');
            })
            .finally(() => {
                restoreSpinner.classList.add('hidden');
                restoreText.textContent = 'Ya, Pulihkan';
                confirmRestore.disabled = false;
            });
        }

        // Logout Process
        logoutButton?.addEventListener('click', function() {
            logoutModal.classList.add('show');
        });

        cancelLogout?.addEventListener('click', function() {
            logoutModal.classList.remove('show');
        });

        confirmLogout?.addEventListener('click', function() {
            logoutModal.classList.remove('show');
            
            // Show toast notification
            showToast('Anda telah berhasil keluar dari sistem. Sampai jumpa!');
            
            // Perform logout
            setTimeout(function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('logout') }}";
                
                const csrfTokenInput = document.createElement('input');
                csrfTokenInput.type = 'hidden';
                csrfTokenInput.name = '_token';
                csrfTokenInput.value = csrfToken;
                form.appendChild(csrfTokenInput);
                
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        });

        // Toast function
        function showToast(message, type = 'success') {
            toastMessage.textContent = message;
            toast.className = `toast ${type} show`;
            
            // Update toast styling based on type
            if (type === 'error') {
                toast.querySelector('.toast-icon').innerHTML = '<i class="fas fa-exclamation"></i>';
            } else if (type === 'warning') {
                toast.querySelector('.toast-icon').innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            } else {
                toast.querySelector('.toast-icon').innerHTML = '<i class="fas fa-check"></i>';
            }
            
            // Reset progress bar animation
            const progressBar = toast.querySelector('.toast-progress');
            progressBar.style.animation = 'none';
            void progressBar.offsetWidth;
            progressBar.style.animation = 'progress 3s linear';
            
            // Auto hide after 3 seconds
            setTimeout(function() {
                toast.classList.remove('show');
                setTimeout(function() {
                    toast.classList.add('hidden');
                }, 300);
            }, 3000);
        }

        // Close toast
        const toastClose = toast.querySelector('.toast-close');
        toastClose?.addEventListener('click', function() {
            toast.classList.remove('show');
            setTimeout(function() {
                toast.classList.add('hidden');
            }, 300);
        });

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target === clientModal) {
                clientModal.classList.remove('show');
                resetAvatarPreview();
            }
            if (event.target === deleteModal) {
                deleteModal.classList.remove('show');
            }
            if (event.target === restoreModal) {
                restoreModal.classList.remove('show');
            }
            if (event.target === logoutModal) {
                logoutModal.classList.remove('show');
            }
        });
    </script>
</body>
</html>