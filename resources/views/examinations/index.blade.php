@extends('layouts.standalone')

@section('title', 'Pemeriksaan Medis')

@section('content')
<div class="row">
    <!-- Kolom Utama: Antrean Pemeriksaan -->
    <div class="col-12">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header border-bottom bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="bx bx-list-ol me-2"></i> Antrean Pemeriksaan Hari Ini</h5>
                <span class="badge bg-label-primary px-3 py-2">{{ \Carbon\Carbon::today()->format('d M Y') }}</span>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 100px;">No. Antrean</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse ($appointments as $app)
                        <tr class="{{ $app->status == 'consulting' ? 'table-primary bg-label-primary' : '' }}">
                            <td class="text-center">
                                <span class="badge bg-primary fs-6 fw-bold shadow-sm" style="min-width: 40px;">{{ $app->queue_number }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $app->patient->name ?? 'N/A' }}</span>
                                    <small class="text-muted">{{ $app->patient->date_of_birth ? $app->patient->date_of_birth->age . ' Tahun' : '-' }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-label-info p-1 me-2"><i class="bx bx-plus-medical small"></i></div>
                                    <span class="small fw-medium">{{ $app->doctor->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($app->status == 'waiting')
                                    <span class="badge bg-label-warning px-3"><i class="bx bx-time-five me-1"></i>Menunggu</span>
                                @elseif($app->status == 'consulting')
                                    <span class="badge bg-info px-3"><i class="bx bx-pulse bx-flashing me-1"></i>Sedang Diperiksa</span>
                                @elseif($app->status == 'pharmacy')
                                    <span class="badge bg-label-info px-3"><i class="bx bx-capsule me-1"></i>Antre Obat</span>
                                @elseif($app->status == 'done')
                                    <span class="badge bg-label-success px-3"><i class="bx bx-check-circle me-1"></i>Selesai</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($app->status == 'waiting')
                                    <form action="{{ route('examinations.process', $app) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm">
                                            <i class="bx bx-phone-call me-1"></i> Panggil Pasien
                                        </button>
                                    </form>
                                @elseif(in_array($app->status, ['consulting', 'pharmacy']))
                                    <a href="{{ route('examinations.examine', $app) }}" class="btn btn-success btn-sm px-3 shadow-sm">
                                        <i class="bx bx-edit me-1"></i> Edit Pemeriksaan
                                    </a>
                                @else
                                    <span class="text-muted small">Sudah Diperiksa</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-center p-4">
                                    <i class="bx bx-sleep mb-3 text-light" style="font-size: 4rem;"></i>
                                    <h6 class="text-muted">Tidak ada antrean pemeriksaan saat ini.</h6>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($appointments->hasPages())
            <div class="card-footer border-top bg-white py-3">
                {{ $appointments->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
