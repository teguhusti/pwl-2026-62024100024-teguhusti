@extends('layouts.app')

@section('title', 'Edit Nasabah')

@section('content')
    <h1>Edit Nasabah</h1>

    <form action="{{ route('nasabah.update', $nasabah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Nasabah</label>
            <input type="text" name="name" value="{{ old('name', $nasabah->name) }}" required>
            @error('name') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>No. Rekening</label>
            <input type="text" name="account_number" value="{{ old('account_number', $nasabah->account_number) }}" required>
            @error('account_number') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Saldo</label>
            <input type="number" step="0.01" name="balance" value="{{ old('balance', $nasabah->balance) }}" required>
            @error('balance') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label>Kantor Cabang</label>
            <select name="branch_id" required>
                <option value="">-- Pilih Cabang --</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id', $nasabah->branch_id) == $branch->id)>
                        {{ $branch->name }} — {{ $branch->city }}
                    </option>
                @endforeach
            </select>
            @error('branch_id') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('nasabah.index') }}" class="btn" style="margin-left: 8px;">Kembali</a>
    </form>
@endsection