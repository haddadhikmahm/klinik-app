@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Welcome Card -->
    <div class="col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}! 🎉</h5>
                        <p class="mb-4">
                            Semua sistem berjalan dengan baik hari ini. Anda memiliki <span class="fw-bold text-primary">{{ $antrean_hari_ini }}</span> antrean terdaftar untuk ditangani.
                        </p>

                        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">Lihat Antrean</a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img
                            src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}"
                            height="140"
                            alt="View Badge User"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Cards Right -->
    <div class="col-lg-4 col-md-4 order-1">
        <div class="row">
            <!-- Total Pasien -->
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <a href="{{ route('patients.index') }}" class="text-decoration-none">
                    <div class="card h-100 bg-label-info">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-info"><i class="bx bx-user"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1 text-dark">Total Pasien</span>
                            <h3 class="card-title mb-2 text-dark">{{ $total_pasien }}</h3>
                            <small class="text-primary fw-semibold">Terdaftar</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Antrean Hari Ini -->
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <a href="{{ route('appointments.index') }}" class="text-decoration-none">
                    <div class="card h-100 bg-label-primary">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-primary"><i class="bx bx-calendar"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1 text-dark">Antrean Hari Ini</span>
                            <h3 class="card-title text-nowrap mb-1 text-dark">{{ $antrean_hari_ini }}</h3>
                            <small class="text-primary fw-semibold">Pendaftaran</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stat Cards Bottom -->
<div class="row">
    <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2 mb-4">
        <!-- Antrean Apotek -->
        <a href="{{ route('pharmacy.index') }}" class="text-decoration-none">
            <div class="card h-100 bg-label-warning">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-warning"><i class="bx bx-capsule"></i></span>
                        </div>
                    </div>
                    <span class="d-block mb-1 text-dark">Antrean Apotek</span>
                    <h3 class="card-title text-nowrap mb-2 text-dark">{{ $antrean_apotek }}</h3>
                    <small class="text-dark fw-semibold">Garis Tunggu Obat</small>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-8 col-lg-8 order-3 order-md-2 mb-4">
        <!-- Pendapatan Hari Ini -->
        <a href="{{ route('pharmacy.index') }}" class="text-decoration-none">
            <div class="card h-100 bg-label-success">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-success"><i class="bx bx-wallet"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1 text-dark">Pendapatan Hari Ini</span>
                    <h3 class="card-title mb-2 text-dark">Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3>
                    <small class="text-dark fw-semibold">Dari transaksi lunas</small>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
