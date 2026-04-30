@extends('layouts.panel')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.criteria.index') }}" class="text-sm text-purple-700 hover:text-purple-900">← Kriter listesi</a>
        <h1 class="text-2xl font-semibold mt-2">Yeni Kriter Ekle</h1>
    </div>

    <form method="POST" action="{{ route('admin.criteria.store') }}"
          class="bg-white border border-purple-200 rounded-xl p-6 max-w-xl space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Başlık</label>
            <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500"
                   placeholder="Örn. Yenilikçi Yön ve Özgünlük">
            @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama / Soru <span class="text-gray-400 font-normal">(opsiyonel)</span></label>
            <textarea name="description" rows="4"
                      class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500"
                      placeholder="Örn. Proje mevcut çözümlerden farklı, yenilikçi veya özgün bir yaklaşım sunuyor mu?">{{ old('description') }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Jüri bu metni puanlama ekranında soru olarak görür.</p>
            @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Kaydet
            </button>
            <a href="{{ route('admin.criteria.index') }}"
               class="text-sm text-gray-600 hover:text-gray-800">İptal</a>
        </div>
    </form>
@endsection
