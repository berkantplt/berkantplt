@extends('layouts.panel')

@php $scale = \App\Models\Criterion::SCALE; @endphp

@section('content')
    <div class="mb-6">
        <a href="{{ route('jury.projects.index') }}" class="text-sm text-purple-700 hover:text-purple-900">← Projeler</a>
        <div class="flex items-center gap-3 mt-2 flex-wrap">
            <span class="font-mono text-sm font-semibold bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $project->poster_id }}</span>
            <h1 class="text-2xl font-semibold">{{ $project->name }}</h1>
        </div>
        @if ($project->team_name)
            <p class="text-sm text-purple-700 font-medium mt-1">{{ $project->team_name }}</p>
        @endif
    </div>

    @if ($project->description)
        <div class="bg-white border border-purple-200 rounded-xl p-6 mb-6">
            <h2 class="font-semibold text-gray-700 mb-2">Açıklama</h2>
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $project->description }}</p>
        </div>
    @endif

    {{-- Puanlama ölçeği --}}
    <div class="bg-purple-100 border border-purple-200 rounded-xl p-4 mb-6 text-sm">
        <div class="font-semibold text-purple-900 mb-2">Puanlama Ölçeği (1–5)</div>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
            @foreach ($scale as $value => $label)
                <div class="flex items-center gap-2">
                    <span class="inline-flex w-7 h-7 rounded-full bg-purple-600 text-white items-center justify-center font-bold text-xs">{{ $value }}</span>
                    <span class="text-xs text-purple-900">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @if ($criteria->isEmpty())
        <div class="bg-amber-50 border border-amber-300 text-amber-900 rounded-xl p-4 text-sm">
            Henüz değerlendirme kriteri tanımlanmamış. Yöneticiyle iletişime geç.
        </div>
    @elseif ($existing)
        {{-- Kilitli görünüm --}}
        <div class="bg-green-50 border border-green-300 text-green-900 rounded-xl p-4 mb-6 text-sm">
            <strong>Bu projeyi daha önce değerlendirdiniz.</strong> Aynı proje için tekrar puan veremezsiniz.
        </div>

        @php $byCriterion = $existing->scores->keyBy('criterion_id'); @endphp

        <div class="bg-white border border-purple-200 rounded-xl p-6 max-w-3xl space-y-4">
            @foreach ($criteria as $i => $criterion)
                <div class="flex items-start justify-between gap-4 border-b border-purple-50 pb-4 last:border-0 last:pb-0">
                    <div class="flex-1">
                        <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Kriter {{ $i + 1 }}</div>
                        <div class="text-sm font-medium text-gray-800 mt-1">{{ $criterion->title }}</div>
                        @if ($criterion->description)
                            <div class="text-xs text-gray-500 mt-1 whitespace-pre-line">{{ $criterion->description }}</div>
                        @endif
                    </div>
                    <div class="text-2xl font-bold text-purple-700 w-16 text-center">
                        {{ $byCriterion[$criterion->id]->score ?? '—' }}
                    </div>
                </div>
            @endforeach

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-purple-200">
                <div>
                    <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Toplam</div>
                    <div class="text-2xl font-bold">{{ $existing->total_score }} / {{ $criteria->count() * 5 }}</div>
                </div>
                <div>
                    <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Ortalama</div>
                    <div class="text-2xl font-bold">{{ $existing->average_score }} / 5</div>
                </div>
            </div>

            @if ($existing->comment)
                <div class="pt-4 border-t border-purple-200">
                    <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide mb-1">Yorumunuz</div>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $existing->comment }}</p>
                </div>
            @endif

            <div class="text-xs text-gray-500 pt-2">
                Değerlendirme zamanı: {{ $existing->created_at->format('d.m.Y H:i') }}
            </div>
        </div>
    @else
        @php
            $alpineInit = collect($criteria)
                ->mapWithKeys(fn ($c) => ["c{$c->id}" => (int) old("scores.{$c->id}", 0)])
                ->merge([
                    'get total() { return ' . $criteria->map(fn($c) => "this.c{$c->id}")->implode(' + ') . '; }',
                    'get count() { return ' . $criteria->count() . '; }',
                    'get avg() { return this.total ? (this.total / this.count).toFixed(2) : "0.00"; }',
                    'get filled() { return [' . $criteria->map(fn($c) => "this.c{$c->id}")->implode(',') . '].every(v => v > 0); }',
                ]);
        @endphp

        <form method="POST" action="{{ route('jury.projects.score.store', $project) }}"
              class="bg-white border border-purple-200 rounded-xl p-6 max-w-3xl space-y-5"
              x-data="{
                  @foreach ($criteria as $c)
                  c{{ $c->id }}: {{ (int) old('scores.' . $c->id, 0) }},
                  @endforeach
                  get total() { return {{ $criteria->map(fn($c) => "this.c{$c->id}")->implode(' + ') ?: '0' }}; },
                  get count() { return {{ $criteria->count() }}; },
                  get avg() { return this.total ? (this.total / this.count).toFixed(2) : '0.00'; },
                  get filled() { return [{{ $criteria->map(fn($c) => "this.c{$c->id}")->implode(',') }}].every(v => v > 0); }
              }">
            @csrf

            @foreach ($criteria as $i => $criterion)
                <div class="border-b border-purple-50 pb-5 last:border-0 last:pb-0">
                    <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Kriter {{ $i + 1 }}</div>
                    <label class="block text-sm font-medium text-gray-800 mt-1 mb-1">{{ $criterion->title }}</label>
                    @if ($criterion->description)
                        <p class="text-xs text-gray-500 mb-3 whitespace-pre-line">{{ $criterion->description }}</p>
                    @endif

                    <div class="flex flex-wrap gap-2 mt-2">
                        @for ($v = 1; $v <= 5; $v++)
                            <label class="cursor-pointer">
                                <input type="radio" name="scores[{{ $criterion->id }}]" value="{{ $v }}"
                                       x-model.number="c{{ $criterion->id }}"
                                       {{ old("scores.{$criterion->id}") == $v ? 'checked' : '' }}
                                       class="peer sr-only">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg border-2 border-purple-200 bg-white text-lg font-bold text-gray-700 hover:border-purple-400 peer-checked:bg-purple-600 peer-checked:border-purple-600 peer-checked:text-white transition">
                                    {{ $v }}
                                </span>
                            </label>
                        @endfor
                    </div>
                    @error("scores.{$criterion->id}") <p class="text-red-600 text-xs mt-2">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div>
                <label class="block text-sm font-medium text-gray-800 mb-1">Yorum (opsiyonel)</label>
                <textarea name="comment" rows="3" maxlength="1000"
                          class="w-full rounded-md border-purple-200 focus:ring-purple-500 focus:border-purple-500 text-sm"
                          placeholder="Kısa açıklama / geri bildirim...">{{ old('comment') }}</textarea>
                @error('comment') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-purple-200">
                <div>
                    <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Toplam</div>
                    <div class="text-2xl font-bold"><span x-text="total"></span> / {{ $criteria->count() * 5 }}</div>
                </div>
                <div>
                    <div class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Ortalama</div>
                    <div class="text-2xl font-bold"><span x-text="avg"></span> / 5</div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        :disabled="!filled"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-md text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                    Değerlendirmeyi Kaydet
                </button>
                <a href="{{ route('jury.projects.index') }}"
                   class="text-sm text-gray-600 hover:text-gray-800">İptal</a>
                <span class="text-xs text-gray-500 ml-auto">Gönderim sonrası değiştirilemez.</span>
            </div>
        </form>
    @endif
@endsection
