<?php

namespace App\Http\Controllers\landingpage;

use App\Http\Controllers\Controller;
use App\Models\Study;
use App\Models\Services;

class LandingController extends Controller
{
  public function bidangDetail($slug)
{
    $bidang = Study::where('slug',$slug)->firstOrFail();
    $layanan = Services::orderBy('layanan','asc')->get();

    return view('landingpage.viewdropdown.index', compact('bidang','layanan'));
}

public function layananDetail($slug)
{
    $layanan = Services::where('slug',$slug)->firstOrFail();
    $bidang = Study::orderBy('nama_bidang','asc')->get();

    return view('landingpage.viewdropdown.index', compact('layanan','bidang'));
}
}