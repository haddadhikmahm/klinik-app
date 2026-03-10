<?php

namespace App\Http\Controllers;

use App\Models\Expenditure;
use App\Models\Salary;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home()
    {
        if (auth()->user()->hasRole('dokter')) {
            return redirect()->route('examinations.index');
        }
        return view('home');
    }

    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $pendapatan = Transaction::whereDate('created_at', Carbon::today())
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $totalPasien = \App\Models\Patient::count();
        
        $antreanHariIni = \App\Models\Appointment::whereDate('appointment_date', Carbon::today())->count();
        
        $antreanApotek = \App\Models\Appointment::whereDate('appointment_date', Carbon::today())
            ->where('status', 'pharmacy')
            ->count();

        return view('dashboard', [
            'pendapatan' => $pendapatan,
            'total_pasien' => $totalPasien,
            'antrean_hari_ini' => $antreanHariIni,
            'antrean_apotek' => $antreanApotek
        ]);
    }
}
