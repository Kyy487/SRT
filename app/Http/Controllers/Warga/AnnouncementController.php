<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('warga.pengumuman', [
            'announcements' => Announcement::published()->latest('published_at')->paginate(15),
        ]);
    }
}
