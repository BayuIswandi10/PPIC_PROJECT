<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    use HasFactory;
    protected $primaryKey = 'aktivitas_id';
    protected $table = 'aktivitas';
    public $timetamps  = false;
    protected $fillable=[
        'nama_aktivitas',
    ];
    
    public function produk()
    {
        return $this->belongsToMany(Produk::class, 'aktivitas_produk', 'aktivitas_id', 'produk_id')
                    ->withPivot('process_type', 'tanggal', 'jumlah_produk', 'material_id')
                    ->withTimestamps();
    }
}



