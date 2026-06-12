<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function storeajax(Request $request)
    {
        $request->validate([
            'nim'   => 'required|unique:mahasiswa,nim',
            'nama'  => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $mahasiswa = Mahasiswa::create([
            'nim'   => $request->nim,
            'nama'  => $request->nama,
            'nilai' => $request->nilai,
        ]);

        return response()->json($mahasiswa, 201);
    }

    public function showajax()
    {
        return response()->json(Mahasiswa::all());
    }

    public function destroyajax($id)
    {
        Mahasiswa::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}