@extends('layouts.backend')

@section('content')

    <div class="container text-center mt-4 mb-4">
        <h3>Data Mahasiswa</h3>
    </div>

    <a href="/tambahmahasiswa" class="btn-solid theme-secondary">Tambah</a>

    @if (session('success'))
        <div class="alert theme-success mt-3" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="border rounded overflow-hidden mt-4">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No. HP</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td>{{ $data->foto }}</td>
                        <td>
                            <a href="/tampildata/{{ $data->id }}" type="button" class="btn-outline theme-primary">Edit</a>
                            <a href="/hapusdata/{{ $data->id }}" type="button" class="btn-outline theme-danger" onclick="return confirm('Yakin?')">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection