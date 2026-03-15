<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{

    public function index(Request $request)
    {

        $katakunci = $request->katakunci;

        $partner = Partner::when($katakunci, function ($query, $katakunci) {

            return $query->where('nama','like',"%$katakunci%");

        })
        ->latest()
        ->paginate(10);

        return view('admin.partner.index', compact('partner','katakunci'));

    }


    public function store(Request $request)
    {

        $data = $request->validate([

            'nama' => 'required',
            'tautan' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);


        // Upload ke storage
        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')
                                     ->store('partner','public');

        }


        Partner::create($data);


        return redirect()
                ->route('admin.partner')
                ->with('success','Data berhasil ditambahkan');

    }

    public function update(Request $request, $id)
    {

    $partner = Partner::findOrFail($id);

    $data = $request->validate([

        'nama' => 'required',
        'tautan' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

    ]);


    if ($request->hasFile('image')) {

        // hapus gambar lama
        if ($partner->image) {
            Storage::disk('public')->delete($partner->image);
        }

        $data['image'] = $request->file('image')
                                 ->store('partner','public');
    }

    $partner->update($data);

    return redirect()
            ->back()
            ->with('success','Data berhasil diupdate');

    }

    public function destroy($id)
{

    $partner = Partner::findOrFail($id);

    if ($partner->image) {
        Storage::disk('public')->delete($partner->image);
    }

    $partner->delete();

    return redirect()
            ->back()
            ->with('success','Data berhasil dihapus');
}

}