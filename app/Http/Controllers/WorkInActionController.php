<?php

namespace App\Http\Controllers;

use App\Models\WorkVideo;
use Illuminate\Http\Request;

class WorkInActionController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 50;

        $videos = WorkVideo::where('is_active', true)
            ->orderByDesc('created_at') // latest first
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('work-in-action', compact('videos', 'perPage'));
    }
}
