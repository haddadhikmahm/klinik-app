@extends('layouts.standalone')

@section('title', 'Surat Keterangan Sakit')

@section('content')
<div class="mb-4">
    <a href="{{ route('pharmacy.index') }}" class="btn btn-label-secondary">
        <i class="bx bx-chevron-left me-1"></i> Kembali ke Antrean
    </a>
</div>
<div class="row">
    <div class="col-md-5 mb-4 no-print">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="bx bx-edit me-2"></i> Pengaturan Surat Sakit</h5>
            </div>
            <div class="card-body mt-3">
                <form action="{{ route('pharmacy.storeSickNote', $appointment) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Mulai Istirahat</label>
                        <input type="date" class="form-control" name="start_date" value="{{ $appointment->medicalRecord->sickNote?->start_date?->format('Y-m-d') ?? date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Durasi (Hari)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="duration_days" value="{{ $appointment->medicalRecord->sickNote?->duration_days ?? 3 }}" min="1" required>
                            <span class="input-group-text">Hari</span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Contoh: Perlu istirahat total dan tidak boleh beraktivitas berat.">{{ $appointment->medicalRecord->sickNote?->notes ?? '' }}</textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary shadow-sm border-0 py-2">
                            <i class="bx bx-save me-1"></i> Simpan Pengaturan
                        </button>
                        <button type="button" onclick="window.print()" class="btn btn-outline-info py-2">
                            <i class="bx bx-printer me-1"></i> Cetak Surat Sakit
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="mt-3 text-center">
            <a href="{{ route('pharmacy.index') }}" class="btn btn-link text-muted">
                <i class="bx bx-arrow-back me-1"></i> Kembali ke Antrean
            </a>
        </div>
    </div>

    <div class="col-md-7 col-12">
        <div class="card shadow-none border sick-note-container">
            <div class="card-body p-5">
                <!-- Header Surat -->
                <div class="text-center mb-5 border-bottom border-secondary pb-3 position-relative">
                    <h2 class="fw-bold text-uppercase mb-1">Klinik Pratama Ad-Dhikmah</h2>
                    <p class="mb-0 small">Jln. Raya Utama No. 123, Sukamaju, Bahagia | Telp: (021) 1234-5678</p>
                    <div class="mt-3 bg-secondary text-white py-1 px-4 d-inline-block fw-bold display-6">SURAT KETERANGAN SAKIT</div>
                    <div class="mt-2 fw-bold">Nomor: {{ $appointment->medicalRecord->sickNote?->note_number ?? '......./SKD/...../.....' }}</div>
                </div>

                <div class="mt-4 fs-5 text-dark" style="line-height: 2;">
                    <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
                    
                    <div class="ms-4 mb-4">
                        <table class="table table-borderless table-sm w-auto">
                            <tr>
                                <td style="width: 150px;">Nama</td>
                                <td style="width: 20px;">:</td>
                                <td class="fw-bold text-uppercase">{{ $appointment->patient->name }}</td>
                            </tr>
                            <tr>
                                <td>Tgl Lahir</td>
                                <td>:</td>
                                <td class="fw-bold">{{ $appointment->patient->date_of_birth?->format('d M Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Usia</td>
                                <td>:</td>
                                <td>{{ $appointment->patient->date_of_birth?->age ?? '-' }} Tahun</td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td>:</td>
                                <td>{{ $appointment->patient->address ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <p>Berhubungan dengan sakitnya, yang bersangkutan perlu mendapatkan istirahat selama:</p>
                    
                    <div class="text-center my-4 py-3 bg-light rounded-pill border border-dark border-dashed">
                        <span class="fw-bold fs-3 text-primary text-uppercase">{{ $appointment->medicalRecord->sickNote?->duration_days ?? '...' }} ({{ \App\Helpers\NumberHelper::terbilang($appointment->medicalRecord->sickNote?->duration_days ?? 0) }}) Hari</span>
                    </div>

                    <p>Terhitung mulai tanggal <span class="fw-bold">{{ $appointment->medicalRecord->sickNote?->start_date?->format('d M Y') ?? '........' }}</span> s/d <span class="fw-bold">{{ $appointment->medicalRecord->sickNote?->end_date?->format('d M Y') ?? '........' }}</span>.</p>
                    
                    @if($appointment->medicalRecord->sickNote?->notes ?? false)
                    <p class="mt-2"><span class="text-decoration-underline">Catatan tambahan</span>: {{ $appointment->medicalRecord->sickNote?->notes }}</p>
                    @endif

                    <p class="mt-4">Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
                </div>

                <!-- Footer Tanda Tangan -->
                <div class="row mt-5 pt-4">
                    <div class="col-7"></div>
                    <div class="col-5 text-center">
                        <p class="mb-0">Dikeluarkan di: Bahagia</p>
                        <p class="mb-2 border-bottom border-dark border-dashed pb-1">Tanggal: {{ now()->translatedFormat('d F Y') }}</p>
                        
                        <div class="position-relative my-4">
                            <!-- Digital Stamp Placeholder (Optional) -->
                            <div class="position-absolute start-50 top-50 translate-middle opacity-25" style="z-index: 1;">
                                <i class="bx bx-check-shield text-primary" style="font-size: 80px;"></i>
                                <div class="fw-bold small text-primary">KLINIK VALIDATED</div>
                            </div>
                            
                            <div style="position: relative; z-index: 2;">
                                <small class="text-muted d-block">Dokter Pemeriksa,</small>
                                <div style="height: 80px;"></div>
                                <h5 class="fw-bold text-uppercase mb-0 text-decoration-underline">{{ $appointment->doctor->name }}</h5>
                                <small class="text-muted">SIP. 123/456-ABC/{{ date('Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(!$appointment->medicalRecord->sickNote)
        <div class="alert alert-warning mt-3 no-print">
            <i class="bx bx-info-circle me-1"></i> Data surat sakit belum disimpan. Silakan isi form di sebelah kiri terlebih dahulu.
        </div>
        @endif
    </div>
</div>

<style>
.border-dashed { border-style: dashed !important; }
@media print {
    body * { visibility: hidden; }
    .sick-note-container, .sick-note-container * { visibility: visible; }
    .sick-note-container { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
    .no-print { display: none !important; }
}
</style>
@endsection
