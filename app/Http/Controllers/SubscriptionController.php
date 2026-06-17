<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function store(Event $event)
    {
        if (auth()->user()->role !== 'participant') {
            abort(403, 'Apenas participantes podem se inscrever.');
        }

        DB::transaction(function () use ($event) {
            $event = Event::where('id', $event->id)->lockForUpdate()->firstOrFail();

            $alreadySubscribed = DB::table('event_user')
                ->where('event_id', $event->id)
                ->where('user_id', auth()->id())
                ->exists();

            if ($alreadySubscribed) {
                abort(422, 'Você já está inscrito neste evento.');
            }

            $subscriptionsCount = DB::table('event_user')
                ->where('event_id', $event->id)
                ->count();

            if ($subscriptionsCount >= $event->capacity) {
                abort(422, 'Vagas esgotadas.');
            }

            DB::table('event_user')->insert([
                'event_id' => $event->id,
                'user_id' => auth()->id(),
                'ticket_code' => strtoupper(Str::random(12)),
                'status' => 'Confirmada',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'Inscrição realizada com sucesso. Seu ingresso foi gerado.');
    }

    public function index()
    {
        $events = auth()->user()
            ->subscribedEvents()
            ->with(['organizer', 'category'])
            ->latest('event_user.created_at')
            ->paginate(10);

        return view('participant.subscriptions.index', compact('events'));
    }

    public function destroy(Event $event)
    {
        $exists = DB::table('event_user')
            ->where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->exists();

        if (! $exists) {
            return back()->with('error', 'Inscrição não encontrada.');
        }

        DB::table('event_user')
            ->where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'Inscrição cancelada com sucesso.');
    }
}
