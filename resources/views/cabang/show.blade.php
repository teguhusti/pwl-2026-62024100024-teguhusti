@extends('layouts.app')

@section('title', 'Detail Cabang')

@section('content')
    <h1>Cabang: {{ $cabang->name }}</h1>
    <p><strong>Kota:</strong> {{ $cabang->city }}</p>

    <h2>Daftar Nasabah di Cabang Ini</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Nasabah</th>
                <th>No. Rekening</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cabang->customers as $customer)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->account_number }}</td>
                    <td>Rp{{ number_format($customer->balance, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada nasabah di cabang ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <a href="{{ route('cabang.index') }}" class="btn">Kembali</a>
@endsection