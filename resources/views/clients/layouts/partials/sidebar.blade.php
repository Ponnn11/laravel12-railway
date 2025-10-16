<aside id="sidebar" class="sidebar">
    <div class="sidebar-content">
        {{-- Header Sidebar --}}
        <div class="sidebar-header">
            <h2 class="sidebar-title">Menu Admin</h2>
            <button id="sidebar-toggle" class="sidebar-toggle">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        {{-- Tentukan halaman aktif --}}
        @php
            $current = request()->path(); // contoh: "clients/news/vnews"
        @endphp

        {{-- Menu Utama --}}
        <ul class="sidebar-menu">

            {{-- Dashboard --}}
            <li>
                <a href="/clients/vchome" 
                   class="sidebar-menu-item {{ $current === 'clients/vchome' ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Dashboard</span>
                </a>
            </li>

            {{-- Kelola Berita --}}
            <li>
                <a href="/clients/news/vnews" 
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/news/vnews') ? 'active' : '' }}">
                    <i class="fas fa-newspaper sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Kelola Berita</span>
                </a>
            </li>

            {{-- Kategori --}}
            <li>
                <a href="/clients/categories/vcategories" 
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/categories') ? 'active' : '' }}">
                    <i class="fas fa-tags sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Kategori</span>
                </a>
            </li>

            {{-- Redaksi --}}
            <li>
                <a href="/clients/redaksi/vredaksi"
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/redaksi/vredaksi') ? 'active' : '' }}">
                    <i class="fas fa-pen-nib sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Redaksi</span>
                </a>
            </li>

            {{-- Pengguna --}}
            <li>
                <a href="/clients/member/vmember" 
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/member/vmember') ? 'active' : '' }}">
                    <i class="fas fa-users sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Pengguna</span>
                </a>
            </li>

            {{-- Kontak --}}
            <li>
                <a href="/clients/contacts/vkontak"
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/contacts/vkontak') ? 'active' : '' }}">
                    <i class="fas fa-address-book sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Kontak</span>
                </a>
            </li>

            {{-- Tentang --}}
            <li>
                <a href="/clients/about/vtentang"
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/about/vtentang') ? 'active' : '' }}">
                    <i class="fas fa-info-circle sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Tentang</span>
                </a>
            </li>

            {{-- Pengaturan --}}
            <li>
                <a href="/clients/profiles/vcprofiles" 
                   class="sidebar-menu-item {{ str_starts_with($current, 'clients/profiles/vcprofiles') ? 'active' : '' }}">
                    <i class="fas fa-cog sidebar-menu-icon"></i>
                    <span class="sidebar-menu-text">Pengaturan</span>
                </a>
            </li>

        </ul>

        {{-- Garis Pemisah --}}
        <div class="sidebar-divider"></div>

        {{-- Statistik --}}
        <div class="sidebar-stats">
            <h3 class="sidebar-stats-title">Statistik</h3>
            <div class="space-y-3">
                <div class="sidebar-stats-item">
                    <span class="sidebar-stats-label">Total Berita</span>
                    <span class="sidebar-stats-value stats-total">{{ $totalNews }}</span>
                </div>
                <div class="sidebar-stats-item">
                    <span class="sidebar-stats-label">Draft</span>
                    <span class="sidebar-stats-value stats-draft">{{ $draftNews }}</span>
                </div>
                <div class="sidebar-stats-item">
                    <span class="sidebar-stats-label">Diterbitkan</span>
                    <span class="sidebar-stats-value stats-published">{{ $publishedNews }}</span>
                </div>
            </div>
        </div>
    </div>
</aside>
