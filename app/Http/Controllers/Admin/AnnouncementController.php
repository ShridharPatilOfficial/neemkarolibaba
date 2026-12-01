<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\FiltersAdminList;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    use FiltersAdminList;
    public function index()
    {
        $query = Announcement::query();
        $this->applySearch($query, ['short_name', 'description', 'tag']);
        $announcements = $this->applyListOrder($query)->paginate(50)->withQueryString();
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.form', [
            'announcement' => null,
            'tags'         => Announcement::tags(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo'] = $request->hasFile('photo')
            ? $request->file('photo')->store('announcements', 'public')
            : null;

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement added.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', [
            'announcement' => $announcement,
            'tags'         => Announcement::tags(),
        ]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $this->deletePhoto($announcement);
            $data['photo'] = $request->file('photo')->store('announcements', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($announcement);
            $data['photo'] = null;
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->deletePhoto($announcement);
        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'tag'         => ['required', Rule::in(array_keys(Announcement::tags()))],
            'short_name'  => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'expiry_date' => ['required', 'date'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        unset($data['photo']); // file handled separately
        $data['description'] = Announcement::cleanDescription($data['description'] ?? null);
        $data['is_active']   = $request->boolean('is_active');

        return $data;
    }

    private function deletePhoto(Announcement $announcement): void
    {
        if ($announcement->photo && !str_starts_with($announcement->photo, 'http')) {
            Storage::disk('public')->delete($announcement->photo);
        }
    }
}
