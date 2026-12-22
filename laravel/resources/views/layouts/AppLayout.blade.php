<!doctype html>
<html lang="id" class="no-js">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>@yield('title', 'PT. CIPTA USAHA MAKMUR')</title>
        <meta name="description" content="@yield('description', 'PT. Cipta Usaha Makmur — Mitra resmi PPOB, Agen Kurir POS Indonesia & Agen Mini ATM')">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#002D5B">

        <!-- Favicon -->
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">

        <!-- CSS here -->
        @vite('resources/css/app.css')
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
        
        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    </head>
    <body class="font-jakarta antialiased">
        
        <!-- Header -->
        <header>
            @include('layouts.partials.header')
        </header>
        
        <!-- Main Content -->
        <main>
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer>
            @include('layouts.partials.footer')
        </footer>
        
        <!-- Fixed Marquee -->
        <div class="marquee-container">
            <div class="marquee-content">
                <div class="marquee-item">
                    <i class='fas fa-exclamation-triangle'></i>
                    <span><strong>HATI-HATI TERHADAP PENIPUAN</strong> yang mengatasnamakan PT CIPTA USAHA MAKMUR, MODUS PENIPUAN PENCAIRAN BANTUAN BLT, MODUS PENIPUAN BANTUAN TOKEN HARIAN, MODUS PENIPUAN PENERIMAAN PEGAWAI, dan MODUS PENIPUAN LAIN LAINNYA ! Silahkan Hubungi Call Center kami di 0822-1756-9689</span>
                </div>
                <div class="marquee-item">
                    <i class='fas fa-exclamation-triangle'></i>
                    <span><strong>HATI-HATI TERHADAP PENIPUAN</strong> yang mengatasnamakan PT CIPTA USAHA MAKMUR, MODUS PENIPUAN PENCAIRAN BANTUAN BLT, MODUS PENIPUAN BANTUAN TOKEN HARIAN, MODUS PENIPUAN PENERIMAAN PEGAWAI, dan MODUS PENIPUAN LAIN LAINNYA ! Silahkan Hubungi Call Center kami di 0822-1756-9689</span>
                </div>
                <div class="marquee-item">
                    <i class='fas fa-exclamation-triangle'></i>
                    <span><strong>HATI-HATI TERHADAP PENIPUAN</strong> yang mengatasnamakan PT CIPTA USAHA MAKMUR, MODUS PENIPUAN PENCAIRAN BANTUAN BLT, MODUS PENIPUAN BANTUAN TOKEN HARIAN, MODUS PENIPUAN PENERIMAAN PEGAWAI, dan MODUS PENIPUAN LAIN LAINNYA ! Silahkan Hubungi Call Center kami di 0822-1756-9689</span>
                </div>
            </div>
        </div>
        
        <!-- JS here -->
        @vite('resources/js/app.js')
        
    </body>
</html>