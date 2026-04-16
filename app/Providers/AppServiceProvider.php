<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Post;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share flagged count with all views for admin badge
        View::composer('*', function ($view) {
            if (auth()->check() && auth()->user()->isAdmin()) {
                $flaggedCount = Post::where('church_id', auth()->user()->church_id)
                    ->where('status', 'flagged')
                    ->count();
                
                $view->with('flaggedCount', $flaggedCount);
            }
        });

        // Share church color with all views
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $churchColor = auth()->user()->church->primary_color ?? '#10b981';
                $view->with('churchColor', $churchColor);
                
                // Calculate darker shade
                $hex = str_replace('#', '', $churchColor);
                $r = hexdec(substr($hex, 0, 2));
                $g = hexdec(substr($hex, 2, 2));
                $b = hexdec(substr($hex, 4, 2));
                $r = max(0, $r - ($r * 20 / 100));
                $g = max(0, $g - ($g * 20 / 100));
                $b = max(0, $b - ($b * 20 / 100));
                $churchColorDark = sprintf("#%02x%02x%02x", $r, $g, $b);
                
                $view->with('churchColorDark', $churchColorDark);
            }
        });
    }
}