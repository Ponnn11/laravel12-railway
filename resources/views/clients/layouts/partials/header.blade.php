 <nav>
        <div class="nav-container">
            <div class="nav-left">
                <button id="mobile-menu-button" class="mobile-menu-button">
                    <i class="fas fa-bars"></i>
                </button>
                <a href="/" class="logo-container">
                    <img src="{{ asset('SuaraSahabat.png') }}" class="logo">
                    <div class="logo-text">
                        <span class="logo-title">Suara</span>
                        <span class="logo-subtitle">Sahabat</span>
                    </div>
                </a>
            </div>

            <div class="nav-right">
                <label for="dark-mode-toggle" class="dark-mode-toggle">
                    <input id="dark-mode-toggle" type="checkbox">
                    <span class="dark-mode-slider"></span>
                </label>

                <div class="user-menu">
                    <button id="user-menu-button" class="user-menu-button">
                    {{-- Avatar --}}
                    <div class="user-avatar">
                        @php
                            $user = auth('client')->user();
                            $initial = Str::upper(Str::substr($user->name ?? 'A', 0, 1));
                        @endphp
                        @if($user?->avatar)
                            {{-- Jika ada foto avatar --}}
                            <img src="{{ Storage::url($user->avatar) }}" alt="avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        @endif
                        {{-- Inisial jika tidak ada foto --}}
                        <span style="{{ $user?->avatar ? 'display:none' : '' }}">{{ $initial }}</span>
                    </div>

                    {{-- Nama user --}}
                    <span class="user-name">{{ $user->name ?? 'Admin' }}</span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>

                    <div id="user-dropdown" class="user-dropdown">
                        <a href="/clients/profiles/vcprofiles">
                            <i class="fas fa-user mr-2"></i> Profil
                        </a>
                        <a href="/clients/member/vmember">
                            <i class="fas fa-cog mr-2"></i> Pengaturan
                        </a>
                        <div class="divider"></div>
                        <button id="logout-button" class="logout-button">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    