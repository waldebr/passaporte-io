<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->query('category');

        $events = Event::with(['organizer', 'category'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->where('date_time', '>', now())
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('home', compact('events', 'categories', 'categoryId'));
    }

    public function show(Event $event)
    {
        $event->load(['organizer', 'category']);

        $alreadySubscribed = false;
        $isFull = $event->participants()->count() >= $event->capacity;

        if (auth()->check() && auth()->user()->role === 'participant') {
            $alreadySubscribed = $event->participants()
                ->where('users.id', auth()->id())
                ->exists();
        }

        return view('events.show', compact('event', 'alreadySubscribed', 'isFull'));
    }
}
