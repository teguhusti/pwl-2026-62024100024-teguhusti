@extends('layouts.app')

@section('title', 'Data Cabang')

@section('content')
    <h1>Data Cabang Bank</h1>

    <a href="{{ route('cabang.create') }}" class="btn">+ Tambah Cabang</a>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Cabang</th>
                <th>Kota</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($branches as $branch)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $branch->name }}</td>
                    <td>{{ $branch->city }}</td>
                    <td class="action-links">
                        <a href="{{ route('cabang.show', $branch->id) }}">Detail</a>
                        <a href="{{ route('cabang.edit', $branch->id) }}">Edit</a>
                        <form action="{{ route('cabang.destroy', $branch->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Hapus cabang?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada data cabang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection