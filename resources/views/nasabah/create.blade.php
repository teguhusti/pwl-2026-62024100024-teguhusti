@extends('layouts.app')

@section('title', 'Tambah Nasabah')

@section('content')
    <h1>Tambah Nasabah</h1>

    <form action="{{ route('nasabah.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Nasabah</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>No. Rekening</label>
            <input type="text" name="account_number" value="{{ old('account_number') }}" required>
            @error('account_number') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Saldo</label>
            <input type="number" step="0.01" name="balance" value="{{ old('balance', 0) }}" required>
            @error('balance') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Kantor Cabang</label>
            <select name="branch_id" required>
                <option value="">-- Pilih Cabang --</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
                        {{ $branch->name }} — {{ $branch->city }}
                    </option>
                @endforeach
            </select>
            @error('branch_id') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('nasabah.index') }}" class="btn" style="margin-left: 8px;">Kembali</a>
    </form>
@endsection