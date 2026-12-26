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
    <form action="{{ route('mahasiswa')}}" method="GET" class="mb-3">
        <div class="input-grup mt-4">
            <input type="text" name="search" value="{{ request('search')}}" class="form-control" placeholder="Cari NIM/Nama/.....">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('mahasiswa')}}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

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
                        <td>{{ $datas->firstItem() + $loop->index }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td><img src="images/{{ $data->foto }}" width="100px"/></td>
                        <td>
                            <a href="/tampildata/{{ $data->id }}" type="button" class="btn-outline theme-primary">Edit</a>
                            <a href="/hapusdata/{{ $data->id }}" type="button" class="btn-outline theme-danger" onclick="return confirm('Yakin?')">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $datas->links('pagination::bootstrap-5') }}
        </div>
    </div>

@endsection