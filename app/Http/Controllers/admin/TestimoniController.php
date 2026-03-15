<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimoni;
use Illuminate\Support\Facades\Storage;

class TestimoniController extends Controller
{

    public function index(Request $request)
    {

        $katakunci = $request->katakunci;

        $testimoni = Testimoni::when($katakunci, function ($query, $katakunci) {
            return $query->where('nama','like',"%$katakunci%");
        })
        ->latest()
        ->paginate(10);

        return view('admin.testimoni.index', compact('testimoni','katakunci'));

    }


    public function store(Request $request)
    {

        $data = $request->validate([
            'nama' => 'required',
            'ulasan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {

            $data['foto'] = $request->file('foto')
                                    ->store('testimoni','public');

        }

        Testimoni::create($data);

        return redirect()
                ->route('admin.testimoni')
                ->with('success','Data berhasil ditambahkan');

    }

    public function destroy($id)
    {

        $testimoni = Testimoni::findOrFail($id);

        if ($testimoni->foto) {
            Storage::disk('public')->delete($testimoni->foto);
        }

        $testimoni->delete();

        return redirect()
                ->back()
                ->with('success','Data berhasil dihapus');

    }

}