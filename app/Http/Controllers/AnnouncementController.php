<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\Announcement;
use App\Http\Requests\CreateAnnouncementRequest;
use App\Http\Resources\AnnouncementResource;

class AnnouncementController extends Controller
{
    public function index($churchId)
    {
        $church = Church::findOrFail($churchId);

        $announcements = Announcement::where('church_id', $churchId)
            ->with(['user', 'church'])
            ->latest()
            ->paginate(20);

        return AnnouncementResource::collection($announcements);
    }

    public function store(CreateAnnouncementRequest $request, $churchId)
    {
        $church = Church::findOrFail($churchId);
        $user = auth()->user();

        if ($user->church_id !== $church->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $announcement = Announcement::create([
            'church_id' => $churchId,
            'user_id' => $user->id,
            'title' => $request->title,
            'body' => $request->body,
        ]);

        $announcement->load(['user', 'church']);

        return response()->json([
            'message' => 'Announcement created successfully',
            'announcement' => new AnnouncementResource($announcement),
        ], 201);
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = auth()->user();

        if ($announcement->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $announcement->delete();

        return response()->json([
            'message' => 'Announcement deleted successfully',
        ]);
    }
}