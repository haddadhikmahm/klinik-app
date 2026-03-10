<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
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
            
        $doctors = User::whereHas('roles', function($q) {
            $q->where('name', 'dokter');
        })->get();
        
        $patients = Patient::orderBy('name')->get();
            
        return view('appointments.index', compact('appointments', 'doctors', 'patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_type' => 'required|in:new,existing',
        ]);

        $defaultDoctorId = User::whereHas('roles', function($q) {
            $q->where('name', 'dokter');
        })->first()->id ?? null;

        $patientId = null;

        if ($request->patient_type === 'existing') {
            $request->validate([
                'patient_id' => 'required|exists:patients,id',
            ]);
            $patientId = $request->patient_id;
        } else {
            $request->validate([
                'name' => 'required|string|max:255',
                'date_of_birth' => 'nullable|date',
                'address' => 'nullable|string',
                'phone' => 'nullable|string',
            ]);

            // Create new patient with user's minimal requests + defaults for required db fields
            $patient = Patient::create([
                'nik' => date('YmdHis') . rand(10, 99), // Auto-generate NIK
                'name' => $request->name,
                'date_of_birth' => $request->date_of_birth ?? Carbon::today(),
                'gender' => 'male', // Default
                'address' => $request->address,
                'phone' => $request->phone,
            ]);
            $patientId = $patient->id;
        }

        $today = Carbon::today();
        
        $lastQueue = Appointment::whereDate('appointment_date', $today)
            ->max('queue_number');
                                
        $queueNumber = $lastQueue ? $lastQueue + 1 : 1;

        Appointment::create([
            'patient_id' => $patientId,
            'doctor_id' => $defaultDoctorId,
            'queue_number' => $queueNumber,
            'appointment_date' => $today,
            'status' => 'waiting'
        ]);
        
        return redirect()->route('appointments.index')->with('success', 'Pendaftaran antrean berhasil!');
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
