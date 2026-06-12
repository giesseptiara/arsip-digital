<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $fillable = ['judul','status','user_id'];

    // Jika nama tabel bukan 'arsips', sesuaikan:
    // protected $table = 'arsip';
    
    // Optional: jika Anda ingin bisa isi mass assignment
    // protected $fillable = ['nama_field1','nama_field2', ...];
    
    // Relasi ke User (misal pemilik arsip)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
