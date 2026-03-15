<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KaryaSiswa;
use Illuminate\Support\Facades\Storage;

class KaryaSiswaController extends Controller
{

    public function index(Request $request)
    {

        $katakunci = $request->katakunci;

        $karyasiswa = KaryaSiswa::when($katakunci, function ($query, $katakunci) {

            return $query->where('nama','like',"%$katakunci%");

        })
        ->latest()
        ->paginate(10);

        return view('admin.karyasiswa.index', compact('karyasiswa','katakunci'));

    }


    public function store(Request $request)
    {

        $data = $request->validate([

            'nama' => 'required',
            'deskripsi' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);


        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')
                                     ->store('karyasiswa','public');

        }


        KaryaSiswa::create($data);


        return redirect()
                ->route('admin.karyasiswa')
                ->with('success','Data berhasil ditambahkan');

    }


    public function update(Request $request, $id)
    {

        $karyasiswa = KaryaSiswa::findOrFail($id);

        $data = $request->validate([

            'nama' => 'required',
            'deskripsi' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);


        if ($request->hasFile('image')) {

            if ($karyasiswa->image) {
                Storage::disk('public')->delete($karyasiswa->image);
            }

            $data['image'] = $request->file('image')
                                     ->store('karyasiswa','public');
        }

        $karyasiswa->update($data);

        return redirect()
                ->back()
                ->with('success','Data berhasil diupdate');

    }


    public function destroy($id)
    {

        $karyasiswa = KaryaSiswa::findOrFail($id);

        if ($karyasiswa->image) {
            Storage::disk('public')->delete($karyasiswa->image);
        }

        $karyasiswa->delete();

        return redirect()
                ->back()
                ->with('success','Data berhasil dihapus');

    }

}