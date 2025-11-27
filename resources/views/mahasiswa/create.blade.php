@extends('layouts.app')

@section('content')
<div class="card-modern">

    <h2>Tambah Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="mt-4">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama" class="form-control mb-3">

        <label>NIM</label>
        <input type="text" name="nim" class="form-control mb-3">

        <label>Fakultas</label>
        <input type="text" name="fakultas" class="form-control mb-4">

        <button class="btn btn-mono">Simpan</button>
    </form>

</div>
@endsection
