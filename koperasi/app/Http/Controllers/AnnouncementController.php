<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

/** Use case anggota: "Melihat pengumuman". */
class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')
            ->where('is_published', true)
            ->latest()
            ->paginate(6);

        return view('announcements.index', compact('announcements'));
    }

    public function show(Announcement $announcement)
    {
        abort_unless($announcement->is_published, 404);

        return view('announcements.show', compact('announcement'));
    }
}
