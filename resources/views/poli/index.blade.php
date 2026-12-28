@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
    <h1>Data Poli Klinik</h1>

    <a href="{{ route('poli.create') }}">+ Tambah Poli</a>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: left; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No.</th>
                <th>Kode Poli</th>
                <th>Nama Poli</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($polis as $poli)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $poli->poli_code }}</td>
                    <td>{{ $poli->name }}</td>
                    <td>{{ $poli->description ?? '-' }}</td>
                    <td>
                        @if ($poli->is_active)
                            <span style="color: green; font-weight: bold;">Aktif</span>
                        @else
                            <span style="color: red; font-weight: bold;">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('poli.show', $poli->id) }}">Detail</a>
                        |
                        <a href="{{ route('poli.edit', $poli->id) }}">Edit</a>

                        <form action="{{ route('poli.destroy', $poli->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus poli ini?')" style="color: red; background: none; border: none; cursor: pointer; padding: 0;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data poli.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection