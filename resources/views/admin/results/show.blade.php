@extends('layouts.panel')

@php
    $criteria = \App\Models\Criterion::orderBy('id')->get();
    $maxTotal = $criteria->count() * 5;
@endphp

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.results.index') }}" class="text-sm text-purple-700 hover:text-purple-900">← Sonuçlar</a>
        <div class="flex items-center gap-3 mt-2">
            <span class="font-mono text-sm font-semibold bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $project->poster_id }}</span>
            <h1 class="text-2xl font-semibold">{{ $project->name }}</h1>
        </div>
        @if ($project->team_name)
            <p class="text-sm text-gray-500 mt-1">{{ $project->team_name }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-purple-200 rounded-xl p-5">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Ortalama</div>
            <div class="mt-2 text-3xl font-bold">{{ number_format($project->averageScore(), 2) }} <span class="text-base text-gray-500 font-normal">/ 5</span></div>
        </div>
        <div class="bg-white border border-purple-200 rounded-xl p-5">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Toplam Puan</div>
            <div class="mt-2 text-3xl font-bold">{{ $project->totalScore() }}</div>
            <div class="text-xs text-gray-500 mt-1">/ {{ $project->juryCount() ? $maxTotal * $project->juryCount() : $maxTotal }} maks</div>
        </div>
        <div class="bg-white border border-purple-200 rounded-xl p-5">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Değerlendiren Jüri</div>
            <div class="mt-2 text-3xl font-bold">{{ $project->juryCount() }}</div>
        </div>
    </div>

    @if ($project->description)
        <div class="bg-white border border-purple-200 rounded-xl p-6 mb-6">
            <h2 class="font-semibold text-gray-700 mb-2">Açıklama</h2>
            <p class="text-sm text-gray-600 whitespace-pre-line">{{ $project->description }}</p>
        </div>
    @endif

    <div class="bg-white border border-purple-200 rounded-xl overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-purple-100">
            <h2 class="font-semibold">Jüri Değerlendirmeleri</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-purple-50 text-purple-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Jüri</th>
                        @foreach ($criteria as $i => $criterion)
                            <th class="px-2 py-3 text-center text-xs font-semibold uppercase tracking-wide" title="{{ $criterion->title }}">K{{ $i + 1 }}</th>
                        @endforeach
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">Toplam</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">Ortalama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Tarih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse ($project->evaluations as $eval)
                        @php $byCriterion = $eval->scores->keyBy('criterion_id'); @endphp
                        <tr class="hover:bg-purple-50">
                            <td class="px-4 py-3 text-sm font-medium">
                                {{ $eval->jury->name }}
                                <div class="text-xs text-gray-500 font-normal">{{ $eval->jury->email }}</div>
                            </td>
                            @foreach ($criteria as $criterion)
                                <td class="px-2 py-3 text-center text-sm">
                                    {{ $byCriterion[$criterion->id]->score ?? '—' }}
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-right text-sm font-bold text-purple-700">{{ $eval->total_score }} / {{ $maxTotal }}</td>
                            <td class="px-4 py-3 text-right text-sm">{{ $eval->average_score }} / 5</td>
                            <td class="px-4 py-3 text-left text-xs text-gray-500">{{ $eval->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 4 + $criteria->count() }}" class="px-4 py-8 text-center text-sm text-gray-500">
                                Bu projeye henüz değerlendirme yapılmadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($criteria->isNotEmpty())
            <div class="px-6 py-3 bg-purple-50 text-xs text-gray-600 border-t border-purple-100 flex flex-wrap gap-x-4">
                @foreach ($criteria as $i => $criterion)
                    <span><strong class="text-purple-800">K{{ $i + 1 }}:</strong> {{ $criterion->title }}</span>
                @endforeach
            </div>
        @endif
    </div>

    @php $withComments = $project->evaluations->filter(fn ($e) => filled($e->comment)); @endphp
    @if ($withComments->isNotEmpty())
        <div class="bg-white border border-purple-200 rounded-xl p-6">
            <h2 class="font-semibold mb-3">Jüri Yorumları</h2>
            <div class="space-y-3">
                @foreach ($withComments as $eval)
                    <div class="border-l-4 border-purple-300 bg-purple-50 px-4 py-3 rounded-r-md">
                        <div class="text-xs text-purple-700 font-semibold mb-1">{{ $eval->jury->name }}</div>
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $eval->comment }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
