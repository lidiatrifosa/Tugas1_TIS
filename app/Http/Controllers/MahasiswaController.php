<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // GET semua data
    public function index()
    {
        return response()->json(Mahasiswa::all());
    }

    // POST tambah data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas',
            'jurusan' => 'required'
        ]);

        $mahasiswa = Mahasiswa::create($request->all());

        return response()->json($mahasiswa, 201);
    }

    // GET detail 1 data
    public function show($id)
    {
        return response()->json(Mahasiswa::findOrFail($id));
    }

    // PUT update data
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim,' . $id,
            'jurusan' => 'required'
        ]);

        $mahasiswa->update($request->all());

        return response()->json($mahasiswa);
    }

    // DELETE hapus data
    public function destroy($id)
    {
        Mahasiswa::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}