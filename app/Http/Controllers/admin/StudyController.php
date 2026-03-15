<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Study;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudyController extends Controller
{

    // =========================
    // TAMPILKAN DATA
    // =========================
    public function index()
    {
        $bidangstudi = Study::all();

        return view('admin.bidangstudi.index', compact('bidangstudi'));
    }


    // =========================
    // HALAMAN CREATE
    // =========================
    public function create()
    {
        return view('admin.bidangstudi.create');
    }


    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|max:50',
            'deskripsi' => 'required'
        ]);

        Study::create([
            'nama_bidang' => $request->nama_bidang,
            'deskripsi' => $request->deskripsi,
            'slug' => Str::slug($request->nama_bidang)
        ]);

        return redirect()
                ->route('admin.bidangstudi')
                ->with('success','Data berhasil ditambahkan');
    }


    // =========================
    // HALAMAN EDIT
    // =========================
    public function edit($id)
    {
        $study = Study::findOrFail($id);

        return view('admin.bidangstudi.edit', compact('study'));
    }


    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {

        $study = Study::findOrFail($id);

        $request->validate([
            'nama_bidang' => 'required|max:50',
            'deskripsi' => 'required'
        ]);

        $data = [
            'nama_bidang' => $request->nama_bidang,
            'deskripsi' => $request->deskripsi,
            'slug' => Str::slug($request->nama_bidang)
        ];

        $study->update($data);

        return redirect()
                ->route('admin.bidangstudi')
                ->with('success','Data berhasil diupdate');
    }

    public function uploadImage(Request $request)
{
    if ($request->hasFile('file')) {

        $file = $request->file('file');

        $filename = time().'_'.$file->getClientOriginalName();

        $path = $file->storeAs('bidangstudi', $filename, 'public');

        return asset('storage/'.$path);
    }
}


    // =========================
    // DELETE DATA
    // =========================
    public function destroy($id)
    {
        $study = Study::findOrFail($id);
        $study->delete();

        return redirect()
                ->route('admin.bidangstudi')
                ->with('success','Data berhasil dihapus');
    }

    

}