@extends('layouts.AppLayout')

@section('title', 'PT. CIPTA USAHA MAKMUR — Tentang Kami')
@section('description', 'Tentang PT. Cipta Usaha Makmur — Mitra resmi PPOB SBPays, Agen Kurir POS Indonesia & Agen Mini ATM')

@section('content')

<!-- About Start -->
<div class="about-area">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="about-img">
                    <img src="assets/img/about.jpg" alt="About" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <span class="sub-title">Tentang Kami</span>
                    <h2>PT. CIPTA USAHA MAKMUR</h2>
                    <p>PT. Cipta Usaha Makmur adalah perusahaan teknologi yang berkomitmen menyediakan solusi pembayaran dan logistik terintegrasi sejak 2009. Kami telah menjadi partner yang terpercaya bagi ratusan mitra di seluruh Indonesia.</p>
                    <p>Dengan infrastruktur yang kuat dan tim profesional, kami menawarkan layanan PPOB, Kurir POS, dan Mini ATM yang memudahkan mitra dalam menjalankan bisnis mereka setiap harinya.</p>
                    <div class="about-meta">
                        <span>Established: 2009</span>
                        <span>Head Office: Bandung, Indonesia</span>
                        <span>Status: Aktif</span>
                    </div>
                    <a href="{{ route('contact') }}" class="btn btn-accent">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

@endsection