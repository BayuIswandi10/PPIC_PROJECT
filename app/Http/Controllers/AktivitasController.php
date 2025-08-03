<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAktivitasRequest;
use App\Models\Aktivitas;
use App\Models\Produk;

class AktivitasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aktivitas = Aktivitas::with(['produk' => function($query) {
            $query->withPivot('process_type', 'jumlah_produk', 'tanggal');
        }])->get();
    
        return view('aktivitas.index', compact('aktivitas'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $produk = Produk::where('status', 'Aktif')
        // ->orderBy('nama_produk', 'asc')
        // ->get()
        // ->pluck('nama_produk', 'produk_id');
        
        // return view('aktivitas.create',['produk'=>$produk]);

         // Ambil semua produk yang aktif
        $produkAktif = Produk::where('status', 'Aktif')->pluck('produk_id');

        // Ambil produk yang sudah ada di aktivitas_produk
        $produkInAktivitas = \DB::table('aktivitas_produk')->pluck('produk_id');

        // Ambil produk yang belum ada di aktivitas_produk
        $produk = Produk::whereIn('produk_id', $produkAktif)
        ->whereNotIn('produk_id', $produkInAktivitas)
        ->orderBy('nama_produk', 'asc')
        ->get()
        ->pluck('nama_produk', 'produk_id');

        return view('aktivitas.create', ['produk' => $produk]);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

public function store(StoreAktivitasRequest $request)
{
    $params = $request->validated();
    $params['status'] = 'Aktif';

    // Fetch produk data including required quantity
    $produkData = Produk::whereIn('produk_id', $params['produk_ids'])
        ->get()
        ->keyBy('produk_id');

    $processTypes = $params['process_type'];

    // Calculate the total jumlah_produk for each (produk_id, process_type) combination from form input
    $totalJumlahProduk = [];
    foreach ($params['produk_ids'] as $index => $produkId) {
        $processType = $params['process_type'][$index];
        if (!isset($totalJumlahProduk[$produkId])) {
            $totalJumlahProduk[$produkId] = [];
        }
        if (!isset($totalJumlahProduk[$produkId][$processType])) {
            $totalJumlahProduk[$produkId][$processType] = 0;
        }
        $totalJumlahProduk[$produkId][$processType] += $params['jumlah_produk'][$index];
    }

    // Check if total jumlah_produk for each (produk_id, process_type) combination matches the required quantity
    $errors = [];
    foreach ($totalJumlahProduk as $produkId => $processTypeData) {
        foreach ($processTypeData as $processType => $totalJumlah) {
            if ($totalJumlah < $produkData[$produkId]->quantity) {
                $errors[] = "Jumlah produk untuk {$produkData[$produkId]->nama_produk} pada proses {$processType} kurang sebesar " . ($produkData[$produkId]->quantity - $totalJumlah);
            } elseif ($totalJumlah > $produkData[$produkId]->quantity) {
                $errors[] = "Jumlah produk untuk {$produkData[$produkId]->nama_produk} pada proses {$processType} lebih sebesar " . ($totalJumlah - $produkData[$produkId]->quantity);
            }
        }
    }

    // If there are errors, return back with the error messages
    if (!empty($errors)) {
        return redirect()->back()->withErrors($errors)->withInput();
    }

    // If validation passes, create the aktivitas
    $aktivitas = Aktivitas::create($params);

    // Debugging untuk memastikan aktivitas_id tidak null
    if ($aktivitas) {
        $aktivitasId = $aktivitas->aktivitas_id; // Pastikan menggunakan kunci utama yang benar
        foreach ($params['produk_ids'] as $index => $produkId) {
            $aktivitas->produk()->attach($produkId, [
                'process_type' => $params['process_type'][$index],
                'tanggal' => $params['tanggal'][$index],
                'jumlah_produk' => $params['jumlah_produk'][$index],
                'material_id' => $params['material_ids'][$index], // Menambahkan material_id
                'aktivitas_id' => $aktivitasId, // Menambahkan aktivitas_id
            ]);
        }

        return redirect(route('aktivitas.index'))->with('success', 'Data berhasil ditambahkan!');
    } else {
        return redirect()->back()->with('error', 'Gagal menambahkan data. Silakan coba lagi.');
    }
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }
}


