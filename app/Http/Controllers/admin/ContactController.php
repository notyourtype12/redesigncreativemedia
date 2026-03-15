<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{

    public function index(Request $request)
    {
        $katakunci = $request->katakunci;

        $contact = Contact::when($katakunci, function ($query, $katakunci) {
            return $query->where('daerah','like',"%$katakunci%");
        })
        ->latest()
        ->paginate(10);

        return view('admin.contact.index', compact('contact','katakunci'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'daerah' => 'required|max:100',
            'jalan' => 'required|max:150',
            'kontak_kantor' => 'nullable|max:50',
            'kontak_person' => 'nullable|max:50',
            'nama_kontak_person' => 'nullable|max:100',
            'email' => 'nullable|email|max:100',
            'maps' => 'nullable'
        ]);

        Contact::create($data);

        return redirect()
                ->route('admin.contact')
                ->with('success','Data berhasil ditambahkan');
    }


    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $data = $request->validate([
            'daerah' => 'required|max:100',
            'jalan' => 'required|max:150',
            'kontak_kantor' => 'nullable|max:50',
            'kontak_person' => 'nullable|max:50',
            'nama_kontak_person' => 'nullable|max:100',
            'email' => 'nullable|email|max:100',
            'maps' => 'nullable'
        ]);

        $contact->update($data);

        return redirect()
                ->back()
                ->with('success','Data berhasil diupdate');
    }


    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->delete();

        return redirect()
                ->back()
                ->with('success','Data berhasil dihapus');
    }

}