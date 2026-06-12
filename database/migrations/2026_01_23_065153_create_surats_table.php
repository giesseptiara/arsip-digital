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
            Schema::create('surats', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('kategori');
        $table->text('isi');

        $table->foreignId('pengirim_id')->constrained('users');
        $table->foreignId('penerima_id')->nullable()->constrained('users');

        $table->enum('tipe', ['masuk', 'keluar', 'arsip']);
        $table->enum('status', [
            'pending',
            'received',
            'read',
            'closed'
        ])->default('pending');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
