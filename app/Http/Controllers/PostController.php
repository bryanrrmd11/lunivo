<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SocialAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::where('user_id', auth()->id())
            ->with('socialAccount')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }
        if ($request->filled('search')) {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        $posts    = $query->paginate(10)->withQueryString();
        $accounts = SocialAccount::where('user_id', auth()->id())
                        ->where('is_active', true)->get();
        $counts   = [
            'all'       => Post::where('user_id', auth()->id())->count(),
            'published' => Post::where('user_id', auth()->id())->where('status', 'published')->count(),
            'scheduled' => Post::where('user_id', auth()->id())->where('status', 'scheduled')->count(),
            'draft'     => Post::where('user_id', auth()->id())->where('status', 'draft')->count(),
        ];

        return view('posts.index', compact('posts', 'accounts', 'counts'));
    }

    public function create()
    {
        $accounts = SocialAccount::where('user_id', auth()->id())
                        ->where('is_active', true)->get();
        return view('posts.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content'           => 'required|string|max:2200',
            'social_account_id' => 'required|exists:social_accounts,id',
            'status'            => 'required|in:draft,scheduled',
            'scheduled_at'      => 'nullable|required_if:status,scheduled|date|after:now',
            'media'             => 'nullable|array|max:4',
            'media.*'           => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4|max:20480',
            'hashtags'          => 'nullable|string|max:500',
        ]);

        $account    = SocialAccount::findOrFail($request->social_account_id);
        $mediaPaths = [];

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $mediaPaths[] = $file->store('posts/media', 'public');
            }
        }

        Post::create([
            'user_id'           => auth()->id(),
            'social_account_id' => $account->id,
            'platform'          => $account->platform,
            'content'           => $request->input('content'),
            'media_paths'       => $mediaPaths ?: null,
            'status'            => $request->input('status'),
            'scheduled_at'      => $request->input('status') === 'scheduled' ? $request->input('scheduled_at') : null,
            'hashtags'          => $request->input('hashtags'),
        ]);

        return redirect()->route('posts.index')
            ->with('success', $request->status === 'scheduled'
                ? 'Post berhasil dijadwalkan!'
                : 'Post berhasil disimpan sebagai draft!');
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        $accounts = SocialAccount::where('user_id', auth()->id())
                        ->where('is_active', true)->get();
        return view('posts.edit', compact('post', 'accounts'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'content'           => 'required|string|max:2200',
            'social_account_id' => 'required|exists:social_accounts,id',
            'status'            => 'required|in:draft,scheduled',
            'scheduled_at'      => 'nullable|required_if:status,scheduled|date|after:now',
            'hashtags'          => 'nullable|string|max:500',
        ]);

        $account = SocialAccount::findOrFail($request->social_account_id);

        $post->update([
            'social_account_id' => $account->id,
            'platform'          => $account->platform,
            'content'           => $request->input('content'),
            'status'            => $request->input('status'),
            'scheduled_at'      => $request->input('status') === 'scheduled' ? $request->input('scheduled_at') : null,
            'hashtags'          => $request->input('hashtags'),
        ]);

        return redirect()->route('posts.index')
            ->with('success', 'Post berhasil diperbarui!');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->media_paths) {
            foreach ($post->media_paths as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post berhasil dihapus!');
    }
}