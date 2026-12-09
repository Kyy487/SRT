<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AnnouncementPriority;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.pengumuman.index', [
            'announcements' => Announcement::latest('created_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.pengumuman.create', ['priorities' => AnnouncementPriority::options()]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['published_at'] = $data['published_at'] ?? now();
        $data['author_id'] = $request->user()->id;

        Announcement::create($data);

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman dipublikasikan.');
    }

    public function edit(Announcement $pengumuman): View
    {
        return view('admin.pengumuman.edit', [
            'announcement' => $pengumuman,
            'priorities' => AnnouncementPriority::options(),
        ]);
    }

    public function update(AnnouncementRequest $request, Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->update($request->validated());

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman dihapus.');
    }
}
