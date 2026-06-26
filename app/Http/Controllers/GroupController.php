<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GroupController extends Controller
{
    /**
     * Tampilkan form buat kelompok baru.
     */
    public function create()
    {
        return view('groups.create');
    }

    /**
     * Simpan kelompok baru ke database.
     * Pembuat otomatis jadi ketua dan masuk sebagai member.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok'  => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
        ]);

        // Buat kelompok dengan kode unik 6 karakter
        $group = Group::create([
            'nama_kelompok'  => $request->nama_kelompok,
            'mata_pelajaran' => $request->mata_pelajaran,
            'deskripsi'      => $request->deskripsi,
            'ketua_id'       => auth()->id(),
            'kode_unik'      => strtoupper(Str::random(6)),
        ]);

        // Daftarkan pembuat sebagai ketua kelompok
        GroupMember::create([
            'group_id' => $group->id,
            'user_id'  => auth()->id(),
            'role'     => 'ketua',
        ]);

        return redirect()->route('groups.show', $group)->with('success', 'Kelompok berhasil dibuat!');
    }

    /**
     * Tampilkan detail kelompok beserta anggota dan daftar tugas.
     * Hanya member kelompok yang bisa mengakses.
     */
    public function show(Group $group)
    {
        // Pastikan user adalah member kelompok ini
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if (!$myRole) {
            abort(403);
        }

        // Get unread count BEFORE marking as read (so we know if there are new messages)
        $memberRecord = $group->members()->where('user_id', auth()->id())->first();
        $lastRead = $memberRecord->last_read_at ?? '2000-01-01';
        $unreadCount = $group->messages()
            ->where('user_id', '!=', auth()->id())
            ->where('created_at', '>', $lastRead)
            ->count();

        // Mark all messages as read for this user (after calculating unreads)
        $group->members()
            ->where('user_id', auth()->id())
            ->update(['last_read_at' => now()]);

        // Ambil semua anggota beserta data user
        $members = $group->members()->with('user')->get();

        // Ambil semua tugas beserta anggota yang ditugaskan
        $tasks = $group->tasks()->with('members.user')->orderBy('created_at', 'desc')->get();

        // Get incomplete tasks for archive/delete confirmation modals
        $incompleteTasks = $group->tasks()
            ->with('members.user')
            ->where('status', '!=', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('groups.show', compact('group', 'members', 'tasks', 'myRole', 'unreadCount', 'incompleteTasks'));
    }

    /**
     * Arsipkan kelompok — data tidak dihapus, hanya ditandai arsip.
     * Hanya ketua yang bisa mengarsipkan.
     */
    public function archive(Group $group)
    {
        if ($group->ketua_id !== auth()->id()) {
            abort(403);
        }

        $group->update([
            'is_archived' => true,
            'archived_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Kelompok berhasil diarsipkan!');
    }

    /**
     * Tampilkan detail kelompok yang diarsipkan (read only).
     * Hanya member kelompok yang bisa mengakses.
     */
    public function showArchived(Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if (!$myRole) {
            abort(403);
        }

        // Mark messages as read
        $group->members()
            ->where('user_id', auth()->id())
            ->update(['last_read_at' => now()]);

        $members = $group->members()->with('user')->get();
        $tasks   = $group->tasks()->with('members.user')->orderBy('created_at', 'desc')->get();

        return view('groups.archived-show', compact('group', 'members', 'tasks', 'myRole'));
    }

    /**
     * Hapus kelompok permanen.
     * Hanya ketua yang bisa menghapus.
     */
    public function destroy(Group $group)
    {
        if ($group->ketua_id !== auth()->id()) {
            abort(403);
        }

        $group->delete();

        return redirect()->route('dashboard')->with('success', 'Kelompok berhasil dihapus!');
    }

    /**
     * Tampilkan form gabung kelompok via kode unik.
     */
    public function joinForm()
    {
        return view('groups.join');
    }

    /**
     * Proses gabung kelompok menggunakan kode unik.
     * User otomatis masuk sebagai anggota.
     */
    public function join(Request $request)
    {
        $request->validate([
            'kode_unik' => 'required|string',
        ]);

        // Cari kelompok berdasarkan kode unik (case insensitive)
        $group = Group::where('kode_unik', strtoupper($request->kode_unik))
                      ->where('is_archived', false)
                      ->first();

        if (!$group) {
            return back()->withErrors(['kode_unik' => 'Kode kelompok tidak ditemukan atau sudah diarsipkan!']);
        }

        // Cek apakah user sudah bergabung di kelompok ini
        $sudahMember = $group->members()->where('user_id', auth()->id())->exists();

        if ($sudahMember) {
            return back()->withErrors(['kode_unik' => 'Kamu sudah bergabung di kelompok ini!']);
        }

        // Daftarkan user sebagai anggota kelompok
        GroupMember::create([
            'group_id' => $group->id,
            'user_id'  => auth()->id(),
            'role'     => 'anggota',
        ]);

        return redirect()->route('groups.show', $group)->with('success', 'Berhasil bergabung!');
    }

    /**
     * Get unread message counts for all user's groups.
     * Returns JSON for polling.
     */
    public function unreadCounts()
    {
        $memberId = auth()->id();

        $counts = auth()->user()->groupMembers()
            ->with(['group' => function($q) {
                $q->where('is_archived', false);
            }, 'group.messages'])
            ->whereHas('group', fn($q) => $q->where('is_archived', false))
            ->get()
            ->mapWithKeys(function($member) use ($memberId) {
                $group = $member->group;
                $unreadCount = $group->messages
                    ->where('user_id', '!=', $memberId)
                    ->filter(fn($msg) => !$member->last_read_at || $msg->created_at->gt($member->last_read_at))
                    ->count();
                return [$group->id => $unreadCount];
            });

        return response()->json($counts->toArray());
    }
}