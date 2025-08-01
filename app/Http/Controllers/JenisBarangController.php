<?php

namespace App\Http\Controllers;
use App\Models\JenisBarang;

use Illuminate\Http\Request;

class JenisBarangController extends Controller
{
   public function index()
    {
        $data = JenisBarang::all();
        return view('jenis_barang.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis_barang' => 'required|string|max:255',
        ]);

        JenisBarang::create($request->all());
        return redirect()->back()->with('success', 'Jenis Barang ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $jenis = JenisBarang::findOrFail($id);
        $jenis->update($request->all());
        return redirect()->back()->with('success', 'Jenis Barang diperbarui.');
    }

    public function destroy($id)
    {
        JenisBarang::destroy($id);
        return redirect()->back()->with('success', 'Jenis Barang dihapus.');
    }
}
