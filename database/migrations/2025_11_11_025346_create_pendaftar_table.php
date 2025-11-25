<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftar', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id')->default(0);
            $table->string('nama', 120);
            $table->enum('jk', ['L', 'P']);
            $table->string('tempat_lahir', 120);
            $table->date('tgl_lahir');
            $table->text('alamat');
            $table->string('wilayah', 255);
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->bigInteger('gelombang_id');
            $table->integer('jurusan_id');
            $table->enum('status', ['SUBMIT', 'ADM_PASS', 'ADM_REJECT', 'PAID'])->default('SUBMIT');
            $table->datetime('tgl_verifikasi_adm')->nullable();
            $table->datetime('tgl_verifikasi_payment')->nullable();
            $table->index('gelombang_id');
            $table->index('jurusan_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftar');
    }
};
