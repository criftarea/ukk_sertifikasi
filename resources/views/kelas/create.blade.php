@extends('layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Kelas</h2>
    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="id_kelas">ID Kelas</label>
            <input type="text" class="form-control"  id="id_kelas" name="id_kelas" required>
        </div>
        <div class="mb-3">
            <label for="nama_kelas">Nama Kelas</label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection