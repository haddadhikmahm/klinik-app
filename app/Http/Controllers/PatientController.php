<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        return response()->json(Patient::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:patients,nik',
            'name' => 'required|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:L,P,Laki-laki,Perempuan',
            'address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'nullable|email',
            'occupation' => 'nullable|string',
        ]);

        $patient = Patient::create($validated);
        
        return response()->json([
            'message' => 'Pasien berhasil didaftarkan.',
            'patient' => $patient
        ], 201);
    }
}
