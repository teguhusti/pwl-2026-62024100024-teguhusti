@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
    <h1>Tambah Dokter</h1>

    <form action="{{ route('dokter.store') }}" method="POST" style="margin-top: 20px;">
        @csrf

        <div>
            <label>Kode Dokter</label><br>
            <input type="text" name="doctor_code" value="{{ old('doctor_code') }}" required>
            @error('doctor_code') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Nama Dokter</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Spesialisasi</label><br>
            <input type="text" name="specialization" value="{{ old('specialization') }}">
        </div>

        <div>
            <label>Poli</label><br>
            <select name="poli_id" required>
                <option value="">-- Pilih Poli --</option>
                @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}" @selected(old('poli_id') == $poli->id)>
                        {{ $poli->name }}
                    </option>
                @endforeach
            </select>
            @error('poli_id') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Telepon</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <div>
            <label>Status Aktif</label><br>
            <select name="is_active">
                <option value="1" @selected(old('is_active', '1') == '1')>Aktif</option>
                <option value="0" @selected(old('is_active') == '0')>Tidak Aktif</option>
            </select>
        </div>

        <br>
        <button type="submit">Simpan</button>
        <a href="{{ route('dokter.index') }}">Kembali</a>
    </form>
@endsection