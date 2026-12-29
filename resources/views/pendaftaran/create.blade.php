@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')

@section('content')

{{-- Pesan hasil proses --}}
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Pendaftaran Pasien</h3>
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('pendaftaran.store') }}">
        @csrf

        <div class="card-body">

            {{-- Pasien --}}
            <div class="mb-3">
                <label for="patient_id" class="form-label">Pasien</label>
                <select name="patient_id"
                        id="patient_id"
                        class="form-select @error('patient_id') is-invalid @enderror">
                    <option value="">-- Pilih pasien --</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}"
                            @selected(old('patient_id') == $patient->id)>
                            {{ $patient->name }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Dokter (hanya yang aktif) --}}
            <div class="mb-3">
                <label for="doctor_id" class="form-label">Dokter</label>
                <select name="doctor_id"
                        id="doctor_id"
                        class="form-select @error('doctor_id') is-invalid @enderror">
                    <option value="">-- Pilih dokter --</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}"
                            @selected(old('doctor_id') == $doctor->id)>
                            {{ $doctor->name }} - {{ $doctor->specialization }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Keluhan --}}
            <div class="mb-3">
                <label for="complaint" class="form-label">Keluhan (opsional)</label>
                <textarea name="complaint"
                          id="complaint"
                          rows="3"
                          class="form-control @error('complaint') is-invalid @enderror"
                          placeholder="Tuliskan keluhan pasien">{{ old('complaint') }}</textarea>
                @error('complaint')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <p class="text-muted mb-0">
                Nomor antrean dan status awal (Menunggu) ditentukan otomatis oleh sistem.
            </p>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Daftarkan
            </button>
        </div>
    </form>
</div>
@endsection