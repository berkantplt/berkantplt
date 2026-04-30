@extends('layouts.panel')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-sm text-purple-700 hover:text-purple-900">← Proje listesi</a>
        <h1 class="text-2xl font-semibold mt-2">Yeni Proje Ekle</h1>
    </div>

    <form method="POST" action="{{ route('admin.projects.store') }}"
          class="bg-white border border-purple-200 rounded-xl p-6 max-w-xl space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Poster Kodu</label>
            <input type="text" name="poster_id" value="{{ old('poster_id') }}"
                   placeholder="{{ $suggestedPosterId }}"
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500 font-mono">
            <p class="text-xs text-gray-500 mt-1">Boş bırakırsanız <span class="font-mono text-purple-700">{{ $suggestedPosterId }}</span> otomatik atanır.</p>
            @error('poster_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Proje Adı</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500">
            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Takım Adı <span class="text-gray-400 font-normal">(opsiyonel)</span></label>
            <input type="text" name="team_name" value="{{ old('team_name') }}"
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500">
            @error('team_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama <span class="text-gray-400 font-normal">(opsiyonel)</span></label>
            <textarea name="description" rows="5"
                      class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Kaydet
            </button>
            <a href="{{ route('admin.projects.index') }}"
               class="text-sm text-gray-600 hover:text-gray-800">İptal</a>
        </div>
    </form>
@endsection
