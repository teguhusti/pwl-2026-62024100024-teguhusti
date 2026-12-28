@extends('layouts.app')

@section('title', 'Tambah Cabang')

@section('content')
    <h1>Tambah Cabang</h1>

    <form action="{{ route('cabang.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Cabang</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Kota</label>
            <input type="text" name="city" value="{{ old('city') }}" required>
            @error('city') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('cabang.index') }}" class="btn" style="margin-left: 8px;">Kembali</a>
    </form>
@endsection