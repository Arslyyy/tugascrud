@extends('layouts.app')

@section('content')
<div class="card-modern">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Mahasiswa</h2>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-mono">+ Tambah Mahasiswa</a>
    </div>

    <table class="table table-dark table-hover table-borderless align-middle rounded">
        <thead>
            <tr class="text-light">
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Fakultas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $mhs)
            <tr>
                <td>{{ $mhs->id }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->fakultas }}</td>
                <td>
                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-sm btn-light">Edit</a>

                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus data ini?')">
                                Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
