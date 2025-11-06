@extends('layouts.master')

@section('title', 'Edit Pemain Film')

@section('content')
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Cast: {{ $cast->nama }}</h3>
    </div>
    <form action="{{ route('cast.update', $cast->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="card-body">
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $cast->nama) }}" placeholder="Masukkan nama pemain film" required>
            </div>

            <div class="form-group">
                <label for="umur">Umur</label>
                <input type="number" name="umur" id="umur" class="form-control @error('umur') is-invalid @enderror" value="{{ old('umur', $cast->umur) }}" placeholder="Masukkan umur" required min="1">
            </div>

            <div class="form-group">
                <label for="bio">Biografi</label>
                <textarea name="bio" id="bio" class="form-control @error('bio') is-invalid @enderror" rows="5" placeholder="Tuliskan biografi singkat">{{ old('bio', $cast->bio) }}</textarea>

            </div>
            
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">Update Data</button>
            <a href="{{ route('cast.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection