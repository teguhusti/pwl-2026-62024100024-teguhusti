@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
    <h1>Data Dokter Klinik</h1>

    <a href="{{ route('dokter.create') }}">+ Tambah Dokter</a>

    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('dokter.index') }}" style="margin: 15px 0;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode dokter" style="padding: 6px;">

        <select name="poli_id" style="padding: 6px;">
            <option value="">Semua Poli</option>
            @foreach ($polis as $poli)
                <option value="{{ $poli->id }}" @selected(request('poli_id') == $poli->id)>
                    {{ $poli->name }}
                </option>
            @endforeach
        </select>

        <select name="is_active" style="padding: 6px;">
            <option value="">Semua Status</option>
            <option value="1" @selected(request('is_active') === '1')>Aktif</option>
            <option value="0" @selected(request('is_active') === '0')>Tidak Aktif</option>
        </select>

        <select name="sort" style="padding: 6px;">
            <option value="name" @selected(request('sort', 'name') === 'name')>Nama</option>
            <option value="doctor_code" @selected(request('sort') === 'doctor_code')>Kode Dokter</option>
            <option value="created_at" @selected(request('sort') === 'created_at')>Tanggal Input</option>
        </select>

        <select name="direction" style="padding: 6px;">
            <option value="asc" @selected(request('direction', 'asc') === 'asc')>A-Z</option>
            <option value="desc" @selected(request('direction') === 'desc')>Z-A</option>
        </select>

        <button type="submit" style="padding: 6px 12px;">Terapkan</button>
        <a href="{{ route('dokter.index') }}" style="margin-left: 8px;">Reset</a>
    </form>

    @if (request('search'))
        <p>Hasil pencarian: <strong>{{ request('search') }}</strong></p>
    @endif

    <p>Menampilkan {{ $doctors->count() }} dari {{ $doctors->total() }} data.</p>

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
                    <td>{{ $doctors->firstItem() + $loop->index }}</td>
                    <td>{{ $doctor->doctor_code }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialization ?? '-' }}</td>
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
                    <td colspan="7" style="text-align: center;">Tidak ada data dokter yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $doctors->links() }}
    </div>
@endsection