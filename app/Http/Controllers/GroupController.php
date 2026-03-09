<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GroupController extends Controller
{
    // Form buat kelompok
    public function create()
    {
        return view('groups.create');
    }

    // Simpan kelompok baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $group = Group::create([
            'nama_kelompok' => $request->nama_kelompok,
            'mata_pelajaran' => $request->mata_pelajaran,
            'deskripsi' => $request->deskripsi,
            'ketua_id' => auth()->id(),
            'kode_unik' => strtoupper(Str::random(6)),
        ]);

        // Otomatis masuk sebagai ketua
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => auth()->id(),
            'role' => 'ketua',
        ]);

        return redirect()->route('groups.show', $group)->with('success', 'Kelompok berhasil dibuat!');
    }

    // Detail kelompok
    public function show(Group $group)
    {
        $members = $group->members()->with('user')->get();
        $tasks = $group->tasks()->with('assignedTo')->get();
        $isMember = $group->members()->where('user_id', auth()->id())->exists();
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        return view('groups.show', compact('group', 'members', 'tasks', 'isMember', 'myRole'));
    }

    // Hapus kelompok
    public function destroy(Group $group)
    {
        if ($group->ketua_id !== auth()->id()) {
            abort(403);
        }

        $group->delete();
        return redirect()->route('dashboard')->with('success', 'Kelompok berhasil dihapus!');
    }

    // Form gabung kelompok
    public function joinForm()
    {
        return view('groups.join');
    }

    // Proses gabung kelompok
    public function join(Request $request)
    {
        $request->validate([
            'kode_unik' => 'required|string',
        ]);

        $group = Group::where('kode_unik', strtoupper($request->kode_unik))->first();

        if (!$group) {
            return back()->withErrors(['kode_unik' => 'Kode kelompok tidak ditemukan!']);
        }

        // Cek sudah jadi member belum
        $sudahMember = $group->members()->where('user_id', auth()->id())->exists();
        if ($sudahMember) {
            return back()->withErrors(['kode_unik' => 'Kamu sudah bergabung di kelompok ini!']);
        }

        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => auth()->id(),
            'role' => 'anggota',
        ]);

        return redirect()->route('groups.show', $group)->with('success', 'Berhasil bergabung!');
    }
}