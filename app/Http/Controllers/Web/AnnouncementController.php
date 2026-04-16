<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $announcements = Announcement::where('church_id', $user->church_id)
            ->latest()
            ->paginate(10);

        $churchColor = $user->church->primary_color ?? '#10b981';
        $churchColorDark = $this->darkenColor($churchColor, 20);

        return view('admin.announcements', compact('announcements', 'churchColor', 'churchColorDark'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:5000',
        ]);

        Announcement::create([
            'church_id' => auth()->user()->church_id,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Announcement created successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->church_id !== auth()->user()->church_id) {
            abort(403);
        }

        $announcement->delete();

        return back()->with('success', 'Announcement deleted successfully.');
    }

    private function darkenColor($hex, $percent)
    {
        $hex = str_replace('#', '', $hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = max(0, $r - ($r * $percent / 100));
        $g = max(0, $g - ($g * $percent / 100));
        $b = max(0, $b - ($b * $percent / 100));

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }
}