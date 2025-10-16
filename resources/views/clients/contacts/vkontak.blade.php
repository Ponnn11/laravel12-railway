<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - PMI Banten</title>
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
                                Data Kontak
                            @else
                                Kontak Saya
                            @endif
                        </h1>
                        <p class="page-subtitle">
                            @if(auth('client')->user()->position === 'Administrator')
                                Kelola data kontak PMI Banten
                            @else
                                Kelola kontak Anda
                            @endif
                        </p>
                    </div>
                    <div class="page-action">
                        <button id="add-contact-btn" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Kontak
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Hanya untuk Administrator -->
            @if(auth('client')->user()->position === 'Administrator')
                <div class="stats-grid">
                    <div class="stat-card stat-card-blue">
                        <div class="stat-card-content">
                            <div class="stat-icon stat-icon-blue"><i class="fas fa-address-book"></i></div>
                            <div class="stat-info">
                                <p class="stat-label">Total Kontak</p>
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

            <!-- Contacts Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">
                        @if(auth('client')->user()->position === 'Administrator')
                            Daftar Kontak
                        @else
                            Kontak Saya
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
                                <th style="min-width: 200px;">Nama Kontak</th>
                                <th style="min-width: 150px;">Kontak Info</th>
                                <th style="min-width: 120px;">Posisi</th>
                                @if(auth('client')->user()->position === 'Administrator')
                                <th style="min-width: 120px;">Pemilik</th>
                                <th style="min-width: 100px;">Status</th>
                                @endif
                                <th style="min-width: 140px;">Tanggal Dibuat</th>
                                <th style="min-width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                                <tr class="{{ $contact->trashed() ? 'deleted-row' : '' }}">
                                    <td>
                                        <div class="contact-name">
                                            <div class="contact-avatar-name">
                                                <div class="avatar-placeholder avatar-contact">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $contact->name }}</strong>
                                                    @if($contact->notes)
                                                        <p class="contact-notes">{{ Str::limit($contact->notes, 40) }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            @if($contact->email)
                                                <div class="email"><i class="fas fa-envelope mr-1"></i>{{ $contact->email }}</div>
                                            @endif
                                            @if($contact->phone)
                                                <div class="phone"><i class="fas fa-phone mr-1"></i>{{ $contact->phone }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($contact->position)
                                            <span class="badge badge-info">
                                                {{ Str::limit($contact->position, 20) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    @if(auth('client')->user()->position === 'Administrator')
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ $contact->client->name }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($contact->trashed())
                                            <span class="badge badge-danger">Terhapus</span>
                                        @else
                                            <span class="badge badge-{{ $contact->is_active ? 'success' : 'warning' }}">
                                                {{ $contact->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        @endif
                                    </td>
                                    @endif
                                    <td>
                                        <span class="text-nowrap">{{ $contact->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            @if($contact->trashed())
                                                @if(auth('client')->user()->position === 'Administrator')
                                                    <button class="btn-icon btn-restore" 
                                                            data-id="{{ $contact->id }}" 
                                                            data-name="{{ $contact->name }}"
                                                            title="Pulihkan Kontak">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                @endif
                                            @else
                                                <button class="btn-icon btn-edit" 
                                                        data-id="{{ $contact->id }}" 
                                                        data-name="{{ $contact->name }}"
                                                        data-email="{{ $contact->email }}"
                                                        data-phone="{{ $contact->phone }}"
                                                        data-address="{{ $contact->address }}"
                                                        data-position="{{ $contact->position }}"
                                                        data-notes="{{ $contact->notes }}"
                                                        data-is-active="{{ $contact->is_active }}"
                                                        title="Edit Kontak">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-icon btn-delete" 
                                                        data-id="{{ $contact->id }}" 
                                                        data-name="{{ $contact->name }}"
                                                        title="Hapus Kontak">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth('client')->user()->position === 'Administrator' ? '7' : '5' }}" class="text-center empty-state-text">
                                        <i class="fas fa-address-book fa-2x mb-3 text-muted"></i>
                                        <p class="text-muted">
                                            @if(auth('client')->user()->position === 'Administrator')
                                                Belum ada kontak.
                                            @else
                                                Belum ada kontak untuk Anda.
                                            @endif
                                        </p>
                                        <button id="add-contact-empty" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Kontak Pertama
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    @if($contacts->hasPages())
                        <div class="pagination">
                            <div class="pagination-info">
                                Menampilkan {{ $contacts->firstItem() ?? 0 }}-{{ $contacts->lastItem() ?? 0 }} dari {{ $contacts->total() }} kontak
                            </div>
                            <div class="pagination-controls">
                                {{ $contacts->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity Section - Hanya untuk Administrator -->
            @if(auth('client')->user()->position === 'Administrator')
            <div class="activity-card">
                <h2 class="activity-title">Aktivitas Kontak Terbaru</h2>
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
                                <p class="activity-text">Belum ada aktivitas kontak</p>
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

            <!-- Add/Edit Contact Modal -->
            <div id="contact-modal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 id="modal-title">Tambah Kontak Baru</h3>
                        <button type="button" id="close-modal" class="modal-close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form id="contact-form" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="form-method" value="POST">
                        <input type="hidden" name="contact_id" id="contact-id" value="">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact-name" class="form-label">Nama Lengkap *</label>
                                <input type="text" id="contact-name" name="name" class="form-input" required>
                                <span class="form-error" id="name-error"></span>
                            </div>

                            <div class="form-group">
                                <label for="contact-email" class="form-label">Email</label>
                                <input type="email" id="contact-email" name="email" class="form-input">
                                <span class="form-error" id="email-error"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact-phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" id="contact-phone" name="phone" class="form-input">
                            </div>

                            <div class="form-group">
                                <label for="contact-position" class="form-label">Posisi/Jabatan</label>
                                <input type="text" id="contact-position" name="position" class="form-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contact-address" class="form-label">Alamat</label>
                            <textarea id="contact-address" name="address" class="form-input form-textarea" rows="2"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="contact-notes" class="form-label">Catatan</label>
                            <textarea id="contact-notes" name="notes" class="form-input form-textarea" rows="2"></textarea>
                        </div>

                        @if(auth('client')->user()->position === 'Administrator')
                        <div class="form-group">
                            <label for="contact-is-active" class="form-label">Status</label>
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="contact-is-active" name="is_active" value="1" class="form-checkbox" checked>
                                <label for="contact-is-active" class="checkbox-label">
                                    Kontak Aktif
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
                        <h3>Hapus Kontak</h3>
                        <button type="button" class="modal-close" id="close-delete-modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus kontak "<span id="delete-contact-name"></span>"?</p>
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
                        <h3>Pulihkan Kontak</h3>
                        <button type="button" class="modal-close" id="close-restore-modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin memulihkan kontak "<span id="restore-contact-name"></span>"?</p>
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
                
                // Contact Management Elements
                const addContactBtn = document.getElementById('add-contact-btn');
                const contactModal = document.getElementById('contact-modal');
                const closeModal = document.getElementById('close-modal');
                const cancelForm = document.getElementById('cancel-form');
                const contactForm = document.getElementById('contact-form');
                const modalTitle = document.getElementById('modal-title');
                const toastMessage = document.getElementById('toast-message');
                
                // Delete Modal Elements
                const deleteModal = document.getElementById('delete-modal');
                const closeDeleteModal = document.getElementById('close-delete-modal');
                const cancelDelete = document.getElementById('cancel-delete');
                const confirmDelete = document.getElementById('confirm-delete');
                const deleteContactName = document.getElementById('delete-contact-name');

                // Restore Modal Elements
                const restoreModal = document.getElementById('restore-modal');
                const closeRestoreModal = document.getElementById('close-restore-modal');
                const cancelRestore = document.getElementById('cancel-restore');
                const confirmRestore = document.getElementById('confirm-restore');
                const restoreContactName = document.getElementById('restore-contact-name');

                // Form Elements
                const contactIdInput = document.getElementById('contact-id');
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

                // Contact Modal Management
                addContactBtn?.addEventListener('click', function() {
                    modalTitle.textContent = 'Tambah Kontak Baru';
                    contactForm.reset();
                    formMethodInput.value = 'POST';
                    contactIdInput.value = '';
                    
                    // Reset status checkbox
                    document.getElementById('contact-is-active').checked = true;
                    
                    contactForm.action = "{{ route('clients.contacts.store') }}";
                    contactModal.classList.add('show');
                });

                // Add contact from empty state
                document.getElementById('add-contact-empty')?.addEventListener('click', function() {
                    addContactBtn.click();
                });

                closeModal?.addEventListener('click', function() {
                    contactModal.classList.remove('show');
                });

                cancelForm?.addEventListener('click', function() {
                    contactModal.classList.remove('show');
                });

                // Edit contact buttons
                document.querySelectorAll('.btn-edit').forEach(button => {
                    button.addEventListener('click', function() {
                        const contactId = this.getAttribute('data-id');
                        const contactName = this.getAttribute('data-name');
                        const contactEmail = this.getAttribute('data-email');
                        const contactPhone = this.getAttribute('data-phone');
                        const contactAddress = this.getAttribute('data-address');
                        const contactPosition = this.getAttribute('data-position');
                        const contactNotes = this.getAttribute('data-notes');
                        const contactIsActive = this.getAttribute('data-is-active');
                        
                        modalTitle.textContent = 'Edit Kontak';
                        formMethodInput.value = 'PUT';
                        contactIdInput.value = contactId;
                        
                        // Isi form dengan data contact
                        document.getElementById('contact-name').value = contactName;
                        document.getElementById('contact-email').value = contactEmail || '';
                        document.getElementById('contact-phone').value = contactPhone || '';
                        document.getElementById('contact-address').value = contactAddress || '';
                        document.getElementById('contact-position').value = contactPosition || '';
                        document.getElementById('contact-notes').value = contactNotes || '';
                        document.getElementById('contact-is-active').checked = contactIsActive === '1';
                        
                        contactForm.action = `/clients/contacts/${contactId}`;
                        contactModal.classList.add('show');
                    });
                });

                // Delete contact buttons
                document.querySelectorAll('.btn-delete').forEach(button => {
                    button.addEventListener('click', function() {
                        const contactId = this.getAttribute('data-id');
                        const contactName = this.getAttribute('data-name');
                        
                        deleteContactName.textContent = contactName;
                        confirmDelete.setAttribute('data-id', contactId);
                        deleteModal.classList.add('show');
                    });
                });

                // Restore contact buttons - hanya untuk Administrator
                if (currentUserIsAdmin) {
                    document.querySelectorAll('.btn-restore').forEach(button => {
                        button.addEventListener('click', function() {
                            const contactId = this.getAttribute('data-id');
                            const contactName = this.getAttribute('data-name');
                            
                            restoreContactName.textContent = contactName;
                            confirmRestore.setAttribute('data-id', contactId);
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
                    const contactId = this.getAttribute('data-id');
                    deleteContact(contactId);
                });

                // Restore Modal Handlers
                closeRestoreModal?.addEventListener('click', function() {
                    restoreModal.classList.remove('show');
                });

                cancelRestore?.addEventListener('click', function() {
                    restoreModal.classList.remove('show');
                });

                confirmRestore?.addEventListener('click', function() {
                    const contactId = this.getAttribute('data-id');
                    restoreContact(contactId);
                });

               // Contact Form Submission
contactForm?.addEventListener('submit', function(e) {
    e.preventDefault();
    submitContactForm(new FormData(this));
});

// Submit Contact Form
function submitContactForm(formData) {
    const method = formMethodInput.value;
    const url = contactForm.action;

    // Show loading state
    submitSpinner.classList.remove('hidden');
    submitText.textContent = 'Menyimpan...';
    submitBtn.disabled = true;

    // Tentukan URL berdasarkan method
    let fetchUrl = url;
    let fetchMethod = 'POST';
    
    if (method === 'PUT') {
        fetchUrl = "{{ route('clients.contacts.update', ['contact' => ':id']) }}".replace(':id', contactIdInput.value);
        // Untuk method PUT, kita perlu menggunakan POST dengan _method
        formData.append('_method', 'PUT');
    } else {
        fetchUrl = "{{ route('clients.contacts.store') }}";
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
            contactModal.classList.remove('show');
            showToast(data.message || 'Kontak berhasil disimpan');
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

// Delete Contact
function deleteContact(contactId) {
    const deleteSpinner = document.getElementById('delete-spinner');
    const deleteText = document.getElementById('delete-text');
    
    // Show loading state
    deleteSpinner.classList.remove('hidden');
    deleteText.textContent = 'Menghapus...';
    confirmDelete.disabled = true;

    fetch(`/clients/contacts/${contactId}`, {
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
            showToast(data.message || 'Kontak berhasil dihapus');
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

// Restore Contact - hanya untuk Administrator
function restoreContact(contactId) {
    const restoreSpinner = document.getElementById('restore-spinner');
    const restoreText = document.getElementById('restore-text');
    
    // Show loading state
    restoreSpinner.classList.remove('hidden');
    restoreText.textContent = 'Memulihkan...';
    confirmRestore.disabled = true;

    fetch(`/clients/contacts/${contactId}/restore`, {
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
            showToast(data.message || 'Kontak berhasil dipulihkan');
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
                    if (event.target === contactModal) {
                        contactModal.classList.remove('show');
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