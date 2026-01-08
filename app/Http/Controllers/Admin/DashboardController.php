<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $total_news = News::count();

        $published_news = Schema::hasColumn('news', 'status')
            ? News::where('status', 'published')->count()
            : 0;

        $total_views = Schema::hasColumn('news', 'views')
            ? (int) News::sum('views')
            : 0;

        $breaking_news = Schema::hasColumn('news', 'is_breaking')
            ? News::where('is_breaking', 1)->count()
            : 0;

        // alerts active count
        $active_alerts = 0;
        if (Schema::hasTable('alerts')) {
            $active_alerts = \App\Models\Alert::where('is_active', 1)->count();
        }

        $stats = [
            'total_news' => $total_news,
            'published_news' => $published_news,
            'total_views' => $total_views,
            'breaking_news' => $breaking_news,
            'active_alerts' => $active_alerts,
        ];

        $recent_news = News::latest()->limit(5)->get();

        $popular_news = Schema::hasColumn('news', 'views')
            ? News::orderByDesc('views')->limit(5)->get()
            : collect();

        $category_stats = Schema::hasColumn('news', 'category')
            ? News::select('category', DB::raw('count(*) as count'))
                ->groupBy('category')
                ->get()
            : collect();

        return view('admin.admin', compact('stats', 'recent_news', 'popular_news', 'category_stats'));
    }
}
