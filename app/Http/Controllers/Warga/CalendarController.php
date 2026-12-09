<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(): View
    {
        return view('warga.kalender', [
            'events' => Event::orderBy('start_time')->paginate(20),
        ]);
    }
}
