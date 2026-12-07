<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\FotoGaleri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['tampil' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, fotoWajib: true);

        $post = Post::create([
            'slug' => Post::buatSlug($data['layanan'], $data['caption']),
            'foto' => FotoGaleri::simpan($request->file('foto')),
            'foto_sebelum' => $request->hasFile('foto_sebelum') ? FotoGaleri::simpan($request->file('foto_sebelum')) : null,
            'caption' => $data['caption'],
            'caption_en' => $data['caption_en'] ?? null,
            'layanan' => $data['layanan'],
            'tampil' => $request->boolean('tampil'),
        ]);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Postingan "'.$post->ringkasan(40).'" berhasil diterbitkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validasi($request, fotoWajib: false);

        if ($request->hasFile('foto')) {
            FotoGaleri::hapus($post->foto);
            $post->foto = FotoGaleri::simpan($request->file('foto'));
        }

        if ($request->boolean('hapus_foto_sebelum')) {
            FotoGaleri::hapus($post->foto_sebelum);
            $post->foto_sebelum = null;
        }

        if ($request->hasFile('foto_sebelum')) {
            FotoGaleri::hapus($post->foto_sebelum);
            $post->foto_sebelum = FotoGaleri::simpan($request->file('foto_sebelum'));
        }

        // Slug sengaja tidak diubah supaya link yang sudah dibagikan tetap hidup.
        $post->fill([
            'caption' => $data['caption'],
            'caption_en' => $data['caption_en'] ?? null,
            'layanan' => $data['layanan'],
            'tampil' => $request->boolean('tampil'),
        ])->save();

        return redirect()->route('admin.posts.index')->with('status', 'Postingan berhasil diperbarui.');
    }

    public function toggle(Post $post): RedirectResponse
    {
        $post->update(['tampil' => ! $post->tampil]);

        return back()->with('status', $post->tampil ? 'Postingan ditampilkan lagi.' : 'Postingan disembunyikan dari galeri.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        FotoGaleri::hapus($post->foto);
        FotoGaleri::hapus($post->foto_sebelum);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Postingan dihapus permanen.');
    }

    private function validasi(Request $request, bool $fotoWajib): array
    {
        $aturanFoto = ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'];

        return $request->validate([
            'foto' => [$fotoWajib ? 'required' : 'nullable', ...$aturanFoto],
            'foto_sebelum' => ['nullable', ...$aturanFoto],
            'caption' => ['required', 'string', 'max:2200'],
            'caption_en' => ['nullable', 'string', 'max:2200'],
            'layanan' => ['required', Rule::in(Post::LAYANAN)],
        ], [
            'foto.required' => 'Foto utama wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 8 MB.',
            'foto_sebelum.image' => 'File foto sebelum harus berupa gambar.',
            'foto_sebelum.mimes' => 'Format foto sebelum harus JPG, PNG, atau WebP.',
            'foto_sebelum.max' => 'Ukuran foto sebelum maksimal 8 MB.',
            'caption.required' => 'Caption wajib diisi.',
            'caption.max' => 'Caption maksimal 2.200 karakter.',
            'caption_en.max' => 'Caption English maksimal 2.200 karakter.',
            'layanan.required' => 'Pilih jenis layanan.',
            'layanan.in' => 'Jenis layanan tidak dikenal.',
        ]);
    }
}
