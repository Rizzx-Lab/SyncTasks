<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Task;
use App\Models\TaskMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ================================================
        // USERS
        // ================================================
        $fariz = User::create([
            'name'     => 'Fariz',
            'email'    => 'fariz@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $farid = User::create([
            'name'     => 'Farid',
            'email'    => 'farid@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $adit = User::create([
            'name'     => 'Adit',
            'email'    => 'adit@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $zabriel = User::create([
            'name'     => 'Zabriel',
            'email'    => 'zabriel@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        // ================================================
        // KELOMPOK 1 — Ketua: Fariz
        // ================================================
        $kelompok1 = Group::create([
            'nama_kelompok'  => 'Kelompok Bunga',
            'mata_pelajaran' => 'Bahasa Indonesia',
            'deskripsi'      => 'Membuat Drama',
            'ketua_id'       => $fariz->id,
            'kode_unik'      => strtoupper(Str::random(6)),
        ]);

        GroupMember::create(['group_id' => $kelompok1->id, 'user_id' => $fariz->id,   'role' => 'ketua']);
        GroupMember::create(['group_id' => $kelompok1->id, 'user_id' => $farid->id,   'role' => 'anggota']);
        GroupMember::create(['group_id' => $kelompok1->id, 'user_id' => $zabriel->id, 'role' => 'anggota']);

        $task1 = Task::create([
            'group_id'  => $kelompok1->id,
            'judul'     => 'Konsep Drama',
            'deskripsi' => 'Mencari keseluruhan konsep dimulai dari alur sampai penokohan',
            'deadline'  => '2026-06-01',
            'status'    => 'belum',
        ]);

        TaskMember::create(['task_id' => $task1->id, 'user_id' => $farid->id]);
        TaskMember::create(['task_id' => $task1->id, 'user_id' => $zabriel->id]);

        $task2 = Task::create([
            'group_id'  => $kelompok1->id,
            'judul'     => 'Naskah Drama',
            'deskripsi' => 'Menulis naskah drama berdasarkan konsep yang sudah dibuat',
            'deadline'  => '2026-06-10',
            'status'    => 'belum',
        ]);

        TaskMember::create(['task_id' => $task2->id, 'user_id' => $farid->id]);

        // ================================================
        // KELOMPOK 2 — Ketua: Adit
        // ================================================
        $kelompok2 = Group::create([
            'nama_kelompok'  => 'Kelompok RPL1',
            'mata_pelajaran' => 'Pemrograman Web',
            'deskripsi'      => 'Kelompok membuat web',
            'ketua_id'       => $adit->id,
            'kode_unik'      => strtoupper(Str::random(6)),
        ]);

        GroupMember::create(['group_id' => $kelompok2->id, 'user_id' => $adit->id,    'role' => 'ketua']);
        GroupMember::create(['group_id' => $kelompok2->id, 'user_id' => $zabriel->id, 'role' => 'anggota']);
        GroupMember::create(['group_id' => $kelompok2->id, 'user_id' => $farid->id,   'role' => 'anggota']);

        $task3 = Task::create([
            'group_id'  => $kelompok2->id,
            'judul'     => 'Presentasi Laravel',
            'deskripsi' => 'Membuat slide presentasi tentang Laravel',
            'deadline'  => '2026-06-15',
            'status'    => 'belum',
        ]);

        TaskMember::create(['task_id' => $task3->id, 'user_id' => $zabriel->id]);
        TaskMember::create(['task_id' => $task3->id, 'user_id' => $farid->id]);

        $task4 = Task::create([
            'group_id'  => $kelompok2->id,
            'judul'     => 'Desain UI Web',
            'deskripsi' => 'Membuat desain tampilan website kelompok',
            'deadline'  => '2026-06-20',
            'status'    => 'belum',
        ]);

        TaskMember::create(['task_id' => $task4->id, 'user_id' => $zabriel->id]);
    }
}