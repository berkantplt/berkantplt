@extends('layouts.panel')

@php
    $total = $projects->count();
    $evaluated = $projects->filter(fn ($p) => (bool) $p->my_evaluation)->count();
    $pending = $total - $evaluated;
    $criteriaCount = \App\Models\Criterion::count();
    $maxTotal = $criteriaCount * 5;
@endphp

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Projeler</h1>
        <p class="text-sm text-gray-500 mt-1">
            Her projeyi 5 kriter üzerinden 1-5 arasında puanlayın. Bir projeyi yalnızca bir kez değerlendirebilirsiniz.
        </p>
    </div>

    {{-- Özet rozetleri --}}
    <div class="grid grid-cols-3 gap-3 mb-5">
        <div class="bg-white border border-purple-200 rounded-lg p-3 text-center">
            <div class="text-xs text-gray-500">Toplam</div>
            <div class="text-xl font-bold text-purple-700">{{ $total }}</div>
        </div>
        <div class="bg-white border border-purple-200 rounded-lg p-3 text-center">
            <div class="text-xs text-gray-500">Değerlendirildi</div>
            <div class="text-xl font-bold text-green-600">{{ $evaluated }}</div>
        </div>
        <div class="bg-white border border-purple-200 rounded-lg p-3 text-center">
            <div class="text-xs text-gray-500">Bekleyen</div>
            <div class="text-xl font-bold text-purple-700">{{ $pending }}</div>
        </div>
    </div>

    @if ($projects->isEmpty())
        <div class="bg-white border border-purple-200 rounded-xl p-10 text-center text-gray-500">
            Henüz değerlendirilecek bir proje yok.
        </div>
    @else
        <div x-data="{ q: '', filter: 'all', visible: {{ $total }} }"
             x-init="$nextTick(() => visible = document.querySelectorAll('[data-card]:not([style*=&quot;display: none&quot;])').length)">

            {{-- Arama + filtre çubuğu --}}
            <div class="bg-white border border-purple-200 rounded-xl p-4 mb-5 sticky top-2 z-10 shadow-sm">
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1 relative">
                        <input type="text" x-model="q"
                               @input="$nextTick(() => visible = document.querySelectorAll('[data-card]:not([style*=&quot;display: none&quot;])').length)"
                               placeholder="Kod, proje adı veya takım ara... (örn. P012)"
                               class="w-full pl-10 pr-10 rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500 text-sm">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <button type="button" x-show="q" x-cloak
                                @click="q=''; $nextTick(() => visible = document.querySelectorAll('[data-card]:not([style*=&quot;display: none&quot;])').length)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-purple-400 hover:text-purple-700">✕</button>
                    </div>
                    <div class="flex gap-1 bg-purple-50 p-1 rounded-md">
                        <button type="button" @click="filter='all'; $nextTick(() => visible = document.querySelectorAll('[data-card]:not([style*=&quot;display: none&quot;])').length)"
                                :class="filter==='all' ? 'bg-purple-600 text-white' : 'text-purple-700 hover:bg-purple-100'"
                                class="px-3 py-1.5 rounded text-xs font-medium">Tümü</button>
                        <button type="button" @click="filter='pending'; $nextTick(() => visible = document.querySelectorAll('[data-card]:not([style*=&quot;display: none&quot;])').length)"
                                :class="filter==='pending' ? 'bg-purple-600 text-white' : 'text-purple-700 hover:bg-purple-100'"
                                class="px-3 py-1.5 rounded text-xs font-medium">Bekleyen</button>
                        <button type="button" @click="filter='done'; $nextTick(() => visible = document.querySelectorAll('[data-card]:not([style*=&quot;display: none&quot;])').length)"
                                :class="filter==='done' ? 'bg-purple-600 text-white' : 'text-purple-700 hover:bg-purple-100'"
                                class="px-3 py-1.5 rounded text-xs font-medium">Değerlendirilen</button>
                    </div>
                </div>
                <div class="text-xs text-gray-500 mt-2" x-show="q || filter !== 'all'">
                    <span x-text="visible"></span> proje gösteriliyor
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($projects as $project)
                    @php
                        $evaluated = (bool) $project->my_evaluation;
                        $haystack = mb_strtolower($project->poster_id . ' ' . $project->name . ' ' . $project->team_name);
                        $status = $evaluated ? 'done' : 'pending';
                    @endphp
                    <div data-card
                         data-search="{{ $haystack }}"
                         data-status="{{ $status }}"
                         x-show="(!q || $el.dataset.search.includes(q.toLowerCase().trim()))
                                 && (filter==='all' || $el.dataset.status===filter)"
                         class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition flex flex-col">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="font-mono text-xs font-semibold bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $project->poster_id }}</span>
                            @if ($evaluated)
                                <span class="text-xs font-medium bg-green-100 text-green-700 px-2 py-1 rounded ml-auto whitespace-nowrap">
                                    Değerlendirildi ✓
                                </span>
                            @else
                                <span class="text-xs font-medium bg-purple-100 text-purple-700 px-2 py-1 rounded ml-auto whitespace-nowrap">
                                    Bekliyor
                                </span>
                            @endif
                        </div>

                        <h3 class="font-semibold text-gray-800 mb-1">{{ $project->name }}</h3>
                        @if ($project->team_name)
                            <div class="text-xs text-purple-700 font-medium mb-2">{{ $project->team_name }}</div>
                        @endif
                        @if ($project->description)
                            <p class="text-sm text-gray-600 mb-4 flex-1">
                                {{ \Illuminate\Support\Str::limit($project->description, 140) }}
                            </p>
                        @else
                            <div class="flex-1"></div>
                        @endif

                        @if ($evaluated)
                            <div class="grid grid-cols-2 gap-2 text-sm mb-3 pt-3 border-t border-purple-50">
                                <div>
                                    <div class="text-xs text-gray-500">Toplam</div>
                                    <div class="font-bold text-purple-700">{{ $project->my_evaluation->total_score }} / {{ $maxTotal }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500">Ortalama</div>
                                    <div class="font-bold text-purple-700">{{ $project->my_evaluation->average_score }} / 5</div>
                                </div>
                            </div>
                        @endif

                        <a href="{{ route('jury.projects.score', $project) }}"
                           class="{{ $evaluated ? 'bg-purple-100 hover:bg-purple-200 text-purple-800' : 'bg-purple-600 hover:bg-purple-700 text-white' }} text-center px-4 py-2 rounded-md text-sm font-medium">
                            {{ $evaluated ? 'Değerlendirmeyi Görüntüle' : 'Değerlendir' }}
                        </a>
                    </div>
                @endforeach
            </div>

            <div x-show="visible === 0" x-cloak
                 class="bg-white border border-purple-200 rounded-xl p-10 text-center text-gray-500 mt-4">
                Aramanızla eşleşen proje bulunamadı.
            </div>
        </div>
    @endif

    <style>[x-cloak] { display: none !important; }</style>
@endsection
