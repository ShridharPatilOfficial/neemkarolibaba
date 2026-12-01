<?php
namespace App\Http\Controllers;
use App\Models\MediaCoverage;
use Illuminate\Http\Request;

class MediaCoverageController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->input('category');
        $perPage  = in_array((int) $request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 50;

        $query = MediaCoverage::where('is_active', true)
            ->orderByDesc('created_at') // latest first
            ->orderByDesc('id');

        if ($category) $query->where('category', $category);

        $coverages = $query->paginate($perPage)->withQueryString();

        return view('media-coverage', compact('coverages', 'category', 'perPage'));
    }
}
