<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Illuminate\Support\Facades\Storage;

class TeamsController extends Controller
{

    public function index(Request $request)
    {

        $katakunci = $request->katakunci;

        $teams = Teams::when($katakunci, function ($query, $katakunci) {

            return $query->where('nama','like',"%$katakunci%");

        })
        ->latest()
        ->paginate(10);

        return view('admin.teams.index', compact('teams','katakunci'));

    }


    public function store(Request $request)
    {

        $data = $request->validate([

            'nama' => 'required',
            'jabatan' => 'required',
            'tentang_saya' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);


        // Upload ke storage
        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')
                                     ->store('teams','public');

        }


        Teams::create($data);


        return redirect()
                ->route('admin.teams')
                ->with('success','Data berhasil ditambahkan');

    }

    public function update(Request $request, $id)
    {

    $team = Teams::findOrFail($id);

    $data = $request->validate([

        'nama' => 'required',
        'jabatan' => 'required',
        'tentang_saya' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

    ]);


    if ($request->hasFile('image')) {

        // hapus gambar lama
        if ($team->image) {
            Storage::disk('public')->delete($team->image);
        }

        $data['image'] = $request->file('image')
                                 ->store('teams','public');
    }

    $team->update($data);

    return redirect()
            ->back()
            ->with('success','Data berhasil diupdate');

    }

    public function destroy($id)
{

    $team = Teams::findOrFail($id);

    if ($team->image) {
        Storage::disk('public')->delete($team->image);
    }

    $team->delete();

    return redirect()
            ->back()
            ->with('success','Data berhasil dihapus');
}

}