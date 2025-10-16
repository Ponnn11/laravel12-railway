<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kolom Redaksi PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite (['resources/css/vredaksi.css'])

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
                        <h1 class="page-title">Kolom Redaksi</h1>
                        <p class="page-subtitle">Kelola struktur redaksi dan tim PMI Banten</p>
                    </div>
                    <div class="page-action">
                        <button id="add-redaksi-btn" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Anggota
                        </button>
                    </div>
                </div>
            </div>

          <!-- Stats Cards - PERBAIKAN -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-icon stat-icon-blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <p class="stat-label">Total Anggota</p>
                <p class="stat-value">{{ $stats['total'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-icon stat-icon-green">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-info">
                <p class="stat-label">Anggota Aktif</p>
                <p class="stat-value">{{ $stats['active'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-icon stat-icon-yellow">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="stat-info">
                <p class="stat-label">Anggota Nonaktif</p>
                <!-- PERBAIKAN: Gunakan stats inactive langsung -->
                <p class="stat-value">{{ $stats['inactive'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-icon stat-icon-red">
                <i class="fas fa-trash"></i>
            </div>
            <div class="stat-info">
                <p class="stat-label">Data Dihapus</p>
                <p class="stat-value">{{ $stats['deleted'] ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Category Stats - PERBAIKAN -->
<div class="category-stats">
    @foreach($stats as $kategori => $jumlah)
        @if(!in_array($kategori, ['total', 'active', 'inactive', 'deleted']))
        <div class="category-stat" style="border-left-color: {{ $colorMap[$kategori] ?? '#6b7280' }}">
            <div class="stat-info">
                <p class="stat-label">{{ $kategori }}</p>
                <p class="stat-value">{{ $jumlah }}</p>
            </div>
        </div>
        @endif
    @endforeach
</div>

<!-- Redaksi Categories - PERBAIKAN dengan styling berbeda -->
@foreach($redaksi as $kategori => $items)
<div class="redaksi-category">
    <div class="category-header">
        {{ $kategori }}
        <span class="category-count">({{ $items->count() }} anggota)</span>
    </div>
    <div class="category-content">
        @if($items->count() > 0)
            @foreach($items as $item)
            <!-- PERBAIKAN: Tambahkan class berbeda berdasarkan status -->
            <div class="redaksi-item 
                {{ $item->trashed() ? 'redaksi-deleted' : '' }} 
                {{ !$item->is_active && !$item->trashed() ? 'redaksi-inactive' : '' }}">
                
                <div class="redaksi-info">
                    <div class="jabatan">{{ $item->jabatan }}</div>
                    <div class="nama">{{ $item->nama }}</div>
                    @if($item->keterangan)
                    <div class="keterangan">{{ $item->keterangan }}</div>
                    @endif
                </div>
                <div class="redaksi-actions">
                    <!-- PERBAIKAN: Tampilkan status yang lebih detail -->
                    @if($item->trashed())
                    <span class="status-badge badge-deleted">
                        <i class="fas fa-trash mr-1"></i>Dihapus
                    </span>
                    @else
                    <span class="status-badge {{ $item->is_active ? 'badge-active' : 'badge-inactive' }}">
                        <i class="fas {{ $item->is_active ? 'fa-check' : 'fa-times' }} mr-1"></i>
                        {{ $item->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                    @endif
                    
                    <button class="btn-icon btn-edit" 
                            data-id="{{ $item->id }}"
                            data-jabatan="{{ $item->jabatan }}"
                            data-nama="{{ $item->nama }}"
                            data-keterangan="{{ $item->keterangan }}"
                            data-urutan="{{ $item->urutan }}"
                            data-kategori="{{ $item->kategori }}"
                            data-is-active="{{ $item->is_active }}"
                            title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    
                    @if($item->trashed())
                    <button class="btn-icon btn-restore" 
                            data-id="{{ $item->id }}" 
                            data-nama="{{ $item->nama }}"
                            title="Pulihkan">
                        <i class="fas fa-undo"></i>
                    </button>
                    @else
                    <button class="btn-icon btn-delete" 
                            data-id="{{ $item->id }}" 
                            data-nama="{{ $item->nama }}"
                            title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-category">
                <i class="fas fa-users fa-2x mb-3 text-muted"></i>
                <p class="text-muted">Belum ada data {{ strtolower($kategori) }}</p>
            </div>
        @endif
    </div>
</div>
@endforeach

    <!-- Add/Edit Redaksi Modal -->
    <div id="redaksi-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Tambah Anggota Redaksi</h3>
                <button type="button" id="close-modal" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="redaksi-form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" name="redaksi_id" id="redaksi-id" value="">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="redaksi-jabatan" class="form-label">Jabatan *</label>
                        <input type="text" id="redaksi-jabatan" name="jabatan" class="form-input" required>
                        <span class="form-error" id="jabatan-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="redaksi-nama" class="form-label">Nama *</label>
                        <input type="text" id="redaksi-nama" name="nama" class="form-input" required>
                        <span class="form-error" id="nama-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="redaksi-keterangan" class="form-label">Keterangan</label>
                        <textarea id="redaksi-keterangan" name="keterangan" class="form-input form-textarea" rows="2" placeholder="Contoh: LBH PKC PMII Banten"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="redaksi-urutan" class="form-label">Urutan *</label>
                            <input type="number" id="redaksi-urutan" name="urutan" class="form-input" min="0" value="0" required>
                            <small class="form-help">Angka kecil akan ditampilkan lebih dulu</small>
                        </div>

                        <div class="form-group relative">
                            <label for="redaksi-kategori" class="form-label">Kategori *</label>
                            <input type="text" id="redaksi-kategori" name="kategori" class="form-input" required 
                                   placeholder="Contoh: Pimpinan, Redaksi, Kontributor, dll."
                                   list="kategori-suggestions">
                            <small class="form-help">Ketik nama kategori atau pilih dari saran</small>
                            
                            <!-- Datalist untuk saran kategori -->
                            <datalist id="kategori-suggestions">
                                @foreach($kategoriList as $kategori)
                                    <option value="{{ $kategori }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-wrapper">
                            <input type="checkbox" id="redaksi-is-active" name="is_active" value="1" class="form-checkbox" checked>
                            <label for="redaksi-is-active" class="checkbox-label">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" id="cancel-form" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submit-btn">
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
                <h3>Hapus Anggota</h3>
                <button type="button" class="modal-close" id="close-delete-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus "<span id="delete-redaksi-nama"></span>"?</p>
                <p class="text-sm text-warning">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-actions">
                <button type="button" id="cancel-delete" class="btn btn-secondary">Batal</button>
                <button type="button" id="confirm-delete" class="btn btn-danger">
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
                <h3>Pulihkan Anggota</h3>
                <button type="button" class="modal-close" id="close-restore-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin memulihkan "<span id="restore-redaksi-nama"></span>"?</p>
            </div>
            <div class="modal-actions">
                <button type="button" id="cancel-restore" class="btn btn-secondary">Batal</button>
                <button type="button" id="confirm-restore" class="btn btn-primary">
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
        
        // Redaksi Management Elements
        const addRedaksiBtn = document.getElementById('add-redaksi-btn');
        const redaksiModal = document.getElementById('redaksi-modal');
        const closeModal = document.getElementById('close-modal');
        const cancelForm = document.getElementById('cancel-form');
        const redaksiForm = document.getElementById('redaksi-form');
        const modalTitle = document.getElementById('modal-title');
        const toastMessage = document.getElementById('toast-message');
        
        // Delete Modal Elements
        const deleteModal = document.getElementById('delete-modal');
        const closeDeleteModal = document.getElementById('close-delete-modal');
        const cancelDelete = document.getElementById('cancel-delete');
        const confirmDelete = document.getElementById('confirm-delete');
        const deleteRedaksiName = document.getElementById('delete-redaksi-nama');

        // Restore Modal Elements
        const restoreModal = document.getElementById('restore-modal');
        const closeRestoreModal = document.getElementById('close-restore-modal');
        const cancelRestore = document.getElementById('cancel-restore');
        const confirmRestore = document.getElementById('confirm-restore');
        const restoreRedaksiName = document.getElementById('restore-redaksi-nama');

        // Form Elements
        const redaksiIdInput = document.getElementById('redaksi-id');
        const formMethodInput = document.getElementById('form-method');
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

        // Add Redaksi
        addRedaksiBtn?.addEventListener('click', function() {
            modalTitle.textContent = 'Tambah Anggota Redaksi';
            redaksiForm.reset();
            formMethodInput.value = 'POST';
            redaksiIdInput.value = '';
            
            // Set action untuk store
            redaksiForm.action = "{{ route('clients.redaksi.store') }}";
            redaksiModal.classList.add('show');
        });

        // Edit Redaksi
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const jabatan = this.getAttribute('data-jabatan');
                const nama = this.getAttribute('data-nama');
                const keterangan = this.getAttribute('data-keterangan');
                const urutan = this.getAttribute('data-urutan');
                const kategori = this.getAttribute('data-kategori');
                const isActive = this.getAttribute('data-is-active');

                modalTitle.textContent = 'Edit Anggota Redaksi';
                formMethodInput.value = 'PUT';
                redaksiIdInput.value = id;

                // Isi form dengan data
                document.getElementById('redaksi-jabatan').value = jabatan;
                document.getElementById('redaksi-nama').value = nama;
                document.getElementById('redaksi-keterangan').value = keterangan || '';
                document.getElementById('redaksi-urutan').value = urutan;
                document.getElementById('redaksi-kategori').value = kategori;
                document.getElementById('redaksi-is-active').checked = isActive === '1';

                // Set action untuk update
                redaksiForm.action = "{{ route('clients.redaksi.update', ':id') }}".replace(':id', id);
                redaksiModal.classList.add('show');
            });
        });

        // Delete Redaksi
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                
                deleteRedaksiName.textContent = nama;
                confirmDelete.setAttribute('data-id', id);
                deleteModal.classList.add('show');
            });
        });

        // Restore Redaksi
        document.querySelectorAll('.btn-restore').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                
                restoreRedaksiName.textContent = nama;
                confirmRestore.setAttribute('data-id', id);
                restoreModal.classList.add('show');
            });
        });

        // Modal Close Handlers
        closeModal?.addEventListener('click', function() {
            redaksiModal.classList.remove('show');
        });

        cancelForm?.addEventListener('click', function() {
            redaksiModal.classList.remove('show');
        });

        closeDeleteModal?.addEventListener('click', function() {
            deleteModal.classList.remove('show');
        });

        cancelDelete?.addEventListener('click', function() {
            deleteModal.classList.remove('show');
        });

        closeRestoreModal?.addEventListener('click', function() {
            restoreModal.classList.remove('show');
        });

        cancelRestore?.addEventListener('click', function() {
            restoreModal.classList.remove('show');
        });

        // Form Submission
        redaksiForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const method = formMethodInput.value;
            const url = redaksiForm.action;

            // Show loading state
            submitSpinner.classList.remove('hidden');
            submitText.textContent = 'Menyimpan...';
            submitBtn.disabled = true;

            fetch(url, {
                method: 'POST', // Selalu gunakan POST untuk form dengan _method
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    redaksiModal.classList.remove('show');
                    showToast(data.message || 'Data berhasil disimpan');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast(error.message, 'error');
            })
            .finally(() => {
                submitSpinner.classList.add('hidden');
                submitText.textContent = 'Simpan';
                submitBtn.disabled = false;
            });
        });

        // Delete Confirmation
        confirmDelete?.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            
            const deleteSpinner = document.getElementById('delete-spinner');
            const deleteText = document.getElementById('delete-text');

            deleteSpinner.classList.remove('hidden');
            deleteText.textContent = 'Menghapus...';
            confirmDelete.disabled = true;

            const url = "{{ route('clients.redaksi.destroy', ':id') }}".replace(':id', id);

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    deleteModal.classList.remove('show');
                    showToast(data.message || 'Data berhasil dihapus');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast(error.message, 'error');
            })
            .finally(() => {
                deleteSpinner.classList.add('hidden');
                deleteText.textContent = 'Ya, Hapus';
                confirmDelete.disabled = false;
            });
        });

        // Restore Confirmation
        confirmRestore?.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            
            const restoreSpinner = document.getElementById('restore-spinner');
            const restoreText = document.getElementById('restore-text');

            restoreSpinner.classList.remove('hidden');
            restoreText.textContent = 'Memulihkan...';
            confirmRestore.disabled = true;

            const url = "{{ route('clients.redaksi.restore', ':id') }}".replace(':id', id);

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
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
                    showToast(data.message || 'Data berhasil dipulihkan');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast(error.message, 'error');
            })
            .finally(() => {
                restoreSpinner.classList.add('hidden');
                restoreText.textContent = 'Ya, Pulihkan';
                confirmRestore.disabled = false;
            });
        });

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
            if (event.target === redaksiModal) {
                redaksiModal.classList.remove('show');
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