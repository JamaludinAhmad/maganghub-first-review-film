@extends('layouts.master')

@section('title', 'Detail Pemain Film')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Cast: {{ $cast->nama }}</h3>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">ID</dt>
            <dd class="col-sm-8">{{ $cast->id }}</dd>

            <dt class="col-sm-4">Nama</dt>
            <dd class="col-sm-8">{{ $cast->nama }}</dd>

            <dt class="col-sm-4">Umur</dt>
            <dd class="col-sm-8">{{ $cast->umur }} tahun</dd>

            <dt class="col-sm-4">Biografi</dt>
            <dd class="col-sm-8">{{ $cast->bio }}</dd>
        </dl>
    </div>
    <div class="card-footer">
        <a href="{{ route('cast.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
</div>
@endsection