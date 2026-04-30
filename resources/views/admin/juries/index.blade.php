@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Jüri Yönetimi</h1>
            <p class="text-sm text-gray-500 mt-1">Toplam {{ $juries->count() }} jüri kayıtlı.</p>
        </div>
        <a href="{{ route('admin.juries.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            + Yeni Jüri
        </a>
    </div>

    <div class="bg-white border border-purple-200 rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-purple-100">
            <thead class="bg-purple-100 text-purple-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Ad Soyad</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">E-posta</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Eklendi</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-purple-50">
                @forelse ($juries as $jury)
                    <tr class="hover:bg-purple-50">
                        <td class="px-4 py-3 text-sm font-medium">{{ $jury->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $jury->email }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $jury->created_at->format('d.m.Y') }}</td>
                        <td class="px-4 py-3 text-right text-sm">
                            <a href="{{ route('admin.juries.edit', $jury) }}"
                               class="text-purple-700 hover:text-purple-900 font-medium">Düzenle</a>
                            <form method="POST" action="{{ route('admin.juries.destroy', $jury) }}"
                                  class="inline" onsubmit="return confirm('Bu jüriyi silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-600 hover:text-red-800 font-medium">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-sm text-gray-500">
                            Henüz jüri eklenmedi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
