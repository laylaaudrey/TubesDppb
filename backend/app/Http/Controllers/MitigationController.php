<?php

namespace App\Http\Controllers;

use App\Models\Mitigation;
use Illuminate\Http\Request;

class MitigationController extends Controller
{
    private function isAdmin(): bool
    {
        $email = strtolower(auth()->user()->email);
        return str_ends_with($email, '@mitigasi.plus');
    }

    private function generateYoutubeThumbnail(?string $videoUrl): ?string
    {
        if (!$videoUrl)
            return null;

        preg_match('/(youtu\.be\/|embed\/|v=)([^&\n?#]+)/', $videoUrl, $m);

        return !empty($m[2])
            ? "https://img.youtube.com/vi/{$m[2]}/hqdefault.jpg"
            : null;
    }

    // /mitigasi
    public function index()
    {
        $articles = Mitigation::where('type', 'article')->latest()->get();

        $videos = Mitigation::where('type', 'video')->latest()->get();

        return view('mitigasi_index', [
            'articles' => $articles,
            'videos' => $videos,
            'isAdmin' => $this->isAdmin(),
        ]);
    }

    // /mitigasi/{id}
    public function show($id)
    {
        $item = Mitigation::findOrFail($id);
        return view('mitigasi_show', compact('item'));
    }

    /* ==========================
     |  ADMIN ONLY
     ========================== */

    public function create()
    {
        if (!$this->isAdmin())
            abort(403, 'Khusus admin');
        return view('mitigasi_create');
    }

    public function edit($id)
    {
        if (!$this->isAdmin())
            abort(403, 'Khusus admin');

        $item = Mitigation::findOrFail($id);
        return view('mitigasi_edit', compact('item'));
    }

    /* ==========================
     |  STORE
     ========================== */

    public function store(Request $request)
    {
        if (!$this->isAdmin())
            abort(403, 'Khusus admin');

        $rules = [
            'type' => 'required|in:article,video',
            'title' => 'required|string|max:200',
            'category' => 'nullable|string|max:100',
            'thumbnail_url' => 'nullable|string|max:255',
        ];

        if ($request->type === 'article') {
            $rules['content'] = 'required|string';
        } else {
            $rules['video_url'] = 'required|string|max:255';
            $rules['description'] = 'nullable|string';
        }

        $data = $request->validate($rules);

        // Auto thumbnail dari YouTube
        if ($data['type'] === 'video' && empty($data['thumbnail_url'])) {
            $data['thumbnail_url'] = $this->generateYoutubeThumbnail($data['video_url']);
        }

        $data['user_id'] = auth()->id();

        Mitigation::create($data);

        return redirect()
            ->route('mitigasi.index')
            ->with('ok', 'Konten mitigasi berhasil ditambahkan');
    }

    /* ==========================
     |  UPDATE
     ========================== */

    public function update(Request $request, $id)
    {
        if (!$this->isAdmin())
            abort(403, 'Khusus admin');

        $item = Mitigation::findOrFail($id);

        $rules = [
            'type' => 'required|in:article,video',
            'title' => 'required|string|max:200',
            'category' => 'nullable|string|max:100',
            'thumbnail_url' => 'nullable|string|max:255',
        ];

        if ($request->type === 'article') {
            $rules['content'] = 'required|string';
            $rules['video_url'] = 'nullable';
            $rules['description'] = 'nullable';
        } else {
            $rules['video_url'] = 'required|string|max:255';
            $rules['description'] = 'nullable|string';
            $rules['content'] = 'nullable';
        }

        $data = $request->validate($rules);

        // Auto thumbnail (kalau kosong)
        if ($data['type'] === 'video' && empty($data['thumbnail_url'])) {
            $data['thumbnail_url'] = $this->generateYoutubeThumbnail($data['video_url']);
        }

        $item->update($data);

        return redirect()
            ->route('mitigasi.index')
            ->with('ok', 'Konten mitigasi berhasil diperbarui');
    }

    /* ==========================
     |  DELETE
     ========================== */

    public function destroy($id)
    {
        if (!$this->isAdmin())
            abort(403, 'Khusus admin');

        Mitigation::findOrFail($id)->delete();

        return back()->with('ok', 'Konten mitigasi berhasil dihapus');
    }

    /* ==========================
     |  REST API (OPTIONAL)
     ========================== */

    // =====================
    // API METHODS (JSON Response)
    // =====================

    public function apiIndex()
    {
        $articles = Mitigation::where('type', 'article')
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'title' => $item->title,
                    'category' => $item->category,
                    'content' => $item->content,
                    'thumbnail_url' => $item->thumbnail_url,
                    'created_at' => $item->created_at->toISOString(),
                ];
            });

        $videos = Mitigation::where('type', 'video')
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'title' => $item->title,
                    'category' => $item->category,
                    'video_url' => $item->video_url,
                    'description' => $item->description,
                    'thumbnail_url' => $item->thumbnail_url,
                    'created_at' => $item->created_at->toISOString(),
                ];
            });

        return response()->json([
            'success' => true,
            'articles' => $articles,
            'videos' => $videos,
        ]);
    }

    public function apiShow($id)
    {
        $item = Mitigation::findOrFail($id);

        $data = [
            'id' => $item->id,
            'type' => $item->type,
            'title' => $item->title,
            'category' => $item->category,
            'thumbnail_url' => $item->thumbnail_url,
            'created_at' => $item->created_at->toISOString(),
        ];

        if ($item->type === 'article') {
            $data['content'] = $item->content;
        } else {
            $data['video_url'] = $item->video_url;
            $data['description'] = $item->description;
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
