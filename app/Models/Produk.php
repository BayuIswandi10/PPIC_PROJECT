<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $primaryKey = 'produk_id';
    protected $table = 'produks';
    public $timetamps  = false;
    protected $fillable=[
        'nama_produk',
        'quantity',
        'status',
    ];

    public function material(){
        return $this->belongsToMany(Material::class, 'material_produk', 'produk_id', 'material_id')
        ->withPivot('jumlah_satuan', 'jumlah');
    }
    
    public function aktivitas()
    {
        return $this->belongsToMany(Aktivitas::class, 'aktivitas_produk', 'produk_id', 'aktivitas_id')
                    ->withPivot('process_type', 'tanggal', 'jumlah_produk', 'material_id')
                    ->withTimestamps();
    }

    public function getMaterialNameAttribute()
    {
        return Material::find($this->pivot->material_id)->nama_material ?? 'N/A';
    }
    
}




