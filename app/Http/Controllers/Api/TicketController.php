<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TicketController extends Controller
{
    public function store(Request $request, $event_id)
    {
        $event = Event::findOrFail($event_id);

        if ($request->user()->id !== $event->created_by && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $ticket = $event->tickets()->create($validated);
        
        // Clear cache for the specific event
        Cache::forget("event_{$event_id}");
        // Also flush list cache to reflect ticket changes if needed, but per requirement "Limpar cache ao criar/atualizar/deletar eventos", 
        // ticket changes might not strictly require flushing all event lists immediately. 
        // However, since lists include tickets, let's be safe and flush.
        Cache::flush();

        return response()->json($ticket, 201);
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::with('event')->findOrFail($id);

        if ($request->user()->id !== $ticket->event->created_by && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'type' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'quantity' => 'sometimes|required|integer|min:0',
        ]);

        $ticket->update($validated);

        Cache::forget("event_{$ticket->event_id}");
        Cache::flush();

        return response()->json($ticket);
    }

    public function destroy(Request $request, $id)
    {
        $ticket = Ticket::with('event')->findOrFail($id);

        if ($request->user()->id !== $ticket->event->created_by && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        $eventId = $ticket->event_id;
        $ticket->delete();

        Cache::forget("event_{$eventId}");
        Cache::flush();

        return response()->json(null, 204);
    }
}
