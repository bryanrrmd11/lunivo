@extends('layouts.app')
@section('title', 'Edit Post')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('posts.index') }}"
           class="p-2 rounded-lg text-gray-500 hover:text-white hover:bg-lunivo-dark-3 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-white font-semibold text-lg">Edit Post</h2>
            <p class="text-gray-500 text-sm">Ubah konten atau jadwal post</p>
        </div>
    </div>

    <form method="POST" action="{{ route('posts.update', $post) }}"
          x-data="{ status: '{{ old('status', $post->status) }}',
                    content: `{{ old('content', $post->content) }}` }"
          class="space-y-4">
        @csrf @method('PUT')

        {{-- Account --}}
        <div class="card-lunivo p-5">
            <label class="block text-xs font-medium text-gray-400 mb-3">Akun Platform</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach($accounts as $account)
                <label class="cursor-pointer">
                    <input type="radio" name="social_account_id"
                           value="{{ $account->id }}"
                           class="sr-only"
                           {{ (old('social_account_id', $post->social_account_id) == $account->id) ? 'checked' : '' }}>
                    <div class="p-3 rounded-xl border text-center transition-all
                        {{ (old('social_account_id', $post->social_account_id) == $account->id)
                            ? 'border-lunivo-green bg-lunivo-green/10'
                            : 'border-lunivo-dark-3 hover:border-gray-500' }}">
                        <p class="text-white text-xs font-medium truncate">{{ $account->account_name }}</p>
                        <p class="text-gray-500 text-xs capitalize">{{ $account->platform }}</p>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Content --}}
        <div class="card-lunivo p-5">
            <div class="flex items-center justify-between mb-3">
                <label class="text-xs font-medium text-gray-400">Konten</label>
                <span class="text-xs text-gray-500">
                    <span x-text="content.length">0</span>/2200
                </span>
            </div>
            <textarea name="content" x-model="content" rows="5"
                      class="input-lunivo resize-none">{{ old('content', $post->content) }}</textarea>

            <div class="mt-3">
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Hashtags</label>
                <input type="text" name="hashtags"
                       value="{{ old('hashtags', $post->hashtags) }}"
                       class="input-lunivo text-lunivo-blue">
            </div>
        </div>

        {{-- Schedule --}}
        <div class="card-lunivo p-5">
            <label class="block text-xs font-medium text-gray-400 mb-3">Status Publikasi</label>
            <div class="grid grid-cols-2 gap-3 mb-4">
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="draft" x-model="status" class="sr-only">
                    <div class="p-4 rounded-xl border transition-all"
                         :class="status === 'draft' ? 'border-gray-500 bg-gray-500/10' : 'border-lunivo-dark-3'">
                        <p class="text-white text-sm font-medium">Draft</p>
                        <p class="text-gray-500 text-xs">Simpan tanpa jadwal</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="scheduled" x-model="status" class="sr-only">
                    <div class="p-4 rounded-xl border transition-all"
                         :class="status === 'scheduled' ? 'border-lunivo-amber bg-lunivo-amber/10' : 'border-lunivo-dark-3'">
                        <p class="text-white text-sm font-medium">Scheduled</p>
                        <p class="text-gray-500 text-xs">Pilih waktu publikasi</p>
                    </div>
                </label>
            </div>
            <div x-show="status === 'scheduled'" style="display:none;">
                <input type="datetime-local" name="scheduled_at"
                       value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}"
                       min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}"
                       class="input-lunivo">
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>
            <a href="{{ route('posts.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection