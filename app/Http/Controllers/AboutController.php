<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\FounderMember;
use App\Models\OrgProfile;
use App\Models\TrustObjective;

class AboutController extends Controller
{
    public function index()
    {
        $profiles = OrgProfile::orderBy('sort_order')->orderBy('sl_no')->get();
        return view('about.index', compact('profiles'));
    }

    public function founderMembers()
    {
        $members = FounderMember::where('is_active', true)->orderBy('sort_order')->orderByDesc('created_at')->paginate(50);
        return view('about.founder-members', compact('members'));
    }

    public function orgProfile()
    {
        $profiles = OrgProfile::orderBy('sort_order')->orderBy('sl_no')->paginate(50);
        return view('about.org-profile', compact('profiles'));
    }

    public function documents()
    {
        $documents = Document::where('is_active', true)->orderBy('sort_order')->orderByDesc('created_at')->paginate(50);
        return view('about.documents', compact('documents'));
    }

    public function objectives()
    {
        $objectives = TrustObjective::where('is_active', true)->orderBy('sort_order')->orderByDesc('created_at')->paginate(50);
        return view('about.objectives', compact('objectives'));
    }
}
