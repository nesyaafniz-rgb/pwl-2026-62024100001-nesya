@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')

{{-- Pesan hasil proses --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- Tombol tambah: hanya untuk admin dan petugas pendaftaran --}}
@if (in_array(Auth::user()->role, ['admin', 'registration']))
    <div class="mb-3">
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Pendaftaran
        </a>
    </div>
@endif

{{-- ===== FORM SEARCH & FILTER ===== --}}
<form method="GET" action="{{ route('pendaftaran.index') }}">
    {{-- Search nama pasien --}}
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari nama pasien">

    {{-- Filter dokter --}}
    <select name="doctor_id">
        <option value="">Semua Dokter</option>
        @foreach ($doctors as $doctor)
            <option value="{{ $doctor->id }}"
                @selected(request('doctor_id') == $doctor->id)>
                {{ $doctor->name }}
            </option>
        @endforeach
    </select>

    {{-- Filter status --}}
    <select name="status">
        <option value="">Semua Status</option>
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}"
                @selected(request('status') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>

    {{-- Filter tanggal --}}
    <input type="date"
           name="date"
           value="{{ request('date') }}">

    {{-- Sorting tanggal --}}
    <select name="direction">
        <option value="desc" @selected(request('direction', 'desc') === 'desc')>
            Terbaru
        </option>
        <option value="asc" @selected(request('direction') === 'asc')>
            Terlama
        </option>
    </select>

    <button type="submit">Terapkan</button>

    <a href="{{ route('pendaftaran.index') }}">Reset Filter</a>
</form>
{{-- ===== AKHIR FORM ===== --}}

@if (request('search'))
    <p>
        Hasil pencarian: <strong>{{ request('search') }}</strong>
    </p>
@endif

<p>
    Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data.
</p>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>No.</th>
            <th>Tanggal</th>
            <th>No. Antrean</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Keluhan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($registrations as $registration)
            <tr>
                <td>{{ $registrations->firstItem() + $loop->index }}</td>
                <td>{{ $registration->registration_date }}</td>
                <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                <td>{{ $registration->patient?->name ?? '-' }}</td>
                <td>{{ $registration->doctor?->name ?? '-' }}</td>
                <td>{{ $registration->complaint ?? '-' }}</td>
                <td>{{ $statuses[$registration->status] ?? $registration->status }}</td>
                <td>
                    {{-- Tombol hanya sesuai status, dan hanya untuk dokter.
                         Pemeriksaan sebenarnya tetap dilakukan di server. --}}
                    @if (Auth::user()->role === 'doctor')
                        @if ($registration->status === 'waiting')
                            <form method="POST" action="{{ route('pendaftaran.start', $registration) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    Mulai Pemeriksaan
                                </button>
                            </form>
                        @elseif ($registration->status === 'in_progress')
                            <form method="POST" action="{{ route('pendaftaran.complete', $registration) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Selesaikan Pemeriksaan
                                </button>
                            </form>
                        @else
                            -
                        @endif
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center;">
                    @if (request()->anyFilled(['search', 'doctor_id', 'status', 'date']))
                        Tidak ada pendaftaran yang cocok dengan pencarian atau filter yang dipilih.
                        Coba ubah kata kunci atau filter.
                    @else
                        Belum ada data pendaftaran.
                    @endif
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $registrations->links('pagination::bootstrap-5') }}
</div>
@endsection