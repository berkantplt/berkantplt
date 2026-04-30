@extends('layouts.panel')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-sm text-purple-700 hover:text-purple-900">← Proje listesi</a>
        <h1 class="text-2xl font-semibold mt-2">Excel / CSV ile Toplu Yükleme</h1>
        <p class="text-sm text-gray-500 mt-1">.xlsx, .xls veya .csv dosyaları kabul edilir.</p>
    </div>

    <div class="bg-white border border-purple-200 rounded-xl p-6 max-w-2xl mb-4">
        <h2 class="font-semibold text-gray-700 mb-2">Dosya Formatı</h2>
        <p class="text-sm text-gray-600 mb-3">
            İlk satır <strong>başlık satırı</strong> olmalı. Sütun adları küçük/büyük harf duyarsız ve esnektir:
        </p>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border border-purple-100">
                <thead class="bg-purple-50 text-purple-900">
                    <tr>
                        <th class="px-3 py-2 text-left font-semibold">Sütun</th>
                        <th class="px-3 py-2 text-left font-semibold">Kabul edilen başlıklar</th>
                        <th class="px-3 py-2 text-left font-semibold">Zorunlu?</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    <tr>
                        <td class="px-3 py-2 font-mono text-purple-700">poster_id</td>
                        <td class="px-3 py-2 text-gray-600">poster_id, kod, id, proje kodu</td>
                        <td class="px-3 py-2 text-gray-500">Hayır (boşsa otomatik atanır)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-purple-700">name</td>
                        <td class="px-3 py-2 text-gray-600">name, ad, başlık, proje adı, proje başlığı, düzenlenmiş son proje başlığı</td>
                        <td class="px-3 py-2 text-red-600 font-medium">Evet</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-purple-700">team_name</td>
                        <td class="px-3 py-2 text-gray-600">team_name, takım, takım adı, ekip</td>
                        <td class="px-3 py-2 text-gray-500">Hayır</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-purple-700">description</td>
                        <td class="px-3 py-2 text-gray-600">description, açıklama, detay</td>
                        <td class="px-3 py-2 text-gray-500">Hayır</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <a href="{{ route('admin.projects.import.template') }}"
           class="inline-block mt-3 text-sm text-purple-700 hover:text-purple-900 font-medium">
            ↓ Örnek CSV şablonunu indir
        </a>
    </div>

    <div class="bg-amber-50 border border-amber-300 text-amber-900 rounded-md px-4 py-3 mb-4 text-sm">
        <strong>Not:</strong>
        <ul class="list-disc list-inside mt-1 text-xs">
            <li>Sistemde aynı poster_id varsa o satır atlanır.</li>
            <li>poster_id boş bırakılırsa sıradaki müsait kod (örn. P{{ str_pad(\App\Models\Project::count() + 1, 3, '0', STR_PAD_LEFT) }}) atanır.</li>
            <li>Maksimum dosya boyutu 5 MB.</li>
        </ul>
    </div>

    <form method="POST" action="{{ route('admin.projects.import.store') }}" enctype="multipart/form-data"
          class="bg-white border border-purple-200 rounded-xl p-6 max-w-2xl space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Dosya Seç</label>
            <input type="file" name="file" required accept=".xlsx,.xls,.csv,.txt"
                   class="w-full text-sm rounded-md border-purple-200 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-purple-600 file:text-white hover:file:bg-purple-700 file:cursor-pointer">
            @error('file') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Yükle ve İçeri Aktar
            </button>
            <a href="{{ route('admin.projects.index') }}"
               class="text-sm text-gray-600 hover:text-gray-800">İptal</a>
        </div>
    </form>
@endsection
