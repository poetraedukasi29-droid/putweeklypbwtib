<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $datas = Mahasiswa::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")->orWhere('nim', 'like', "%{$search}%")
                ->orWhere('nohp', 'like', "%{$search}%")->orWhere('prodi', 'like', "%{$search}%");
        })->latest()->paginate(5)->withQueryString();

        return view('datamahasiswa', compact('datas', 'search'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        $input = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $input['foto'] = $namaFile;
        }
        Mahasiswa::create($input);
        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Ditambahkan');
    }


    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampildata', compact('data'));
    }

    public function editdata(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $input = $request->except('foto');

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $namaFile = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('images'), $namaFile);

            // Hapus foto lama jika ada
            if (
                $data->foto &&
                File::exists(public_path('images/' . $data->foto))
            ) {

                File::delete(public_path('images/' . $data->foto));
            }

            $input['foto'] = $namaFile;
        }

        $data->update($input);

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Diubah');
    }


    public function hapusdata($id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->delete();

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Dihapus');
    }
}
