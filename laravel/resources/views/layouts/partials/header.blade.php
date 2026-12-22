<!-- Header Start -->
<div class="header-area">
    <div class="main-header ">
        <div class="header-top d-none d-lg-block">
            <div class="container-fluid">
                <div class="col-xl-12">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="header-info-left">
                            <ul>     
                                <li><i class="fas fa-map-marker-alt"></i>Jl Arcamanik 38B , Mandalajati - Bandung</li>
                                <li><i class="fas fa-envelope"></i>marketing@cum.co.id</li>
                                <li><span id="tanggalwaktu"></span></li>
                            </ul>
                        </div>	
                        <div class="header-info-right">
                            <ul class="header-social">    
                                <li><a href="https://www.instagram.com/ppobsyariahbukopin" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="https://web.facebook.com/ppobbayarcepat" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom top-bg header-sticky">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-xl-2 col-lg-1 col-md-1">
                        <div class="logo">
                            <a href="{{ url('/') }}"><img src="assets/img/logo/logo.png" width="250" height="25" alt=""></a>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-8 col-md-8">
                        <!-- Main-menu -->
                        <div class="main-menu f-right d-none d-lg-block">
                            <nav> 
                                <ul id="navigation">
                                    <li><a href="{{ url('/') }}">Home</a></li>
                                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                                    <li><a href="{{ route('ppob') }}">Agen PPOB - SBPAYS</a></li>
                                    <li><a href="{{ route('kurir') }}">Agen Kurir - POS IND </a></li>
                                    <li><a href="{{ route('miniatm') }}">Agen Mini ATM</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>             
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->