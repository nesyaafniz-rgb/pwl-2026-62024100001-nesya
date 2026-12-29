@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="mb-4">Dashboard Klinik</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm" style="background-color: #fdf2f8;">
                <div class="text-muted small">Jumlah Pasien</div>
                <strong class="fs-3" style="color: #9d174d;">{{ $jumlahPasien }}</strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm" style="background-color: #f0fdf4;">
                <div class="text-muted small">Dokter Aktif</div>
                <strong class="fs-3" style="color: #166534;">{{ $activeDoctors }}</strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm" style="background-color: #eff6ff;">
                <div class="text-muted small">Pendaftaran Hari Ini</div>
                <strong class="fs-3" style="color: #1d4ed8;">{{ $todayRegistrations }}</strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm" style="background-color: #fffbeb;">
                <div class="text-muted small">Menunggu (Hari Ini)</div>
                <strong class="fs-3" style="color: #b45309;">{{ $waiting }}</strong>
                <div class="text-muted" style="font-size: 0.75rem;">Antrean aktif tanggal ini</div>
            </div>
        </div>
    </div>

    <div class="mb-4 text-muted small">
        Total Dokter: <strong>{{ $jumlahDokter }}</strong> &bull; Total Poli: <strong>{{ $jumlahPoli }}</strong>
    </div>

    <div class="card p-3 border-0 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">5 Pendaftaran Terbaru</h2>
            @if (in_array(auth()->user()->role ?? '', ['admin', 'registration']))
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-sm btn-outline-primary">+ Pendaftaran Baru</a>
            @endif
        </div>

        @if ($latestRegistrations->isEmpty())
            <p class="text-muted mb-2">Belum ada data pendaftaran.</p>
            @if (in_array(auth()->user()->role ?? '', ['admin', 'registration']))
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-sm btn-primary">+ Tambah Pendaftaran</a>
            @endif
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestRegistrations as $reg)
                            @php
                                $badgeClass = match ($reg->status) {
                                    'waiting' => 'bg-warning text-dark',
                                    'in_progress' => 'bg-info text-dark',
                                    'completed' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $reg->registration_date }}</td>
                                <td>{{ $reg->patient->name ?? '-' }}</td>
                                <td>{{ $reg->doctor->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $reg->status }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection