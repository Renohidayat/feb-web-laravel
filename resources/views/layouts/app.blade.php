<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <meta name="description" content="Fakultas Ekonomi dan Bisnis Universitas Sebelas April Sumedang. Program Studi Manajemen dan Akuntansi, biaya terjangkau. Daftar PMB UNSAP sekarang!">
    <meta name="keywords" content="FEB UNSAP, Fakultas Ekonomi Bisnis, Universitas Sebelas April, Manajemen, Akuntansi, Sumedang, PMB UNSAP">
    <meta name="author" content="FEB UNSAP">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@yield('meta')
    <meta name="description" content="Fakultas Ekonomi dan Bisnis Universitas Sebelas April Sumedang.">
<meta name="keywords" content="FEB UNSAP, Fakultas Ekonomi Bisnis, Universitas Sebelas April, Manajemen, Akuntansi, Sumedang">
<meta name="author" content="FEB UNSAP">
<meta name="robots" content="index, follow">
<link rel="canonical" href="{{ url()->current() }}">


    @verbatim
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollegeOrUniversity",
        "name": "Fakultas Ekonomi dan Bisnis UNSAP",
        "alternateName": "FEB UNSAP",
        "url": "https://feb.unsap.ac.id",
        "logo": "https://feb.unsap.ac.id/assets/img/logo/logo.png",
        "description": "Fakultas Ekonomi dan Bisnis Universitas Sebelas April Sumedang",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Sumedang",
            "addressRegion": "Jawa Barat",
            "addressCountry": "ID"
        }
    }
    </script>
    @endverbatim

    <title>{{ config('app.name', 'FEB UNSAP') }} - @yield('title', 'Fakultas Ekonomi dan Bisnis')</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/logo/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo/logo.png') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.styles')
    @stack('styles')

    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-[#1a1a2e] antialiased">

    @stack('preloader')
    @include('layouts.partials.navbar')

    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.scripts')
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
            window.closeModal = function(event) {
                const modal = document.getElementById('detailModal');
                if (modal) {
                    if (!event || event.target.id === 'detailModal') {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }
                }
            };
        });
    </script>
</body>
</html>