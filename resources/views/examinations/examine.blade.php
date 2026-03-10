@extends('layouts.standalone')

@section('title', 'Periksa Pasien')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single { height: 38px; padding-top: 5px; border-color: #d9dee3; }
        .history-timeline { border-left: 2px solid #e7e7ff; padding-left: 20px; position: relative; }
        .history-item { position: relative; padding-bottom: 20px; }
        .history-item::before { content: ""; position: absolute; left: -26px; top: 0; width: 10px; height: 10px; border-radius: 50%; background: #696cff; border: 2px solid #fff; }
    </style>
@endpush

@section('content')
<div class="row">
    <!-- Header Info Pasien -->
    <div class="col-12 mb-4">
        <div class="card bg-primary shadow-none border-0 overflow-hidden">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-xl me-3">
                        <span class="avatar-initial rounded bg-label-secondary fs-2 fw-bold text-white">{{ $appointment->queue_number }}</span>
                    </div>
                    <div>
                        <h4 class="text-white mb-1 fw-bold">{{ $appointment->patient->name }}</h4>
                        <p class="text-white mb-0 opacity-75">
                            <i class="bx bx-cake me-1"></i> {{ $appointment->patient->date_of_birth ? $appointment->patient->date_of_birth->format('d M Y') . ' (' . $appointment->patient->date_of_birth->age . ' Thn)' : '-' }} 
                            | <i class="bx bx-phone ms-2 me-1"></i> {{ $appointment->patient->phone ?? '-' }}
                        </p>
                    </div>
                </div>
                <div class="text-end text-white">
                    <small class="d-block opacity-75">Dokter Pemeriksa</small>
                    <span class="fw-bold">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kiri: Form Pemeriksaan -->
    <div class="col-lg-8 col-md-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header border-bottom bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bx bx-edit me-2"></i> Hasil Pemeriksaan & Resep</h5>
            </div>
            <div class="card-body mt-3">
                <form action="{{ route('examinations.store', $appointment) }}" method="POST" id="form-pemeriksaan">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold" for="complaints">Keluhan Utama <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="complaints" id="complaints" rows="2" placeholder="Tuliskan keluhan pasien..." required>{{ old('complaints', $appointment->medicalRecord->complaints ?? '') }}</textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold" for="diagnosis">Diagnosa <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="diagnosis" id="diagnosis" rows="2" placeholder="Tuliskan diagnosa medis..." required>{{ old('diagnosis', $appointment->medicalRecord->diagnosis ?? '') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" for="doctor_advice">Saran & Catatan Dokter</label>
                            <textarea class="form-control" name="doctor_advice" id="doctor_advice" rows="2" placeholder="Saran pola hidup, pantangan, dll...">{{ old('doctor_advice', $appointment->medicalRecord->doctor_advice ?? '') }}</textarea>
                        </div>

                        <!-- Resep Obat -->
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">Resep Obat <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="btn-tambah-obat">
                                    <i class="bx bx-plus me-1"></i> Tambah Obat
                                </button>
                            </div>
                            
                            <div id="container-resep">
                                @php
                                    $existingPrescriptions = $appointment->medicalRecord->prescriptions ?? collect([]);
                                @endphp

                                @if($existingPrescriptions->isEmpty())
                                <!-- Row Resep 1 (Template Default) -->
                                <div class="resep-row card bg-label-secondary border-0 mb-3 p-3">
                                    <div class="row g-2">
                                        <div class="col-md-7">
                                            <label class="small fw-bold">Pilih Obat</label>
                                            <select class="form-select select2-medicine" name="prescriptions[0][medicine_id]" required>
                                                <option value="">-- Pilih Obat --</option>
                                                @foreach($medicines as $med)
                                                <option value="{{ $med->id }}">[{{ $med->category }}] {{ $med->name }} (Stok: {{ $med->stock }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small fw-bold">Jumlah</label>
                                            <input type="number" class="form-control" name="prescriptions[0][quantity]" min="1" placeholder="Qty" required>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="button" class="btn btn-label-danger btn-icon w-100 btn-hapus-obat d-none">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <label class="small fw-bold">Dosis / Aturan Minum</label>
                                            <input type="text" class="form-control" name="prescriptions[0][instruction]" placeholder="Contoh: 3x1 sesudah makan" required>
                                        </div>
                                    </div>
                                </div>
                                @else
                                    @foreach($existingPrescriptions as $index => $pre)
                                    <div class="resep-row card bg-label-secondary border-0 mb-3 p-3">
                                        <div class="row g-2">
                                            <div class="col-md-7">
                                                <label class="small fw-bold">Pilih Obat</label>
                                                <select class="form-select select2-medicine" name="prescriptions[{{ $index }}][medicine_id]" required>
                                                    <option value="">-- Pilih Obat --</option>
                                                    @foreach($medicines as $med)
                                                    <option value="{{ $med->id }}" {{ $pre->medicine_id == $med->id ? 'selected' : '' }}>[{{ $med->category }}] {{ $med->name }} (Stok: {{ $med->stock }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="small fw-bold">Jumlah</label>
                                                <input type="number" class="form-control" name="prescriptions[{{ $index }}][quantity]" value="{{ $pre->quantity }}" min="1" placeholder="Qty" required>
                                            </div>
                                            <div class="col-md-3 d-flex align-items-end">
                                                <button type="button" class="btn btn-label-danger btn-icon w-100 btn-hapus-obat {{ count($existingPrescriptions) == 1 ? 'd-none' : '' }}">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                            <div class="col-12">
                                                <label class="small fw-bold">Dosis / Aturan Minum</label>
                                                <input type="text" class="form-control" name="prescriptions[{{ $index }}][instruction]" value="{{ $pre->instruction }}" placeholder="Contoh: 3x1 sesudah makan" required>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow">
                            <i class="bx bx-save me-1"></i> Simpan & Selesaikan Pemeriksaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat Medis -->
    <div class="col-lg-4 col-md-12">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header border-bottom bg-white py-3">
                <h5 class="mb-0 fw-bold text-secondary"><i class="bx bx-history me-2"></i> Riwayat Medis Pasien</h5>
            </div>
            <div class="card-body p-0 mt-3 overflow-auto" style="max-height: 800px;">
                @if($history->isEmpty())
                <div class="text-center p-5">
                    <i class="bx bx-file-blank fs-1 text-light"></i>
                    <p class="text-muted mt-2">Belum ada riwayat berobat.</p>
                </div>
                @else
                <div class="history-timeline px-4 py-2">
                    @foreach($history as $rec)
                    <div class="history-item">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="badge bg-label-primary">{{ $rec->created_at->format('d M Y') }}</span>
                            <small class="text-muted fw-bold">{{ $rec->appointment->doctor->name ?? 'Dokter' }}</small>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">{{ $rec->diagnosis }}</h6>
                        <p class="small text-muted mb-2">{{ Str::limit($rec->complaints, 100) }}</p>
                        
                        <div class="bg-light rounded p-2 small border-start border-3 border-info">
                            <strong>Resep:</strong><br>
                            @foreach($rec->prescriptions as $pre)
                            • {{ $pre->medicine->name }} ({{ $pre->quantity }}x) - {{ $pre->instruction }}<br>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            let medicineIndex = {{ max(1, count($appointment->medicalRecord->prescriptions ?? [])) }};

            function initSelect2() {
                $('.select2-medicine').select2({
                    placeholder: "-- Pilih Obat --",
                    allowClear: true,
                    width: '100%'
                });
            }

            initSelect2();

            $('#btn-tambah-obat').click(function() {
                const newRow = `
                <div class="resep-row card bg-label-secondary border-0 mb-3 p-3">
                    <div class="row g-2">
                        <div class="col-md-7">
                            <label class="small fw-bold">Pilih Obat</label>
                            <select class="form-select select2-medicine" name="prescriptions[${medicineIndex}][medicine_id]" required>
                                <option value="">-- Pilih Obat --</option>
                                @foreach($medicines as $med)
                                <option value="{{ $med->id }}">[{{ $med->category }}] {{ $med->name }} (Stok: {{ $med->stock }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small fw-bold">Jumlah</label>
                            <input type="number" class="form-control" name="prescriptions[${medicineIndex}][quantity]" min="1" placeholder="Qty" required>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" class="btn btn-label-danger btn-icon w-100 btn-hapus-obat">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold">Dosis / Aturan Minum</label>
                            <input type="text" class="form-control" name="prescriptions[${medicineIndex}][instruction]" placeholder="Contoh: 3x1 sesudah makan" required>
                        </div>
                    </div>
                </div>`;
                
                $('#container-resep').append(newRow);
                initSelect2();
                medicineIndex++;
                
                // Show delete button on first row if there's more than 1
                if($('.resep-row').length > 1) {
                    $('.btn-hapus-obat').removeClass('d-none');
                }
            });

            $(document).on('click', '.btn-hapus-obat', function() {
                $(this).closest('.resep-row').remove();
                if($('.resep-row').length === 1) {
                    $('.btn-hapus-obat').addClass('d-none');
                }
            });
        });
    </script>
@endpush
