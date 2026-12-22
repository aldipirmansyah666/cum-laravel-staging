@extends('layouts.AppLayout')

@section('title', 'Mini ATM')
@section('description', 'Layanan Agen Mini ATM - EDC, Tarik Tunai, dan Transfer Bank')

@section('content')

<!-- Mini ATM Start -->
<div class="miniatm-area">
    <div class="container">
        <div class="row g-4">
            <!-- Mini ATM Produk -->
            <div class="col-xl-4 col-md-6">
                <div class="single-miniatm mb-4">
                    <div class="miniatm-icon">
                        <i class="fas fa-at"></i>
                    </div>
                    <h3>Produk</h3>
                    <p>Specifikasi produk Mini ATM dan EDC</p>
                    <a href="{{ route('miniatm.produk') }}" class="btn btn-primary">Layanan Produk</a>
                </div>
            </div>
            
            <!-- Mini ATM Deposit -->
            <div class="col-xl-4 col-md-6">
                <div class="single-miniatm mb-4">
                    <div class="miniatm-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3>Deposit</h3>
                    <p>Layanan deposit untuk rekening Mini ATM</p>
                    <a href="{{ route('miniatm.deposit') }}" class="btn btn-primary">Layanan Deposit</a>
                </div>
            </div>
            
            <!-- Mini ATM Daftar -->
            <div class="col-xl-4 col-md-6">
                <div class="single-miniatm mb-4">
                    <div class="miniatm-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Daftar Agen</h3>
                    <p>Daftar menjadi agent Mini ATM</p>
                    <a href="{{ route('miniatm.daftar.agen') }}" class="btn btn-primary">Daftar Agen</a>
                </div>
            </div>
        </div>
        
        <!-- Mini ATM Demo -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>Demo Aplikasi</h3>
                <p>Lakukan demo lengkap fitur Mini ATM kami:</p>
                <ul class="miniatm-features">
                    <li><i class="fas fa-tasks"></i> Tarik tunai semua ATM Bank</li>
                    <li><i class="fas fa-exchange-alt"></i> Transfer tunai semua Bank</li>
                    <li><i class="fas fa-list"></i> Cek Saldo semua ATM Bank</li>
                    <li><i class="fas fa-piggy-bank"></i> Pencairan PKH</li>
                </ul>
            </div>
        </div>
        
        <!-- Mini ATM Demo Aplikasi Link -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Demo Aplikasi SbPays</h5>
                        <p class="card-text">Lihat demonstrasi fitur-fitur kami melalui link demo di bawah ini.</p>
                        <a href="#" class="btn btn-primary">Lihat Demo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Mini ATM End -->

@endsection