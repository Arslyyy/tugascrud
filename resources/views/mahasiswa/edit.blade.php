@extends('layouts.app')

@section('content')
<div class="card-modern">

    <h2>Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $m->id) }}" method="POST" class="mt-4">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="nama" value="{{ $m->nama }}" class="form-control mb-3">

        <label>NIM</label>
        <input type="text" name="nim" value="{{ $m->nim }}" class="form-control mb-3">

        <label>Fakultas</label>
        <input type="text" name="fakultas" value="{{ $m->fakultas }}" class="form-control mb-4">

        <button class="btn btn-mono">Update</button>
    </form>

</div>
@endsection
