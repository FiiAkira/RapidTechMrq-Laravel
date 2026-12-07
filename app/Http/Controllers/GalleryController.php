<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $layanan = in_array($request->query('layanan'), Post::LAYANAN, true) ? $request->query('layanan') : null;

        try {
            $posts = Post::tampil()
                ->when($layanan, fn ($q) => $q->where('layanan', $layanan))
                ->latest()
                ->paginate(12)
                ->withQueryString();

            // Hanya tampilkan chip filter untuk layanan yang punya postingan.
            $adaLayanan = Post::tampil()->distinct()->pluck('layanan')->all();
            $filter = array_values(array_filter(Post::LAYANAN, fn ($l) => in_array($l, $adaLayanan, true)));
        } catch (QueryException $e) {
            // Database belum siap (misalnya di hosting tanpa database): tampilkan galeri kosong, bukan error.
            report($e);
            $posts = new LengthAwarePaginator([], 0, 12);
            $filter = [];
        }

        return view('galeri.index', compact('posts', 'layanan', 'filter'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->tampil, 404);

        $lainnya = Post::tampil()
            ->whereKeyNot($post->id)
            ->orderByRaw('layanan = ? desc', [$post->layanan])
            ->latest()
            ->take(3)
            ->get();

        return view('galeri.show', compact('post', 'lainnya'));
    }
}
