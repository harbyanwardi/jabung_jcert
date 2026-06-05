<style>
    /* Header Banner Image Styling - Full Width Stretch */
    .header-banner-wrapper {
        width: 100%;
        background: linear-gradient(to bottom, #a8dce8 0%, #c5e8f0 50%, #ffffff 100%);
        background-image: url('{{ asset("images/jcert-navbar.png") }}'), linear-gradient(to bottom, #a8dce8 0%, #c5e8f0 50%, #ffffff 100%);
        background-size: 100% auto, 100% 100%;
        background-repeat: no-repeat, no-repeat;
        background-position: center, 0 0;
        background-attachment: scroll, scroll;
        margin: 0;
        padding: 0;
        overflow: visible;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 992px) {
        .header-banner-wrapper {
            min-height: 180px;
            background-size: 100% auto, 100% 100%;
        }
    }

    @media (max-width: 768px) {
        .header-banner-wrapper {
            min-height: 160px;
            background-size: 100% auto, 100% 100%;
        }
    }

    @media (max-width: 576px) {
        .header-banner-wrapper {
            min-height: 140px;
            background-size: 100% auto, 100% 100%;
        }
    }

    /* Navigation Styling */
    .nav-jcert {
        background-color: #eaeaea;
        border-bottom: 3px solid #7ecfe0;
    }
    .nav-jcert .navbar-nav {
        align-items: stretch;
    }
    .nav-jcert .nav-item {
        display: flex;
        align-items: stretch;
        position: relative;
    }
    /* Separator: border kanan pada setiap nav-item */
    .nav-jcert .nav-item:not(:last-child)::after {
        content: '';
        display: block;
        width: 1px;
        background: linear-gradient(to bottom, transparent 15%, #b0cad6 35%, #b0cad6 65%, transparent 85%);
        align-self: stretch;
        flex-shrink: 0;
    }
    .nav-jcert .nav-item.nav-lang-divider::after {
        display: none; /* Hapus duplikat pada divider khusus */
    }
    .nav-jcert .nav-link {
        color: #333;
        font-weight: bold;
        text-align: center;
        font-size: 13px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .nav-jcert .nav-link:hover, .nav-jcert .nav-item.active .nav-link {
        background-color: #7ecfe0;
        color: #fff;
    }
    .nav-jcert .nav-link.active {
        background-color: #5bbdd6;
        color: #fff;
        box-shadow: inset 0 -3px 0 #2d9ab5;
    }

    /* Language Dropdown */
    .lang-switcher {
        position: relative;
        display: inline-block;
    }

    .lang-btn {
        background: none;
        border: none;
        color: #333;
        font-weight: bold;
        cursor: pointer;
        font-size: 13px;
        padding: 10px 10px;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s;
        height: 100%;
    }

    .lang-btn:hover {
        background-color: #7ecfe0;
        color: #fff;
    }

    .lang-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background-color: #fff;
        border: 1px solid #ddd;
        border-top: none;
        display: none;
        min-width: 150px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    .lang-dropdown.show {
        display: flex;
        flex-direction: column;
    }

    .lang-dropdown a {
        padding: 10px 15px;
        color: #333;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #eee;
        transition: all 0.3s;
    }

    .lang-dropdown a:last-child {
        border-bottom: none;
    }

    .lang-dropdown a:hover {
        background-color: #f0f8ff;
        color: #0066cc;
    }

    .nav-lang-divider {
        height: 20px;
        border-left: 2px solid #999;
        margin: 0 8px;
        align-self: center;
    }

    .nav-jcert-pusat {
        font-weight: 800;
        color: #1a7a9a !important;
    }

    .nav-jcert-pusat:hover {
        background-color: #1a7a9a !important;
        color: #fff !important;
    }
</style>

<!-- Header Banner with Image as Background -->
<div class="header-banner-wrapper"></div>

<nav class="nav-jcert navbar navbar-expand-lg p-0">
    <div class="container">
        <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav w-100 nav-justified">
                <li class="nav-item">
                    <a class="nav-link nav-jcert-pusat" href="https://www.j-cert.org" target="_blank">J-Cert Pusat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home', ['locale' => $current_locale]) }}">{{ __('menu.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'features']) }}">{{ __('menu.features') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'overview']) }}">{{ __('menu.overview') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('locations') ? 'active' : '' }}" href="{{ route('locations', ['locale' => $current_locale]) }}">{{ __('menu.locations') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('news.*') ? 'active' : '' }}" href="{{ route('news.index', ['locale' => $current_locale]) }}">{{ __('menu.news') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('faqs') ? 'active' : '' }}" href="{{ route('faqs', ['locale' => $current_locale]) }}">{{ __('menu.qna') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'organizer']) }}">{{ __('menu.organizer') }}</a>
                </li>
                <li class="nav-item nav-lang-divider d-none d-lg-block"></li>
                <li class="nav-item">
                    <div class="lang-switcher">
                        <button class="lang-btn dropdown-toggle" id="langDropdownBtn">
                            <i class="fas fa-globe"></i> {{ strtoupper($current_locale) }}
                        </button>
                        <div class="lang-dropdown" id="langDropdown">
                            <a href="{{ route(Route::currentRouteName() ?? 'home', array_merge(Route::current() ? Route::current()->parameters() : [], ['locale' => 'id'])) }}">
                                <i class="fas fa-flag" style="color: #e60012;"></i> ID (Bahasa)
                            </a>
                            <a href="{{ route(Route::currentRouteName() ?? 'home', array_merge(Route::current() ? Route::current()->parameters() : [], ['locale' => 'en'])) }}">
                                <i class="fas fa-flag" style="color: #002868;"></i> EN (English)
                            </a>
                            <a href="{{ route(Route::currentRouteName() ?? 'home', array_merge(Route::current() ? Route::current()->parameters() : [], ['locale' => 'ja'])) }}">
                                <i class="fas fa-flag" style="color: #bc002d;"></i> JA (日本語)
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    // Language Dropdown Toggle
    const langDropdownBtn = document.getElementById('langDropdownBtn');
    const langDropdown = document.getElementById('langDropdown');

    if (langDropdownBtn) {
        langDropdownBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown.classList.toggle('show');
        });
        
        document.addEventListener('click', () => {
            langDropdown.classList.remove('show');
        });
    }
</script>