<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProdukRequest;
use App\Http\Requests\UpdateProdukRequest;
use App\Models\Produk;
use App\Models\Material;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $produk = Produk::where('status', 'Aktif')->get();
        return view('produk.index',['produk'=>$produk]);
    }


    /**
 * Get the details of the specified resource.
 *
 * @param  int  $id
 * @return \Illuminate\Http\JsonResponse
 */
public function details($id)
{
    $produk = Produk::with(['material' => function ($query) {
        $query->select('materials.material_id', 'nama_material', 'material_produk.jumlah_satuan', 'material_produk.jumlah');
    }])->findOrFail($id);

    return response()->json($produk);
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $material = Material::where('status', 'Aktif')
        ->orderBy('nama_material', 'asc')
        ->get()
        ->pluck('nama_material', 'material_id');
        
        return view('produk.create',['material'=>$material]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProdukRequest $request)
    {
        $params = $request->validated();    
        $params['status'] = 'Aktif';
        $produk = Produk::create($params);
    
        if ($produk) {
            // Menyimpan fasilitas yang dipilih
            $materialData = [];
            foreach ($params['material_ids'] as $index => $materialId) {
                $materialData[$materialId] = [
                    'jumlah_satuan' => $params['jumlah_satuan'][$index],
                    'jumlah' => $params['jumlah'][$index],
                ];
            }
            // Menyimpan relasi antara ruangan dan fasilitas di tabel pivot
            $produk->material()->attach($materialData);
            $produk->save();
    
            return redirect(route('produk.index'))->with('success', 'Data berhasil ditambahkan!');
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
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $material = Material::where('status', 'Aktif')
        ->orderBy('nama_material', 'asc')
        ->get()
        ->pluck('nama_material', 'material_id');
        
        $materialproduk = $produk->material()
        ->select('materials.material_id', 'materials.nama_material', 'material_produk.jumlah_satuan', 'material_produk.jumlah')
        ->get()
        ->keyBy('material_id')
        ->toArray();    
    
        return view('produk.edit', [
            'produk' => $produk,
            'material' => $material,
            'materialproduk' => $materialproduk // Kirim data fasilitas yang terkait dengan ruangan
            
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProdukRequest $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $params = $request->validated();

        // Update data ruangan
        if ($produk->update($params)) {
    
            // Menyimpan fasilitas yang dipilih
            $materialData = [];
            foreach ($params['material_ids'] as $index => $materialId) {
                $materialData[$materialId] = [
                    'jumlah_satuan' => $params['jumlah_satuan'][$index],
                    'jumlah' => $params['jumlah'][$index],
                ];
            }
    
            // Synchronize relasi antara ruangan dan fasilitas di tabel pivot
            $produk->material()->sync($materialData);
    
            return redirect(route('produk.index'))->with('success', 'Data berhasil diubah.');
        } else {
            return back()->with('error', 'Gagal mengubah data ruangan.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $produk = Produk::find($id);

        if ($produk) {
            $produk->status = 'Tidak Aktif';
            $produk->save();
    
            return redirect()->route('produk.index')->with('success', 'Data ID ' . $id . ' berhasil dihapus!');
        }
    
        return redirect()->route('produk.index')->with('error', 'Data not found.');
    }

    
    public function getMaterials($produkId)
    {
    $produk = Produk::with('material')->findOrFail($produkId);
    $materials = $produk->material->map(function($material) {
        return [
            'material_id' => $material->material_id,
            'nama_material' => $material->nama_material
            
        ];
    });

    return response()->json($materials);
    }


}

