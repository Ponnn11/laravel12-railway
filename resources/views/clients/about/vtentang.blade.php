<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('PMIII.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite (['resources/css/vabout.css'])
    <style>
        /* Additional styles for responsive images in table */
        .image-thumbnail {
            max-width: 80px;
            max-height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
        }
        
        .about-image-preview {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        /* Dark mode adjustments */
        .dark-mode .image-thumbnail {
            border-color: #4a5568;
        }
        
        /* Mobile responsive adjustments */
        @media (max-width: 768px) {
            .image-thumbnail {
                max-width: 60px;
                max-height: 45px;
            }
        }
    </style>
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
                                Data Tentang
                            @else
                                Tentang Saya
                            @endif
                        </h1>
                        <p class="page-subtitle">
                            @if(auth('client')->user()->position === 'Administrator')
                                Kelola data tentang PMI Banten
                            @else
                                Kelola informasi tentang Anda
                            @endif
                        </p>
                    </div>
                    <div class="page-action">
                        <button id="add-about-btn" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Tentang
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Hanya untuk Administrator -->
            @if(auth('client')->user()->position === 'Administrator')
                <div class="stats-grid">
                    <div class="stat-card stat-card-blue">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-blue"><i class="fas fa-info-circle"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Total Tentang</p>
                                <p class="stat-value">{{ $stats['total'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card-green">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-green"><i class="fas fa-check-circle"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Aktif</p>
                                <p class="stat-value">{{ $stats['active'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card-yellow">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-yellow"><i class="fas fa-pause-circle"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Tidak Aktif</p>
                                <p class="stat-value">{{ $stats['inactive'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card-purple">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-purple"><i class="fas fa-archive"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Terhapus</p>
                                <p class="stat-value">{{ $stats['deleted'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- About Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">
                        @if(auth('client')->user()->position === 'Administrator')
                            Daftar Tentang
                        @else
                            Tentang Saya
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
                                <th style="min-width: 200px;">Judul</th>
                                <th style="min-width: 250px;">Deskripsi</th>
                                <th style="min-width: 100px;">Gambar</th>
                                @if(auth('client')->user()->position === 'Administrator')
                                <th style="min-width: 120px;">Pemilik</th>
                                <th style="min-width: 100px;">Status</th>
                                @endif
                                <th style="min-width: 140px;">Tanggal Dibuat</th>
                                <th style="min-width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($abouts as $about)
                                <tr class="{{ $about->trashed() ? 'deleted-row' : '' }}">
                                    <td>
                                        <div class="about-title">
                                            <strong>{{ $about->title }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="about-description">
                                            {{ Str::limit($about->description, 100) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($about->image)
                                            <div class="about-image-preview">
                                                <img src="{{ asset('storage/' . $about->image) }}" 
                                                     alt="{{ $about->title }}" 
                                                     class="image-thumbnail">
                                            </div>
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>
                                    @if(auth('client')->user()->position === 'Administrator')
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ $about->client->name }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($about->trashed())
                                            <span class="badge badge-danger">Terhapus</span>
                                        @else
                                            <span class="badge badge-{{ $about->is_active ? 'success' : 'warning' }}">
                                                {{ $about->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        @endif
                                    </td>
                                    @endif
                                    <td>
                                        <span class="text-nowrap">{{ $about->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            @if($about->trashed())
                                                @if(auth('client')->user()->position === 'Administrator')
                                                    <button class="btn-icon btn-restore" 
                                                            data-id="{{ $about->id }}" 
                                                            data-title="{{ $about->title }}"
                                                            title="Pulihkan Tentang">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                @endif
                                            @else
                                                <button class="btn-icon btn-edit" 
                                                        data-id="{{ $about->id }}" 
                                                        data-title="{{ $about->title }}"
                                                        data-description="{{ $about->description }}"
                                                        data-vision="{{ $about->vision }}"
                                                        data-mission="{{ $about->mission }}"
                                                        data-values="{{ $about->values }}"
                                                        data-image="{{ $about->image }}"
                                                        data-is-active="{{ $about->is_active }}"
                                                        title="Edit Tentang">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-icon btn-delete" 
                                                        data-id="{{ $about->id }}" 
                                                        data-title="{{ $about->title }}"
                                                        title="Hapus Tentang">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth('client')->user()->position === 'Administrator' ? '7' : '5' }}" class="text-center empty-state-text">
                                        <i class="fas fa-info-circle fa-2x mb-3 text-muted"></i>
                                        <p class="text-muted">
                                            @if(auth('client')->user()->position === 'Administrator')
                                                Belum ada data tentang.
                                            @else
                                                Belum ada data tentang untuk Anda.
                                            @endif
                                        </p>
                                        <button id="add-about-empty" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Data Pertama
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    @if($abouts->hasPages())
                        <div class="pagination">
                            <div class="pagination-info">
                                Menampilkan {{ $abouts->firstItem() ?? 0 }}-{{ $abouts->lastItem() ?? 0 }} dari {{ $abouts->total() }} data
                            </div>
                            <div class="pagination-controls">
                                {{ $abouts->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity Section - Hanya untuk Administrator -->
            @if(auth('client')->user()->position === 'Administrator')
            <div class="activity-card">
                <h2 class="activity-title">Aktivitas Tentang Terbaru</h2>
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
                                <p class="activity-text">Belum ada aktivitas tentang</p>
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

            <!-- Add/Edit About Modal -->
            <div id="about-modal" class="modal">
                <div class="modal-content modal-lg">
                    <div class="modal-header">
                        <h3 id="modal-title">Tambah Data Tentang Baru</h3>
                        <button type="button" id="close-modal" class="modal-close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form id="about-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="form-method" value="POST">
                        <input type="hidden" name="about_id" id="about-id" value="">
                        
                        <div class="form-group">
                            <label for="about-title" class="form-label">Judul *</label>
                            <input type="text" id="about-title" name="title" class="form-input" required>
                            <span class="form-error" id="title-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="about-description" class="form-label">Deskripsi</label>
                            <textarea id="about-description" name="description" class="form-input form-textarea" rows="3" placeholder="Deskripsi singkat tentang..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="about-vision" class="form-label">Visi</label>
                            <textarea id="about-vision" name="vision" class="form-input form-textarea" rows="2" placeholder="Visi..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="about-mission" class="form-label">Misi</label>
                            <textarea id="about-mission" name="mission" class="form-input form-textarea" rows="2" placeholder="Misi..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="about-values" class="form-label">Nilai-nilai</label>
                            <textarea id="about-values" name="values" class="form-input form-textarea" rows="2" placeholder="Nilai-nilai..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="about-image" class="form-label">Gambar</label>
                            <input type="file" id="about-image" name="image" class="form-input" accept="image/*">
                            <div id="image-preview" class="image-preview mt-2 hidden"></div>
                            <span class="form-help">Format: JPG, PNG, GIF. Maksimal: 2MB</span>
                        </div>

                        @if(auth('client')->user()->position === 'Administrator')
                        <div class="form-group">
                            <label for="about-is-active" class="form-label">Status</label>
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="about-is-active" name="is_active" value="1" class="form-checkbox" checked>
                                <label for="about-is-active" class="checkbox-label">
                                    Data Aktif
                                </label>
                            </div>
                        </div>
                        @endif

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
                        <h3>Hapus Data Tentang</h3>
                        <button type="button" class="modal-close" id="close-delete-modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus data tentang "<span id="delete-about-title"></span>"?</p>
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
                        <h3>Pulihkan Data Tentang</h3>
                        <button type="button" class="modal-close" id="close-restore-modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin memulihkan data tentang "<span id="restore-about-title"></span>"?</p>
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
                
                // About Management Elements
                const addAboutBtn = document.getElementById('add-about-btn');
                const aboutModal = document.getElementById('about-modal');
                const closeModal = document.getElementById('close-modal');
                const cancelForm = document.getElementById('cancel-form');
                const aboutForm = document.getElementById('about-form');
                const modalTitle = document.getElementById('modal-title');
                const toastMessage = document.getElementById('toast-message');
                
                // Delete Modal Elements
                const deleteModal = document.getElementById('delete-modal');
                const closeDeleteModal = document.getElementById('close-delete-modal');
                const cancelDelete = document.getElementById('cancel-delete');
                const confirmDelete = document.getElementById('confirm-delete');
                const deleteAboutTitle = document.getElementById('delete-about-title');

                // Restore Modal Elements
                const restoreModal = document.getElementById('restore-modal');
                const closeRestoreModal = document.getElementById('close-restore-modal');
                const cancelRestore = document.getElementById('cancel-restore');
                const confirmRestore = document.getElementById('confirm-restore');
                const restoreAboutTitle = document.getElementById('restore-about-title');

                // Form Elements
                const aboutIdInput = document.getElementById('about-id');
                const formMethodInput = document.getElementById('form-method');
                const submitBtn = document.getElementById('submit-btn');
                const submitSpinner = document.getElementById('submit-spinner');
                const submitText = document.getElementById('submit-text');
                const imageInput = document.getElementById('about-image');
                const imagePreview = document.getElementById('image-preview');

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

                // About Modal Management
                addAboutBtn?.addEventListener('click', function() {
                    modalTitle.textContent = 'Tambah Data Tentang Baru';
                    aboutForm.reset();
                    formMethodInput.value = 'POST';
                    aboutIdInput.value = '';
                    
                    // Reset status checkbox
                    document.getElementById('about-is-active').checked = true;
                    
                    // Clear image preview
                    imagePreview.classList.add('hidden');
                    imagePreview.innerHTML = '';
                    
                    aboutForm.action = "{{ route('clients.about.store') }}";
                    aboutModal.classList.add('show');
                });

                // Add about from empty state
                document.getElementById('add-about-empty')?.addEventListener('click', function() {
                    addAboutBtn.click();
                });

                closeModal?.addEventListener('click', function() {
                    aboutModal.classList.remove('show');
                });

                cancelForm?.addEventListener('click', function() {
                    aboutModal.classList.remove('show');
                });

                // Image preview
                imageInput?.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            imagePreview.innerHTML = `
                                <img src="${e.target.result}" alt="Preview" class="image-preview-img">
                                <p class="image-preview-text">Preview Gambar</p>
                            `;
                            imagePreview.classList.remove('hidden');
                        }
                        reader.readAsDataURL(file);
                    } else {
                        imagePreview.classList.add('hidden');
                        imagePreview.innerHTML = '';
                    }
                });

                // Edit about buttons
                document.querySelectorAll('.btn-edit').forEach(button => {
                    button.addEventListener('click', function() {
                        const aboutId = this.getAttribute('data-id');
                        const aboutTitle = this.getAttribute('data-title');
                        const aboutDescription = this.getAttribute('data-description');
                        const aboutVision = this.getAttribute('data-vision');
                        const aboutMission = this.getAttribute('data-mission');
                        const aboutValues = this.getAttribute('data-values');
                        const aboutImage = this.getAttribute('data-image');
                        const aboutIsActive = this.getAttribute('data-is-active');
                        
                        modalTitle.textContent = 'Edit Data Tentang';
                        formMethodInput.value = 'PUT';
                        aboutIdInput.value = aboutId;
                        
                        // Isi form dengan data about
                        document.getElementById('about-title').value = aboutTitle;
                        document.getElementById('about-description').value = aboutDescription || '';
                        document.getElementById('about-vision').value = aboutVision || '';
                        document.getElementById('about-mission').value = aboutMission || '';
                        document.getElementById('about-values').value = aboutValues || '';
                        document.getElementById('about-is-active').checked = aboutIsActive === '1';
                        
                        // Handle image preview for existing image
                        if (aboutImage) {
                            imagePreview.innerHTML = `
                                <img src="/storage/${aboutImage}" alt="Current Image" class="image-preview-img">
                                <p class="image-preview-text">Gambar Saat Ini</p>
                            `;
                            imagePreview.classList.remove('hidden');
                        } else {
                            imagePreview.classList.add('hidden');
                            imagePreview.innerHTML = '';
                        }
                        
                        aboutForm.action = `/clients/about/${aboutId}`;
                        aboutModal.classList.add('show');
                    });
                });

                // Delete about buttons
                document.querySelectorAll('.btn-delete').forEach(button => {
                    button.addEventListener('click', function() {
                        const aboutId = this.getAttribute('data-id');
                        const aboutTitle = this.getAttribute('data-title');
                        
                        deleteAboutTitle.textContent = aboutTitle;
                        confirmDelete.setAttribute('data-id', aboutId);
                        deleteModal.classList.add('show');
                    });
                });

                // Restore about buttons - hanya untuk Administrator
                if (currentUserIsAdmin) {
                    document.querySelectorAll('.btn-restore').forEach(button => {
                        button.addEventListener('click', function() {
                            const aboutId = this.getAttribute('data-id');
                            const aboutTitle = this.getAttribute('data-title');
                            
                            restoreAboutTitle.textContent = aboutTitle;
                            confirmRestore.setAttribute('data-id', aboutId);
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
                    const aboutId = this.getAttribute('data-id');
                    deleteAbout(aboutId);
                });

                // Restore Modal Handlers
                closeRestoreModal?.addEventListener('click', function() {
                    restoreModal.classList.remove('show');
                });

                cancelRestore?.addEventListener('click', function() {
                    restoreModal.classList.remove('show');
                });

                confirmRestore?.addEventListener('click', function() {
                    const aboutId = this.getAttribute('data-id');
                    restoreAbout(aboutId);
                });

                // About Form Submission
                aboutForm?.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitAboutForm(new FormData(this));
                });

                // Submit About Form
                function submitAboutForm(formData) {
                    const method = formMethodInput.value;
                    const url = aboutForm.action;

                    // Show loading state
                    submitSpinner.classList.remove('hidden');
                    submitText.textContent = 'Menyimpan...';
                    submitBtn.disabled = true;

                    // Tentukan URL berdasarkan method
                    let fetchUrl = url;
                    
                    if (method === 'PUT') {
                        fetchUrl = "{{ route('clients.about.update', ['about' => ':id']) }}".replace(':id', aboutIdInput.value);
                        // Untuk method PUT, kita perlu menggunakan POST dengan _method
                        formData.append('_method', 'PUT');
                    } else {
                        fetchUrl = "{{ route('clients.about.store') }}";
                    }

                    fetch(fetchUrl, {
                        method: 'POST', // Selalu gunakan POST karena Laravel form method spoofing
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            aboutModal.classList.remove('show');
                            showToast(data.message || 'Data tentang berhasil disimpan');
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

                // Delete About
                function deleteAbout(aboutId) {
                    const deleteSpinner = document.getElementById('delete-spinner');
                    const deleteText = document.getElementById('delete-text');
                    
                    // Show loading state
                    deleteSpinner.classList.remove('hidden');
                    deleteText.textContent = 'Menghapus...';
                    confirmDelete.disabled = true;

                    fetch(`/clients/about/${aboutId}`, {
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
                            showToast(data.message || 'Data tentang berhasil dihapus');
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

                // Restore About - hanya untuk Administrator
                function restoreAbout(aboutId) {
                    const restoreSpinner = document.getElementById('restore-spinner');
                    const restoreText = document.getElementById('restore-text');
                    
                    // Show loading state
                    restoreSpinner.classList.remove('hidden');
                    restoreText.textContent = 'Memulihkan...';
                    confirmRestore.disabled = true;

                    fetch(`/clients/about/${aboutId}/restore`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            restoreModal.classList.remove('show');
                            showToast(data.message || 'Data tentang berhasil dipulihkan');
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
                    if (event.target === aboutModal) {
                        aboutModal.classList.remove('show');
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