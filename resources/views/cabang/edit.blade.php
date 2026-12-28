@extends('layouts.app')

@section('title', 'Edit Cabang')

@section('content')
    <h1>Edit Cabang</h1>

    <form action="{{ route('cabang.update', $cabang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Cabang</label>
            <input type="text" name="name" value="{{ old('name', $cabang->name) }}" required>
            @error('name') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Kota</label>
            <input type="text" name="city" value="{{ old('city', $cabang->city) }}" required>
            @error('city') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('cabang.index') }}" class="btn" style="margin-left: 8px;">Kembali</a>
    </form>
@endsection