@extends('layouts.standalone')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="mb-4">
    <a href="{{ route('pharmacy.index') }}" class="btn btn-label-secondary">
        <i class="bx bx-chevron-left me-1"></i> Kembali ke Antrean
    </a>
</div>
<div class="row">
    <!-- Rincian Biaya -->
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="bx bx-receipt me-2"></i> Rincian Biaya Pasien</h5>
            </div>
            <div class="card-body mt-3">
                <div class="d-flex align-items-center mb-4 p-3 bg-label-primary rounded">
                    <div class="avatar avatar-md me-3">
                        <span class="avatar-initial rounded bg-primary">{{ $appointment->queue_number }}</span>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $appointment->patient->name }}</h6>
                        <small class="text-muted">Dokter: {{ $appointment->doctor->name }}</small>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-sm">
                        <thead>
                            <tr class="border-bottom">
                                <th>Item / Deskripsi</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Biaya Konsultasi Dokter</td>
                                <td class="text-center">1</td>
                                <td class="text-end">Rp {{ number_format($consultationFee, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($consultationFee, 0, ',', '.') }}</td>
                            </tr>
                            @if($appointment->medicalRecord && $appointment->medicalRecord->prescriptions->count() > 0)
                                @foreach($appointment->medicalRecord->prescriptions as $p)
                                <tr>
                                    <td>{{ $p->medicine->name }}</td>
                                    <td class="text-center">{{ $p->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($p->medicine->selling_price, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($p->medicine->selling_price * $p->quantity, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="border-top">
                                <th colspan="3" class="text-end pt-3">Total Biaya Obat:</th>
                                <td class="text-end pt-3">Rp {{ number_format($medicineCost, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end fs-5 fw-bold text-primary">GRAND TOTAL:</th>
                                <th class="text-end fs-5 fw-bold text-primary">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pembayaran -->
    <div class="col-md-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="bx bx-credit-card me-2"></i> Proses Pembayaran</h5>
            </div>
            <div class="card-body mt-3">
                <form action="{{ route('pharmacy.payment', $appointment) }}" method="POST" id="form-pembayaran">
                    @csrf
                    <input type="hidden" name="consultation_fee" value="{{ $consultationFee }}">
                    <input type="hidden" name="total_medicine_cost" value="{{ $medicineCost }}">
                    <input type="hidden" name="grand_total" value="{{ $grandTotal }}">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="payment_method" id="method-cash" value="cash" checked>
                                <label class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center" for="method-cash">
                                    <i class="bx bx-money fs-3 mb-1"></i>
                                    <span>Tunai (Cash)</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="payment_method" id="method-qr" value="transfer">
                                <label class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center" for="method-qr">
                                    <i class="bx bx-qr-scan fs-3 mb-1"></i>
                                    <span>QRIS / Transfer</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Input Tunai -->
                    <div id="section-cash">
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="amount_paid">Uang Diterima (Rp)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="amount_paid" id="amount_paid" value="0" min="{{ $grandTotal }}" required>
                            </div>
                        </div>
                        <div class="mb-4 p-3 bg-light rounded text-center">
                            <small class="text-muted d-block">Kembalian</small>
                            <h3 class="fw-bold mb-0 text-success" id="display-change">Rp 0</h3>
                        </div>
                    </div>

                    <!-- Tampilan QR -->
                    <div id="section-qr" class="d-none">
                        <div class="text-center mb-4 p-3 border rounded">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=KLINIK-APP-PAYMENT-{{ $grandTotal }}" alt="QR Code" class="img-fluid mb-2">
                            <p class="small text-muted mb-0">Silakan scan kode QR di atas untuk membayar</p>
                            <input type="hidden" id="amount_qr" value="{{ $grandTotal }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow border-0 py-3">
                        <i class="bx bx-check-double me-1"></i> Bayar & Cetak Kuitansi
                    </button>
                </form>
            </div>
        </div>

        <a href="{{ route('pharmacy.index') }}" class="btn btn-link w-100 text-muted">
            <i class="bx bx-arrow-back me-1"></i> Kembali ke Antrean
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cashRadio = document.getElementById('method-cash');
        const qrRadio = document.getElementById('method-qr');
        const sectionCash = document.getElementById('section-cash');
        const sectionQr = document.getElementById('section-qr');
        const amountPaidIn = document.getElementById('amount_paid');
        const displayChange = document.getElementById('display-change');
        const grandTotal = {{ $grandTotal }};

        function calculateChange() {
            const paid = parseFloat(amountPaidIn.value) || 0;
            const change = Math.max(0, paid - grandTotal);
            displayChange.innerText = 'Rp ' + change.toLocaleString('id-ID');
        }

        cashRadio.addEventListener('change', function() {
            sectionCash.classList.remove('d-none');
            sectionQr.classList.add('d-none');
            amountPaidIn.value = 0;
            amountPaidIn.required = true;
            calculateChange();
        });

        qrRadio.addEventListener('change', function() {
            sectionCash.classList.add('d-none');
            sectionQr.classList.remove('d-none');
            // For QR, we assume exact payment for the input field
            amountPaidIn.value = grandTotal;
            amountPaidIn.required = false;
        });

        amountPaidIn.addEventListener('input', calculateChange);
    });
</script>
@endpush
