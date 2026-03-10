@extends('layouts.standalone')

@section('title', 'Kuitansi Pembayaran')

@section('content')
<div class="mb-4">
    <a href="{{ route('pharmacy.index') }}" class="btn btn-label-secondary">
        <i class="bx bx-chevron-left me-1"></i> Kembali ke Antrean
    </a>
</div>
<div class="row justify-content-center">
    <div class="col-md-8 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <h5 class="mb-0 fw-bold">Kuitansi Pembayaran</h5>
            <div>
                <button onclick="window.print()" class="btn btn-primary d-flex align-items-center shadow-sm">
                    <i class="bx bx-printer me-1"></i> Cetak Kuitansi
                </button>
            </div>
        </div>

        <div class="card shadow-none border receipt-container">
            <div class="card-body p-5">
                <!-- Header Kuitansi -->
                <div class="text-center mb-4 border-bottom pb-4">
                    <h2 class="fw-bold text-uppercase mb-1">Klinik Pratama Ad-Dhikmah</h2>
                    <p class="mb-0 text-muted">Jln. Raya Utama No. 123, Kel. Sukamaju, Kec. Bahagia</p>
                    <p class="mb-0 text-muted">Telp: (021) 1234-5678 | Email: info@klinikadhikmah.com</p>
                </div>

                <!-- Info Invoice -->
                <div class="row mb-4">
                    <div class="col-6">
                        <small class="text-muted d-block text-uppercase">DIBAYAR OLEH:</small>
                        <h5 class="fw-bold mb-0 text-primary">{{ $appointment->patient->name }}</h5>
                        <p class="mb-0">{{ $appointment->patient->address ?? '-' }}</p>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted d-block text-uppercase">NOMOR INVOICE:</small>
                        <h5 class="fw-bold mb-1">{{ $appointment->transaction->receipt_number }}</h5>
                        <small class="text-muted d-block">{{ $appointment->transaction->paid_at->format('d M Y, H:i') }}</small>
                    </div>
                </div>

                <!-- Table Item -->
                <div class="table-responsive mb-4">
                    <table class="table table-borderless table-sm">
                        <thead class="border-top border-bottom">
                            <tr>
                                <th class="py-2">Item Deskripsi</th>
                                <th class="py-2 text-center">Jumlah</th>
                                <th class="py-2 text-end">Harga Satuan</th>
                                <th class="py-2 text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-3">Biaya Konsultasi Dokter ({{ $appointment->doctor->name }})</td>
                                <td class="py-3 text-center">1</td>
                                <td class="py-3 text-end">Rp {{ number_format($appointment->transaction->consultation_fee, 0, ',', '.') }}</td>
                                <td class="py-3 text-end">Rp {{ number_format($appointment->transaction->consultation_fee, 0, ',', '.') }}</td>
                            </tr>
                            @if($appointment->medicalRecord && $appointment->medicalRecord->prescriptions->count() > 0)
                                @foreach($appointment->medicalRecord->prescriptions as $p)
                                <tr>
                                    <td class="py-3">
                                        <div class="fw-bold">{{ $p->medicine->name }}</div>
                                        <small class="text-muted">{{ $p->instruction }}</small>
                                    </td>
                                    <td class="py-3 text-center text-dark">{{ $p->quantity }}</td>
                                    <td class="py-3 text-end text-dark">Rp {{ number_format($p->medicine->selling_price, 0, ',', '.') }}</td>
                                    <td class="py-3 text-end fw-bold text-dark">Rp {{ number_format($p->medicine->selling_price * $p->quantity, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot class="border-top">
                            <tr>
                                <th colspan="3" class="text-end pt-3 text-muted">TOTAL:</th>
                                <th class="text-end pt-3 text-dark fs-5">Rp {{ number_format($appointment->transaction->grand_total, 0, ',', '.') }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end text-muted pb-3">DIBAYAR ({{ strtoupper($appointment->transaction->payment_method) }}):</th>
                                <th class="text-end pb-3 text-success fs-5">Rp {{ number_format($appointment->transaction->amount_paid, 0, ',', '.') }}</th>
                            </tr>
                            @if($appointment->transaction->payment_method == 'cash')
                            <tr class="bg-light">
                                <th colspan="3" class="text-end py-2 text-muted fw-bold">KEMBALIAN:</th>
                                <th class="text-end py-2 text-danger fw-bold">Rp {{ number_format($appointment->transaction->change, 0, ',', '.') }}</th>
                            </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>

                <!-- Footer Kuitansi -->
                <div class="row pt-5">
                    <div class="col-8">
                        <p class="small text-muted mb-0">Catatan:</p>
                        <ul class="small text-muted ps-3">
                            <li>Obat yang sudah dibeli tidak dapat ditukar atau dikembalikan.</li>
                            <li>Kumpulkan struk ini jika diperlukan untuk klaim asuransi.</li>
                        </ul>
                    </div>
                    <div class="col-4 text-center">
                        <small class="text-muted d-block mb-4">Kasir Klinik,</small>
                        <div class="mt-4 border-bottom w-75 mx-auto"></div>
                        <small class="fw-bold text-uppercase mt-1 d-block">{{ auth()->user()->name }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4 no-print">
            <a href="{{ route('pharmacy.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bx bx-arrow-back me-1"></i> Kembali ke Antrean
            </a>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    .receipt-container, .receipt-container * { visibility: visible; }
    .receipt-container { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
    .no-print { display: none !important; }
}
</style>
@endsection
