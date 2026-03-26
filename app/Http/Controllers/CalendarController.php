<?php

namespace App\Http\Controllers;

use App\Models\Post;

class CalendarController extends Controller
{
    public function index()
    {
        $posts = Post::where('user_id', auth()->id())
            ->whereIn('status', ['scheduled', 'published'])
            ->with('socialAccount')
            ->get()
            ->map(function ($post) {
                return [
                    'id'    => $post->id,
                    'title' => substr($post->content, 0, 40) . '...',
                    'start' => $post->scheduled_at ?? $post->published_at,
                    'color' => match($post->platform) {
                        'instagram' => '#E1306C',
                        'twitter'   => '#1DA1F2',
                        'facebook'  => '#4267B2',
                        'linkedin'  => '#0077B5',
                        'tiktok'    => '#1D9E75',
                        default     => '#378ADD',
                    },
                    'status' => $post->status,
                ];
            });

        return view('calendar.index', compact('posts'));
    }
}