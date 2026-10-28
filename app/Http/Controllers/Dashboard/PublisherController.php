<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Publisher;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $publishers = Publisher::with(['editors', 'articles', 'magazines'])
            ->orderBy('sort_order')
            ->get();

        $editors = User::where('role', UserRole::Editor)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.publishers.index', compact('publishers', 'editors'));
    }

    public function update(Request $request, Publisher $publisher): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'editor_ids' => ['nullable', 'array'],
            'editor_ids.*' => ['exists:users,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $editorIds = $validated['editor_ids'] ?? [];

        // Verify only users with Editor role can be assigned
        $validEditorCount = User::whereIn('id', $editorIds)
            ->where('role', UserRole::Editor)
            ->count();

        if (count($editorIds) !== $validEditorCount) {
            return back()->withErrors(['editor_ids' => 'Pengguna yang ditugaskan harus berstatus peran Editor.']);
        }

        $publisher->editors()->sync($editorIds);

        if (isset($validated['description'])) {
            $publisher->description = $validated['description'];
        }
        if (isset($validated['is_active'])) {
            $publisher->is_active = (bool) $validated['is_active'];
        }
        $publisher->save();

        AuditLogger::log('publisher.updated', $publisher, [
            'publisher_name' => $publisher->name,
            'editor_ids' => $editorIds,
        ], $request->user());

        return redirect()->route('dashboard.publishers.index')
            ->with('status', "Penugasan editor untuk penerbit {$publisher->name} berhasil disimpan.");
    }
}
