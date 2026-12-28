@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
    <h1>Data Pendaftaran Pasien</h1>

    <form method="GET" action="{{ route('registrations.index') }}" style="margin: 15px 0;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pasien" style="padding: 6px;">

        <select name="doctor_id" style="padding: 6px;">
            <option value="">Semua Dokter</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                    {{ $doctor->name }}
                </option>
            @endforeach
        </select>

        <select name="status" style="padding: 6px;">
            <option value="">Semua Status</option>
            <option value="waiting" @selected(request('status') === 'waiting')>Waiting</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
            <option value="done" @selected(request('status') === 'done')>Done</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
        </select>

        <input type="date" name="tanggal" value="{{ request('tanggal') }}" style="padding: 6px;">

        <select name="sort" style="padding: 6px;">
            <option value="registration_date" @selected(request('sort', 'registration_date') === 'registration_date')>Tanggal Pendaftaran</option>
            <option value="status" @selected(request('sort') === 'status')>Status</option>
            <option value="created_at" @selected(request('sort') === 'created_at')>Tanggal Input</option>
        </select>

        <select name="direction" style="padding: 6px;">
            <option value="desc" @selected(request('direction', 'desc') === 'desc')>Terbaru / Z-A</option>
            <option value="asc" @selected(request('direction') === 'asc')>Terlama / A-Z</option>
        </select>

        <button type="submit" style="padding: 6px 12px;">Terapkan</button>
        <a href="{{ route('registrations.index') }}" style="margin-left: 8px;">Reset</a>
    </form>

    @if (request('search'))
        <p>Hasil pencarian pasien: <strong>{{ request('search') }}</strong></p>
    @endif

    <p>Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data.</p>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: left;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No.</th>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Keluhan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrations as $registration)
                <tr>
                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                    <td>{{ $registration->registration_date }}</td>
                    <td>{{ $registration->patient->name ?? '-' }}</td>
                    <td>{{ $registration->doctor->name ?? '-' }}</td>
                    <td>{{ $registration->complaint ?? '-' }}</td>
                    <td>{{ $registration->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data pendaftaran yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $registrations->links() }}
    </div>
@endsection