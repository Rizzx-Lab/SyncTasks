<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskMember extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'status',
        'file_path',
        'file_name',
        'catatan',
        'uploaded_at',
    ];

    /**
     * Tugas yang dimiliki task member ini.
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * User yang ditugaskan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}