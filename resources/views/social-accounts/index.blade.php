@extends('layouts.app')
@section('title', 'Social Accounts')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-white font-semibold text-lg">Social Accounts</h2>
        <p class="text-gray-500 text-sm mt-0.5">Kelola akun sosial media kamu</p>
    </div>
    <a href="{{ route('social-accounts.create') }}" class="btn-primary flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Connect Akun
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($accounts as $account)
    <div class="card-lunivo p-5">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center
                @if($account->platform === 'instagram') bg-pink-500/10
                @elseif($account->platform === 'twitter') bg-sky-500/10
                @elseif($account->platform === 'tiktok') bg-lunivo-green/10
                @else bg-lunivo-blue/10 @endif">
                <span class="text-lg">{{ $account->platform_icon }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-medium truncate">{{ $account->account_name }}</p>
                <p class="text-gray-500 text-xs capitalize">{{ $account->platform }}</p>
            </div>
            <span class="badge badge-green">Active</span>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-lunivo-dark-3/50 rounded-lg p-3">
                <p class="text-gray-500 text-xs mb-1">Followers</p>
                <p class="text-white text-sm font-semibold">
                    {{ $account->followers_count >= 1000
                        ? number_format($account->followers_count / 1000, 1) . 'K'
                        : number_format($account->followers_count) }}
                </p>
            </div>
            <div class="bg-lunivo-dark-3/50 rounded-lg p-3">
                <p class="text-gray-500 text-xs mb-1">Posts</p>
                <p class="text-white text-sm font-semibold">
                    {{ $account->posts()->count() }}
                </p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 card-lunivo">
        <div class="w-12 h-12 rounded-xl bg-lunivo-dark-3 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
            </svg>
        </div>
        <p class="text-gray-500 text-sm">Belum ada akun terhubung</p>
        <a href="{{ route('social-accounts.create') }}" class="text-lunivo-green text-sm mt-2 inline-block hover:underline">
            + Connect akun pertama
        </a>
    </div>
    @endforelse
</div>
@endsection