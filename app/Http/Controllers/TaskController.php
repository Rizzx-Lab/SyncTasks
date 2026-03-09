<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function create(Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');
        if ($myRole !== 'ketua') {
            abort(403);
        }

        $members = $group->members()->with('user')->where('role', 'anggota')->get();
        return view('tasks.create', compact('group', 'members'));
    }

    public function store(Request $request, Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');
        if ($myRole !== 'ketua') {
            abort(403);
        }

        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline'  => 'required|date',
            'user_id'   => 'required|exists:users,id',
        ]);

        Task::create([
            'group_id'  => $group->id,
            'user_id'   => $request->user_id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline'  => $request->deadline,
            'status'    => 'belum',
        ]);

        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua' && $task->user_id !== auth()->id()) {
            abort(403);
        }

        $members = $group->members()->with('user')->where('role', 'anggota')->get();
        return view('tasks.edit', compact('task', 'group', 'members', 'myRole'));
    }

    public function update(Request $request, Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole === 'ketua') {
            $request->validate([
                'judul'     => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'deadline'  => 'required|date',
                'user_id'   => 'required|exists:users,id',
                'status'    => 'required|in:belum,proses,selesai',
            ]);

            $task->update([
                'judul'     => $request->judul,
                'deskripsi' => $request->deskripsi,
                'deadline'  => $request->deadline,
                'user_id'   => $request->user_id,
                'status'    => $request->status,
            ]);

        } else {
            $request->validate([
                'status'  => 'required|in:belum,proses,selesai',
                'catatan' => 'nullable|string',
                'file'    => 'nullable|file|mimes:pdf,docx,pptx,xlsx,zip,jpg,png|max:10240',
            ]);

            // Upload file → otomatis status selesai
            if ($request->hasFile('file')) {
                if ($task->file_path) {
                    Storage::disk('public')->delete($task->file_path);
                }

                $file     = $request->file('file');
                $fileName = $file->getClientOriginalName();
                $filePath = $file->store('tasks', 'public');

                $task->update([
                    'status'      => 'selesai',
                    'file_path'   => $filePath,
                    'file_name'   => $fileName,
                    'catatan'     => $request->catatan,
                    'uploaded_at' => now(),
                ]);
            } else {
                $task->update([
                    'status'  => $request->status,
                    'catatan' => $request->catatan,
                ]);
            }
        }

        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil diupdate!');
    }

    public function download(Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua' && $task->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$task->file_path || !Storage::disk('public')->exists($task->file_path)) {
            return back()->withErrors(['file' => 'File tidak ditemukan!']);
        }

        return Storage::disk('public')->download($task->file_path, $task->file_name);
    }

    public function destroy(Task $task)
    {
        $group  = $task->group;
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if ($myRole !== 'ketua') {
            abort(403);
        }

        if ($task->file_path) {
            Storage::disk('public')->delete($task->file_path);
        }

        $task->delete();
        return redirect()->route('groups.show', $group)->with('success', 'Tugas berhasil dihapus!');
    }
}