@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-white text-xl font-semibold">
            Halo, {{ auth()->user()->name }} 👋
        </h2>
        <p class="text-gray-500 text-sm mt-0.5">
            {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
        </p>
    </div>
    <a href="{{ route('posts.create') }}" class="btn-primary flex items-center gap-2 self-start sm:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Buat Post Baru
    </a>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="card-lunivo p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider">Total Posts</p>
            <div class="w-8 h-8 rounded-lg bg-lunivo-green/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-lunivo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-white text-2xl font-semibold">{{ number_format($stats['total_posts']) }}</p>
        <p class="text-lunivo-green text-xs mt-1">
            {{ $stats['published_posts'] }} published
        </p>
    </div>

    <div class="card-lunivo p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider">Scheduled</p>
            <div class="w-8 h-8 rounded-lg bg-lunivo-amber/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-lunivo-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-white text-2xl font-semibold">{{ number_format($stats['scheduled_posts']) }}</p>
        <p class="text-lunivo-amber text-xs mt-1">Akan dipublish</p>
    </div>

    <div class="card-lunivo p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider">Akun Sosmed</p>
            <div class="w-8 h-8 rounded-lg bg-lunivo-blue/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-lunivo-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
            </div>
        </div>
        <p class="text-white text-2xl font-semibold">{{ number_format($stats['social_accounts']) }}</p>
        <p class="text-lunivo-blue text-xs mt-1">Platform terhubung</p>
    </div>

    <div class="card-lunivo p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider">Total Followers</p>
            <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-white text-2xl font-semibold">
            {{ $stats['total_followers'] >= 1000
                ? number_format($stats['total_followers'] / 1000, 1) . 'K'
                : number_format($stats['total_followers']) }}
        </p>
        <p class="text-purple-400 text-xs mt-1">Semua platform</p>
    </div>

</div>

{{-- Chart + Social Accounts --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

    {{-- Engagement Chart --}}
    <div class="card-lunivo p-5 lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-white font-medium text-sm">Engagement Overview</h3>
                <p class="text-gray-500 text-xs mt-0.5">7 hari terakhir</p>
            </div>
            <div class="flex items-center gap-3 text-xs text-gray-500">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-lunivo-green inline-block"></span>Likes
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-lunivo-blue inline-block"></span>Reach
                </span>
            </div>
        </div>
        <div id="engagementChart" class="w-full" style="min-height: 240px;"></div>
    </div>

    {{-- Social Accounts --}}
    <div class="card-lunivo p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white font-medium text-sm">Social Accounts</h3>
            <a href="{{ route('social-accounts.index') }}"
               class="text-xs text-lunivo-green hover:text-lunivo-green/80 transition-colors">
                Lihat semua
            </a>
        </div>

        @forelse($socialAccounts as $account)
        <div class="flex items-center gap-3 py-2.5 border-b border-lunivo-dark-3 last:border-0">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm flex-shrink-0
                @if($account->platform === 'instagram') bg-pink-500/10
                @elseif($account->platform === 'twitter') bg-sky-500/10
                @elseif($account->platform === 'facebook') bg-blue-500/10
                @elseif($account->platform === 'linkedin') bg-blue-700/10
                @elseif($account->platform === 'tiktok') bg-lunivo-green/10
                @else bg-red-500/10 @endif">
                @if($account->platform === 'instagram')
                    <svg class="w-4 h-4 text-pink-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                @elseif($account->platform === 'twitter')
                    <svg class="w-4 h-4 text-sky-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                @elseif($account->platform === 'tiktok')
                    <svg class="w-4 h-4 text-lunivo-green" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.17 8.17 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z"/></svg>
                @else
                    <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-xs font-medium truncate">{{ $account->account_name }}</p>
                <p class="text-gray-500 text-xs capitalize">{{ $account->platform }}</p>
            </div>
            <div class="text-right flex-shrink-0">
                <p class="text-white text-xs font-medium">
                    {{ $account->followers_count >= 1000
                        ? number_format($account->followers_count / 1000, 1) . 'K'
                        : number_format($account->followers_count) }}
                </p>
                <p class="text-gray-600 text-xs">followers</p>
            </div>
        </div>
        @empty
        <div class="text-center py-6">
            <p class="text-gray-600 text-xs">Belum ada akun terhubung</p>
            <a href="{{ route('social-accounts.create') }}"
               class="text-lunivo-green text-xs mt-1 inline-block hover:underline">
                + Tambah akun
            </a>
        </div>
        @endforelse
    </div>
</div>

{{-- Recent Posts --}}
<div class="card-lunivo p-5">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-white font-medium text-sm">Recent Posts</h3>
            <p class="text-gray-500 text-xs mt-0.5">5 post terbaru</p>
        </div>
        <a href="{{ route('posts.index') }}"
           class="text-xs text-lunivo-green hover:text-lunivo-green/80 transition-colors">
            Lihat semua →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-lunivo-dark-3">
                    <th class="text-left text-xs text-gray-500 font-medium pb-3 pr-4">Konten</th>
                    <th class="text-left text-xs text-gray-500 font-medium pb-3 pr-4">Platform</th>
                    <th class="text-left text-xs text-gray-500 font-medium pb-3 pr-4">Status</th>
                    <th class="text-left text-xs text-gray-500 font-medium pb-3">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lunivo-dark-3">
                @forelse($recentPosts as $post)
                <tr class="hover:bg-lunivo-dark-3/30 transition-colors">
                    <td class="py-3 pr-4">
                        <p class="text-white text-xs font-medium line-clamp-1 max-w-xs">
                            {{ Str::limit($post->content, 60) }}
                        </p>
                    </td>
                    <td class="py-3 pr-4">
                        <span class="badge
                            @if($post->platform === 'instagram') bg-pink-500/10 text-pink-400
                            @elseif($post->platform === 'twitter') bg-sky-500/10 text-sky-400
                            @elseif($post->platform === 'tiktok') bg-lunivo-green/10 text-lunivo-green
                            @elseif($post->platform === 'linkedin') bg-blue-500/10 text-blue-400
                            @else bg-lunivo-blue/10 text-lunivo-blue @endif
                            capitalize">
                            {{ $post->platform }}
                        </span>
                    </td>
                    <td class="py-3 pr-4">
                        <span class="badge
                            @if($post->status === 'published') badge-green
                            @elseif($post->status === 'scheduled') badge-amber
                            @elseif($post->status === 'draft') bg-gray-500/10 text-gray-400
                            @else bg-red-500/10 text-red-400 @endif
                            capitalize">
                            {{ $post->status }}
                        </span>
                    </td>
                    <td class="py-3">
                        <p class="text-gray-500 text-xs">
                            {{ ($post->published_at ?? $post->created_at)->diffForHumans() }}
                        </p>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-gray-600 text-sm">
                        Belum ada post. <a href="{{ route('posts.create') }}" class="text-lunivo-green hover:underline">Buat sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Chart Script --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rawData = @json($chartData);

    const dates  = rawData.map(d => {
        const date = new Date(d.date);
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    });
    const likes  = rawData.map(d => parseInt(d.likes)  || 0);
    const reach  = rawData.map(d => parseInt(d.reach)  || 0);

    const options = {
        series: [
            { name: 'Likes', data: likes },
            { name: 'Reach', data: reach },
        ],
        chart: {
            type: 'area',
            height: 240,
            background: 'transparent',
            toolbar: { show: false },
            sparkline: { enabled: false },
        },
        colors: ['#1D9E75', '#378ADD'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.3,
                opacityTo: 0.01,
                stops: [0, 100],
            },
        },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: {
            categories: dates,
            labels: { style: { colors: '#6b7280', fontSize: '11px' } },
            axisBorder: { show: false },
            axisTicks: { show: false },
        },
        yaxis: {
            labels: { style: { colors: '#6b7280', fontSize: '11px' } },
        },
        grid: {
            borderColor: '#21262d',
            strokeDashArray: 4,
        },
        tooltip: {
            theme: 'dark',
            style: { fontSize: '12px' },
        },
        legend: { show: false },
        dataLabels: { enabled: false },
    };

    const chart = new ApexCharts(document.querySelector('#engagementChart'), options);
    chart.render();
});
</script>
@endpush

@endsection