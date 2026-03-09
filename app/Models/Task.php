<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'group_id',
        'user_id',
        'judul',
        'deskripsi',
        'deadline',
        'status',
        'file_path',
        'file_name',
        'catatan',
        'uploaded_at',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}