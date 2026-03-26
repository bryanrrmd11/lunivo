@extends('layouts.app')
@section('title', 'Buat Post')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('posts.index') }}"
           class="p-2 rounded-lg text-gray-500 hover:text-white hover:bg-lunivo-dark-3 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-white font-semibold text-lg">Buat Post Baru</h2>
            <p class="text-gray-500 text-sm">Tulis konten dan jadwalkan publikasinya</p>
        </div>
    </div>

    <form method="POST" action="{{ route('posts.store') }}"
          enctype="multipart/form-data"
          x-data="postForm()"
          class="space-y-4">
        @csrf

        {{-- Platform & Account --}}
        <div class="card-lunivo p-5">
            <label class="block text-xs font-medium text-gray-400 mb-3">
                Pilih Akun Platform
            </label>

            @if($accounts->isEmpty())
                <div class="text-center py-6 bg-lunivo-dark-3/50 rounded-xl">
                    <p class="text-gray-500 text-sm">Belum ada akun terhubung</p>
                    <a href="{{ route('social-accounts.create') }}"
                       class="text-lunivo-green text-sm mt-1 inline-block hover:underline">
                        + Hubungkan akun dulu
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($accounts as $account)
                    <label class="cursor-pointer">
                        <input type="radio" name="social_account_id"
                               value="{{ $account->id }}"
                               x-model="selectedAccount"
                               class="sr-only"
                               {{ old('social_account_id') == $account->id ? 'checked' : '' }}>
                        <div class="p-3 rounded-xl border transition-all text-center"
                             :class="selectedAccount == '{{ $account->id }}'
                                ? 'border-lunivo-green bg-lunivo-green/10'
                                : 'border-lunivo-dark-3 hover:border-gray-500'">
                            <div class="text-lg mb-1">
                                @if($account->platform === 'instagram') 📸
                                @elseif($account->platform === 'twitter') 🐦
                                @elseif($account->platform === 'tiktok') 🎵
                                @elseif($account->platform === 'linkedin') 💼
                                @elseif($account->platform === 'facebook') 📘
                                @else 🌐 @endif
                            </div>
                            <p class="text-white text-xs font-medium truncate">{{ $account->account_name }}</p>
                            <p class="text-gray-500 text-xs capitalize">{{ $account->platform }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('social_account_id')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            @endif
        </div>

        {{-- Content --}}
        <div class="card-lunivo p-5">
            <div class="flex items-center justify-between mb-3">
                <label class="text-xs font-medium text-gray-400">Konten Post</label>
                <span class="text-xs text-gray-500">
                    <span x-text="content.length" class="text-white">0</span>/2200
                </span>
            </div>
            <textarea name="content"
                      x-model="content"
                      placeholder="Tulis kontenmu di sini... gunakan hook yang kuat di kalimat pertama! 🚀"
                      rows="5"
                      class="input-lunivo resize-none @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror

            {{-- Hashtags --}}
            <div class="mt-3">
                <label class="block text-xs font-medium text-gray-400 mb-1.5">
                    Hashtags <span class="text-gray-600">(opsional)</span>
                </label>
                <input type="text" name="hashtags"
                       value="{{ old('hashtags') }}"
                       placeholder="#digitalmarketing #lunivo #contentcreator"
                       class="input-lunivo text-lunivo-blue @error('hashtags') border-red-500 @enderror">
                @error('hashtags')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Media Upload --}}
        <div class="card-lunivo p-5">
            <label class="block text-xs font-medium text-gray-400 mb-3">
                Media <span class="text-gray-600">(opsional, maks. 4 file)</span>
            </label>

            <div class="border-2 border-dashed border-lunivo-dark-3 rounded-xl p-6 text-center
                        hover:border-lunivo-green/50 transition-colors cursor-pointer"
                 @click="$refs.mediaInput.click()">
                <svg class="w-8 h-8 text-gray-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500 text-sm">Klik untuk upload foto/video</p>
                <p class="text-gray-600 text-xs mt-1">JPG, PNG, GIF, MP4 — maks 20MB per file</p>
                <input type="file" name="media[]" x-ref="mediaInput"
                       multiple accept="image/*,video/mp4"
                       @change="previewMedia($event)"
                       class="hidden">
            </div>

            {{-- Preview --}}
            <div x-show="previews.length > 0"
                 class="grid grid-cols-4 gap-2 mt-3">
                <template x-for="(preview, index) in previews" :key="index">
                    <div class="relative aspect-square rounded-lg overflow-hidden bg-lunivo-dark-3">
                        <img :src="preview" class="w-full h-full object-cover">
                        <button type="button" @click="removePreview(index)"
                                class="absolute top-1 right-1 w-5 h-5 bg-black/60 rounded-full flex items-center justify-center text-white hover:bg-red-500/80 transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- Schedule --}}
        <div class="card-lunivo p-5">
            <label class="block text-xs font-medium text-gray-400 mb-3">Publikasi</label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="draft"
                           x-model="status" class="sr-only"
                           {{ old('status', 'draft') === 'draft' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border transition-all"
                         :class="status === 'draft'
                             ? 'border-gray-500 bg-gray-500/10'
                             : 'border-lunivo-dark-3 hover:border-gray-600'">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gray-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium">Simpan Draft</p>
                                <p class="text-gray-500 text-xs">Simpan dulu, publish nanti</p>
                            </div>
                        </div>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="status" value="scheduled"
                           x-model="status" class="sr-only"
                           {{ old('status') === 'scheduled' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border transition-all"
                         :class="status === 'scheduled'
                             ? 'border-lunivo-amber bg-lunivo-amber/10'
                             : 'border-lunivo-dark-3 hover:border-gray-600'">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-lunivo-amber/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-lunivo-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium">Jadwalkan</p>
                                <p class="text-gray-500 text-xs">Pilih waktu publikasi</p>
                            </div>
                        </div>
                    </div>
                </label>
            </div>

            {{-- Date Time Picker --}}
            <div x-show="status === 'scheduled'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 style="display:none;">
                <label class="block text-xs font-medium text-gray-400 mb-1.5">
                    Tanggal & Waktu Publikasi
                </label>
                <input type="datetime-local" name="scheduled_at"
                       value="{{ old('scheduled_at') }}"
                       min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}"
                       class="input-lunivo @error('scheduled_at') border-red-500 @enderror">
                @error('scheduled_at')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary flex items-center gap-2 px-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span x-text="status === 'scheduled' ? 'Jadwalkan Post' : 'Simpan Draft'">Simpan Draft</span>
            </button>
            <a href="{{ route('posts.index') }}" class="btn-ghost">Batal</a>
        </div>

    </form>
</div>

@push('scripts')
<script>
function postForm() {
    return {
        selectedAccount: '{{ old('social_account_id', '') }}',
        content: '{{ old('content', '') }}',
        status: '{{ old('status', 'draft') }}',
        previews: [],

        previewMedia(event) {
            const files = Array.from(event.target.files);
            this.previews = [];
            files.slice(0, 4).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => this.previews.push(e.target.result);
                    reader.readAsDataURL(file);
                } else {
                    this.previews.push('/images/video-placeholder.png');
                }
            });
        },

        removePreview(index) {
            this.previews.splice(index, 1);
        }
    }
}
</script>
@endpush

@endsection