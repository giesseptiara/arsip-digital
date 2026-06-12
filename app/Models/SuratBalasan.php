<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class SuratBalasan extends Model
{
    protected $table = 'surat_balasan';

    protected $fillable = [
        'surat_id',
        'pengirim_id',
        'isi',
        'file',
    ];

    public function surat()
    {
        return $this->belongsTo(Surat::class, 'surat_id');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

}
