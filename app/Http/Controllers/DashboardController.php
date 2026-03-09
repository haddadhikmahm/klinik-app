<?php

namespace App\Http\Controllers;

use App\Models\Expenditure;
use App\Models\Salary;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $pendapatan = Transaction::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $pengeluaranKlinik = Expenditure::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');
            
        $pengeluaranGaji = Salary::whereMonth('payment_date', $month)
            ->whereYear('payment_date', $year)
            ->sum('net_salary');

        $totalPengeluaran = $pengeluaranKlinik + $pengeluaranGaji;
        
        $labaBersi = $pendapatan - $totalPengeluaran;

        return response()->json([
            'periode' => "$year-$month",
            'pendapatan' => $pendapatan,
            'pengeluaran_operasional' => $pengeluaranKlinik,
            'pengeluaran_gaji' => $pengeluaranGaji,
            'total_pengeluaran' => $totalPengeluaran,
            'laba_bersih' => $labaBersi
        ]);
    }
}
