<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <style>
       /* Reset dan Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --bg-color: #ffffff;
            --text-color: #333333;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --header-bg: #ffffff;
            --footer-bg: #f1f5f9;
            --section-title: #0f172a;
            --meta-color: #64748b;
            --hover-color: #f8fafc;
            --logo-color: #1d4ed8;
            --search-bg: #f1f5f9;
        }
        
        .dark {
            --bg-color: #0f172a;
            --text-color: #f8fafc;
            --card-bg: #1e293b;
            --border-color: #334155;
            --header-bg: #0f172a;
            --footer-bg: #1e293b;
            --section-title: #f8fafc;
            --meta-color: #cbd5e1;
            --hover-color: #334155;
            --logo-color: #93c5fd;
            --search-bg: #1e293b;
        }
        
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }
        
        /* Header Styles */
        .header {
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid var(--border-color);
            background-color: var(--header-bg);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            min-height: 80px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        
        .logo-text span:first-child {
            font-weight: bold;
            color: var(--logo-color);
            font-size: 18px;
        }
        
        .logo-text span:last-child {
            font-size: 12px;
            color: var(--meta-color);
        }
        
        .header-controls {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .search-container {
            display: none;
        }
        
        @media (min-width: 768px) {
            .search-container {
                display: block;
            }
        }
        
        .search-form {
            display: flex;
            align-items: center;
            background-color: var(--search-bg);
            border-radius: 9999px;
            padding: 0 10px;
            transition: background-color 0.3s ease;
        }
        
        .search-form input {
            width: 240px;
            background-color: transparent;
            border: none;
            padding: 10px;
            font-size: 12px;
            color: var(--meta-color);
            outline: none;
        }
        
        .dark-mode-toggle {
            position: relative;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }
        
        .dark-mode-toggle input {
            display: none;
        }
        
        .dark-mode-slider {
            width: 44px;
            height: 24px;
            background-color: #e2e8f0;
            border-radius: 9999px;
            position: relative;
            transition: background-color 0.3s;
        }
        
        .dark .dark-mode-slider {
            background-color: #475569;
        }
        
        .dark-mode-toggle input:checked + .dark-mode-slider {
            background-color: #2563eb;
        }
        
        .dark-mode-slider::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s;
        }
        
        .dark-mode-toggle input:checked + .dark-mode-slider::before {
            transform: translateX(20px);
        }
        
        .mobile-menu-button {
            display: block;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--meta-color);
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        @media (min-width: 768px) {
            .mobile-menu-button {
                display: none;
            }
        }
        
  /* Navigation Styles */
.nav-container {
    display: none;
}

@media (min-width: 768px) {
    .nav-container {
        display: block;
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border-radius: 0 0 8px 8px;
        overflow: hidden;
        position: relative;
    }
    
    .nav-menu-wrapper {
        position: relative;
        overflow: hidden;
        padding: 0 40px; /* Tambahkan padding untuk scroll indicator */
    }
    
    .nav-menu {
        display: flex;
        align-items: stretch;
        justify-content: flex-start;
        gap: 24px;
        padding: 0 16px;
        overflow-x: auto;
        scroll-behavior: smooth;
        scrollbar-width: none;
        -ms-overflow-style: none;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        cursor: grab;
        transition: transform 0.2s ease;
    }
    
    .nav-menu::-webkit-scrollbar {
        display: none;
    }
    
    .nav-item {
        position: relative;
        padding: 12px 16px;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }
    
    .nav-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background-color: #fbbf24;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    
    .nav-item:hover::after {
        width: 80%;
    }
    
    .nav-item a {
        white-space: nowrap;
        overflow: visible;
        text-overflow: clip;
        max-width: none;
        display: inline-block;
        font-size: 14px;
        font-weight: 600;
        color: white;
        transition: color 0.3s;
    }
    
    .nav-item:hover a {
        color: #fde68a;
    }
    
    /* Scroll indicators */
    .scroll-indicator {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(90deg, rgba(30, 64, 175, 0.8), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
        z-index: 5;
    }
    
    .scroll-indicator.left {
        left: 0;
        background: linear-gradient(90deg, rgba(30, 64, 175, 0.8), transparent);
    }
    
    .scroll-indicator.right {
        right: 0;
        background: linear-gradient(270deg, rgba(30, 64, 175, 0.8), transparent);
        justify-content: center;
    }
    
    .scroll-indicator.visible {
        opacity: 1;
    }
    
    .scroll-indicator i {
        color: white;
        font-size: 18px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }
}

/* Style untuk state aktif saat drag */
.nav-menu.grabbing {
    cursor: grabbing;
    user-select: none;
    scroll-behavior: auto;
}

/* Animasi smooth untuk hover effect */
.nav-item {
    transform: translateY(0);
    transition: transform 0.2s ease, background-color 0.3s ease;
}

.nav-item:hover {
    transform: translateY(-2px);
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}

/* Visual indicator untuk scrollable content */
.nav-container {
    position: relative;
}

.nav-container::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    width: 30px;
    background: linear-gradient(90deg, transparent, rgba(30, 64, 175, 0.3));
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s;
}

.nav-container.scrollable::after {
    opacity: 1;
}
        
        /* Mobile Menu */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background-color: var(--card-bg);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .mobile-menu.open {
            max-height: 500px;
        }
        
        .mobile-menu-links {
            padding: 8px 16px;
        }
        
        .mobile-menu-links a {
            display: block;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-color);
            border-radius: 6px;
            transition: background-color 0.3s;
        }
        
        .mobile-menu-links a:hover {
            background-color: var(--hover-color);
        }
        
        /* Hero Section */
        .contact-hero {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 48px;
            border-radius: 12px;
        }
        
        .contact-hero h1 {
            font-size: 3rem;
            margin-bottom: 16px;
            font-weight: bold;
        }
        
        .contact-hero p {
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }
        
        /* Emergency Section */
        .emergency-section {
            background-color: #1d4ed8;
            color: white;
            padding: 48px 32px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 48px;
        }
        
        .emergency-section h2 {
            font-size: 2.2rem;
            margin-bottom: 16px;
        }
        
        .emergency-section p {
            font-size: 1.2rem;
            margin-bottom: 24px;
            opacity: 0.9;
        }
        
        .emergency-contact {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }
        
        .emergency-btn {
            background: white;
            color: #1d4ed8;
            border: none;
            padding: 20px 40px;
            border-radius: 12px;
            font-size: 1.3rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }
        
        .emergency-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -5px rgba(219, 172, 19, 0.3);
        }
        
        /* Contact List Styles */
        .contacts-section {
            margin-bottom: 48px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--section-title);
            margin-bottom: 16px;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: var(--meta-color);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .contacts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }
        
        @media (min-width: 768px) {
            .contacts-grid {
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            }
        }
        
        .contact-person-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 8px 25px -8px rgba(219, 172, 19, 0.3);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            text-align: center;
            position: relative;
        }
        
        .contact-person-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -12px rgba(219, 172, 19, 0.3);
        }
        
        .contact-avatar {
            width: 100px;
            height: 100px;
            background-color: #1d4ed8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
            border: 4px solid var(--card-bg);
            box-shadow: 0 8px 20px rgba(219, 172, 19, 0.3);
        }
        
        .contact-person-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--section-title);
        }
        
        .contact-person-position {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.1rem;
            padding: 8px 16px;
            background: rgba(219, 172, 19, 0.3);
            border-radius: 20px;
            display: inline-block;
        }
        
        .contact-person-notes {
            color: var(--meta-color);
            font-size: 1rem;
            margin-bottom: 24px;
            line-height: 1.5;
        }
        
        .contact-person-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .contact-person-info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--meta-color);
            font-size: 1rem;
            padding: 8px 0;
        }
        
        .contact-person-info-item a {
            color: var(--primary-color);
            transition: color 0.3s;
            font-weight: 500;
        }
        
        .contact-person-info-item a:hover {
            color: var(--primary-hover);
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .status-active {
            background-color: #10b981;
            color: white;
        }
        
        .status-inactive {
            background-color: #6b7280;
            color: white;
        }
        
        /* Contact Info Cards */
        .contact-info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            margin-bottom: 48px;
        }
        
        @media (min-width: 768px) {
            .contact-info-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }
        
        .contact-info-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            text-align: center;
        }
        
        .contact-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.15);
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            background-color: #1d4ed8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: white;
            font-size: 2rem;
        }
        
        .contact-info-card h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--section-title);
        }
        
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.3s;
        }
        
        .contact-item:hover {
            background-color: var(--hover-color);
        }
        
        .contact-item i {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-top: 2px;
            width: 24px;
        }
        
        .contact-item-content h4 {
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--section-title);
            font-size: 1rem;
        }
        
        .contact-item-content p {
            color: var(--meta-color);
            font-size: 0.95rem;
        }
        
        .contact-item-content a {
            color: var(--primary-color);
            transition: color 0.3s;
            font-weight: 500;
        }
        
        .contact-item-content a:hover {
            color: var(--primary-hover);
        }
        
    /* Footer Styles */
.footer {
    background-color: var(--footer-bg);
    margin-top: 48px;
    transition: background-color 0.3s ease;
    border-top: 1px solid var(--border-color);
}

.footer-content {
    padding: 48px 0 24px;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
    margin-bottom: 40px;
}

@media (min-width: 768px) {
    .footer-grid {
        grid-template-columns: 2fr 1fr 1fr;
        gap: 48px;
    }
}

.footer-section-title {
    font-size: 16px;
    font-weight: 700;
    color: #2563eb;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.dark .footer-section-title {
    color: #93c5fd;
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-links a {
    font-size: 14px;
    color: var(--text-color);
    transition: color 0.3s, transform 0.2s;
    padding: 4px 0;
}

.footer-links a:hover {
    color: #2563eb;
    transform: translateX(4px);
}

.footer-links-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
}

@media (min-width: 480px) {
    .footer-links-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.footer-bottom {
    border-top: 1px solid var(--border-color);
    padding-top: 24px;
    transition: border-color 0.3s ease;
}

.footer-bottom-content {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    text-align: center;
}

@media (min-width: 768px) {
    .footer-bottom-content {
        flex-direction: row;
        text-align: left;
    }
}

.footer-copyright {
    font-size: 14px;
    color: var(--text-color);
    margin-bottom: 16px;
    transition: color 0.3s ease;
}

@media (min-width: 768px) {
    .footer-copyright {
        margin-bottom: 0;
    }
}

.footer-social {
    display: flex;
    align-items: center;
    gap: 16px;
}

.footer-social-text {
    font-size: 14px;
    color: var(--text-color);
    margin-right: 8px;
}

.footer-social-links {
    display: flex;
    gap: 16px;
}

.footer-social a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: var(--card-bg);
    border-radius: 50%;
    font-size: 16px;
    color: var(--text-color);
    transition: all 0.3s;
    border: 1px solid var(--border-color);
}

.footer-social a:hover {
    color: white;
    background-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.dark .footer-social a:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}
        
        /* Utility Classes */
        .text-center {
            text-align: center;
        }
        
        .mb-4 {
            margin-bottom: 16px;
        }
        
        .mb-6 {
            margin-bottom: 24px;
        }
        
        .mt-4 {
            margin-top: 16px;
        }
        
        .rounded-lg {
            border-radius: 12px;
        }
        
        /* Animations */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--meta-color);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            color: var(--section-title);
        }
        
        .empty-state p {
            font-size: 1.1rem;
            max-width: 400px;
            margin: 0 auto;
        }
        </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="/" class="logo-container">
                    <img src="{{ asset('PMIII.png') }}" alt="Logo PMI Banten" width="40" height="40" loading="eager">
                    <div class="logo-text">
                        <span>PMI BANTEN</span>
                        <span>Palang Merah Indonesia</span>
                    </div>
                </a>
                
                <!-- Search and Controls -->
                <div class="header-controls">
                    <!-- Search -->
                    <div class="search-container">
                        <form method="get" action="/search" class="search-form">
                            <i class="fa fa-search" style="color: var(--meta-color);"></i>
                            <input
                                type="search"
                                placeholder="Cari Kontak"
                                name="q"
                            />
                        </form>
                    </div>
                    
                    <!-- Dark Mode Toggle -->
                    <label class="dark-mode-toggle">
                        <input id="dark-mode-toggle" type="checkbox">
                        <span class="dark-mode-slider"></span>
                    </label>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="mobile-menu-button">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
@include('navigation')

    <!-- Main Content -->
    <main class="main-content container">
        <!-- Hero Section -->
        <section class="contact-hero fade-in">
            <div class="container">
                <h1>Hubungi PMI Banten</h1>
                <p>Tim profesional kami siap melayani dan membantu Anda dengan berbagai kebutuhan kemanusiaan</p>
            </div>
        </section>

        <!-- Contacts from Database -->
        <section class="contacts-section fade-in">
            <div class="section-header">
                <h2 class="section-title">Tim Kontak PMI Banten</h2>
                <p class="section-subtitle">Berikut adalah tim profesional kami yang siap melayani dan membantu Anda</p>
            </div>
            
            <div class="contacts-grid">
                @forelse($contacts as $contact)
                    @if($contact->is_active && !$contact->trashed())
                    <div class="contact-person-card">
                        <div class="contact-avatar">
                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                        </div>
                        <h3 class="contact-person-name">{{ $contact->name }}</h3>
                        
                        @if($contact->position)
                        <div class="contact-person-position">
                            {{ $contact->position }}
                        </div>
                        @endif
                        
                        @if($contact->notes)
                        <div class="contact-person-notes">
                            {{ $contact->notes }}
                        </div>
                        @endif
                        
                        <div class="contact-person-info">
                            @if($contact->email)
                            <div class="contact-person-info-item">
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                            </div>
                            @endif
                            
                            @if($contact->phone)
                            <div class="contact-person-info-item">
                                <i class="fas fa-phone"></i>
                                <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                            </div>
                            @endif
                            
                            @if($contact->address)
                            <div class="contact-person-info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $contact->address }}</span>
                            </div>
                            @endif
                        </div>
                        
                        <div class="status-badge status-active">
                            <i class="fas fa-check-circle mr-2"></i>Aktif
                        </div>
                    </div>
                    @endif
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <i class="fas fa-users"></i>
                        <h3>Belum Ada Data Kontak</h3>
                        <p>Data kontak tim PMI Banten akan segera tersedia</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

@include('footer')

    <script>
        // Dark mode toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            const storedDarkMode = localStorage.getItem('dark_mode');
            
            // Apply dark mode immediately to prevent flash
            if (storedDarkMode === '1') {
                document.documentElement.classList.add('dark');
                darkModeToggle.checked = true;
            }
            
            darkModeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('dark_mode', '1');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('dark_mode', '0');
                }
            });
            
            // Mobile menu functionality
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('open');
            });
            
            // Close mobile menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                    mobileMenu.classList.remove('open');
                }
            });
        });
                // Enhanced navigation scroll functionality
document.addEventListener('DOMContentLoaded', function() {
    const navMenu = document.querySelector('.nav-menu');
    const navContainer = document.querySelector('.nav-container');
    const leftIndicator = document.querySelector('.scroll-indicator.left');
    const rightIndicator = document.querySelector('.scroll-indicator.right');
    
    if (navMenu && navContainer) {
        // Tambahkan wrapper jika belum ada
        if (!navMenu.parentElement.classList.contains('nav-menu-wrapper')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'nav-menu-wrapper';
            navMenu.parentNode.insertBefore(wrapper, navMenu);
            wrapper.appendChild(navMenu);
            
            // Tambahkan scroll indicators
            const leftIndicator = document.createElement('div');
            leftIndicator.className = 'scroll-indicator left';
            leftIndicator.innerHTML = '<i class="fas fa-chevron-left"></i>';
            
            const rightIndicator = document.createElement('div');
            rightIndicator.className = 'scroll-indicator right';
            rightIndicator.innerHTML = '<i class="fas fa-chevron-right"></i>';
            
            wrapper.appendChild(leftIndicator);
            wrapper.appendChild(rightIndicator);
        }
        
        const indicators = {
            left: document.querySelector('.scroll-indicator.left'),
            right: document.querySelector('.scroll-indicator.right')
        };
        
        // Fungsi untuk update scroll indicators
        function updateScrollIndicators() {
            const scrollLeft = navMenu.scrollLeft;
            const scrollWidth = navMenu.scrollWidth;
            const clientWidth = navMenu.clientWidth;
            
            // Tampilkan/sembunyikan indicator kiri
            if (scrollLeft > 10) {
                indicators.left.classList.add('visible');
            } else {
                indicators.left.classList.remove('visible');
            }
            
            // Tampilkan/sembunyikan indicator kanan
            if (scrollLeft < scrollWidth - clientWidth - 10) {
                indicators.right.classList.add('visible');
            } else {
                indicators.right.classList.remove('visible');
            }
        }
        
        // Smooth scroll dengan klik indicator
        indicators.left.addEventListener('click', () => {
            navMenu.scrollBy({
                left: -200,
                behavior: 'smooth'
            });
        });
        
        indicators.right.addEventListener('click', () => {
            navMenu.scrollBy({
                left: 200,
                behavior: 'smooth'
            });
        });
        
        // Enhanced drag scroll functionality
        let isDown = false;
        let startX;
        let scrollLeft;
        let velocity = 0;
        let lastX = 0;
        let animationFrame;
        let lastTime = 0;
        
        // Mouse events
        navMenu.addEventListener('mousedown', (e) => {
            isDown = true;
            navMenu.classList.add('grabbing');
            startX = e.pageX - navMenu.offsetLeft;
            scrollLeft = navMenu.scrollLeft;
            lastX = e.pageX;
            lastTime = performance.now();
            
            // Cancel momentum scrolling
            cancelAnimationFrame(animationFrame);
            velocity = 0;
        });
        
        navMenu.addEventListener('mouseleave', () => {
            if (isDown) {
                isDown = false;
                navMenu.classList.remove('grabbing');
                startMomentumScroll();
            }
        });
        
        navMenu.addEventListener('mouseup', () => {
            if (isDown) {
                isDown = false;
                navMenu.classList.remove('grabbing');
                startMomentumScroll();
            }
        });
        
        navMenu.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            
            const x = e.pageX - navMenu.offsetLeft;
            const walk = (x - startX) * 1.5; // Scroll speed multiplier
            navMenu.scrollLeft = scrollLeft - walk;
            
            // Calculate velocity for momentum
            const currentTime = performance.now();
            const deltaTime = currentTime - lastTime;
            if (deltaTime > 0) {
                velocity = (lastX - e.pageX) / deltaTime;
                lastX = e.pageX;
                lastTime = currentTime;
            }
        });
        
        // Touch events for mobile
        navMenu.addEventListener('touchstart', (e) => {
            isDown = true;
            navMenu.classList.add('grabbing');
            startX = e.touches[0].pageX - navMenu.offsetLeft;
            scrollLeft = navMenu.scrollLeft;
            lastX = e.touches[0].pageX;
            lastTime = performance.now();
            
            cancelAnimationFrame(animationFrame);
            velocity = 0;
        }, { passive: true });
        
        navMenu.addEventListener('touchend', () => {
            if (isDown) {
                isDown = false;
                navMenu.classList.remove('grabbing');
                startMomentumScroll();
            }
        });
        
        navMenu.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            
            const x = e.touches[0].pageX - navMenu.offsetLeft;
            const walk = (x - startX) * 1.5;
            navMenu.scrollLeft = scrollLeft - walk;
            
            const currentTime = performance.now();
            const deltaTime = currentTime - lastTime;
            if (deltaTime > 0) {
                velocity = (lastX - e.touches[0].pageX) / deltaTime;
                lastX = e.touches[0].pageX;
                lastTime = currentTime;
            }
        }, { passive: true });
        
        // Momentum scrolling
        function startMomentumScroll() {
            cancelAnimationFrame(animationFrame);
            
            function momentumScroll() {
                if (Math.abs(velocity) > 0.01) {
                    navMenu.scrollLeft -= velocity * 16; // Adjust momentum strength
                    velocity *= 0.95; // Friction
                    animationFrame = requestAnimationFrame(momentumScroll);
                } else {
                    velocity = 0;
                }
                updateScrollIndicators();
            }
            
            animationFrame = requestAnimationFrame(momentumScroll);
        }
        
        // Mouse wheel horizontal scroll dengan easing
        navMenu.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = Math.max(-1, Math.min(1, (e.deltaY || -e.detail)));
            
            navMenu.scrollBy({
                left: delta * 60,
                behavior: 'smooth'
            });
            
            // Update indicators setelah scroll
            setTimeout(updateScrollIndicators, 300);
        }, { passive: false });
        
        // Update indicators on scroll
        navMenu.addEventListener('scroll', updateScrollIndicators);
        
        // Check on load and resize
        function checkScrollability() {
            if (navMenu.scrollWidth > navMenu.clientWidth) {
                navContainer.classList.add('scrollable');
                // Initial check untuk indicators
                setTimeout(updateScrollIndicators, 100);
            } else {
                navContainer.classList.remove('scrollable');
                indicators.left.classList.remove('visible');
                indicators.right.classList.remove('visible');
            }
        }
        
        checkScrollability();
        window.addEventListener('resize', checkScrollability);
        
        // Inisialisasi indicators
        updateScrollIndicators();
    }
});
    </script>
</body>
</html>