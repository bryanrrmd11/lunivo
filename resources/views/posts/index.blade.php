@extends('layouts.app')
@section('title', 'Posts')

@section('content')

{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-white font-semibold text-lg">Posts</h2>
        <p class="text-gray-500 text-sm mt-0.5">Kelola semua konten sosial media kamu</p>
    </div>
    <a href="{{ route('posts.create') }}" class="btn-primary flex items-center gap-2 self-start">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Buat Post
    </a>
</div>

{{-- Status Tabs --}}
<div class="flex items-center gap-2 mb-5 overflow-x-auto pb-1">
    @foreach(['all' => 'Semua', 'published' => 'Published', 'scheduled' => 'Scheduled', 'draft' => 'Draft'] as $key => $label)
    <a href="{{ route('posts.index', array_merge(request()->query(), ['status' => $key === 'all' ? null : $key])) }}"
       class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all
              {{ (request('status', 'all') === $key) ? 'bg-lunivo-green/15 text-lunivo-green border border-lunivo-green/30' : 'text-gray-500 hover:text-white hover:bg-lunivo-dark-3' }}">
        {{ $label }}
        <span class="text-xs px-1.5 py-0.5 rounded-full
            {{ (request('status', 'all') === $key) ? 'bg-lunivo-green/20 text-lunivo-green' : 'bg-lunivo-dark-3 text-gray-500' }}">
            {{ $counts[$key === 'all' ? 'all' : $key] ?? 0 }}
        </span>
    </a>
    @endforeach
</div>

{{-- Search & Filter --}}
<div class="card-lunivo p-4 mb-5">
    <form method="GET" action="{{ route('posts.index') }}" class="flex flex-col sm:flex-row gap-3">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif

        <div class="flex-1 relative">
            <svg class="w-4 h-4 text-gray-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari konten post..."
                   class="input-lunivo pl-9">
        </div>

        <select name="platform" class="input-lunivo sm:w-44">
            <option value="">Semua Platform</option>
            @foreach(['instagram', 'twitter', 'facebook', 'linkedin', 'tiktok', 'youtube'] as $p)
                <option value="{{ $p }}" {{ request('platform') === $p ? 'selected' : '' }} class="capitalize">
                    {{ ucfirst($p) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-primary px-5">Filter</button>
        @if(request()->hasAny(['search', 'platform']))
            <a href="{{ route('posts.index') }}" class="btn-ghost px-5 text-center">Reset</a>
        @endif
    </form>
</div>

{{-- Posts List --}}
<div class="card-lunivo overflow-hidden">
    @forelse($posts as $post)
    <div class="flex items-start gap-4 p-4 border-b border-lunivo-dark-3 last:border-0 hover:bg-lunivo-dark-3/30 transition-colors group">

        {{-- Platform Icon --}}
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5
            @if($post->platform === 'instagram') bg-pink-500/10
            @elseif($post->platform === 'twitter') bg-sky-500/10
            @elseif($post->platform === 'tiktok') bg-lunivo-green/10
            @elseif($post->platform === 'linkedin') bg-blue-500/10
            @else bg-lunivo-blue/10 @endif">
            @if($post->platform === 'instagram')
                <svg class="w-4 h-4 text-pink-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            @elseif($post->platform === 'twitter')
                <svg class="w-4 h-4 text-sky-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            @elseif($post->platform === 'tiktok')
                <svg class="w-4 h-4 text-lunivo-green" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.17 8.17 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z"/></svg>
            @elseif($post->platform === 'linkedin')
                <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            @else
                <svg class="w-4 h-4 text-lunivo-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
            @endif
        </div>

        {{-- Content --}}
        <div class="flex-1 min-w-0">
            <p class="text-white text-sm leading-relaxed line-clamp-2">{{ $post->content }}</p>
            @if($post->hashtags)
                <p class="text-lunivo-blue text-xs mt-1 truncate">{{ $post->hashtags }}</p>
            @endif
            <div class="flex items-center gap-3 mt-2">
                {{-- Account --}}
                @if($post->socialAccount)
                    <span class="text-gray-500 text-xs">{{ $post->socialAccount->account_name }}</span>
                    <span class="text-lunivo-dark-3">·</span>
                @endif
                {{-- Date --}}
                <span class="text-gray-600 text-xs">
                    @if($post->status === 'scheduled' && $post->scheduled_at)
                        📅 {{ $post->scheduled_at->format('d M Y, H:i') }}
                    @elseif($post->published_at)
                        {{ $post->published_at->diffForHumans() }}
                    @else
                        {{ $post->created_at->diffForHumans() }}
                    @endif
                </span>
                {{-- Media indicator --}}
                @if($post->media_paths && count($post->media_paths) > 0)
                    <span class="text-gray-600 text-xs flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ count($post->media_paths) }} media
                    </span>
                @endif
            </div>
        </div>

        {{-- Status + Actions --}}
        <div class="flex items-center gap-3 flex-shrink-0">
            <span class="badge
                @if($post->status === 'published') badge-green
                @elseif($post->status === 'scheduled') badge-amber
                @elseif($post->status === 'draft') bg-gray-500/10 text-gray-400
                @else bg-red-500/10 text-red-400 @endif
                capitalize hidden sm:inline-flex">
                {{ $post->status }}
            </span>

            {{-- Actions --}}
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                @if($post->status !== 'published')
                <a href="{{ route('posts.edit', $post) }}"
                   class="p-1.5 rounded-lg text-gray-500 hover:text-white hover:bg-lunivo-dark-3 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                @endif
                <form method="POST" action="{{ route('posts.destroy', $post) }}"
                      onsubmit="return confirm('Hapus post ini?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="p-1.5 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-16">
        <div class="w-12 h-12 rounded-xl bg-lunivo-dark-3 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <p class="text-gray-500 text-sm">Belum ada post</p>
        <a href="{{ route('posts.create') }}" class="text-lunivo-green text-sm mt-2 inline-block hover:underline">
            + Buat post pertama
        </a>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($posts->hasPages())
<div class="mt-4 flex justify-center">
    {{ $posts->links('pagination::simple-tailwind') }}
</div>
@endif

@endsection