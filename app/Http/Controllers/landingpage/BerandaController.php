<?php

namespace App\Http\Controllers\landingpage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Partner;
use App\Models\Teams;
use App\Models\Study;
use App\Models\Services;
use App\Models\KaryaSiswa;
use App\Models\Contact;
use App\Models\Testimoni;
use App\Models\Heroimages;
Use App\Models\Homepage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BerandaController extends Controller
{

    // =========================
    // TAMPILKAN DATA
    // =========================
    public function index()
    {
        $partners = Partner::all();
        $artikels = Artikel::latest()->get();
        $teams = Teams::all();
        $bidang = Study::orderBy('nama_bidang','asc')->get();
        $layanan = Services::orderBy('layanan','asc')->get();
        $homepage = Homepage::first();
        $heroImages = Heroimages::all();
        return view('landingpage.beranda.index', compact('partners','artikels','teams','bidang','layanan','homepage','heroImages'));
    }

    public function bidangDetail($slug)
    {
        $bidang = Study::where('slug',$slug)->firstOrFail();

        return view('landingpage.viewdropdown.bidang',compact('bidang'));
    }


    public function layananDetail($slug)
    {
        $layanan = Services::where('slug',$slug)->firstOrFail();

        return view('landingpage.viewdropdown.layanan',compact('layanan'));
    }

    public function karyasiswa()
    {
    $karyasiswa = Karyasiswa::latest()->get();

    return view('landingpage.karyasiswa.index', compact('karyasiswa'));
    }

    public function artikel()
    {
    $artikels = Artikel::latest()->get();

    return view('landingpage.artikel.index', compact('artikels'));
    }

    public function detailArtikel($id)
    {
    $artikel = Artikel::findOrFail($id);

    return view('landingpage.artikel.detail', compact('artikel'));
    }

    public function contact()
    {
    $contact = Contact::all();

    return view('landingpage.contact.index', compact('contact'));
    }

    public function testimoni()
    {
    $testimoni = Testimoni::latest()->get();
    return view('landingpage.testimoni.index',compact('testimoni'));
    }

    public function addtestimoni(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pesan' => 'required',
            'foto' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('testimoni','public');
        }

        Testimoni::create([
            'nama' => $request->nama,
            'ulasan' => $request->pesan,
            'foto' => $foto
        ]);

        return back()->with('success','Testimoni berhasil dikirim');
    }
}