@extends('layouts.app')

 @section('content')
<h2>Edit Siswa</h2>

<form method="POST" action="/siswa/{{ $siswa->id }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}">
</div>

<div class="mb-3">
    <label>Kelas</label>
    <input type="text" name="kelas" class="form-control" value="{{ $siswa->kelas }}">
</div>

<button class="btn btn-primary">Update</button>
<a href="/siswa" class="btn btn-secondary">Kembali</a>
</form>
@endsection