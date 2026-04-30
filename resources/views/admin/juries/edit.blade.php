@extends('layouts.panel')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.juries.index') }}" class="text-sm text-purple-700 hover:text-purple-900">← Jüri listesi</a>
        <h1 class="text-2xl font-semibold mt-2">Jüriyi Düzenle</h1>
    </div>

    <form method="POST" action="{{ route('admin.juries.update', $jury) }}"
          class="bg-white border border-purple-200 rounded-xl p-6 max-w-xl space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ad Soyad</label>
            <input type="text" name="name" value="{{ old('name', $jury->name) }}" required
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500">
            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">E-posta</label>
            <input type="email" name="email" value="{{ old('email', $jury->email) }}" required
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500">
            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Yeni Şifre</label>
            <input type="password" name="password" minlength="6"
                   class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500">
            <p class="text-xs text-gray-500 mt-1">Şifreyi değiştirmek istemiyorsanız boş bırakın.</p>
            @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Güncelle
            </button>
            <a href="{{ route('admin.juries.index') }}"
               class="text-sm text-gray-600 hover:text-gray-800">İptal</a>
        </div>
    </form>
@endsection
