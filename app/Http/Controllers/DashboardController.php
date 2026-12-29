<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Registration;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPasien = Patient::count();
        $jumlahDokter = Doctor::count();
        $jumlahPoli = Poli::count();

        $activeDoctors = Schema::hasColumn('doctors', 'is_active')
            ? Doctor::where('is_active', true)->count()
            : $jumlahDokter;

        $todayRegistrations = Registration::whereDate('registration_date', today())->count();
        $waiting = Registration::whereDate('registration_date', today())
            ->where('status', 'waiting')
            ->count();

        $latestRegistrations = Registration::with(['patient', 'doctor'])
            ->latest('registration_date')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'jumlahPasien',
            'jumlahDokter',
            'jumlahPoli',
            'activeDoctors',
            'todayRegistrations',
            'waiting',
            'latestRegistrations'
        ));
    }
}