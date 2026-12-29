@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
@php
    $canRegister = in_array(auth()->user()->role, ['admin', 'registration']);
    $canExam = in_array(auth()->user()->role, ['admin', 'doctor']);

    $badgeClass = [
        'waiting' => 'text-bg-warning',
        'in_progress' => 'text-bg-info',
        'completed' => 'text-bg-success',
        'cancelled' => 'text-bg-secondary',
    ];
@endphp

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pendaftaran</h3>

        @if ($canRegister)
            <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Daftarkan Pasien
            </a>
        @endif
    </div>

    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('pendaftaran.index') }}" class="row g-2 align-items-end">
            <div class="col-lg-3">
                <label class="form-label">Cari pasien</label>
                <input type="text" name="search" class="form-control"
                       value="{{ request('search') }}" placeholder="Nama pasien">
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label">Dokter</label>
                <select name="doctor_id" class="form-select">
                    <option value="">Semua Dokter</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}"
                            @selected((string) request('doctor_id') === (string) $doctor->id)>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label">Urutan</label>
                <select name="direction" class="form-select">
                    <option value="desc" @selected(request('direction', 'desc') === 'desc')>Terbaru</option>
                    <option value="asc" @selected(request('direction') === 'asc')>Terlama</option>
                </select>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i> Terapkan
                </button>
                <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card-body py-2">
        <small class="text-muted">
            Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>No. Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $registration)
                    <tr>
                        <td>{{ $registrations->firstItem() + $loop->index }}</td>
                        <td>{{ $registration->registration_date }}</td>
                        <td>
                            @if ($registration->queue)
                                <span class="fw-semibold">{{ $registration->queue->queue_number }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $registration->patient?->name ?? '-' }}</td>
                        <td>{{ $registration->doctor?->name ?? '-' }}</td>
                        <td>{{ $registration->complaint ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $badgeClass[$registration->status] ?? 'text-bg-light' }}">
                                {{ $statuses[$registration->status] ?? $registration->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($canExam && $registration->status === 'waiting')
                                <form action="{{ route('pendaftaran.start', $registration->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                            onclick="return confirm('Mulai pemeriksaan?')">
                                        <i class="bi bi-play-circle"></i> Mulai Periksa
                                    </button>
                                </form>
                            @elseif ($canExam && $registration->status === 'in_progress')
                                <form action="{{ route('pendaftaran.complete', $registration->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-primary"
                                            onclick="return confirm('Selesaikan pemeriksaan?')">
                                        <i class="bi bi-check2-circle"></i> Selesaikan
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            @if (request()->filled('search') || request()->filled('doctor_id') || request()->filled('status') || request()->filled('tanggal'))
                                Data pendaftaran tidak ditemukan.
                                <a href="{{ route('pendaftaran.index') }}">Reset filter</a>
                            @else
                                Belum ada data pendaftaran.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($registrations->hasPages())
        <div class="card-footer">
            {{ $registrations->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection