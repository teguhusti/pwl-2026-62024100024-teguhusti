@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
    <h1>Data Pasien Klinik</h1>

    <a href="{{ route('pasien.create') }}" style="display: inline-block; background-color: blue; color: white; padding: 10px; text-decoration: none; margin-bottom: 15px;">Tambah Pasien</a>

    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('pasien.index') }}" style="margin-bottom: 15px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / No. RM" style="padding: 6px;">

        <select name="gender" style="padding: 6px;">
            <option value="">Semua Gender</option>
            <option value="L" @selected(request('gender') === 'L')>Laki-laki</option>
            <option value="P" @selected(request('gender') === 'P')>Perempuan</option>
        </select>

        <select name="sort" style="padding: 6px;">
            <option value="name" @selected(request('sort', 'name') === 'name')>Nama</option>
            <option value="medical_record_number" @selected(request('sort') === 'medical_record_number')>No. RM</option>
            <option value="created_at" @selected(request('sort') === 'created_at')>Tanggal Input</option>
        </select>

        <select name="direction" style="padding: 6px;">
            <option value="asc" @selected(request('direction', 'asc') === 'asc')>A-Z / Terlama</option>
            <option value="desc" @selected(request('direction') === 'desc')>Z-A / Terbaru</option>
        </select>

        <button type="submit" style="padding: 6px 12px;">Terapkan</button>
        <a href="{{ route('pasien.index') }}" style="margin-left: 8px;">Reset</a>
    </form>

    @if (request('search'))
        <p>Hasil pencarian: <strong>{{ request('search') }}</strong></p>
    @endif

    <p>Menampilkan {{ $patients->count() }} dari {{ $patients->total() }} data.</p>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: left;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No.</th>
                <th>No. Rekam Medis</th>
                <th>Nama Pasien</th>
                <th>L/P</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($patients as $patient)
                <tr>
                    <td>{{ $patients->firstItem() + $loop->index }}</td>
                    <td>{{ $patient->medical_record_number }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->gender }}</td>
                    <td>{{ $patient->address }}</td>
                    <td>
                        <a href="{{ route('pasien.edit', $patient->id) }}" style="color: blue;">Edit</a> |
                        <form action="{{ route('pasien.destroy', $patient->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus data pasien ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: red; cursor: pointer; text-decoration: underline; padding: 0;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data pasien yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $patients->links() }}
    </div>
@endsection