@extends('layouts.panel')

@php
    $criteriaCount = \App\Models\Criterion::count();
    $maxPerEvaluation = $criteriaCount * 5;
@endphp

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Sonuçlar</h1>
        <p class="text-sm text-gray-500 mt-1">
            Sıralama: önce ortalama, eşitlikte toplam, sonra jüri sayısı.
        </p>
    </div>

    <div class="bg-white border border-purple-200 rounded-xl overflow-x-auto">
        <table class="min-w-full divide-y divide-purple-100">
            <thead class="bg-purple-100 text-purple-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide w-16">Sıra</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide w-24">Kod</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Proje</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Takım</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">Ortalama</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">Toplam</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">Jüri</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">Detay</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-purple-50">
                @forelse ($projects as $i => $project)
                    @php
                        $rank = $i + 1;
                        $rankClass = match ($rank) {
                            1 => 'bg-yellow-50 border-l-4 border-yellow-400',
                            2 => 'bg-gray-50 border-l-4 border-gray-400',
                            3 => 'bg-orange-50 border-l-4 border-orange-400',
                            default => 'hover:bg-purple-50',
                        };
                        $badgeClass = match ($rank) {
                            1 => 'bg-yellow-400 text-white',
                            2 => 'bg-gray-400 text-white',
                            3 => 'bg-orange-400 text-white',
                            default => 'bg-purple-100 text-purple-800',
                        };
                    @endphp
                    <tr class="{{ $rankClass }}">
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-sm font-bold {{ $badgeClass }}">
                                {{ $rank }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs font-semibold bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $project->poster_id }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold">{{ $project->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $project->team_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-purple-700">{{ number_format($project->averageScore(), 2) }} <span class="text-xs text-gray-500 font-normal">/ 5</span></td>
                        <td class="px-4 py-3 text-right text-sm">{{ $project->totalScore() }} <span class="text-xs text-gray-500">/ {{ $project->juryCount() ? $maxPerEvaluation * $project->juryCount() : $maxPerEvaluation }}</span></td>
                        <td class="px-4 py-3 text-right text-sm">{{ $project->juryCount() }}</td>
                        <td class="px-4 py-3 text-right text-sm">
                            <a href="{{ route('admin.results.show', $project) }}"
                               class="text-purple-700 hover:text-purple-900 font-medium">Detay →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm text-gray-500">
                            Henüz proje veya değerlendirme yok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
