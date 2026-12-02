<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        
        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil ditampilkan',
            'data'    => $siswas
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|max:20',
            'kelas'   => 'required|max:10',
            'jurusan' => 'required|max:10',
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil ditambahkan',
            'data'    => $siswa
        ], 201);
    }

    public function show(string $id)
    {
        $siswa = Siswa::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Data siswa ditemukan',
            'data'    => $siswa
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $required = $request->isMethod('put') ? 'required' : 'sometimes';

        if($request->isMethod('patch') && empty($request->all())){
            return response()->json([
                'success' => false,
                'message' => 'Minimal 1 input terisi'
            ],422);
        }

        $validated = $request->validate([
            'nama'    => "$required|max:20",
            'kelas'   => "$required|max:10",
            'jurusan' => "$required|max:10",
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil diupdate',
            'data'    => $siswa
        ], 200);
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil dihapus'
        ], 200);
    }
}