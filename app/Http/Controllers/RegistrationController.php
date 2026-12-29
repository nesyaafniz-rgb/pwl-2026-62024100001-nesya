<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Label status untuk tampilan dan filter.
     */
    private function statuses(): array
    {
        return [
            'waiting' => 'Menunggu',
            'in_progress' => 'Sedang Diperiksa',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    }

    public function index(Request $request)
    {
        $statuses = $this->statuses();

        $query = Registration::with(['patient', 'doctor', 'queue']);

        // Search nama pasien
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter dokter
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Filter status (hanya nilai yang diizinkan)
        if ($request->filled('status') && array_key_exists($request->status, $statuses)) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('registration_date', $request->tanggal);
        }

        // Sorting terbaru/terlama
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';
        $query->orderBy('registration_date', $direction)
              ->orderBy('id', 'desc');

        $registrations = $query->paginate(10)->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact('registrations', 'statuses', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        // Hanya dokter aktif yang boleh dipilih
        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pendaftaran.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        // 1. VALIDATION: bentuk dan kelayakan input dasar
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'complaint' => ['nullable', 'string'],
        ]);

        // 2. BUSINESS RULE: dokter yang dipilih harus aktif
        $doctor = Doctor::findOrFail($validated['doctor_id']);

        if (! $doctor->is_active) {
            return back()
                ->withErrors([
                    'doctor_id' => 'Dokter sedang tidak aktif.',
                ])
                ->withInput();
        }

        // 3. TRANSACTION: Registration + Queue dibuat sebagai satu kesatuan
        try {
            DB::transaction(function () use ($validated) {
                $registration = Registration::create([
                    'patient_id' => $validated['patient_id'],
                    'doctor_id' => $validated['doctor_id'],
                    'registration_date' => now()->toDateString(),
                    'complaint' => $validated['complaint'] ?? null,
                    'status' => 'waiting',
                ]);

                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_number' => $this->nextQueueNumber(),
                    'status' => 'waiting',
                ]);
            });

            return redirect()
                ->route('pendaftaran.index')
                ->with('success', 'Pendaftaran berhasil.');

        } catch (\Throwable $e) {
            // Detail teknis dicatat di log, pengguna cukup melihat pesan wajar
            report($e);

            return back()
                ->with('error', 'Pendaftaran gagal diproses.')
                ->withInput();
        }
    }

    /**
     * Aksi Mulai Pemeriksaan: waiting -> in_progress
     */
    public function start(Registration $registration)
    {
        // Validasi transisi di server: hanya boleh dari status waiting
        if ($registration->status !== 'waiting') {
            abort(422, 'Pendaftaran tidak dapat mulai diperiksa.');
        }

        // Status pendaftaran dan antrean diubah bersama sebagai satu kesatuan
        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'in_progress']);
            $registration->queue?->update(['status' => 'in_progress']);
        });

        return back()->with('success', 'Pemeriksaan dimulai.');
    }

    /**
     * Aksi Selesaikan Pemeriksaan: in_progress -> completed
     */
    public function complete(Registration $registration)
    {
        // Validasi transisi di server: hanya boleh dari status in_progress
        if ($registration->status !== 'in_progress') {
            abort(422, 'Pendaftaran tidak dapat diselesaikan.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'completed']);
            $registration->queue?->update(['status' => 'completed']);
        });

        return back()->with('success', 'Pemeriksaan selesai.');
    }

    /**
     * Nomor antrean berikutnya dihitung dari antrean pada hari yang sama.
     */
    private function nextQueueNumber(): int
    {
        $lastNumber = Queue::whereDate('created_at', today())
            ->max('queue_number');

        return ($lastNumber ?? 0) + 1;
    }
}