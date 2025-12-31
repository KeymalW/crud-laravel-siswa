@extends('layouts.app')

@section('content')
<h2 class="mt-3">Data Siswa</h2>

<a href="/siswa/create" class="btn btn-primary mb-3">Tambah Siswa</a>

<table class="table table-bordered table-striped">

<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>

@foreach($siswas as $s)
<tr>
    <td>{{ $s->nama }}</td>
    <td>{{ $s->kelas }}</td>
    <td>
        <a href="/siswa/{{ $s->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
        <form action="/siswa/{{ $s->id }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
