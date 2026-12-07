<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Use case admin: "Mengelola pengumuman (menambah, mengubah, menghapus)".
 * Ini adalah contoh CRUD lengkap (Create, Read, Update, Delete).
 */
class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')->latest()->paginate(10);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create', ['announcement' => new Announcement()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('announcements', 'public');
        }

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            // Hapus gambar lama agar storage tidak menumpuk
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }
            $data['image'] = $request->file('image')->store('announcements', 'public');
        } elseif ($request->boolean('remove_image') && $announcement->image) {
            Storage::disk('public')->delete($announcement->image);
            $data['image'] = null;
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'     => ['required', 'string', 'max:150'],
            'content'   => ['required', 'string'],
            'image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_url' => ['nullable', 'url', 'regex:~(youtube\.com|youtu\.be)~'],
        ], [
            'video_url.regex' => 'Link video harus berasal dari YouTube.',
        ]);

        $data['is_published'] = $request->boolean('is_published');
        unset($data['image']); // file ditangani terpisah

        return $data;
    }
}
