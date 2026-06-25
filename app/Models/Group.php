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
        'is_archived',
        'archived_at',
    ];

    protected $casts = [
        'is_archived' => 'boolean',
        'archived_at' => 'datetime',
    ];

    /**
     * Ketua kelompok.
     */
    public function ketua()
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    /**
     * Semua anggota kelompok.
     */
    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    /**
     * Semua tugas kelompok.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
 * Pesan di room chat kelompok.
 */
public function messages()
{
    return $this->hasMany(Message::class);
}

}