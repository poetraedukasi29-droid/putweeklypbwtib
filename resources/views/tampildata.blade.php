@extends('layouts.backend')


@section('content')

    <div class="container mt-4 mb-4">
        <h3>Edit Data Mahasiswa</h3>
    </div>
    <div class="card" style="max-width: 520px">
        <div class="card-body">
            <div class="row">            
                    <form method="POST" action="/editdata/{{ $data->id }}" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ $data->nama }}">
                        </div>
                        <div class="mb-3">
                            <label for="NIM" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" value="{{ $data->nim }}">
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" class="form-control" id="nim" name="prodi" value="{{ $data->prodi }}">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $data->email }}">
                        </div>
                        <div class="mb-3">
                            <label for="nohp" class="form-label">No HP</label>
                            <input type="number" class="form-control" id="nohp" name="nohp" value="{{ $data->nohp }}">
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" accept="images/*" class="form-control" id="foto" name="foto" value="{{ $data->foto }}">
                        </div>
                        <button type="submit" class="btn-solid theme-primary">Submit</button>
                        <a href="/mahasiswa" type="submit" class="btn-solid theme-secondary">Cancel</a>
                    </form>
            </div>
        </div>
    </div>

@endsection