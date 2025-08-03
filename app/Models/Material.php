<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;
    protected $primaryKey = 'material_id';
    protected $table = 'materials';
    public $timestamps = false;
    protected $fillable=[
        
        'nama_material',
        'stok',
        'status',
    ];
    // public function produk(){
    //     return $this->belongsToMany(Produk::class);
    // }

    public function produk()
    {
        return $this->belongsToMany(Produk::class, 'material_produk', 'material_id', 'produk_id')
                    ->withPivot('jumlah_satuan', 'jumlah');
    }
}
