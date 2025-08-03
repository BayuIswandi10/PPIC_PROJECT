<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id('produk_id');
            $table->string('nama_produk');
            $table->integer('quantity');
            $table->string('status');
            $table->timestamps(false);
        });

        Schema::create('aktivitas_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aktivitas_id')->constrained('aktivitas', 'aktivitas_id');
            $table->foreignId('produk_id')->constrained('produks', 'produk_id');
            $table->foreignId('material_id')->constrained('materials', 'material_id');
            $table->string('process_type');
            $table->integer('tanggal');
            $table->integer('jumlah_produk');
            $table->timestamps(false); // Menonaktifkan timestamps
        });

        Schema::create('material_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produks', 'produk_id');
            $table->foreignId('material_id')->constrained('materials', 'material_id');
            $table->integer('jumlah_satuan');
            $table->integer('jumlah');
            $table->timestamps(false); // Menonaktifkan timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produks');
        Schema::dropIfExists('aktivitas_produk');
        Schema::dropIfExists('material_produk');
    }
};
