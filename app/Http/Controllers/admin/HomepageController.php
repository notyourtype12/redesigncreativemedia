<?php
namespace App\Http\Controllers\Admin;

use App\Models\Homepage;
use App\Models\Heroimages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class HomepageController extends Controller
{

    public function index()
    {
        $homepage = Homepage::first();
        $images = Heroimages::latest()->get();

        return view('admin.beranda.index', compact('homepage','images'));
    }

    // update teks homepage
    public function update(Request $request)
    {

        $homepage = Homepage::first();

        if(!$homepage){
            Homepage::create([
                'nama_perusahaan'=>$request->nama_perusahaan,
                'judul'=>$request->judul,
                'deskripsi'=>$request->deskripsi
            ]);
        }else{
            $homepage->update([
                'nama_perusahaan'=>$request->nama_perusahaan,
                'judul'=>$request->judul,
                'deskripsi'=>$request->deskripsi
            ]);
        }

        return back();
    }

    // upload gambar carousel
    public function upload(Request $request)
    {

        if($request->hasFile('gambar')){

            foreach($request->file('gambar') as $file){

                $path = $file->store('hero','public');

                Heroimages::create([
                    'gambar'=>$path
                ]);

            }

        }

        return back();
    }

    // hapus gambar
    public function deleteImage($id)
    {

        $image = Heroimages::findOrFail($id);

        if(Storage::disk('public')->exists($image->gambar)){
            Storage::disk('public')->delete($image->gambar);
        }

        $image->delete();

        return back();
    }

}