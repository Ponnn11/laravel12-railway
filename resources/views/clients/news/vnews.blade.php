<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tambahkan Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite (['resources/css/vnews.css'])

    <!-- Tambahkan CSS untuk font dan ukuran teks -->
    <style>
        :root {
            --font-family-primary: 'Inter', sans-serif;
            --font-family-secondary: 'Poppins', sans-serif;
            --font-size-small: 0.875rem;   /* 14px */
            --font-size-base: 1rem;        /* 16px */
            --font-size-medium: 1.125rem;  /* 18px */
            --font-size-large: 1.25rem;    /* 20px */
            --font-size-xl: 1.5rem;        /* 24px */
            --font-size-2xl: 1.75rem;      /* 28px */
            --font-size-3xl: 2rem;         /* 32px */
        }

        /* Font Family Classes */
        .font-primary { font-family: var(--font-family-primary); }
        .font-secondary { font-family: var(--font-family-secondary); }

        /* Font Size Classes */
        .text-xs { font-size: 0.75rem; }      /* 12px */
        .text-sm { font-size: var(--font-size-small); }
        .text-base { font-size: var(--font-size-base); }
        .text-lg { font-size: var(--font-size-medium); }
        .text-xl { font-size: var(--font-size-large); }
        .text-2xl { font-size: var(--font-size-xl); }
        .text-3xl { font-size: var(--font-size-2xl); }
        .text-4xl { font-size: var(--font-size-3xl); }

        /* Text Size Controls */
        .text-size-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 15px;
        }

        .text-size-btn {
            background: none;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #6b7280;
            transition: all 0.2s;
        }

        .text-size-btn:hover {
            background-color: #f3f4f6;
            color: #374151;
        }

        .text-size-btn.active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        /* Apply font family to body */
        body {
            font-family: var(--font-family-primary);
        }

        /* Apply font family to headings */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-family-secondary);
        }

        /* Dark mode adjustments */
        .dark-mode .text-size-btn {
            border-color: #4b5563;
            color: #9ca3af;
        }

        .dark-mode .text-size-btn:hover {
            background-color: #374151;
            color: #d1d5db;
        }

        .dark-mode .text-size-btn.active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        
    </style>
</head>
<body class="font-primary text-base">
    @include('clients.layouts.partials.sidebar')
    @include('clients.layouts.partials.header')
    
    <!-- Main Content -->
    <main id="main-content" class="main-content fade-in">
        <div class="content-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-content">
                    <div class="page-title-section">
                        <h1 class="page-title font-secondary">Manajemen Berita</h1>
                        <p class="page-subtitle">Kelola berita PMI Banten</p>
                    </div>
                    <div class="page-action">
                        <!-- Tambahkan kontrol ukuran teks di sini -->
                        <div class="text-size-controls">
                            <button class="text-size-btn" data-size="small" title="Teks Kecil">
                                <i class="fas fa-text-height"></i>
                            </button>
                            <button class="text-size-btn active" data-size="normal" title="Teks Normal">
                                <i class="fas fa-text-width"></i>
                            </button>
                            <button class="text-size-btn" data-size="large" title="Teks Besar">
                                <i class="fas fa-text-size"></i>
                            </button>
                        </div>
                        <button id="add-news-btn" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Berita
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-card-blue">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-blue"><i class="fas fa-newspaper"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Total Berita</p>
                            <p class="stat-value">{{ $totalNews }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-green">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-green"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Berita Published</p>
                            <p class="stat-value">{{ $publishedNews }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-yellow">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-yellow"><i class="fas fa-pause-circle"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Berita Draft</p>
                            <p class="stat-value">{{ $draftNews }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-purple">
                    <div class="stat-card-content">
                        <div class="stat-icon stat-icon-purple"><i class="fas fa-archive"></i></div>
                        <div class="stat-info">
                            <p class="stat-label">Berita Arsip</p>
                            <p class="stat-value">{{ $archivedNews }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- News Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title font-secondary">Daftar Berita</h2>
                    <div class="table-actions">
                        <input type="text" id="search-input" class="form-input search-input" placeholder="Cari judul berita...">
                        <select id="category-filter" class="form-input form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                @if($category->parent_id === null)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @foreach($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">&nbsp;&nbsp;↳ {{ $subcategory->name }}</option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                        <select id="status-filter" class="form-input form-select">
                            <option value="">Semua Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Arsip</option>
                        </select>
                        <input type="date" id="date-filter" class="form-input">
                        <button class="btn btn-outline btn-sm" id="apply-filter-btn">
                            <i class="fas fa-filter mr-2"></i> Terapkan
                        </button>
                    </div>
                </div>
                
                <!-- Table dengan wrapper responsive -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul Berita</th>
                                <th>Kategori</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Tanggal & Waktu Publikasi</th>
                                <th>Views</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($news as $item)
                                <tr>
                                    <td>
                                        <div class="news-title">
                                            <strong>{{ $item->title }}</strong>
                                            @if($item->featured_image)
                                                <i class="fas fa-image text-blue-500 ml-2" title="Memiliki gambar"></i>
                                            @endif
                                        </div>
                                        <small class="text-muted">{{ Str::limit($item->excerpt, 100) }}</small>
                                    </td>
                                    <td>
                                        @if($item->category->parent_id)
                                            <div class="category-info">
                                                <span class="badge type-subcategory category-type-badge">Sub</span>
                                                <span class="text-sm">{{ $item->category->name }}</span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-level-up-alt fa-rotate-90 mr-1"></i>
                                                    {{ $item->category->parent->name }}
                                                </small>
                                            </div>
                                        @else
                                            <span class="badge badge-outline type-category">{{ $item->category->name }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-sm">{{ $item->author }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $item->status === 'published' ? 'success' : ($item->status === 'draft' ? 'warning' : 'secondary') }}">
                                            {{ $item->status === 'published' ? 'Published' : ($item->status === 'draft' ? 'Draft' : 'Arsip') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($item->published_at)
                                            <div class="datetime-info">
                                                <div class="date-text">{{ $item->published_at->format('d M Y') }}</div>
                                                @if($item->times_at)
                                                    <div class="time-text">
                                                        <i class="fas fa-clock text-muted mr-1"></i>
                                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="views-count">{{ $item->views }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-edit" 
                                                    data-id="{{ $item->id }}" 
                                                    data-title="{{ $item->title }}" 
                                                    data-content="{{ $item->content }}"
                                                    data-excerpt="{{ $item->excerpt }}"
                                                    data-category_id="{{ $item->category_id }}"
                                                    data-status="{{ $item->status }}"
                                                    data-published_at="{{ $item->published_at ? $item->published_at->format('Y-m-d') : '' }}"
                                                    data-times_at="{{ $item->times_at ? \Carbon\Carbon::createFromFormat('H:i:s', $item->times_at)->format('H:i') : '' }}"
                                                    data-featured_image="{{ $item->featured_image }}"
                                                    data-author="{{ $item->author }}"
                                                    data-category_type="{{ $item->category->parent_id ? 'subcategory' : 'category' }}"
                                                    data-parent_category_id="{{ $item->category->parent_id ?? '' }}"
                                                    data-category_name="{{ $item->category->name }}"
                                                    data-parent_category_name="{{ $item->category->parent->name ?? '' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-status" data-id="{{ $item->id }}" data-status="{{ $item->status }}">
                                                <i class="fas fa-{{ $item->status === 'published' ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button class="btn-icon btn-delete" data-id="{{ $item->id }}" data-title="{{ $item->title }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center empty-state-text">
                                        <i class="fas fa-newspaper fa-2x mb-3 text-muted"></i>
                                        <p>Belum ada berita.</p>
                                        <button id="add-news-empty" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Berita Pertama
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($news->hasPages())
                    <div class="pagination">
                        <div class="pagination-info">
                            Menampilkan {{ $news->firstItem() ?? 0 }}-{{ $news->lastItem() ?? 0 }} dari {{ $news->total() }} berita
                        </div>
                        <div class="pagination-controls">
                            @if($news->onFirstPage())
                                <button class="pagination-btn" disabled>
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            @else
                                <a href="{{ $news->previousPageUrl() }}" class="pagination-btn">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @endif

                            @foreach(range(1, $news->lastPage()) as $page)
                                @if($page == $news->currentPage())
                                    <button class="pagination-btn active">{{ $page }}</button>
                                @else
                                    <a href="{{ $news->url($page) }}" class="pagination-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if($news->hasMorePages())
                                <a href="{{ $news->nextPageUrl() }}" class="pagination-btn">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            @else
                                <button class="pagination-btn" disabled>
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Add/Edit News Modal -->
    <div id="news-modal" class="modal">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h3 id="modal-title" class="font-secondary">Tambah Berita Baru</h3>
                <button type="button" id="close-modal" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="news-form" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" name="news_id" id="news-id" value="">
                <input type="hidden" name="category_id" id="final-category-id" value="">

                <div class="form-row">
                    <div class="form-group">
                        <label for="news-title" class="form-label">Judul Berita *</label>
                        <input type="text" id="news-title" name="title" class="form-input" required>
                        <span class="form-error" id="title-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="news-author" class="form-label">Author *</label>
                        <input type="text" id="news-author" name="author" class="form-input" required placeholder="Masukkan nama author">
                        <span class="form-error" id="author-error"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="news-slug" class="form-label">Slug</label>
                    <input type="text" id="news-slug" name="slug" class="form-input" readonly>
                </div>

                <div class="form-group">
                    <label for="news-excerpt" class="form-label">Ringkasan</label>
                    <textarea id="news-excerpt" name="excerpt" class="form-input form-textarea" rows="3" placeholder="Ringkasan singkat berita..."></textarea>
                </div>

                <div class="form-group">
                    <label for="news-content" class="form-label">Konten *</label>
                    <textarea id="news-content" name="content" class="form-input form-textarea" rows="10"></textarea>
                    <!-- Hapus atribut required dari textarea -->
                    <span class="form-error" id="content-error"></span>
                </div>

                <!-- Kategori Section -->
                <div class="form-row">
                    <!-- Kategori Utama -->
                    <div class="form-group category-column">
                        <label for="news-main-category" class="form-label">Kategori Utama *</label>
                        <select id="news-main-category" name="main_category_id" class="form-input form-select" required>
                            <option value="">Pilih Kategori Utama</option>
                            @foreach($categories as $category)
                                @if($category->parent_id === null)
                                    <option value="{{ $category->id }}" 
                                            data-has-subcategories="{{ $category->subcategories->count() > 0 ? 'true' : 'false' }}">
                                        {{ $category->name }}
                                        @if($category->subcategories->count() > 0)
                                            <small class="text-muted">({{ $category->subcategories->count() }} sub kategori)</small>
                                        @endif
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <div class="subcategory-info" id="main-category-info">
                            Pilih kategori utama untuk berita
                        </div>
                    </div>

                    <!-- Panah -->
                    <div class="hierarchy-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>

                    <!-- Sub Kategori -->
                    <div class="form-group category-column">
                        <label for="news-sub-category" class="form-label">Sub Kategori <small class="text-muted">(Opsional)</small></label>
                        <select id="news-sub-category" name="sub_category_id" class="form-input form-select">
                            <option value="">Pilih Sub Kategori</option>
                            <!-- Sub kategori akan di-load via JavaScript -->
                        </select>
                        <div class="subcategory-info" id="sub-category-info">
                            Pilih kategori utama terlebih dahulu
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="news-status" class="form-label">Status *</label>
                        <select id="news-status" name="status" class="form-input form-select" required>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Arsip</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="news-published-at" class="form-label">Tanggal Publikasi</label>
                        <input type="date" id="news-published-at" name="published_at" class="form-input">
                        <small class="text-muted">Hanya berlaku untuk status Published</small>
                    </div>

                    <div class="form-group">
                        <label for="news-times-at" class="form-label">Waktu Publikasi</label>
                        <input type="time" id="news-times-at" name="times_at" class="form-input">
                        <small class="text-muted">Hanya berlaku untuk status Published</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="news-featured-image" class="form-label">Gambar Utama</label>
                    <input type="file" id="news-featured-image" name="featured_image" class="form-input" accept="image/*">
                    
                    <!-- Image Preview untuk gambar baru -->
                    <div id="image-preview" class="image-preview hidden mt-2">
                        <p class="text-sm text-muted mb-1">Preview gambar baru:</p>
                        <img id="preview-image" src="" alt="Preview" class="preview-image">
                        <span id="image-name" class="image-name"></span>
                    </div>
                    
                    <!-- Current Image untuk gambar yang sudah ada -->
                    <div id="current-image" class="current-image hidden mt-2">
                        <p class="text-sm text-muted mb-1">Gambar saat ini:</p>
                        <img id="current-image-preview" src="" alt="Current Image" class="preview-image">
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
                <h3 class="font-secondary">Hapus Berita</h3>
                <button type="button" class="modal-close" id="close-delete-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus berita "<span id="delete-news-title"></span>"?</p>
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
        <div class="modal-content">
            <div class="mb-4">
                <h3 class="modal-title font-secondary">Konfirmasi Logout</h3>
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

    <!-- TinyMCE Script versi 8 -->
    <script src="https://cdn.tiny.cloud/1/9jfjlh2ez350j6gfbms3tbp0aev6eei5763n4uskkly2li0f/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
    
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
        const searchInput = document.getElementById('search-input');
        const categoryFilter = document.getElementById('category-filter');
        const statusFilter = document.getElementById('status-filter');
        const dateFilter = document.getElementById('date-filter');
        const applyFilterBtn = document.getElementById('apply-filter-btn');
        
        // News Management Elements
        const addNewsBtn = document.getElementById('add-news-btn');
        const addNewsEmptyBtn = document.getElementById('add-news-empty');
        const newsModal = document.getElementById('news-modal');
        const closeModal = document.getElementById('close-modal');
        const cancelForm = document.getElementById('cancel-form');
        const newsForm = document.getElementById('news-form');
        const modalTitle = document.getElementById('modal-title');
        const toastMessage = document.getElementById('toast-message');
        
        // Delete Modal Elements
        const deleteModal = document.getElementById('delete-modal');
        const closeDeleteModal = document.getElementById('close-delete-modal');
        const cancelDelete = document.getElementById('cancel-delete');
        const confirmDelete = document.getElementById('confirm-delete');
        const deleteNewsTitle = document.getElementById('delete-news-title');

        // Form Elements
        const newsIdInput = document.getElementById('news-id');
        const formMethodInput = document.getElementById('form-method');
        const finalCategoryIdInput = document.getElementById('final-category-id');
        const newsTitleInput = document.getElementById('news-title');
        const newsAuthorInput = document.getElementById('news-author');
        const newsSlugInput = document.getElementById('news-slug');
        const newsExcerptInput = document.getElementById('news-excerpt');
        const newsContentInput = document.getElementById('news-content');
        const mainCategorySelect = document.getElementById('news-main-category');
        const subCategorySelect = document.getElementById('news-sub-category');
        const newsStatusInput = document.getElementById('news-status');
        const newsPublishedAtInput = document.getElementById('news-published-at');
        const newsTimesAtInput = document.getElementById('news-times-at');
        const newsFeaturedImageInput = document.getElementById('news-featured-image');
        const imagePreview = document.getElementById('image-preview');
        const previewImage = document.getElementById('preview-image');
        const imageName = document.getElementById('image-name');
        const currentImage = document.getElementById('current-image');
        const currentImagePreview = document.getElementById('current-image-preview');
        const submitBtn = document.getElementById('submit-btn');
        const submitSpinner = document.getElementById('submit-spinner');
        const submitText = document.getElementById('submit-text');
        const mainCategoryInfo = document.getElementById('main-category-info');
        const subCategoryInfo = document.getElementById('sub-category-info');

        // Text Size Control Elements
        const textSizeButtons = document.querySelectorAll('.text-size-btn');

       const tinymceConfig = {
    selector: 'textarea#editor', // Pastikan selector sesuai
    plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount emoticons',
    toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor | link image media | emoticons | code | fullscreen | removeformat | help',
    menubar: 'file edit view insert format tools table help',
    toolbar_mode: 'sliding',
    language: 'id',
    skin: 'oxide',
    content_css: 'default',
    promotion: false,
    branding: false,
    image_advtab: true,
    link_list: [
        { title: 'PMI Banten', value: 'https://pmibanten.org' },
        { title: 'YouTube PMI Banten', value: 'https://youtube.com' }
    ],
    file_picker_types: 'file image media',
    paste_data_images: true,
    automatic_uploads: true,
    
    // Konfigurasi upload yang lebih robust
    images_upload_url: '/upload-image',
    images_upload_handler: function (blobInfo, progress) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            
            // Buat FormData
            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            xhr.open('POST', '/upload-image');
            
            xhr.upload.onprogress = function (e) {
                progress(e.loaded / e.total * 100);
            };

            xhr.onload = function() {
                if (xhr.status === 403) {
                    reject('HTTP Error: ' + xhr.status + ' ' + xhr.statusText);
                    return;
                }

                if (xhr.status < 200 || xhr.status >= 300) {
                    reject('HTTP Error: ' + xhr.status + ' ' + xhr.statusText);
                    return;
                }

                const json = JSON.parse(xhr.responseText);
                
                if (!json || typeof json.location != 'string') {
                    reject('Invalid JSON: ' + xhr.responseText);
                    return;
                }

                resolve(json.location);
            };

            xhr.onerror = function () {
                reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
            };

            xhr.send(formData);
        });
    },
    
    // Tambahkan konfigurasi keamanan
    images_reuse_filename: false,
    images_upload_credentials: true
};

        // Function untuk mengatur ukuran teks
        function setTextSize(size) {
            // Hapus semua kelas ukuran teks
            document.body.classList.remove('text-sm', 'text-base', 'text-lg');
            
            // Tambahkan kelas ukuran teks yang dipilih
            if (size === 'small') {
                document.body.classList.add('text-sm');
            } else if (size === 'large') {
                document.body.classList.add('text-lg');
            } else {
                document.body.classList.add('text-base'); // normal/default
            }
            
            // Simpan preferensi ke localStorage
            localStorage.setItem('textSize', size);
            
            // Update status tombol aktif
            textSizeButtons.forEach(btn => {
                if (btn.getAttribute('data-size') === size) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        // Function untuk sinkronisasi TinyMCE ke textarea
        function syncTinyMCEToTextarea(editor, textareaId) {
            const content = editor.getContent();
            const textarea = document.getElementById(textareaId);
            if (textarea) {
                textarea.value = content;
            }
        }

        // Initialize TinyMCE instances dengan error handling
        function initTinyMCEInstances(excerptContent = '', contentContent = '') {
            try {
                // Remove existing instances if any
                if (tinymce.get('news-excerpt')) {
                    tinymce.get('news-excerpt').remove();
                }
                if (tinymce.get('news-content')) {
                    tinymce.get('news-content').remove();
                }

                // Set content ke textarea terlebih dahulu
                if (contentContent) {
                    newsContentInput.value = contentContent;
                }
                if (excerptContent) {
                    newsExcerptInput.value = excerptContent;
                }

                // Disable submit button while initializing
                submitBtn.disabled = true;
                submitText.textContent = 'Menginisialisasi editor...';

                // Initialize excerpt editor
                tinymce.init({
                    ...tinymceConfig,
                    selector: '#news-excerpt',
                    height: 200,
                    toolbar: 'undo redo | bold italic underline | link image emoticons | help',
                    setup: function(editor) {
                        editor.on('init', function() {
                            if (excerptContent) {
                                editor.setContent(excerptContent);
                            }
                            syncTinyMCEToTextarea(editor, 'news-excerpt');
                        });
                        editor.on('change keyup', function() {
                            syncTinyMCEToTextarea(editor, 'news-excerpt');
                        });
                    }
                });

                // Initialize content editor
                tinymce.init({
                    ...tinymceConfig,
                    selector: '#news-content',
                    height: 400,
                    setup: function(editor) {
                        editor.on('init', function() {
                            if (contentContent) {
                                editor.setContent(contentContent);
                            }
                            syncTinyMCEToTextarea(editor, 'news-content');
                            
                            // Enable submit button when content editor is ready
                            setTimeout(() => {
                                submitBtn.disabled = false;
                                submitText.textContent = 'Simpan';
                            }, 1000);
                        });
                        editor.on('change keyup', function() {
                            syncTinyMCEToTextarea(editor, 'news-content');
                        });
                    }
                });

            } catch (error) {
                console.error('Error initializing TinyMCE:', error);
                // Fallback: enable submit button even if TinyMCE fails
                submitBtn.disabled = false;
                submitText.textContent = 'Simpan';
            }
        }

        // Clean up TinyMCE instances
        function cleanupTinyMCE() {
            try {
                if (tinymce.get('news-excerpt')) {
                    tinymce.get('news-excerpt').remove();
                }
                if (tinymce.get('news-content')) {
                    tinymce.get('news-content').remove();
                }
            } catch (error) {
                console.error('Error cleaning up TinyMCE:', error);
            }
        }

        // Event listeners untuk kontrol ukuran teks
        textSizeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const size = this.getAttribute('data-size');
                setTextSize(size);
            });
        });

        // Load saved text size preference
        const savedTextSize = localStorage.getItem('textSize') || 'normal';
        setTextSize(savedTextSize);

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

        // Load subcategories when main category is selected
        mainCategorySelect?.addEventListener('change', function() {
            const mainCategoryId = this.value;
            const selectedOption = this.options[this.selectedIndex];
            const hasSubcategories = selectedOption.getAttribute('data-has-subcategories') === 'true';
            
            // Reset sub category
            subCategorySelect.innerHTML = '<option value="">Pilih Sub Kategori</option>';
            subCategorySelect.disabled = true;
            
            if (mainCategoryId) {
                // Update main category info
                mainCategoryInfo.textContent = `Kategori utama: ${selectedOption.textContent.split('(')[0].trim()}`;
                
                // Set final category ID ke kategori utama (default)
                finalCategoryIdInput.value = mainCategoryId;
                
                if (hasSubcategories) {
                    // Load subcategories via AJAX
                    fetch(`/clients/categories/${mainCategoryId}/subcategories`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.data.length > 0) {
                            subCategorySelect.disabled = false;
                            data.data.forEach(subcategory => {
                                const option = document.createElement('option');
                                option.value = subcategory.id;
                                option.textContent = subcategory.name;
                                subCategorySelect.appendChild(option);
                            });
                            subCategoryInfo.textContent = `Pilih sub kategori (${data.data.length} tersedia)`;
                        } else {
                            subCategoryInfo.textContent = 'Kategori ini tidak memiliki sub kategori';
                        }
                    })
                    .catch(error => {
                        console.error('Error loading subcategories:', error);
                        subCategoryInfo.textContent = 'Error memuat sub kategori';
                    });
                } else {
                    subCategoryInfo.textContent = 'Kategori ini tidak memiliki sub kategori';
                }
            } else {
                mainCategoryInfo.textContent = 'Pilih kategori utama untuk berita';
                subCategoryInfo.textContent = 'Pilih kategori utama terlebih dahulu';
                finalCategoryIdInput.value = '';
            }
        });

        // Event listener untuk perubahan pada sub kategori
        subCategorySelect?.addEventListener('change', function() {
            const subCategoryId = this.value;
            
            if (subCategoryId && subCategoryId !== "") {
                // Use sub category if selected
                finalCategoryIdInput.value = subCategoryId;
                subCategoryInfo.textContent = `Sub kategori terpilih: ${this.options[this.selectedIndex].textContent}`;
            } else {
                // Use main category if no sub category selected
                const mainCategoryId = mainCategorySelect.value;
                if (mainCategoryId) {
                    finalCategoryIdInput.value = mainCategoryId;
                    subCategoryInfo.textContent = 'Berita akan menggunakan kategori utama';
                }
            }
        });

        // News Modal Management
        function openNewsModal() {
            modalTitle.textContent = 'Tambah Berita Baru';
            newsForm.reset();
            formMethodInput.value = 'POST';
            newsIdInput.value = '';
            finalCategoryIdInput.value = '';
            newsForm.action = "{{ route('clients.news.store') }}";
            imagePreview.classList.add('hidden');
            currentImage.classList.add('hidden');
            
            // Reset category info
            mainCategoryInfo.textContent = 'Pilih kategori utama untuk berita';
            subCategoryInfo.textContent = 'Pilih kategori utama terlebih dahulu';
            subCategorySelect.disabled = true;
            subCategorySelect.innerHTML = '<option value="">Pilih Sub Kategori</option>';
            
            // Set default published_at ke hari ini
            const today = new Date().toISOString().split('T')[0];
            newsPublishedAtInput.value = today;
            
            // Set default times_at ke waktu sekarang
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            newsTimesAtInput.value = `${hours}:${minutes}`;
            
            // Show modal first
            newsModal.classList.add('show');
            
            // Initialize TinyMCE editors after a short delay to ensure modal is visible
            setTimeout(() => {
                initTinyMCEInstances();
            }, 300);
        }

        addNewsBtn?.addEventListener('click', openNewsModal);
        addNewsEmptyBtn?.addEventListener('click', openNewsModal);

        closeModal?.addEventListener('click', function() {
            newsModal.classList.remove('show');
            cleanupTinyMCE();
        });

        cancelForm?.addEventListener('click', function() {
            newsModal.classList.remove('show');
            cleanupTinyMCE();
        });

        // Edit news buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const newsId = this.getAttribute('data-id');
                const newsTitle = this.getAttribute('data-title');
                const newsContent = this.getAttribute('data-content');
                const newsExcerpt = this.getAttribute('data-excerpt');
                const newsCategoryId = this.getAttribute('data-category_id');
                const newsStatus = this.getAttribute('data-status');
                const newsPublishedAt = this.getAttribute('data-published_at');
                const newsTimesAt = this.getAttribute('data-times_at');
                const newsFeaturedImage = this.getAttribute('data-featured_image');
                const newsAuthor = this.getAttribute('data-author');
                const categoryType = this.getAttribute('data-category_type');
                const parentCategoryId = this.getAttribute('data-parent_category_id');
                const categoryName = this.getAttribute('data-category_name');
                const parentCategoryName = this.getAttribute('data-parent_category_name');
                
                modalTitle.textContent = 'Edit Berita';
                formMethodInput.value = 'PUT';
                newsIdInput.value = newsId;
                newsTitleInput.value = newsTitle;
                newsAuthorInput.value = newsAuthor || '';
                newsStatusInput.value = newsStatus;
                
                // Handle published_at date
                if (newsPublishedAt) {
                    newsPublishedAtInput.value = newsPublishedAt;
                } else {
                    newsPublishedAtInput.value = '';
                }
                
                // Handle times_at
                if (newsTimesAt) {
                    newsTimesAtInput.value = newsTimesAt;
                } else {
                    newsTimesAtInput.value = '';
                }
                
                // Generate slug from title
                generateSlug(newsTitle);
                
                // Reset category selections first
                mainCategorySelect.value = '';
                subCategorySelect.innerHTML = '<option value="">Pilih Sub Kategori</option>';
                subCategorySelect.disabled = true;
                
                // Handle category selection
                setTimeout(() => {
                    if (categoryType === 'subcategory') {
                        // Set main category to parent
                        mainCategorySelect.value = parentCategoryId;
                        
                        // Trigger change to load subcategories
                        const changeEvent = new Event('change');
                        mainCategorySelect.dispatchEvent(changeEvent);
                        
                        // Set subcategory setelah subcategories selesai diload
                        setTimeout(() => {
                            subCategorySelect.value = newsCategoryId;
                            mainCategoryInfo.textContent = `Kategori utama: ${parentCategoryName}`;
                            subCategoryInfo.textContent = `Sub kategori: ${categoryName}`;
                            
                            // Set final category ID
                            finalCategoryIdInput.value = newsCategoryId;
                        }, 800);
                    } else {
                        // Set main category directly
                        mainCategorySelect.value = newsCategoryId;
                        mainCategoryInfo.textContent = `Kategori utama: ${categoryName}`;
                        subCategoryInfo.textContent = 'Berita menggunakan kategori utama';
                        
                        // Set final category ID
                        finalCategoryIdInput.value = newsCategoryId;
                    }
                }, 100);
                
                // Handle featured image preview
                if (newsFeaturedImage) {
                    const imageUrl = "{{ asset('storage') }}/" + newsFeaturedImage;
                    currentImagePreview.src = imageUrl;
                    currentImagePreview.onload = function() {
                        currentImage.classList.remove('hidden');
                    };
                    currentImagePreview.onerror = function() {
                        currentImage.classList.add('hidden');
                        console.error('Gagal memuat gambar:', imageUrl);
                    };
                    imagePreview.classList.add('hidden');
                } else {
                    currentImage.classList.add('hidden');
                    imagePreview.classList.add('hidden');
                }
                
                newsForm.action = "{{ url('clients/news') }}/" + newsId;
                
                // Show modal first
                newsModal.classList.add('show');
                
                // Initialize TinyMCE editors with content after modal is shown
                setTimeout(() => {
                    initTinyMCEInstances(newsExcerpt || '', newsContent || '');
                }, 300);
            });
        });

        // Delete news buttons
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const newsId = this.getAttribute('data-id');
                const newsTitle = this.getAttribute('data-title');
                
                deleteNewsTitle.textContent = newsTitle;
                confirmDelete.setAttribute('data-id', newsId);
                deleteModal.classList.add('show');
            });
        });

        // Status toggle buttons
        document.querySelectorAll('.btn-status').forEach(button => {
            button.addEventListener('click', function() {
                const newsId = this.getAttribute('data-id');
                const currentStatus = this.getAttribute('data-status');
                toggleNewsStatus(newsId, currentStatus);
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
            const newsId = this.getAttribute('data-id');
            deleteNews(newsId);
        });

        // News Form Submission dengan validasi manual
        newsForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validasi form dasar
            if (!newsTitleInput.value.trim()) {
                showToast('Judul berita harus diisi', 'error');
                newsTitleInput.focus();
                return;
            }
            
            if (!newsAuthorInput.value.trim()) {
                showToast('Author harus diisi', 'error');
                newsAuthorInput.focus();
                return;
            }
            
            if (!mainCategorySelect.value) {
                showToast('Kategori utama harus dipilih', 'error');
                mainCategorySelect.focus();
                return;
            }
            
            // Validasi konten manual
            let contentContent = '';
            try {
                const contentEditorInstance = tinymce.get('news-content');
                if (contentEditorInstance) {
                    contentContent = contentEditorInstance.getContent();
                } else {
                    contentContent = newsContentInput.value;
                }
            } catch (error) {
                contentContent = newsContentInput.value;
            }
            
            // Hapus tag HTML dan cek apakah konten kosong
            const textContent = contentContent.replace(/<[^>]*>/g, '').trim();
            if (!textContent) {
                showToast('Konten berita harus diisi', 'error');
                // Focus ke editor TinyMCE
                try {
                    const editor = tinymce.get('news-content');
                    if (editor) {
                        editor.focus();
                    }
                } catch (error) {
                    newsContentInput.focus();
                }
                return;
            }
            
            submitNewsForm();
        });

        // Slug Generator
        newsTitleInput?.addEventListener('input', function() {
            generateSlug(this.value);
        });

        // Image preview handler
        newsFeaturedImageInput?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    imageName.textContent = file.name;
                    imagePreview.classList.remove('hidden');
                    currentImage.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add('hidden');
            }
        });

        function generateSlug(text) {
            const slug = text
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            newsSlugInput.value = slug;
        }

        // Submit News Form dengan fallback untuk TinyMCE
        function submitNewsForm() {
            const formData = new FormData(newsForm);
            const method = formMethodInput.value;
            const url = newsForm.action;

            // Get content from TinyMCE editors dengan fallback ke textarea biasa
            let excerptContent = '';
            let contentContent = '';

            try {
                const excerptEditorInstance = tinymce.get('news-excerpt');
                const contentEditorInstance = tinymce.get('news-content');
                
                if (excerptEditorInstance) {
                    excerptContent = excerptEditorInstance.getContent();
                } else {
                    excerptContent = newsExcerptInput.value;
                }
                
                if (contentEditorInstance) {
                    contentContent = contentEditorInstance.getContent();
                } else {
                    contentContent = newsContentInput.value;
                }
            } catch (error) {
                console.error('Error getting TinyMCE content:', error);
                // Fallback to textarea values
                excerptContent = newsExcerptInput.value;
                contentContent = newsContentInput.value;
            }

            formData.set('excerpt', excerptContent);
            formData.set('content', contentContent);

            // Determine final category_id
            let finalCategoryId;
            const subCategoryId = subCategorySelect.value;
            const mainCategoryId = mainCategorySelect.value;

            if (subCategoryId && subCategoryId !== "") {
                finalCategoryId = subCategoryId;
            } else {
                finalCategoryId = mainCategoryId;
            }

            finalCategoryIdInput.value = finalCategoryId;
            formData.set('category_id', finalCategoryId);

            // Handle published_at date
            const publishedAtValue = newsPublishedAtInput.value;
            if (publishedAtValue) {
                formData.set('published_at', publishedAtValue);
            } else {
                formData.set('published_at', '');
            }

            // Handle times_at
            const timesAtValue = newsTimesAtInput.value;
            if (timesAtValue) {
                formData.set('times_at', timesAtValue);
            } else {
                formData.set('times_at', '');
            }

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
                    newsModal.classList.remove('show');
                    showToast(data.message || 'Berita berhasil disimpan');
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
                console.error('Error details:', error);
            })
            .finally(() => {
                // Reset loading state
                submitSpinner.classList.add('hidden');
                submitText.textContent = 'Simpan';
                submitBtn.disabled = false;
                cleanupTinyMCE();
            });
        }

        // Delete News
        function deleteNews(newsId) {
            const deleteSpinner = document.getElementById('delete-spinner');
            const deleteText = document.getElementById('delete-text');
            
            deleteSpinner.classList.remove('hidden');
            deleteText.textContent = 'Menghapus...';
            confirmDelete.disabled = true;

            fetch("{{ url('clients/news') }}/" + newsId, { 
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
                    showToast(data.message || 'Berita berhasil dihapus');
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
                deleteSpinner.classList.add('hidden');
                deleteText.textContent = 'Ya, Hapus';
                confirmDelete.disabled = false;
            });
        }

        // Toggle News Status
        function toggleNewsStatus(newsId, currentStatus) {
            fetch("{{ url('clients/news') }}/" + newsId + "/toggle-status", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Status berita berhasil diubah');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                showToast(error.message, 'error');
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
            if (event.target === newsModal) {
                newsModal.classList.remove('show');
                cleanupTinyMCE();
            }
            if (event.target === deleteModal) {
                deleteModal.classList.remove('show');
            }
            if (event.target === logoutModal) {
                logoutModal.classList.remove('show');
            }
        });

        function applyFilters() {
            const search = searchInput.value.trim();
            const category = categoryFilter.value;
            const status = statusFilter.value;
            const date = dateFilter.value;

            const url = new URL("{{ route('clients.news.vnews') }}", window.location.origin);
            if (search) url.searchParams.set('search', search);
            if (category) url.searchParams.set('category_id', category);
            if (status) url.searchParams.set('status', status);
            if (date) url.searchParams.set('date', date);

            window.location.href = url.toString();
        }

        // Event listener
        applyFilterBtn.addEventListener('click', applyFilters);

        // Optional: auto-search on Enter
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyFilters();
            }
        });

        // Fix untuk current image preview
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.btn-edit');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const featuredImage = this.getAttribute('data-featured_image');
                    if (featuredImage) {
                        const imageUrl = "{{ asset('storage') }}/" + featuredImage;
                        currentImagePreview.src = imageUrl;
                        currentImagePreview.onerror = function() {
                            this.src = '/images/placeholder.jpg';
                        };
                    }
                });
            });

            // Pastikan tombol submit selalu bisa diklik
            if (submitBtn) {
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>