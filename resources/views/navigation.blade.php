<!-- Navigation Menu -->
<div class="nav-container">
    <div class="container">
        <nav>
            <div class="nav-menu">
                <div class="nav-item">
                    <a href="{{ route('all.news') }}" class="{{ request()->routeIs('all.news') ? 'active' : '' }}">News</a>
                </div>

                {{-- Kategori dinamis --}}
                @foreach ($navCategories as $category)
                    <div class="nav-item">
                        <a href="{{ route('news.category', $category->slug) }}"
                           class="{{ request()->is('news/category/' . $category->slug . '*') ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    </div>
                @endforeach

                {{-- Link lain tetap --}}
                <div class="nav-item">
                    <a href="{{ route('public.contacts') }}" class="{{ request()->routeIs('public.contacts') ? 'active' : '' }}">Kontak</a>
                </div>
            </div>
        </nav>
    </div>
</div>
<div id="mobile-menu" class="mobile-menu">
    <div class="mobile-menu-links">
        <a href="{{ route('all.news') }}" class="mobile-menu-item {{ request()->routeIs('all.news') ? 'active' : '' }}">
            <span>News</span>
        </a>

        @foreach ($navCategories as $category)
            <a href="{{ route('news.category', $category->slug) }}"
               class="mobile-menu-item {{ request()->is('news/category/' . $category->slug . '*') ? 'active' : '' }}">
                <span>{{ $category->name }}</span>
            </a>
        @endforeach

        <a href="{{ route('public.contacts') }}" class="mobile-menu-item {{ request()->routeIs('public.contacts') ? 'active' : '' }}">
            <span>Kontak</span>
        </a>
    </div>
</div>
