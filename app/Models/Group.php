<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'nama_kelompok',
        'mata_pelajaran',
        'deskripsi',
        'ketua_id',
        'kode_unik',
    ];

    public function ketua()
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}