@extends('layouts.backend')


@section('content')

    <div class="container mt-4 mb-4">
        <h3>Edit Data Mahasiswa</h3>
    </div>
    <div class="card" style="max-width: 520px">
        <div class="card-body">
            <div class="row">

                <form method="POST" action="{{ route('editdata', $data->id) }}" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" value="{{ $data->nama }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" class="form-control" name="nim" value="{{ $data->nim }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prodi</label>
                        <input type="text" class="form-control" name="prodi" value="{{ $data->prodi }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ $data->email }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="number" class="form-control" name="nohp" value="{{ $data->nohp }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini</label>
                        <br>

                        @if ($data->foto)
                            <img src="{{ asset('images/' . $data->foto) }}" width="100" height="100" style="object-fit: cover;">
                        @else
                            Tidak ada foto
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ganti Foto</label>
                        <input type="file" accept="image/*" class="form-control" name="foto">
                    </div>

                    <button type="submit" class="btn-solid theme-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('mahasiswa') }}" class="btn-solid theme-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>

@endsection