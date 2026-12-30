@extends('layouts.backend')

@section('content')

    <div class="container text-center mt-4 mb-4">
        <h3>Data Mahasiswa</h3>
    </div>

    <a href="{{ route('tambahmahasiswa') }}" class="btn-solid theme-secondary">
        Tambah
    </a>

    @if (session('success'))
        <div class="alert theme-success mt-3" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('mahasiswa') }}" method="GET" class="mb-3">
        <div class="input-grup mt-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Cari NIM/Nama/...">

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            @if(request('search'))
                <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="border rounded overflow-hidden mt-4">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Foto</th>
                    <th>Aksi</th>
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

                        <td>
                            @if ($data->foto)
                                <img src="{{ asset('images/' . $data->foto) }}" width="100" height="100"
                                    style="object-fit: cover; border-radius: 8px;" alt="Foto Mahasiswa">
                            @else
                                Tidak ada foto
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('tampildata', $data->id) }}" class="btn-outline theme-primary">
                                Edit
                            </a>

                            <form action="{{ route('hapusdata', $data->id) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-outline theme-danger">
                                    Hapus
                                </button>
                            </form>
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