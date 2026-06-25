<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'group_id',
        'user_id',
        'pesan',
    ];

    /**
     * User yang mengirim pesan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kelompok tempat pesan dikirim.
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}