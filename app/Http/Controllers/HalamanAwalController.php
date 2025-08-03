<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanAwalController extends Controller
{
    public function index()
    {
        $title = 'Penilaian Organisasi Mahasiswa';
        return view('HalamanAwal.halamanAwal');
    }
}
