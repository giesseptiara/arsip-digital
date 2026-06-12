<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SuratBalasan;

class Surat extends Model
{
    protected $fillable = [
        'judul',
        'kategori',
        'isi',
        'file',
        'file_text',
        'pengirim_id',
        'penerima_id',
        'tipe',
        'status',
        'tanggal',
        'parent_id',
    ];

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    public function balasan()
    {
        return $this->hasMany(SuratBalasan::class, 'surat_id');
    }

    public function pengajuan()
    {
        return $this->hasMany(SuratPengajuan::class, 'surat_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(Surat::class, 'parent_id');
    }
    
}
