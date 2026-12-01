<?php
namespace App\Http\Controllers;
use App\Models\FuturePlan;
use Illuminate\Http\Request;

class FuturePlanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 50;

        $items = FuturePlan::where('is_active', true)
            ->orderByDesc('created_at') // latest first
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('future-plan', compact('items', 'perPage'));
    }
}
