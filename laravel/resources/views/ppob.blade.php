@extends('layouts.AppLayout')

@section('title', 'PPOB - SBPAYS')
@section('description', 'Layanan PPOB SBPAYS - Tagihan PLN, PDAM, BPJS, Telkom, dan ribuan layanan lain')

@section('content')

<!-- PPOB Start -->
<div class="ppob-area">
    <div class="container">
        <div class="row g-4">
            <!-- PPOB Deposit -->
            <div class="col-xl-4 col-md-6">
                <div class="single-ppob mb-4">
                    <div class="ppob-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3>Deposit</h3>
                    <p>Layanan deposit tagihan untuk berbagai provider</p>
                    <a href="{{ route('ppob.deposit') }}" class="btn btn-primary">Layanan Deposit</a>
                </div>
            </div>
            
            <!-- PPOB Produk -->
            <div class="col-xl-4 col-md-6">
                <div class="single-ppob mb-4">
                    <div class="ppob-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3>Produk</h3>
                    <p>Ribuan produk tagihan dan pulsa</p>
                    <a href="{{ route('ppob.produk') }}" class="btn btn-primary">Layanan Produk</a>
                </div>
            </div>
            
            <!-- PPOB Daftar -->
            <div class="col-xl-4 col-md-6">
                <div class="single-ppob mb-4">
                    <div class="ppob-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Daftar</h3>
                    <p>Daftar sebagai mitra PPOB</p>
                    <a href="{{ route('ppob.daftar.loket') }}" class="btn btn-primary">Daftar Loket</a>
                    <a href="{{ route('ppob.daftar.subca') }}" class="btn btn-outline">Daftar Sub CA</a>
                    <a href="{{ route('ppob.daftar.ca') }}" class="btn btn-outline">Daftar CA</a>
                </div>
            </div>
        </div>
        
        <!-- PPOB Sub Section -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>Layanan Terlengkap</h3>
                <p>Kami menawarkan lebih dari 260 layanan tagihan termasuk:</p>
                <ul class="ppob-services">
                    <li><i class="fas fa-plus"></i> PLN</li>
                    <li><i class="fas fa-plus"></i> PDAM</li>
                    <li><i class="fas fa-plus"></i> BPJS Kesehatan</li>
                    <li><i class="fas fa-plus"></i> BPJS Tenaga</li>
                    <li><i class="fas fa-plus"></i> Telkom</li>
                    <li><i class="fas fa-plus"></i> dan ribuan lain</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- PPOB End -->

@endsection