<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\Analytics;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_posts'       => Post::where('user_id', $user->id)->count(),
            'published_posts'   => Post::where('user_id', $user->id)->where('status', 'published')->count(),
            'scheduled_posts'   => Post::where('user_id', $user->id)->where('status', 'scheduled')->count(),
            'social_accounts'   => SocialAccount::where('user_id', $user->id)->count(),
            'total_followers'   => SocialAccount::where('user_id', $user->id)->sum('followers_count'),
        ];

        $recentPosts = Post::where('user_id', $user->id)
            ->with('socialAccount')
            ->latest()
            ->take(5)
            ->get();

        $socialAccounts = SocialAccount::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();

        // Data chart 7 hari terakhir
        $chartData = Analytics::whereHas('socialAccount', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('date', '>=', now()->subDays(6)->toDateString())
            ->selectRaw('date, SUM(likes) as likes, SUM(comments) as comments, SUM(reach) as reach')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard.index', compact(
            'stats', 'recentPosts', 'socialAccounts', 'chartData'
        ));
    }
}