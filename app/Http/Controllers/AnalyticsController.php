<?php

namespace App\Http\Controllers;

use App\Models\Analytics;
use App\Models\SocialAccount;

class AnalyticsController extends Controller
{
    public function index()
    {
        $accounts  = SocialAccount::where('user_id', auth()->id())->get();
        $analytics = Analytics::whereHas('socialAccount', function($q) {
                $q->where('user_id', auth()->id());
            })
            ->where('date', '>=', now()->subDays(29)->toDateString())
            ->with('socialAccount')
            ->orderBy('date')
            ->get();

        return view('analytics.index', compact('accounts', 'analytics'));
    }
}