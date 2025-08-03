<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\Material;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $material = Material::where('status', 'Aktif')->get();
        return view('material.index', ['material' => $material]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('material.create');  
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMaterialRequest $request)
    {
        $params = $request->validated();    
        $params['status'] = 'Aktif';
        print_r($params); 
        if ($material = Material::create($params)) {
            return redirect(route('material.index'))->with('success', 'Data berhasil ditambahkan!');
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $material = Material::findOrFail($id);
        return view('material.edit', ['material' => $material]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMaterialRequest $request, $id)
    {
        $material = Material::findOrFail($id);
        $params = $request->validated();
    
        // Lakukan pembaruan data mahasiswa
       
        if ($material->update($params)) {
            return redirect(route('material.index'))->with('success', 'Data berhasil diubah!');
        } else {    
            return back()->with('error', 'Failed to update material.');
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
        $material = Material::find($id);

        if ($material) {
            $material->status = 'Tidak Aktif';
            $material->save();
    
            return redirect()->route('material.index')->with('success', 'Data ID ' . $id . ' berhasil dihapus!');
        }
    
        return redirect()->route('material.index')->with('error', 'Data not found.');
    }
}
