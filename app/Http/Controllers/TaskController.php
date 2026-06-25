<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Task;
use App\Models\TaskMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    /**
     * Tampilkan form buat tugas baru.
     * Hanya ketua yang bisa akses.
     */
    public function create(Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua') {
            abort(403);
        }

        $members = $group->members()->with('user')->where('role', 'anggota')->get();

        return view('tasks.create', compact('group', 'members'));
    }

    /**
     * Simpan tugas baru dan assign ke anggota yang dipilih.
     * Hanya ketua yang bisa akses.
     */
    public function store(Request $request, Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua') {
            abort(403);
        }

        $request->validate([
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'deadline'   => 'required|date',
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        // Buat tugas baru
        $task = Task::create([
            'group_id'  => $group->id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline'  => $request->deadline,
            'status'    => 'belum',
        ]);

        // Assign ke setiap anggota yang dipilih
        foreach ($request->user_ids as $userId) {
            TaskMember::create([
                'task_id' => $task->id,
                'user_id' => $userId,
                'status'  => 'belum',
            ]);
        }

        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Tampilkan form upload tugas untuk anggota.
     * Tampilkan form edit tugas untuk ketua.
     */
    public function edit(Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        // Cek apakah user adalah anggota yang ditugaskan
        $isAssigned = $task->members()->where('user_id', auth()->id())->exists();

        if ($myRole !== 'ketua' && !$isAssigned) {
            abort(403);
        }

        $members      = $group->members()->with('user')->where('role', 'anggota')->get();
        $myTaskMember = $task->members()->where('user_id', auth()->id())->first();

        return view('tasks.edit', compact('task', 'group', 'members', 'myRole', 'myTaskMember'));
    }

    /**
     * Update tugas.
     * Ketua: edit detail tugas dan reassign anggota.
     * Anggota: upload file dan tambah catatan.
     */
    public function update(Request $request, Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole === 'ketua') {
            $request->validate([
                'judul'      => 'required|string|max:255',
                'deskripsi'  => 'nullable|string',
                'deadline'   => 'required|date',
                'user_ids'   => 'required|array|min:1',
                'user_ids.*' => 'exists:users,id',
            ]);

            $task->update([
                'judul'     => $request->judul,
                'deskripsi' => $request->deskripsi,
                'deadline'  => $request->deadline,
            ]);

            // Sync anggota yang ditugaskan
            $existingUserIds = $task->members()->pluck('user_id')->toArray();
            $newUserIds      = $request->user_ids;

            // Hapus anggota yang tidak ada lagi
            foreach ($existingUserIds as $userId) {
                if (!in_array($userId, $newUserIds)) {
                    $taskMember = $task->members()->where('user_id', $userId)->first();
                    if ($taskMember && $taskMember->file_path) {
                        Storage::disk('public')->delete($taskMember->file_path);
                    }
                    $task->members()->where('user_id', $userId)->delete();
                }
            }

            // Tambah anggota baru
            foreach ($newUserIds as $userId) {
                if (!in_array($userId, $existingUserIds)) {
                    TaskMember::create([
                        'task_id' => $task->id,
                        'user_id' => $userId,
                        'status'  => 'belum',
                    ]);
                }
            }

            // Hitung ulang status tugas
            $task->refresh();
            $task->recalculateStatus();

        } else {
            $request->validate([
                'catatan' => 'nullable|string',
                'file'    => 'nullable|file|mimes:pdf,docx,pptx,xlsx,zip,jpg,png|max:10240',
            ]);

            $taskMember = $task->members()->where('user_id', auth()->id())->first();

            if (!$taskMember) abort(403);

            if ($request->hasFile('file')) {
                // Hapus file lama kalau ada
                if ($taskMember->file_path) {
                    Storage::disk('public')->delete($taskMember->file_path);
                }

                $file     = $request->file('file');
                $fileName = $file->getClientOriginalName();
                $filePath = $file->store('tasks', 'public');

                // Update task member → status menunggu ACC
                $taskMember->update([
                    'status'      => 'menunggu',
                    'file_path'   => $filePath,
                    'file_name'   => $fileName,
                    'catatan'     => $request->catatan,
                    'uploaded_at' => now(),
                ]);

            } else {
                // Tidak upload file → status proses
                $taskMember->update([
                    'catatan' => $request->catatan,
                    'status'  => $taskMember->status === 'belum' ? 'proses' : $taskMember->status,
                ]);
            }

            // Hitung ulang status tugas keseluruhan
            $task->refresh();
            $task->recalculateStatus();
        }

        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil diupdate!');
    }

    /**
     * ACC tugas per anggota.
     * Hanya ketua yang bisa akses.
     */
    public function acc(Task $task, $userId)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua') abort(403);

        // Update status anggota yang di-ACC
        $task->members()->where('user_id', $userId)->update(['status' => 'selesai']);

        // Hitung ulang status tugas keseluruhan
        $task->refresh();
        $task->recalculateStatus();

        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil di-ACC!');
    }

    /**
     * Tolak tugas per anggota → status kembali ke proses.
     * Hanya ketua yang bisa akses.
     */
    public function tolak(Task $task, $userId)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua') abort(403);

        // Kembalikan status anggota ke proses
        $task->members()->where('user_id', $userId)->update(['status' => 'proses']);

        // Hitung ulang status tugas keseluruhan
        $task->refresh();
        $task->recalculateStatus();

        return redirect()->route('groups.show', $group)->with('success', 'Tugas dikembalikan ke anggota!');
    }

    /**
     * Download file tugas milik anggota tertentu.
     * Hanya ketua atau anggota yang bersangkutan yang bisa akses.
     */
    public function download(Task $task, $userId)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua' && auth()->id() != $userId) {
            abort(403);
        }

        $taskMember = $task->members()->where('user_id', $userId)->first();

        if (!$taskMember || !$taskMember->file_path || !Storage::disk('public')->exists($taskMember->file_path)) {
            return back()->withErrors(['file' => 'File tidak ditemukan!']);
        }

        return Storage::disk('public')->download($taskMember->file_path, $taskMember->file_name);
    }

    /**
     * Hapus tugas beserta semua file anggota.
     * Hanya ketua yang bisa akses.
     */
    public function destroy(Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua') abort(403);

        // Hapus semua file anggota
        foreach ($task->members as $member) {
            if ($member->file_path) {
                Storage::disk('public')->delete($member->file_path);
            }
        }

        $task->delete();

        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil dihapus!');
    }
}