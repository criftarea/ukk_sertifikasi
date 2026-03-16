@extends('layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Kelas</h2>
    <form action="{{ route('kelas.update', $kelas) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="id_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="id_kelas" name="id_kelas" value="{{ $kelas->id_kelas }}">
        </div>
        <div>
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="{{ $kelas->nama_kelas }}">
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

@endsection