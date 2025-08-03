<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = Produk::selectRaw('
        nama_produk,
        quantity
        ')
        ->get();
        return view('Dashboard.dashboard', compact('data',));
    }

}
