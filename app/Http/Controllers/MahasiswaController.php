<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public static function index()
    {
        $datas = Mahasiswa::all();

        return view('datamahasiswa',compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('tampildata', compact('data'));
    }

    public function editdata(Request $request, $id)
    {
        $data = Mahasiswa::FindOrFail($id);
        $data->update($request->all());
        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Diubah');
    }

    public function hapusdata($id)
    {
        $data= Mahasiswa::FindOrFail($id);
        $data->delete();
        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Dihapus');
    }
}
