@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Kriterler</h1>
            <p class="text-sm text-gray-500 mt-1">Jürilerin puanlama yaparken cevaplayacağı kriter/sorular.</p>
        </div>
        <a href="{{ route('admin.criteria.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            + Yeni Kriter
        </a>
    </div>

    @if ($evaluationCount > 0)
        <div class="bg-amber-50 border border-amber-300 text-amber-900 rounded-md px-4 py-3 mb-4 text-sm">
            <strong>Dikkat:</strong> Sistemde {{ $evaluationCount }} değerlendirme zaten kayıtlı.
            <ul class="list-disc list-inside mt-1 text-xs">
                <li>Yeni kriter eklersen mevcut değerlendirmeler bu kriter için <strong>eksik</strong> kalır.</li>
                <li>Bir kriter silinirse o kriterin puanları silinir ve toplam/ortalama yeniden hesaplanır.</li>
            </ul>
        </div>
    @endif

    <div class="bg-white border border-purple-200 rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-purple-100">
            <thead class="bg-purple-100 text-purple-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide w-16">#</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Başlık</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">Açıklama / Soru</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-purple-50">
                @forelse ($criteria as $i => $criterion)
                    <tr class="hover:bg-purple-50">
                        <td class="px-4 py-3 text-sm font-mono text-purple-700">K{{ $i + 1 }}</td>
                        <td class="px-4 py-3 text-sm font-medium">{{ $criterion->title }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-xl">
                            {{ $criterion->description ? \Illuminate\Support\Str::limit($criterion->description, 120) : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm whitespace-nowrap">
                            <a href="{{ route('admin.criteria.edit', $criterion) }}"
                               class="text-purple-700 hover:text-purple-900 font-medium">Düzenle</a>
                            <form method="POST" action="{{ route('admin.criteria.destroy', $criterion) }}"
                                  class="inline" onsubmit="return confirm('Bu kriteri silmek istediğine emin misin? İlgili tüm jüri puanları da silinir ve toplamlar yeniden hesaplanır.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-600 hover:text-red-800 font-medium">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-sm text-gray-500">
                            Henüz kriter eklenmedi. Jürilerin puanlama yapabilmesi için en az 1 kriter ekle.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
