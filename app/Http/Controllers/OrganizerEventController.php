<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;

class OrganizerEventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('organizer.events.create', compact('categories'));
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();

        $bannerPath = $request->file('banner')->store('events', 'public');

        Event::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'description' => $data['description'],
            'date_time' => $data['date_time'],
            'location' => $data['location'],
            'capacity' => $data['capacity'],
            'category_id' => $data['category_id'],
            'banner_path' => $bannerPath,
        ]);

        return redirect()
            ->route('organizer.events.index')
            ->with('success', 'Evento criado com sucesso.');
    }

    public function edit(Event $event)
    {
        $this->authorizeOwnership($event);

        $categories = Category::orderBy('name')->get();

        return view('organizer.events.edit', compact('event', 'categories'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorizeOwnership($event);

        $data = $request->validated();

        if ($request->hasFile('banner')) {
            if ($event->banner_path && Storage::disk('public')->exists($event->banner_path)) {
                Storage::disk('public')->delete($event->banner_path);
            }

            $data['banner_path'] = $request->file('banner')->store('events', 'public');
        }

        unset($data['banner']);

        $event->update($data);

        return redirect()
            ->route('organizer.events.index')
            ->with('success', 'Evento atualizado com sucesso.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeOwnership($event);

        if ($event->participants()->exists()) {
            return back()->with('error', 'Não é permitido excluir evento com inscrições ativas.');
        }

        if ($event->banner_path && Storage::disk('public')->exists($event->banner_path)) {
            Storage::disk('public')->delete($event->banner_path);
        }

        $event->delete();

        return redirect()
            ->route('organizer.events.index')
            ->with('success', 'Evento excluído com sucesso.');
    }

    private function authorizeOwnership(Event $event): void
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Você não tem permissão para acessar este evento.');
        }
    }
}
