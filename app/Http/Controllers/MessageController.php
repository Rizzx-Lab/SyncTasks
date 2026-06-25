<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Ambil pesan terbaru untuk polling (JSON).
     */
    public function fetch(Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if (!$myRole) abort(403);

        $messages = $group->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'user_id'    => $m->user_id,
                'name'       => $m->user->name,
                'pesan'      => $m->pesan,
                'time'       => $m->created_at->format('d M, H:i'),
                'is_me'      => $m->user_id === auth()->id(),
            ]);

        return response()->json($messages);
    }

    /**
     * Kirim pesan baru.
     */
    public function store(Request $request, Group $group)
    {
        $myRole = $group->members()->where('user_id', auth()->id())->value('role');

        if (!$myRole) abort(403);

        $request->validate([
            'pesan' => 'required|string|max:1000',
        ]);

        Message::create([
            'group_id' => $group->id,
            'user_id'  => auth()->id(),
            'pesan'    => $request->pesan,
        ]);

        return response()->json(['success' => true]);
    }
}