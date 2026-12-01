<?php
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 50;

        $items = Event::where('is_active', true)
            ->orderByDesc('created_at') // latest first
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('events', compact('items', 'perPage'));
    }
}
