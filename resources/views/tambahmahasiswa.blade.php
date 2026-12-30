@extends('layouts.backend')


@section('content')

    <div class="container mt-4 mb-4">
        <h3>Tambah Data Mahasiswa</h3>
    </div>
    <div class="card" style="max-width: 520px">
        <div class="card-body">
            <div class="row">

                <form method="POST" action="{{ route('insertmahasiswa') }}" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" required>
                    </div>

                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" class="form-control" id="prodi" name="prodi" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="nohp" class="form-label">No HP</label>
                        <input type="number" class="form-control" id="nohp" name="nohp" required>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="file" accept="image/*" class="form-control" id="foto" name="foto">
                    </div>

                    <button type="submit" class="btn-solid theme-primary">
                        Simpan
                    </button>

                    <a href="{{ route('mahasiswa') }}" class="btn-solid theme-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>

@endsection