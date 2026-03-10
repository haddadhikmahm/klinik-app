@extends('layouts.standalone')

@section('title', 'Apotek & Pembayaran')

@section('content')
<div class="mb-4">
    <a href="{{ route('home') }}" class="btn btn-label-secondary">
        <i class="bx bx-chevron-left me-1"></i> Kembali ke Home
    </a>
</div>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="bx bx-capsule me-2"></i> Antrean Apotek & Kasir</h5>
                <span class="badge bg-label-secondary">{{ now()->format('d M Y') }}</span>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 80px;">No. Antre</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($appointments as $app)
                        <tr>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-label-primary fs-6">{{ $app->queue_number }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $app->patient->name }}</span>
                                    <small class="text-muted">{{ $app->patient->phone ?? '-' }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="text-body">{{ $app->doctor->name ?? '-' }}</span>
                            </td>
                            <td class="text-center">
                                @if($app->status == 'pharmacy')
                                    <span class="badge bg-label-info px-3"><i class="bx bx-time-five me-1"></i>Menunggu Pembayaran</span>
                                @elseif($app->status == 'done')
                                    <span class="badge bg-label-success px-3"><i class="bx bx-check-circle me-1"></i>Selesai / Lunas</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($app->status == 'pharmacy')
                                    <a href="{{ route('pharmacy.checkout', $app) }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                                        <i class="bx bx-receipt me-1"></i> Checkout & Bayar
                                    </a>
                                @else
                                    <div class="btn-group">
                                        <a href="{{ route('pharmacy.receipt', $app) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                                            <i class="bx bx-printer me-1"></i> Kuitansi
                                        </a>
                                        <a href="{{ route('pharmacy.sickNote', $app) }}" class="btn btn-outline-info btn-sm">
                                            <i class="bx bx-file me-1"></i> Surat Sakit
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-center p-4">
                                    <i class="bx bx-loader-alt mb-3 text-light" style="font-size: 4rem;"></i>
                                    <h6 class="text-muted">Tidak ada antrean apotek saat ini.</h6>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0">
                {{ $appointments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
