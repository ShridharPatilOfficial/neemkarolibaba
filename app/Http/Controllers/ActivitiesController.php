<?php
namespace App\Http\Controllers;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivitiesController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 50;

        $items = Activity::where('is_active', true)
            ->orderByDesc('created_at') // latest first
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('activities', compact('items', 'perPage'));
    }
}
