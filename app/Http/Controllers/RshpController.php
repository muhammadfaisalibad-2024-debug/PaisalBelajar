<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RshpController extends Controller
{
    public function home()
    {
        return view('site.home');
    }

    public function struktur()
    {
        return view('site.struktur-org');
    }

    public function layanan()
    {
        return view('site.layanan');
    }

    public function visiMisi()
    {
        return view('site.visi-misi');
    }

    public function Login()
    {
        return view('login');
    }

    public function cekKoneksi()
    {
        try {
            \DB::connection()->getPdo();
            return "Koneksi database berhasil!";
        } catch (\Exception $e) {
            return "Gagal koneksi ke database: " . $e->getMessage();
        }
    }
}