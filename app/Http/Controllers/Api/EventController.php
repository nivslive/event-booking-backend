<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $date = $request->get('date');
        $title = $request->get('title');
        
        // Cache key based on query parameters
        $cacheKey = "events_page_{$page}_date_{$date}_title_{$title}";

        return Cache::remember($cacheKey, 60, function () use ($request) {
            return Event::with('tickets')
                ->filterByDate($request->date)
                ->searchByTitle($request->title)
                ->paginate(10);
        });
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        $event = $request->user()->events()->create($validated);

        $this->clearEventCache();

        return response()->json($event, 201);
    }

    public function show($id)
    {
        return Cache::remember("event_{$id}", 60, function () use ($id) {
            return Event::with('tickets')->findOrFail($id);
        });
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if ($request->user()->id !== $event->created_by && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'date' => 'sometimes|required|date',
            'location' => 'sometimes|required|string|max:255',
        ]);

        $event->update($validated);

        $this->clearEventCache($id);

        return response()->json($event);
    }

    public function destroy(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if ($request->user()->id !== $event->created_by && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        $event->delete();

        $this->clearEventCache($id);

        return response()->json(null, 204);
    }

    private function clearEventCache($id = null)
    {
        if ($id) {
            Cache::forget("event_{$id}");
        }
        
        // In a real application with Redis, we would use Cache Tags.
        // Since we are using the default file driver, we will clear all cache 
        // to ensure the list is updated, or we rely on short TTL.
        // For this test requirement "Limpar cache ao criar/atualizar/deletar", 
        // flushing is the surest way without tags.
        Cache::flush();
    }
}
