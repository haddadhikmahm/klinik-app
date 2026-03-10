<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Appointment;
use App\Models\Transaction;
use App\Models\MedicalRecord;
use App\Models\SickNote;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PharmacyController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereIn('status', ['pharmacy', 'done'])
            ->whereDate('appointment_date', Carbon::today())
            ->orderByRaw("CASE WHEN status = 'pharmacy' THEN 1 ELSE 2 END")
            ->orderBy('queue_number', 'asc')
            ->paginate(15);
            
        return view('pharmacy.index', compact('appointments'));
    }

    public function checkout(Appointment $appointment)
    {
        $appointment->load(['patient', 'medicalRecord.prescriptions.medicine']);
        
        $consultationFee = 50000; // Default flat fee or get from setting
        $medicineCost = 0;
        
        if ($appointment->medicalRecord) {
            foreach ($appointment->medicalRecord->prescriptions as $p) {
                $medicineCost += $p->medicine->selling_price * $p->quantity;
            }
        }

        $grandTotal = $consultationFee + $medicineCost;

        return view('pharmacy.checkout', compact('appointment', 'consultationFee', 'medicineCost', 'grandTotal'));
    }

    public function processPayment(Request $request, Appointment $appointment)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,transfer',
            'amount_paid' => 'required|numeric|min:0',
            'consultation_fee' => 'required|numeric',
            'total_medicine_cost' => 'required|numeric',
            'grand_total' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $change = max(0, $request->amount_paid - $request->grand_total);
            
            $transaction = Transaction::create([
                'appointment_id' => $appointment->id,
                'consultation_fee' => $request->consultation_fee,
                'total_medicine_cost' => $request->total_medicine_cost,
                'grand_total' => $request->grand_total,
                'amount_paid' => $request->amount_paid,
                'change' => $change,
                'payment_method' => $request->payment_method,
                'payment_status' => 'paid',
                'paid_at' => now(),
                'receipt_number' => 'INV-' . date('Ymd') . '-' . str_pad($appointment->id, 4, '0', STR_PAD_LEFT),
            ]);

            $appointment->update(['status' => 'done']);

            DB::commit();

            return redirect()->route('pharmacy.receipt', $appointment)
                ->with('success', 'Pembayaran berhasil diproses.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function receipt(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'transaction', 'medicalRecord.prescriptions.medicine']);
        return view('pharmacy.receipt', compact('appointment'));
    }

    public function sickNote(Appointment $appointment)
    {
        $appointment->load(['patient', 'medicalRecord.sickNote']);
        return view('pharmacy.sick_note', compact('appointment'));
    }

    public function storeSickNote(Request $request, Appointment $appointment)
    {
        $request->validate([
            'start_date' => 'required|date',
            'duration_days' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $medicalRecord = $appointment->medicalRecord;
        $startDate = Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addDays($request->duration_days - 1);

        // Generate note number if it doesn't exist
        $currentNote = $medicalRecord->sickNote;
        $noteNumber = $currentNote->note_number ?? null;
        
        if (!$noteNumber) {
            $count = SickNote::whereYear('created_at', date('Y'))->count() + 1;
            $noteNumber = sprintf('SKD/%s/%04d', date('Y/m'), $count);
        }

        SickNote::updateOrCreate(
            ['medical_record_id' => $medicalRecord->id],
            [
                'note_number' => $noteNumber,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'duration_days' => $request->duration_days,
                'notes' => $request->notes,
            ]
        );

        return redirect()->back()->with('success', 'Surat keterangan sakit berhasil disimpan.');
    }
}
