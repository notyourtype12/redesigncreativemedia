<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Services;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicesController extends Controller
{

    // =========================
    // TAMPILKAN DATA
    // =========================
    public function index()
    {
        $layananjasa = Services::all();

        return view('admin.layananjasa.index', compact('layananjasa'));
    }


    // =========================
    // HALAMAN CREATE
    // =========================
    public function create()
    {
        return view('admin.layananjasa.create');
    }


    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'layanan' => 'required|max:50',
            'deskripsi' => 'required',
            'detail' => 'required',
            'icon' => 'required'
        ]);

        Services::create([
            'layanan' => $request->layanan,
            'deskripsi' => $request->deskripsi,
            'slug' => Str::slug($request->layanan),
            'detail' => $request->detail,
            'icon' => $request->icon
        ]);

        return redirect()
                ->route('admin.layananjasa')
                ->with('success','Data berhasil ditambahkan');
    }


    // =========================
    // HALAMAN EDIT
    // =========================
    public function edit($id)
    {
        $layananjasa = Services::findOrFail($id);

        return view('admin.layananjasa.edit', compact('layananjasa'));
    }


    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {

        $layananjasa = Services::findOrFail($id);

        $request->validate([
            'layanan' => 'required|max:50',
            'deskripsi' => 'required',
            'detail' => 'required',
            'icon' => 'required'
        ]);

        $data = [
            'layanan' => $request->layanan,
            'deskripsi' => $request->deskripsi,
            'slug' => Str::slug($request->layanan),
            'detail' => $request->detail,
            'icon' => $request->icon
        ];

        $layananjasa->update($data);

        return redirect()
                ->route('admin.layananjasa')
                ->with('success','Data berhasil diupdate');
    }

    public function uploadImage(Request $request)
{
    if ($request->hasFile('file')) {

        $file = $request->file('file');

        $filename = time().'_'.$file->getClientOriginalName();

        $path = $file->storeAs('layanan', $filename, 'public');

        return asset('storage/'.$path);
    }
}


    // =========================
    // DELETE DATA
    // =========================
    public function destroy($id)
    {
        $layananjasa = Services::findOrFail($id);
        $layananjasa->delete();

        return redirect()
                ->route('admin.layananjasa')
                ->with('success','Data berhasil dihapus');
    }

}