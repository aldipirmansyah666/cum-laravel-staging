@extends('layouts.AppLayout')

@section('title', 'Kurir POS Indonesia')
@section('description', 'Layanan Agen Kurir POS Indonesia - Pengiriman Surat, Dokumen & Barang')

@section('content')

<!-- Kurir Start -->
<div class="kurir-area">
    <div class="container">
        <div class="row g-4">
            <!-- Kurir Deposit -->
            <div class="col-xl-4 col-md-6">
                <div class="single-kurir mb-4">
                    <div class="kurir-icon">
                        <i class="fas fa-dolly"></i>
                    </div>
                    <h3>Deposit</h3>
                    <p>Layanan deposit untuk pengelolaan kas aplikasi</p>
                    <a href="{{ route('kurir.deposit') }}" class="btn btn-primary">Layanan Deposit</a>
                </div>
            </div>
            
            <!-- Kurir Produk -->
            <div class="col-xl-4 col-md-6">
                <div class="single-kurir mb-4">
                    <div class="kurir-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3>Produk</h3>
                    <p>Paket pengiriman surat, dokument, dan barang</p>
                    <a href="{{ route('kurir.produk') }}" class="btn btn-primary">Layanan Produk</a>
                </div>
            </div>
            
            <!-- Kurir Daftar -->
            <div class="col-xl-4 col-md-6">
                <div class="single-kurir mb-4">
                    <div class="kurir-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Daftar Agen</h3>
                    <p>Daftar menjadi agent kurir POS Indonesia</p>
                    <a href="{{ route('kurir.daftar') }}" class="btn btn-primary">Daftar Sekarang</a>
                </div>
            </div>
        </div>
        
        <!-- Kurir Tutorial -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>Tutorial & Panduan</h3>
                <p>Pelajari cara menggunakan sistem kurir kami:</p>
                <ul class="kurir-tutorial">
                    <li><i class="fas fa-book"></i> Panduan Instalasi Aplikasi</li>
                    <li><i class="fas fa-map-marker"></i> Tutorial Bagging dan R7</li>
                    <li><i class="fas fa-truck"></i> Tutorial Transaksi Kurir Reguler COD</li>
                    <li><i class="fas fa-code"></i> Tutorial Transaksi Non COD</li>
                </ul>
            </div>
        </div>
        
        <!-- Kurir Form -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>Formulir Registrasi</h3>
                <p>Silakan lengkapi formulir pendaftaran di bawah ini:</p>
                {{-- Form registrasi akan ditambahkan di sini --}}
            </div>
        </div>
    </div>
</div>
<!-- Kurir End -->

@endsection