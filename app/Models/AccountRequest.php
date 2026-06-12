<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountRequest extends Model
{
    protected $fillable = [
        'requested_by',
        'target_role',
        'action',
        'target_user_id',
        'data',
        'alasan',
        'status'
    ];

    protected $casts = [
        'data' => 'array'
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }
}

