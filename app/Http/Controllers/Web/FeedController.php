<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Announcement;

class FeedController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $churchId = $user->church_id;

        $posts = Post::where('church_id', $churchId)
            ->where('status', 'approved')
            ->with(['user', 'church'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(10);

        $announcements = Announcement::where('church_id', $churchId)
            ->latest()
            ->take(3)
            ->get();

        $membersCount = $user->church->users()->count();

        // Get church color for dynamic theming
        $churchColor = $user->church->primary_color ?? '#10b981';
        $churchColorDark = $this->darkenColor($churchColor, 20);

        // Count flagged posts for admin badge
        $flaggedCount = 0;
        if ($user->isAdmin()) {
            $flaggedCount = Post::where('church_id', $churchId)
                ->where('status', 'flagged')
                ->count();
        }

        return view('feed.index', compact(
            'posts', 
            'announcements', 
            'membersCount',
            'churchColor',
            'churchColorDark',
            'flaggedCount'
        ));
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