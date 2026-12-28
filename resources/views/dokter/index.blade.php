@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
    <h1>Data Dokter Klinik</h1>

    <a href="{{ route('dokter.create') }}">+ Tambah Dokter</a>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: left; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No.</th>
                <th>Kode Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
                <th>Poli</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($doctors as $doctor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $doctor->doctor_code }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialization }}</td>
                    <td>{{ $doctor->poli->name ?? '-' }}</td>
                    <td>
                        @if ($doctor->is_active)
                            <span style="color: green; font-weight: bold;">Aktif</span>
                        @else
                            <span style="color: red; font-weight: bold;">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('dokter.edit', $doctor->id) }}">Edit</a>

                        <form action="{{ route('dokter.destroy', $doctor->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus dokter ini?')" style="color: red; background: none; border: none; cursor: pointer; padding: 0;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data dokter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection