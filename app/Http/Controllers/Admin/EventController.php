<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('admin.kalender.index', [
            'events' => Event::orderBy('start_time')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.kalender.create', ['categories' => EventCategory::options()]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Event::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.kalender.index')->with('status', 'Agenda dibuat.');
    }

    public function edit(Event $kalender): View
    {
        return view('admin.kalender.edit', [
            'event' => $kalender,
            'categories' => EventCategory::options(),
        ]);
    }

    public function update(EventRequest $request, Event $kalender): RedirectResponse
    {
        $kalender->update($request->validated());

        return redirect()->route('admin.kalender.index')->with('status', 'Agenda diperbarui.');
    }

    public function destroy(Event $kalender): RedirectResponse
    {
        $kalender->delete();

        return redirect()->route('admin.kalender.index')->with('status', 'Agenda dihapus.');
    }
}
