<!DOCTYPE html>
<html lang="{{ $current_locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'J-Cert Indonesia - Japanese Language Proficiency Test')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        * {
            font-family: sans-serif;
        }
        body {
            font-family: sans-serif;
            background: linear-gradient(180deg, #dce7f5 0%, #ebf3fb 200px, #f8fafc 100%);
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', 'Tahoma', sans-serif;
            font-weight: 700;
        }
    </style>
    
    @yield('styles')
</head>
<body>

    <!-- Header Navigation -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <h3>J-Cert Indonesia</h3>
                <p>Situs resmi khusus Indonesia dari J-Cert Global (International Human Resources Development Organization). Mengukur dan mensertifikasi kemampuan bahasa Jepang Anda secara internasional.</p>
                <div class="social-links">
                    <!-- Social icons here if needed -->
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Menu</h4>
                <ul>
                    <li><a href="{{ route('home', ['locale' => $current_locale]) }}">{{ __('menu.home') }}</a></li>
                    <li><a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'features']) }}">{{ __('menu.features') }}</a></li>
                    <li><a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'overview']) }}">{{ __('menu.overview') }}</a></li>
                    <li><a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'process']) }}">{{ __('menu.process') }}</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>{{ __('menu.organizer') }}</h4>
                <ul>
                    <li><a href="{{ route('schools', ['locale' => $current_locale]) }}">{{ __('menu.schools') }}</a></li>
                    <li><a href="{{ route('news.index', ['locale' => $current_locale]) }}">{{ __('menu.news') }}</a></li>
                    <li><a href="{{ route('faqs', ['locale' => $current_locale]) }}">{{ __('menu.qna') }}</a></li>
                    <li><a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'privacy']) }}">{{ __('menu.policy') }}</a></li>
                </ul>
            </div>
            
            <div class="footer-contact">
                <h4>{{ __('menu.contact') }}</h4>
                <p>Email: info@j-cert.org.id</p>
                <p>Telepon: +62 21-0000-0000</p>
                <p>Alamat: Jl. Nurul Huda No.26, RT.002/RW.001, Bantargebang, Kec. Bantar Gebang, Kota Bks, Jawa Barat 17151</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container footer-bottom-container">
                <p>&copy; {{ date('Y') }} J-Cert Indonesia. All Rights Reserved. Powered by Global J-Cert.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>
