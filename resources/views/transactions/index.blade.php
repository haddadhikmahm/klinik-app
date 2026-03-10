@extends('layouts.app')

@section('title', 'Transaksi Kasir')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Transaksi</h5>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Pasien</th>
                            <th>Total Obat</th>
                            <th>Biaya Konsultasi</th>
                            <th>Grand Total</th>
                            <th>Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse ($transactions as $txn)
                        <tr>
                            <td><strong>TRX-{{ str_pad($txn->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $txn->appointment->patient->name ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($txn->total_medicine_cost, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($txn->consultation_fee, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($txn->grand_total, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($txn->payment_status == 'pending')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($txn->payment_status == 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-end">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
