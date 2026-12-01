<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\FiltersAdminList;
use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\JoinUsSubmission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    use FiltersAdminList;
    public function joinUs(Request $request)
    {
        $query = JoinUsSubmission::query();
        $this->applySearch($query, ['name', 'email', 'phone', 'message']);
        $submissions = $this->applyListOrder($query)->paginate(50)->withQueryString();
        JoinUsSubmission::where('is_read', false)->update(['is_read' => true]);
        return view('admin.submissions.join-us', compact('submissions'));
    }

    public function contact(Request $request)
    {
        $query = ContactSubmission::query();
        $this->applySearch($query, ['first_name', 'last_name', 'email', 'phone', 'message']);
        $submissions = $this->applyListOrder($query)->paginate(50)->withQueryString();
        ContactSubmission::where('is_read', false)->update(['is_read' => true]);
        return view('admin.submissions.contact', compact('submissions'));
    }

    public function destroyJoin(JoinUsSubmission $joinUsSubmission)
    {
        $joinUsSubmission->delete();
        return back()->with('success', 'Submission deleted.');
    }

    public function destroyContact(ContactSubmission $contactSubmission)
    {
        $contactSubmission->delete();
        return back()->with('success', 'Submission deleted.');
    }
}
