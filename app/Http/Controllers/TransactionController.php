<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['appointment.patient'])->latest()->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        if ($appointment->status !== 'pharmacy') {
            return response()->json(['message' => 'Status antrean bukan untuk Farmasi/Kasir.'], 400);
        }

        $validated = $request->validate([
            'consultation_fee' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $medicalRecord = $appointment->medicalRecord()->with('prescriptions.medicine')->first();
            
            $totalMedicineCost = 0;
            
            if ($medicalRecord && $medicalRecord->prescriptions->count() > 0) {
                foreach ($medicalRecord->prescriptions as $prescription) {
                    $medicine = $prescription->medicine;
                    
                    if ($medicine->stock < $prescription->quantity) {
                        throw new \Exception("Stok obat {$medicine->name} tidak mencukupi.");
                    }
                    
                    $medicine->decrement('stock', $prescription->quantity);
                    $totalMedicineCost += ($medicine->selling_price * $prescription->quantity);
                }
            }

            $consultationFee = $validated['consultation_fee'];
            $grandTotal = $totalMedicineCost + $consultationFee;

            $transaction = Transaction::create([
                'appointment_id' => $appointment->id,
                'total_medicine_cost' => $totalMedicineCost,
                'consultation_fee' => $consultationFee,
                'grand_total' => $grandTotal,
                'payment_status' => 'paid',
            ]);

            $appointment->update(['status' => 'done']);

            DB::commit();

            return response()->json([
                'message' => 'Pembayaran berhasil, transaksi dan pengurangan stok dicatat.',
                'transaction' => $transaction
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal memproses transaksi.', 'error' => $e->getMessage()], 400);
        }
    }
}
