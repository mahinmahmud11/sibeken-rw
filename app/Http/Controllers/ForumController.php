<?php

namespace App\Http\Controllers;

use App\Models\ForumTopik;
use App\Models\ForumKomentar;
use App\Services\AktivitasService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $query = ForumTopik::with(['user', 'komentar'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('last_activity_at');

        if ($tipe = $request->tipe) {
            $query->where('tipe', $tipe);
        }
        if ($kat = $request->kategori) {
            $query->where('kategori', $kat);
        }
        if ($q = $request->q) {
            $query->where(fn($b) =>
                $b->where('judul', 'like', "%{$q}%")
                  ->orWhere('isi', 'like', "%{$q}%")
            );
        }

        $topik = $query->paginate(15)->withQueryString();
        return view('pages.forum.index', compact('topik'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tipe'      => ['required', 'in:diskusi,pengumuman'],
            'kategori'  => ['required', 'string'],
            'judul'     => ['required', 'string', 'min:10', 'max:200'],
            'isi'       => ['required', 'string', 'min:20'],
            'is_anonim' => ['boolean'],
        ]);

        if ($data['tipe'] === 'pengumuman') {
            $this->authorize('pengurus-rw');
        }

        $data['rw_id']           = auth()->user()->rw_id;
        $data['user_id']         = auth()->id();
        $data['last_activity_at']= now();

        $topik = ForumTopik::create($data);

        AktivitasService::log(
            'forum.buat',
            $data['tipe'] === 'pengumuman'
                ? "Pengumuman baru: <b>{$topik->judul}</b>"
                : "Diskusi baru dibuat: <b>{$topik->judul}</b>",
            subject: $topik
        );

        return redirect()->route('forum.show', $topik)->with('success', 'Topik berhasil dibuat.');
    }

    public function show(ForumTopik $forum): View
    {
        $forum->increment('views_count');
        $forum->load(['user', 'komentar' => fn($q) => $q->with('user', 'replies.user')->whereNull('parent_id')->latest()]);
        return view('pages.forum.show', compact('forum'));
    }

    public function komentar(Request $request, ForumTopik $forum): RedirectResponse
    {
        if ($forum->is_locked) {
            return back()->with('error', 'Topik ini sudah dikunci.');
        }

        $request->validate([
            'isi'       => ['required', 'string', 'min:3', 'max:2000'],
            'parent_id' => ['nullable', 'exists:forum_komentar,id'],
        ]);

        ForumKomentar::create([
            'forum_topik_id' => $forum->id,
            'user_id'        => auth()->id(),
            'parent_id'      => $request->parent_id,
            'isi'            => $request->isi,
        ]);

        $forum->increment('komentar_count');
        $forum->update(['last_activity_at' => now()]);

        return back()->with('success', 'Komentar dikirim.');
    }

    public function like(ForumTopik $forum): JsonResponse
    {
        $key   = "forum_liked_{$forum->id}_" . auth()->id();
        $liked = session($key, false);

        if ($liked) {
            $forum->decrement('likes_count');
            session([$key => false]);
            $action = 'unliked';
        } else {
            $forum->increment('likes_count');
            session([$key => true]);
            $action = 'liked';
        }

        return response()->json(['action' => $action, 'count' => $forum->fresh()->likes_count]);
    }

    public function pin(ForumTopik $forum): RedirectResponse
    {
        $this->authorize('pengurus-rw');
        $forum->update(['is_pinned' => !$forum->is_pinned]);
        return back()->with('success', $forum->is_pinned ? 'Topik disematkan.' : 'Topik dilepas dari sematan.');
    }

    public function destroy(ForumTopik $forum): RedirectResponse
    {
        $this->authorize('pengurus-rw');
        $forum->delete();
        return redirect()->route('forum.index')->with('success', 'Topik dihapus.');
    }
}
