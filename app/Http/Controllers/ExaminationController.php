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
    public function store(Request $request, Appointment $appointment)
    {
        if (!in_array($appointment->status, ['waiting', 'consulting'])) {
            return response()->json(['message' => 'Pasien tidak dalam status antrean periksa.'], 400);
        }

        $validated = $request->validate([
            'complaints' => 'required|string',
            'diagnosis' => 'required|string',
            'doctor_advice' => 'nullable|string',
            'requires_sick_note' => 'boolean',
            'sick_note_start' => 'required_if:requires_sick_note,true|date',
            'sick_note_end' => 'required_if:requires_sick_note,true|date|after_or_equal:sick_note_start',
            'prescriptions' => 'array',
            'prescriptions.*.medicine_id' => 'required|exists:medicines,id',
            'prescriptions.*.quantity' => 'required|integer|min:1',
            'prescriptions.*.instruction' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $record = MedicalRecord::create([
                'appointment_id' => $appointment->id,
                'complaints' => $validated['complaints'],
                'diagnosis' => $validated['diagnosis'],
                'doctor_advice' => $validated['doctor_advice'] ?? '',
                'requires_sick_note' => $validated['requires_sick_note'] ?? false,
            ]);

            if ($validated['requires_sick_note'] ?? false) {
                SickNote::create([
                    'medical_record_id' => $record->id,
                    'start_date' => $validated['sick_note_start'],
                    'end_date' => $validated['sick_note_end'],
                ]);
            }

            if (!empty($validated['prescriptions'])) {
                foreach ($validated['prescriptions'] as $prescription) {
                    Prescription::create([
                        'medical_record_id' => $record->id,
                        'medicine_id' => $prescription['medicine_id'],
                        'quantity' => $prescription['quantity'],
                        'instruction' => $prescription['instruction'],
                    ]);
                }
            }

            $appointment->update(['status' => 'pharmacy']);

            DB::commit();

            return response()->json([
                'message' => 'Pemeriksaan selesai, antrean dilanjutkan ke Farmasi.',
                'medical_record' => $record->load('prescriptions', 'sickNote')
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan sistem.', 'error' => $e->getMessage()], 500);
        }
    }
}
