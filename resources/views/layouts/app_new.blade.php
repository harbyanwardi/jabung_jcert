<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'J-Cert Indonesia - Certificate of Japanese as a Foreign Language')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #333333;
        }
        
        /* Header Gradient Background sesuai gambar */
        .jcert-header {
            background: linear-gradient(to bottom, #7cd1f9 0%, #ffffff 100%);
            padding: 20px 0 10px 0;
        }

        /* Language Picker Selector */
        .lang-picker {
            background-color: #eeeeee;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            padding: 6px 0;
            font-size: 14px;
        }
        .lang-flag {
            width: 24px;
            height: auto;
            border: 1px solid #ccc;
            margin-left: 5px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .lang-flag:hover {
            opacity: 0.8;
        }

        /* Custom Navigation Bar Styling */
        .jcert-navbar {
            background-color: #f1f1f1;
            border-bottom: 1px solid #e0e0e0;
            padding: 0;
        }
        .jcert-navbar .nav-link {
            color: #555555;
            font-size: 15px;
            font-weight: 500;
            padding: 12px 20px !important;
            text-decoration: none;
        }
        .jcert-navbar .nav-link:hover {
            background-color: #e0e0e0;
            color: #000000;
        }
        .jcert-navbar .nav-link.active-link {
            color: #0000ff;
            text-decoration: underline;
            font-weight: bold;
        }

        /* Banner & Content Wrapper */
        .hero-banner {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
            background-color: #fff;
        }
        .schedule-box {
            border: 2px solid #cccccc;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
    </style>
    @stack('styles')
</head>
<body>

    @include('partials.header')

    <div class="container my-4">
        @yield('content')
    </div>

    <footer class="bg-light text-center py-3 border-top mt-5">
        <div class="container">
            <small class="text-muted">&copy; {{ date('Y') }} J-Cert Indonesia. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>