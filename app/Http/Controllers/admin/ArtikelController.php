<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{

    // =========================
    // TAMPILKAN DATA
    // =========================
    public function index()
    {
        $artikell = Artikel::all();

        return view('admin.artikel.index', compact('artikell'));
    }


    // =========================
    // HALAMAN CREATE
    // =========================
    public function create()
    {
        return view('admin.artikel.create');
    }


    // =========================
    // SIMPAN DATA
    // =========================
   public function store(Request $request)
{
    $data = $request->validate([
        'judul' => 'required|max:255',
        'deskripsi' => 'required',
    ]);

    try {

        Artikel::create($data);

    } catch (\Exception $e) {

        return back()->with('error',$e->getMessage());
    }

    return redirect()
        ->route('admin.artikell')
        ->with('success','Artikel berhasil ditambahkan');
}


    // =========================
    // HALAMAN EDIT
    // =========================
    public function edit($id)
    {
        $artikell = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikell'));
    }


    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {

        $artikell = Artikel::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required'
        ]);

        $artikell->update($data);

        return redirect()
                ->route('admin.artikell')
                ->with('success','Artikel berhasil diupdate');
    }


    // =========================
    // DELETE DATA
    // =========================
    public function destroy($id)
    {
        $artikell = Artikel::findOrFail($id);

        $artikell->delete();

        return redirect()
                ->route('admin.artikell')
                ->with('success','Artikel berhasil dihapus');
    }


    // =========================
    // UPLOAD IMAGE SUMMERNOTE
    // =========================
   public function uploadImage(Request $request)
{
    if ($request->hasFile('file')) {

        $file = $request->file('file');

        $filename = time().'_'.$file->getClientOriginalName();

        $path = $file->storeAs('artikel', $filename, 'public');

        return response()->json(asset('storage/'.$path));
    }
}

}