@extends('layouts.app')

 @section('content')
<h2>Tambah Siswa</h2>

<form method="POST" action="/siswa">
@csrf

<div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" placeholder="Nama">
</div>

<div class="mb-3">
    <label>Kelas</label>
    <input type="text" name="kelas" class="form-control" placeholder="Kelas">
</div>

<button class="btn btn-primary">Simpan</button>
<a href="/siswa" class="btn btn-secondary">Kembali</a>
</form>
@endsection