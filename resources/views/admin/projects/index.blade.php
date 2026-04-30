@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Proje Yönetimi</h1>
            <p class="text-sm text-gray-500 mt-1">Toplam {{ $projects->count() }} proje kayıtlı.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.projects.import') }}"
               class="bg-white border border-purple-300 hover:bg-purple-50 text-purple-700 px-4 py-2 rounded-md text-sm font-medium">
                ↑ Toplu Yükle
            </a>
            <a href="{{ route('admin.projects.create') }}"
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                + Yeni Proje
            </a>
        </div>
    </div>

    <div class="bg-white border border-purple-200 rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-purple-100">
            <thead class="bg-purple-100 text-purple-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide w-24">Kod</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Proje</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Takım</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Açıklama</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-purple-50">
                @forelse ($projects as $project)
                    <tr class="hover:bg-purple-50">
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs font-semibold bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $project->poster_id }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm font-medium">{{ $project->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $project->team_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 max-w-md">
                            {{ $project->description ? \Illuminate\Support\Str::limit($project->description, 90) : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm whitespace-nowrap">
                            <a href="{{ route('admin.projects.edit', $project) }}"
                               class="text-purple-700 hover:text-purple-900 font-medium">Düzenle</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                                  class="inline" onsubmit="return confirm('Bu projeyi silmek istediğinize emin misiniz? İlgili puanlar da silinecek.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-600 hover:text-red-800 font-medium">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">
                            Henüz proje eklenmedi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
