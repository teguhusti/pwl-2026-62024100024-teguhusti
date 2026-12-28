@extends('layouts.app')

@section('title', 'Detail Poli')

@section('content')
    <h1>Detail Poli: {{ $poli->name }}</h1>

    <p><strong>Kode Poli:</strong> {{ $poli->poli_code }}</p>
    <p><strong>Deskripsi:</strong> {{ $poli->description ?? '-' }}</p>
    <p><strong>Status:</strong> {{ $poli->is_active ? 'Aktif' : 'Tidak Aktif' }}</p>

    <h2 style="margin-top: 24px;">Daftar Dokter di Poli Ini</h2>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: left; margin-top: 12px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No.</th>
                <th>Kode Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($poli->doctors as $doctor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $doctor->doctor_code }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialization ?? '-' }}</td>
                    <td>{{ $doctor->is_active ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada dokter di poli ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <a href="{{ route('poli.index') }}">Kembali ke Daftar Poli</a>
@endsection