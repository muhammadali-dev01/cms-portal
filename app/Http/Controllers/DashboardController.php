<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Post;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $dashboardData = Cache::remember('admin.dashboard.summary', now()->addMinute(), function () {
            return [
                'totalPosts' => Post::count(),
                'publishedPosts' => Post::where('status', 'published')->count(),
                'draftPosts' => Post::where('status', 'draft')->count(),
                'totalPages' => Page::count(),
                'publishedPages' => Page::where('status', 'published')->count(),
                'draftPages' => Page::where('status', 'draft')->count(),
                'latestPages' => Page::latest()->take(5)->get(),
                'latestPosts' => Post::with('category')->latest()->take(5)->get(),
                'menus' => Menu::withCount('menuItems')->get(),
            ];
        });

        return view('admin.dashboard', $dashboardData);
    }
}
