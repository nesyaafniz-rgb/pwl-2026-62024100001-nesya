@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
    <h1 class="mb-4">Laporan Pendaftaran</h1>

    <form method="GET" action="{{ route('laporan.pendaftaran') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            @error('start_date')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            @error('end_date')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.pendaftaran') }}" class="btn btn-secondary">Reset Filter</a>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">Total Data</div>
                <strong class="fs-4">{{ $summary['total'] }}</strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">Waiting</div>
                <strong class="fs-4">{{ $summary['waiting'] }}</strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">In Progress</div>
                <strong class="fs-4">{{ $summary['in_progress'] }}</strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">Completed</div>
                <strong class="fs-4">{{ $summary['completed'] }}</strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">Cancelled</div>
                <strong class="fs-4">{{ $summary['cancelled'] }}</strong>
            </div>
        </div>
    </div>

    <div class="card p-3 border-0 shadow-sm">
        @if ($registrations->isEmpty())
            <p class="text-muted mb-0">Tidak ada data pendaftaran pada periode ini.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $i => $reg)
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
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $reg->registration_date }}</td>
                                <td>{{ $reg->patient->name ?? '-' }}</td>
                                <td>{{ $reg->doctor->name ?? '-' }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ $reg->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection