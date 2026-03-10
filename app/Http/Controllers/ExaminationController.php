<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\SickNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExaminationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Appointment::with(['patient', 'doctor'])
            ->whereIn('status', ['waiting', 'consulting', 'pharmacy', 'done'])
            ->whereDate('appointment_date', \Carbon\Carbon::today());

        // If the user is a doctor, only show their appointments
        if ($user->hasRole('dokter')) {
            $query->where('doctor_id', $user->id);
        }

        // Custom Sorting Priority: 1. consulting, 2. waiting, 3. pharmacy, 4. done
        $appointments = $query->orderByRaw("CASE 
                WHEN status = 'consulting' THEN 1 
                WHEN status = 'waiting' THEN 2 
                WHEN status = 'pharmacy' THEN 3 
                WHEN status = 'done' THEN 4 
                ELSE 5 END ASC")
            ->orderBy('queue_number', 'asc')
            ->paginate(15);

        return view('examinations.index', compact('appointments'));
    }

    public function process(Appointment $appointment)
    {
        // Set status to consulting and record the time
        $appointment->update([
            'status' => 'consulting',
            'consulted_at' => now()
        ]);

        return redirect()->route('examinations.examine', $appointment)
            ->with('success', 'Pasien dipanggil. Menunggu pemeriksaan.');
    }

    public function examine(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'medicalRecord.prescriptions.medicine']);
        
        // Fetch patient history (previous medical records)
        $history = MedicalRecord::whereHas('appointment', function($q) use ($appointment) {
            $q->where('patient_id', $appointment->patient_id)
              ->where('id', '!=', $appointment->id);
        })->with(['appointment.doctor', 'prescriptions.medicine'])
          ->orderBy('created_at', 'desc')
          ->get();

        $medicines = \App\Models\Medicine::where('stock', '>', 0)->get();

        return view('examinations.examine', compact('appointment', 'history', 'medicines'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'complaints' => 'required|string',
            'diagnosis' => 'required|string',
            'doctor_advice' => 'nullable|string',
            'prescriptions' => 'required|array|min:1',
            'prescriptions.*.medicine_id' => 'required|exists:medicines,id',
            'prescriptions.*.quantity' => 'required|integer|min:1',
            'prescriptions.*.instruction' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // Use updateOrCreate for the medical record
            $record = MedicalRecord::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'complaints' => $validated['complaints'],
                    'diagnosis' => $validated['diagnosis'],
                    'doctor_advice' => $validated['doctor_advice'] ?? '',
                ]
            );

            // Sync prescriptions: remove old ones and add new ones
            $record->prescriptions()->delete();
            foreach ($validated['prescriptions'] as $prescription) {
                Prescription::create([
                    'medical_record_id' => $record->id,
                    'medicine_id' => $prescription['medicine_id'],
                    'quantity' => $prescription['quantity'],
                    'instruction' => $prescription['instruction'],
                ]);
            }

            // Only update status to pharmacy if it's currently consulting or waiting
            if (in_array($appointment->status, ['waiting', 'consulting'])) {
                $appointment->update([
                    'status' => 'pharmacy',
                    'completed_at' => now()
                ]);
            }

            DB::commit();

            return redirect()->route('examinations.index')
                ->with('success', 'Pemeriksaan berhasil disimpan.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}
