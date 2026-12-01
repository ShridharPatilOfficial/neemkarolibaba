<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Public listing: shows current AND expired announcements (expired ones
     * are marked), latest first. The ticker only ever shows current ones.
     */
    public function index(Request $request)
    {
        $status = in_array($request->input('status'), ['current', 'expired'], true)
            ? $request->input('status')
            : 'all';
        $today = Announcement::todayIst();

        $query = Announcement::where('is_active', true)
            ->orderByDesc('created_at') // latest first
            ->orderByDesc('id');

        if ($status === 'current') {
            $query->where('expiry_date', '>=', $today);
        } elseif ($status === 'expired') {
            $query->where('expiry_date', '<', $today);
        }

        $announcements = $query->paginate(50)->withQueryString();

        return view('announcements', compact('announcements', 'status'));
    }
}
