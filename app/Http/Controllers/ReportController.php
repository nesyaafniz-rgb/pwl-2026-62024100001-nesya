<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function registrations(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $query = Registration::with(['patient', 'doctor']);

        if (!empty($validated['start_date'])) {
            $query->whereDate('registration_date', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('registration_date', '<=', $validated['end_date']);
        }

        $registrations = $query
            ->orderBy('registration_date')
            ->orderBy('id')
            ->get();

        $summary = [
            'total' => $registrations->count(),
            'waiting' => $registrations->where('status', 'waiting')->count(),
            'in_progress' => $registrations->where('status', 'in_progress')->count(),
            'completed' => $registrations->where('status', 'completed')->count(),
            'cancelled' => $registrations->where('status', 'cancelled')->count(),
        ];

        return view('laporan.pendaftaran', compact('registrations', 'summary'));
    }
}