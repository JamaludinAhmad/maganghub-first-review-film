@extends('layouts.master')

@section('title', 'Tambah Pemain Film')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Cast</h3>
    </div>
    <form action="{{ route('cast.store') }}" method="POST">
        @csrf
        <div class="card-body">
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama pemain film" required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="umur">Umur</label>
                <input type="number" name="umur" id="umur" class="form-control @error('umur') is-invalid @enderror" value="{{ old('umur') }}" placeholder="Masukkan umur" required min="1">
                @error('umur')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="bio">Biografi</label>
                <textarea name="bio" id="bio" class="form-control @error('bio') is-invalid @enderror" rows="5" placeholder="Tuliskan biografi singkat">{{ old('bio') }}</textarea>
                @error('bio')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('cast.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection