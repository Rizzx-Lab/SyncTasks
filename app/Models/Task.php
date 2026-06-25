<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'group_id',
        'judul',
        'deskripsi',
        'deadline',
        'status',
    ];

    /**
     * Kelompok yang memiliki tugas ini.
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Anggota yang ditugaskan pada tugas ini via task_members.
     */
    public function members()
    {
        return $this->hasMany(TaskMember::class);
    }

    /**
     * Users yang ditugaskan many-to-many via task_members.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'task_members')
                    ->withPivot('status', 'file_path', 'file_name', 'catatan', 'uploaded_at')
                    ->withTimestamps();
    }

    /**
     * Hitung ulang status tugas berdasarkan status semua anggota.
     * Selesai = semua anggota selesai
     * Menunggu = ada yang menunggu ACC
     * Proses = ada yang proses
     * Belum = semua belum
     */
    public function recalculateStatus(): void
    {
        $members = $this->members;

        if ($members->isEmpty()) return;

        if ($members->every(fn($m) => $m->status === 'selesai')) {
            $this->update(['status' => 'selesai']);
        } elseif ($members->contains(fn($m) => $m->status === 'menunggu')) {
            $this->update(['status' => 'menunggu']);
        } elseif ($members->contains(fn($m) => $m->status === 'proses')) {
            $this->update(['status' => 'proses']);
        } else {
            $this->update(['status' => 'belum']);
        }
    }
}