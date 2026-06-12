<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            if (!Schema::hasColumn('surats', 'kategori')) {
                $table->string('kategori')->nullable()->after('tanggal_surat');
            }
            if (!Schema::hasColumn('surats', 'pengirim')) {
                $table->string('pengirim')->nullable()->after('kategori');
            }
            if (!Schema::hasColumn('surats', 'penerima')) {
                $table->string('penerima')->nullable()->after('pengirim');
            }
            if (!Schema::hasColumn('surats', 'isi')) {
                $table->text('isi')->nullable()->after('penerima');
            }
            if (!Schema::hasColumn('surats', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('user_id');
                $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            if (Schema::hasColumn('surats', 'admin_id')) {
                $table->dropForeign(['admin_id']);
                $table->dropColumn('admin_id');
            }
            $table->dropColumn(['kategori', 'pengirim', 'penerima', 'isi']);
        });
    }
};
