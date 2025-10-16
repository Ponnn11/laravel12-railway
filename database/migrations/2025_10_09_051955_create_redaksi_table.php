<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('redaksi', function (Blueprint $table) {
            $table->id();
            $table->string('jabatan');
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->string('kategori'); // UBAH DARI ENUM MENJADI STRING
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // Optional: Add index for better performance
            $table->index('kategori');
            $table->index('is_active');
            $table->index('urutan');
        });
    }

    public function down()
    {
        Schema::dropIfExists('redaksi');
    }
};