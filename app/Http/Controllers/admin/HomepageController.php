<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    // Halaman Beranda Website
    public function index()
    {
        return view('admin.beranda.index');
    }
}