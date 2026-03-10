@extends('layouts.standalone')

@section('title', 'Pendaftaran & Antrean')

@push('styles')
    <!-- Select2 CSS for searchable dropdowns -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single { height: 38px; padding-top: 5px; border-color: #d9dee3; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { top: 6px; }
    </style>
@endpush

@section('content')
    <div class="mb-4">
        <a href="{{ route('home') }}" class="btn btn-label-secondary">
            <i class="bx bx-chevron-left me-1"></i> Kembali ke Home
        </a>
    </div>

    <!-- Tampilkan Pesan Sukses Jika Ada -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        <!-- Kolom Kiri: Form Pendaftaran -->
        <div class="col-xl-5 col-lg-6 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border border-primary">
                <div class="card-header border-bottom bg-label-primary">
                    <h5 class="card-title mb-0 text-primary fw-bold"><i class="bx bx-user-plus me-2"></i> Pendaftaran Pasien</h5>
                </div>
                <div class="card-body mt-3">
                    
                    <!-- Nav Tabs -->
                    <ul class="nav nav-pills mb-3" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-lama" aria-controls="navs-pills-lama" aria-selected="true">
                                Sudah Daftar
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-baru" aria-controls="navs-pills-baru" aria-selected="false">
                                Belum Daftar
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content px-0 pb-0 shadow-none border-0">
                        
                        <!-- TAB PASIEN LAMA -->
                        <div class="tab-pane fade show active" id="navs-pills-lama" role="tabpanel">
                            <form action="{{ route('appointments.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="patient_type" value="existing">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold" for="patient_id">Cari Pasien (Nama / Tgl Lahir / Alamat)</label>
                                    <select class="form-select select2-patient" id="patient_id" name="patient_id" required>
                                        <option value="" disabled selected>-- Ketik Nama/Tgl Lahir/Alamat --</option>
                                        @foreach($patients as $patient)
                                            <option value="{{ $patient->id }}" 
                                                data-name="{{ $patient->name }}"
                                                data-dob="{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : '-' }}"
                                                data-age="{{ $patient->date_of_birth ? $patient->date_of_birth->age : '-' }}"
                                                data-address="{{ $patient->address ?? '-' }}"
                                                data-phone="{{ $patient->phone ?? '-' }}"
                                            >
                                                {{ $patient->name }} | 
                                                {{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : '-' }} ({{ $patient->date_of_birth ? $patient->date_of_birth->age : '-' }} Thn) | 
                                                {{ $patient->address ?? '-' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- DETAIL PASIEN TERPILIH -->
                                <div id="patient-detail-container" class="card bg-label-secondary border-0 mb-3 d-none">
                                    <div class="card-body p-3">
                                        <h6 class="mb-2 fw-bold text-primary"><i class="bx bx-info-circle me-1"></i> Detail Pasien:</h6>
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <small class="text-muted d-block">Nama:</small>
                                                <span id="detail-name" class="fw-bold">-</span>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Tgl Lahir:</small>
                                                <span id="detail-dob">-</span>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Usia:</small>
                                                <span id="detail-age" class="fw-bold">-</span>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">No. HP:</small>
                                                <span id="detail-phone">-</span>
                                            </div>
                                            <div class="col-12">
                                                <small class="text-muted d-block">Alamat:</small>
                                                <span id="detail-address">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 fs-5 mt-3 py-2"><i class="bx bx-calendar-plus me-1"></i> Daftarkan Antrean</button>
                            </form>
                        </div>

                        <!-- TAB PASIEN BARU -->
                        <div class="tab-pane fade" id="navs-pills-baru" role="tabpanel">
                            <form action="{{ route('appointments.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="patient_type" value="new">
                                
                                <div class="mb-3">
                                    <label class="form-label" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama..." required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="date_of_birth">Tanggal Lahir (Opsional)</label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="phone">No HP (Opsional)</label>
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="081xxx">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="address">Alamat (Opsional)</label>
                                    <textarea class="form-control" id="address" name="address" rows="2" placeholder="Detail alamat..."></textarea>
                                </div>

                                <hr class="my-3">

                                <button type="submit" class="btn btn-primary w-100 fs-5 mt-3 py-2"><i class="bx bx-calendar-plus me-1"></i> Simpan & Daftarkan Antrean</button>
                            </form>
                        </div>

                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Antrean Hari Ini -->
        <div class="col-xl-7 col-lg-6 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border border-info">
                <div class="card-header border-bottom bg-label-info d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 text-info fw-bold"><i class="bx bx-list-ol me-2"></i> Antrean Pemeriksaan</h5>
                </div>
                <div class="card-body mt-3 p-0">
                    <div class="table-responsive text-nowrap" style="max-height: 400px;">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 80px;">No</th>
                                    <th>Pasien</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @php
                                    $pemeriksaan = $appointments->whereIn('status', ['waiting', 'consulting']);
                                @endphp
                                @forelse ($pemeriksaan as $app)
                                <tr>
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-label-primary fw-bold">{{ $app->queue_number }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $app->patient->name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="text-center">
                                        @if($app->status == 'waiting')
                                            <span class="badge bg-label-warning px-2"><i class="bx bx-time-five me-1"></i>Antre</span>
                                        @elseif($app->status == 'consulting')
                                            <span class="badge bg-label-info px-2"><i class="bx bx-pulse me-1"></i>Diperiksa</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-icon btn-label-info" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDetailAntrean"
                                            data-no="{{ $app->queue_number }}"
                                            data-nama="{{ $app->patient->name ?? 'N/A' }}"
                                            data-dob="{{ $app->patient->date_of_birth ? $app->patient->date_of_birth->format('d/m/Y') : '-' }}"
                                            data-age="{{ $app->patient->date_of_birth ? $app->patient->date_of_birth->age : '-' }}"
                                            data-phone="{{ $app->patient->phone ?? '-' }}"
                                            data-address="{{ $app->patient->address ?? '-' }}"
                                            data-doctor="dr. {{ $app->doctor->name ?? 'N/A' }}"
                                            data-time="{{ $app->created_at->format('H:i') }}"
                                            data-status="{{ $app->status }}"
                                        >
                                            <i class="bx bx-show"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <h6 class="text-muted">Tidak ada antrean pemeriksaan.</h6>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS BARU: ANTREAN OBAT & PEMBAYARAN (Full Width) -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border border-secondary">
                <div class="card-header border-bottom bg-label-secondary d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 text-dark fw-bold"><i class="bx bx-capsule me-2"></i> Antrean Obat & Pembayaran (Farmasi)</h5>
                    <span class="badge bg-label-info">{{ $appointments->where('status', 'pharmacy')->count() }} Pasien Menunggu</span>
                </div>
                <div class="card-body mt-3 p-0">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 100px;">No. Antre</th>
                                    <th>Nama Pasien</th>
                                    <th>Dokter Pemeriksa</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Waktu Periksa</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @php
                                    $farmasi = $appointments->where('status', 'pharmacy');
                                @endphp
                                @forelse ($farmasi as $app)
                                <tr>
                                    <td class="text-center">
                                        <div class="avatar flex-shrink-0 me-3 mx-auto">
                                            <span class="avatar-initial rounded bg-label-secondary fs-4 fw-bold">{{ $app->queue_number }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $app->patient->name ?? 'N/A' }}</span>
                                            <small class="text-muted">{{ $app->patient->phone ?? '-' }}</small>
                                        </div>
                                    </td>
                                    <td>dr. {{ $app->doctor->name ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-label-info px-3"><i class="bx bx-time-five me-1"></i>Menunggu Obat & Kasir</span>
                                    </td>
                                    <td class="text-center">
                                        {{ $app->consulted_at ? $app->consulted_at->format('H:i') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('pharmacy.checkout', $app) }}" class="btn btn-sm btn-primary px-2" title="Proses Pembayaran">
                                                <i class="bx bx-receipt me-1"></i> Bayar
                                            </a>
                                            <a href="{{ route('pharmacy.sickNote', $app) }}" class="btn btn-sm btn-outline-info px-2" title="Surat Keterangan Sakit">
                                                <i class="bx bx-file me-1"></i> Surat Sakit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-icon btn-label-secondary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalDetailAntrean"
                                                data-no="{{ $app->queue_number }}"
                                                data-nama="{{ $app->patient->name ?? 'N/A' }}"
                                                data-dob="{{ $app->patient->date_of_birth ? $app->patient->date_of_birth->format('d/m/Y') : '-' }}"
                                                data-age="{{ $app->patient->date_of_birth ? $app->patient->date_of_birth->age : '-' }}"
                                                data-phone="{{ $app->patient->phone ?? '-' }}"
                                                data-address="{{ $app->patient->address ?? '-' }}"
                                                data-doctor="dr. {{ $app->doctor->name ?? 'N/A' }}"
                                                data-time="{{ $app->created_at->format('H:i') }}"
                                                data-status="{{ $app->status }}"
                                                title="Detail"
                                            >
                                                <i class="bx bx-show"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bx bx-check-circle fs-1 d-block mb-2"></i>
                                            Belum ada pasien di antrean farmasi.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL ANTREAN -->
    <div class="modal fade" id="modalDetailAntrean" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary py-2">
                    <h6 class="modal-title text-white d-flex align-items-center">
                        <i class="bx bx-receipt me-2 fs-5"></i>
                        <span>Detail #<span id="modal-no">0</span></span>
                    </h6>
                </div>
                <div class="modal-body p-3">
                    <!-- Queue Number Circle -->
                    <div class="text-center mb-3">
                        <div class="avatar avatar-lg mx-auto mb-1" style="width: 70px; height: 70px;">
                            <span class="avatar-initial rounded-circle bg-label-primary fs-2 fw-bold" id="show-no">01</span>
                        </div>
                        <span class="badge bg-label-info px-2 py-1" id="show-status" style="font-size: 0.75rem;">Menunggu</span>
                    </div>

                    <div class="row g-3">
                        <!-- Patient Info Section -->
                        <div class="col-12">
                            <div class="d-flex align-items-start border-bottom pb-2">
                                <div class="badge bg-label-secondary p-1 me-2">
                                    <i class="bx bx-user fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-bold" style="font-size: 0.65rem;">PASIEN</small>
                                    <h6 class="mb-0 fw-bold text-dark" id="show-nama" style="font-size: 0.9rem;">-</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Date of Birth & Age -->
                        <div class="col-6">
                            <div class="d-flex align-items-start">
                                <div class="badge bg-label-secondary p-2 me-2">
                                    <i class="bx bx-cake fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Tgl Lahir</small>
                                    <span class="fw-medium text-dark" id="show-dob">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-start">
                                <div class="badge bg-label-secondary p-2 me-2">
                                    <i class="bx bx-hourglass fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Usia</small>
                                    <span class="fw-bold text-primary" id="show-age">-</span>
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Time -->
                        <div class="col-6">
                            <div class="d-flex align-items-start">
                                <div class="badge bg-label-secondary p-2 me-2">
                                    <i class="bx bx-phone fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">No HP</small>
                                    <span class="fw-medium text-dark" id="show-phone">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-start">
                                <div class="badge bg-label-secondary p-2 me-2">
                                    <i class="bx bx-time fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Waktu Daftar</small>
                                    <span class="fw-medium text-dark" id="show-time">-</span>
                                </div>
                            </div>
                        </div>

                        <!-- Doctor -->
                        <div class="col-12 mt-2">
                            <div class="card bg-label-primary border-0 shadow-none">
                                <div class="card-body p-2 d-flex align-items-center">
                                    <div class="badge bg-primary p-1 me-2">
                                        <i class="bx bx-plus-medical text-white fs-6"></i>
                                    </div>
                                    <div>
                                        <small class="text-primary d-block fw-bold" style="font-size: 0.65rem;">DOKTER</small>
                                        <p class="mb-0 fw-bold small" id="show-doctor">-</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="col-12 mt-0">
                            <div class="d-flex align-items-start pt-1">
                                <div class="badge bg-label-secondary p-1 me-2">
                                    <i class="bx bx-map fs-6"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <small class="text-muted d-block fw-bold" style="font-size: 0.65rem;">ALAMAT</small>
                                    <p class="mb-0 text-dark" id="show-address" style="font-size: 0.75rem; line-height: 1.2;">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 border-top-0 d-grid">
                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Function to initialize select2 elements
            function initSelect2() {
                $('.select2-patient').select2({
                    placeholder: "-- Ketik Nama/Tgl Lahir/Alamat --",
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#navs-pills-lama') // Ensure select2 works inside tabs
                });
            }

            // Initialize on page load
            initSelect2();

            // Handle Patient Change to Show Details
            $(document).on('change', '.select2-patient', function() {
                const selected = $(this).find(':selected');
                const detailContainer = $('#patient-detail-container');
                
                if (selected.val()) {
                    $('#detail-name').text(selected.data('name'));
                    $('#detail-dob').text(selected.data('dob'));
                    $('#detail-age').text(selected.data('age') + " Tahun");
                    $('#detail-phone').text(selected.data('phone'));
                    $('#detail-address').text(selected.data('address'));
                    detailContainer.removeClass('d-none');
                } else {
                    detailContainer.addClass('d-none');
                }
            });

            // Re-initialize select2 when a Bootstrap tab is shown
            // to ensure it calculates dimensions correctly
            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                // Destroy existing select2 instance slightly before re-creating
                $('.select2-patient').select2('destroy');
                initSelect2();
            });

            // Handle Modal Detail
            $('#modalDetailAntrean').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var no = button.data('no');
                var nama = button.data('nama');
                var dob = button.data('dob');
                var age = button.data('age');
                var phone = button.data('phone');
                var address = button.data('address');
                var doctor = button.data('doctor');
                var time = button.data('time');
                var status = button.data('status');

                var modal = $(this);
                modal.find('#modal-no').text(no);
                modal.find('#show-no').text(no < 10 ? '0' + no : no);
                modal.find('#show-nama').text(nama);
                modal.find('#show-dob').text(dob);
                modal.find('#show-age').text(age + " Tahun");
                modal.find('#show-phone').text(phone);
                modal.find('#show-address').text(address);
                modal.find('#show-doctor').text(doctor);
                modal.find('#show-time').text(time);

                // Status Badge Coloring
                var statusText = 'Menunggu';
                var statusClass = 'bg-label-warning';
                if (status === 'consulting') { statusText = 'Diperiksa'; statusClass = 'bg-label-info'; }
                else if (status === 'pharmacy') { statusText = 'Apotek'; statusClass = 'bg-label-secondary'; }
                else if (status === 'done') { statusText = 'Selesai'; statusClass = 'bg-label-success'; }
                
                modal.find('#show-status').text(statusText).removeClass().addClass('badge mt-2 ' + statusClass);
            });
        });
    </script>
@endpush
