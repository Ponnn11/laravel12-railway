<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('PMIII.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite (['resources/css/vcategories.css'])
    <style>
        .subcategory-row {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
        }
        
        .subcategory-indicator {
            display: inline-block;
            width: 20px;
            height: 20px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
            margin-right: 8px;
        }
        
        .parent-category {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .category-type-badge {
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 12px;
            margin-left: 8px;
        }
        
        .type-category {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .type-subcategory {
            background: #f3e5f5;
            color: #7b1fa2;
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
                        <h1 class="page-title">Kategori & Sub Kategori Berita</h1>
                        <p class="page-subtitle">Kelola kategori dan sub kategori berita PMI Banten</p>
                    </div>
                    <div class="page-action">
                        <div class="btn-group">
                            <button id="add-category-btn" class="btn btn-primary">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Kategori
                            </button>
                            <button id="add-subcategory-btn" class="btn btn-success">
                                <i class="fas fa-layer-group mr-2"></i>
                                Tambah Sub Kategori
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            @php
                $total = $categories->count();
                $aktif = $categories->where('status', 'active')->count();
                $nonaktif = $categories->where('status', 'inactive')->count();
                $totalSubcategories = \App\Models\NewsCategory::whereNotNull('parent_id')->count();
            @endphp

            <div class="stats-grid">
                <div class="stat-card stat-card-blue">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-blue"><i class="fas fa-tags"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Total Kategori Utama</p>
                            <p class="stat-value">{{ $total }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-green">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-green"><i class="fas fa-layer-group"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Total Sub Kategori</p>
                            <p class="stat-value">{{ $totalSubcategories }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-yellow">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-yellow"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Kategori Aktif</p>
                            <p class="stat-value">{{ $aktif }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-purple">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-purple"><i class="fas fa-newspaper"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Berita Terkait</p>
                            <p class="stat-value">{{ $totalBerita ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Daftar Kategori & Sub Kategori</h2>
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
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Tipe</th>
                                <th>Jumlah Berita</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $cat)
                                <!-- Kategori Utama -->
                                <tr class="parent-category-row">
                                    <td>
                                        <div class="category-name">
                                            <strong>
                                                <i class="fas fa-folder text-warning mr-2"></i>
                                                {{ $cat->name }}
                                            </strong>
                                            @if($cat->description)
                                                <p class="category-description">{{ Str::limit($cat->description, 50) }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge type-category category-type-badge">Kategori Utama</span>
                                    </td>
                                    <td>
                                        <div class="news-counts">
                                            <span class="total-count">{{ $cat->total_news_including_subcategories ?? $cat->total_news ?? 0 }}</span>
                                            <div class="count-breakdown">
                                                <small class="text-success">Published: {{ $cat->published_news_including_subcategories ?? $cat->published_news ?? 0 }}</small>
                                                <small class="text-warning">Draft: {{ $cat->draft_news_including_subcategories ?? $cat->draft_news ?? 0 }}</small>
                                                <small class="text-secondary">Arsip: {{ $cat->archived_news_including_subcategories ?? $cat->archived_news ?? 0 }}</small>
                                                @if($cat->total_news_including_subcategories > $cat->total_news)
                                                    <small class="text-info">(Termasuk {{ $cat->total_news_including_subcategories - $cat->total_news }} dari sub kategori)</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $cat->status === 'active' ? 'success' : 'warning' }}">
                                            {{ $cat->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>{{ $cat->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-edit" 
                                                    data-id="{{ $cat->id }}" 
                                                    data-name="{{ $cat->name }}" 
                                                    data-description="{{ $cat->description }}" 
                                                    data-status="{{ $cat->status }}"
                                                    data-type="category"
                                                    title="Edit Kategori">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-delete" 
                                                    data-id="{{ $cat->id }}" 
                                                    data-name="{{ $cat->name }}"
                                                    title="Hapus Kategori"
                                                    @if($cat->total_news > 0 || $cat->subcategories_count > 0) disabled @endif>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <button class="btn-icon btn-status" 
                                                    data-id="{{ $cat->id }}" 
                                                    data-status="{{ $cat->status }}"
                                                    title="Toggle Status">
                                                <i class="fas fa-{{ $cat->status === 'active' ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Sub Kategori -->
                                @foreach($cat->subcategories as $subcat)
                                    <tr class="subcategory-row">
                                        <td>
                                            <div class="category-name">
                                                <strong>
                                                    <span class="subcategory-indicator">
                                                        <i class="fas fa-level-down-alt"></i>
                                                    </span>
                                                    {{ $subcat->name }}
                                                </strong>
                                                @if($subcat->description)
                                                    <p class="category-description">{{ Str::limit($subcat->description, 50) }}</p>
                                                @endif
                                                <small class="text-muted">
                                                    <i class="fas fa-level-up-alt fa-rotate-90 mr-1"></i>
                                                    Sub dari: {{ $cat->name }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge type-subcategory category-type-badge">Sub Kategori</span>
                                        </td>
                                        <td>
                                            <div class="news-counts">
                                                <span class="total-count">{{ $subcat->total_news ?? 0 }}</span>
                                                <div class="count-breakdown">
                                                    <small class="text-success">Published: {{ $subcat->published_news ?? 0 }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $subcat->status === 'active' ? 'success' : 'warning' }}">
                                                {{ $subcat->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td>{{ $subcat->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon btn-edit" 
                                                        data-id="{{ $subcat->id }}" 
                                                        data-name="{{ $subcat->name }}" 
                                                        data-description="{{ $subcat->description }}" 
                                                        data-status="{{ $subcat->status }}"
                                                        data-type="subcategory"
                                                        data-parent-id="{{ $cat->id }}"
                                                        title="Edit Sub Kategori">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-icon btn-delete" 
                                                        data-id="{{ $subcat->id }}" 
                                                        data-name="{{ $subcat->name }}"
                                                        title="Hapus Sub Kategori"
                                                        @if($subcat->total_news > 0) disabled @endif>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <button class="btn-icon btn-status" 
                                                        data-id="{{ $subcat->id }}" 
                                                        data-status="{{ $subcat->status }}"
                                                        title="Toggle Status">
                                                    <i class="fas fa-{{ $subcat->status === 'active' ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center empty-state-text">
                                        <i class="fas fa-tags fa-2x mb-3 text-muted"></i>
                                        <p>Belum ada kategori.</p>
                                        <button id="add-category-empty" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Kategori Pertama
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    @if($categories->hasPages())
                        <div class="pagination">
                            <div class="pagination-info">
                                Menampilkan {{ $categories->firstItem() ?? 0 }}-{{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
                            </div>
                            <div class="pagination-controls">
                                {{ $categories->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="activity-card">
                <h2 class="activity-title">Aktivitas Kategori Terbaru</h2>
                <div class="activity-list">
                    @forelse($recentActivities as $activity)
                        <div class="activity-item">
                            <div class="activity-icon activity-icon-{{ $activity['color'] }}">
                                <i class="fas fa-{{ $activity['icon'] }} text-sm"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">{{ $activity['text'] }}</p>
                                <p class="activity-time">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="activity-item">
                            <div class="activity-content">
                                <p class="activity-text">Tidak ada aktivitas terbaru</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <!-- Add/Edit Category Modal -->
    <div id="category-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Tambah Kategori Baru</h3>
                <button type="button" id="close-modal" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="category-form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" name="category_id" id="category-id" value="">
                <input type="hidden" name="type" id="category-type" value="category">
                
                <div class="form-group" id="parent-category-group" style="display: none;">
                    <label for="category-parent" class="form-label">Kategori Induk *</label>
                    <select id="category-parent" name="parent_id" class="form-input form-select">
                        <option value="">Pilih Kategori Induk</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="category-name" class="form-label">Nama Kategori *</label>
                    <input type="text" id="category-name" name="name" class="form-input" required>
                    <span class="form-error" id="name-error"></span>
                </div>

                <div class="form-group">
                    <label for="category-slug" class="form-label">Slug</label>
                    <input type="text" id="category-slug" name="slug" class="form-input" readonly>
                </div>

                <div class="form-group">
                    <label for="category-description" class="form-label">Deskripsi</label>
                    <textarea id="category-description" name="description" class="form-input form-textarea" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="category-status" class="form-label">Status *</label>
                    <select id="category-status" name="status" class="form-input form-select" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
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
                <h3>Hapus Kategori</h3>
                <button type="button" class="modal-close" id="close-delete-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus <span id="delete-category-type">kategori</span> "<span id="delete-category-name"></span>"?</p>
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
        
        // Category Management Elements
        const addCategoryBtn = document.getElementById('add-category-btn');
        const addSubcategoryBtn = document.getElementById('add-subcategory-btn');
        const categoryModal = document.getElementById('category-modal');
        const closeModal = document.getElementById('close-modal');
        const cancelForm = document.getElementById('cancel-form');
        const categoryForm = document.getElementById('category-form');
        const modalTitle = document.getElementById('modal-title');
        const toastMessage = document.getElementById('toast-message');
        
        // Delete Modal Elements
        const deleteModal = document.getElementById('delete-modal');
        const closeDeleteModal = document.getElementById('close-delete-modal');
        const cancelDelete = document.getElementById('cancel-delete');
        const confirmDelete = document.getElementById('confirm-delete');
        const deleteCategoryName = document.getElementById('delete-category-name');
        const deleteCategoryType = document.getElementById('delete-category-type');

        // Form Elements
        const categoryIdInput = document.getElementById('category-id');
        const formMethodInput = document.getElementById('form-method');
        const categoryTypeInput = document.getElementById('category-type');
        const categoryNameInput = document.getElementById('category-name');
        const categorySlugInput = document.getElementById('category-slug');
        const categoryDescriptionInput = document.getElementById('category-description');
        const categoryStatusInput = document.getElementById('category-status');
        const categoryParentInput = document.getElementById('category-parent');
        const parentCategoryGroup = document.getElementById('parent-category-group');
        const submitBtn = document.getElementById('submit-btn');
        const submitSpinner = document.getElementById('submit-spinner');
        const submitText = document.getElementById('submit-text');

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

        // Category Modal Management
        addCategoryBtn?.addEventListener('click', function() {
            modalTitle.textContent = 'Tambah Kategori Baru';
            categoryForm.reset();
            formMethodInput.value = 'POST';
            categoryIdInput.value = '';
            categoryTypeInput.value = 'category';
            parentCategoryGroup.style.display = 'none';
            categoryForm.action = "{{ route('clients.categories.store') }}";
            categoryModal.classList.add('show');
        });

        addSubcategoryBtn?.addEventListener('click', function() {
            modalTitle.textContent = 'Tambah Sub Kategori Baru';
            categoryForm.reset();
            formMethodInput.value = 'POST';
            categoryIdInput.value = '';
            categoryTypeInput.value = 'subcategory';
            parentCategoryGroup.style.display = 'block';
            categoryForm.action = "{{ route('clients.categories.store') }}";
            categoryModal.classList.add('show');
        });

        closeModal?.addEventListener('click', function() {
            categoryModal.classList.remove('show');
        });

        cancelForm?.addEventListener('click', function() {
            categoryModal.classList.remove('show');
        });

        // Edit category buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const categoryId = this.getAttribute('data-id');
                const categoryName = this.getAttribute('data-name');
                const categoryDescription = this.getAttribute('data-description');
                const categoryStatus = this.getAttribute('data-status');
                const categoryType = this.getAttribute('data-type');
                const parentId = this.getAttribute('data-parent-id');
                
                modalTitle.textContent = categoryType === 'subcategory' ? 'Edit Sub Kategori' : 'Edit Kategori';
                formMethodInput.value = 'PUT';
                categoryIdInput.value = categoryId;
                categoryTypeInput.value = categoryType;
                categoryNameInput.value = categoryName;
                categoryDescriptionInput.value = categoryDescription || '';
                categoryStatusInput.value = categoryStatus;
                
                // Show/hide parent category field
                if (categoryType === 'subcategory') {
                    parentCategoryGroup.style.display = 'block';
                    if (parentId) {
                        categoryParentInput.value = parentId;
                    }
                } else {
                    parentCategoryGroup.style.display = 'none';
                }
                
                // Generate slug from name
                generateSlug(categoryName);
                
                categoryForm.action = `/clients/categories/${categoryId}`;
                categoryModal.classList.add('show');
            });
        });

        // Delete category buttons
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const categoryId = this.getAttribute('data-id');
                const categoryName = this.getAttribute('data-name');
                const isSubcategory = this.closest('.subcategory-row') !== null;
                
                deleteCategoryName.textContent = categoryName;
                deleteCategoryType.textContent = isSubcategory ? 'sub kategori' : 'kategori';
                confirmDelete.setAttribute('data-id', categoryId);
                deleteModal.classList.add('show');
            });
        });

        // Delete Modal Handlers
        closeDeleteModal?.addEventListener('click', function() {
            deleteModal.classList.remove('show');
        });

        cancelDelete?.addEventListener('click', function() {
            deleteModal.classList.remove('show');
        });

        confirmDelete?.addEventListener('click', function() {
            const categoryId = this.getAttribute('data-id');
            deleteCategory(categoryId);
        });

        // Category Form Submission
        categoryForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            submitCategoryForm();
        });

        // Slug Generator
        categoryNameInput?.addEventListener('input', function() {
            generateSlug(this.value);
        });

        function generateSlug(text) {
            const slug = text
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            categorySlugInput.value = slug;
        }

        // Submit Category Form
        function submitCategoryForm() {
            const formData = new FormData(categoryForm);
            const method = formMethodInput.value;
            const url = categoryForm.action;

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
                    categoryModal.classList.remove('show');
                    showToast(data.message || 'Kategori berhasil disimpan');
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

        // Delete Category
        function deleteCategory(categoryId) {
            const deleteSpinner = document.getElementById('delete-spinner');
            const deleteText = document.getElementById('delete-text');
            
            // Show loading state
            deleteSpinner.classList.remove('hidden');
            deleteText.textContent = 'Menghapus...';
            confirmDelete.disabled = true;

            fetch(`/clients/categories/${categoryId}`, {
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
                    showToast(data.message || 'Kategori berhasil dihapus');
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
            if (event.target === categoryModal) {
                categoryModal.classList.remove('show');
            }
            if (event.target === deleteModal) {
                deleteModal.classList.remove('show');
            }
            if (event.target === logoutModal) {
                logoutModal.classList.remove('show');
            }
        });
    </script>
</body>
</html>