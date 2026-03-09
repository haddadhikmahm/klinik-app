<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('queue_number')
            ->get();
            
        return response()->json($appointments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
        ]);

        $today = Carbon::today();
        
        $lastQueue = Appointment::whereDate('appointment_date', $today)
            ->max('queue_number');
                                
        $validated['queue_number'] = $lastQueue ? $lastQueue + 1 : 1;
        $validated['appointment_date'] = $today;
        $validated['status'] = 'waiting';

        $appointment = Appointment::create($validated);
        
        return response()->json([
            'message' => 'Antrean berhasil dibuat.',
            'appointment' => $appointment->load(['patient', 'doctor'])
        ], 201);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:waiting,consulting,pharmacy,done'
        ]);

        $appointment->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status antrean diperbarui.',
            'appointment' => $appointment
        ]);
    }
}
