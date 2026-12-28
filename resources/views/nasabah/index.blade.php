@extends('layouts.app')

@section('title', 'Data Nasabah')

@section('content')
    <h1>Data Nasabah Bank</h1>

    <a href="{{ route('nasabah.create') }}" class="btn">+ Tambah Nasabah</a>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Nasabah</th>
                <th>No. Rekening</th>
                <th>Saldo</th>
                <th>Kantor Cabang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->account_number }}</td>
                    <td>Rp{{ number_format($customer->balance, 0, ',', '.') }}</td>
                    <td>{{ $customer->branch->name ?? '-' }}</td>
                    <td class="action-links">
                        <a href="{{ route('nasabah.edit', $customer->id) }}">Edit</a>
                        <form action="{{ route('nasabah.destroy', $customer->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Hapus nasabah?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data nasabah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection