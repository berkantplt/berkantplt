@extends('layouts.panel')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Yönetim Paneli</h1>
        <p class="text-sm text-gray-500 mt-1">Yarışmaya genel bakış.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Toplam Jüri</div>
            <div class="mt-2 text-3xl font-bold text-gray-800">{{ $juryCount }}</div>
        </div>
        <div class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Toplam Proje</div>
            <div class="mt-2 text-3xl font-bold text-gray-800">{{ $projectCount }}</div>
        </div>
        <div class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Verilen Puan</div>
            <div class="mt-2 text-3xl font-bold text-gray-800">{{ $scoreCount }}</div>
            <div class="text-xs text-gray-500 mt-1">/ {{ $expectedScores }} beklenen</div>
        </div>
        <div class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition">
            <div class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Tamamlanma</div>
            <div class="mt-2 text-3xl font-bold text-gray-800">%{{ $completionRate }}</div>
            <div class="mt-2 h-2 rounded-full bg-purple-100 overflow-hidden">
                <div class="h-full bg-purple-600" style="width: {{ $completionRate }}%"></div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('admin.juries.index') }}"
           class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition flex items-start justify-between">
            <div>
                <div class="font-semibold">Jürileri Yönet</div>
                <div class="text-sm text-gray-500 mt-1">Jüri ekle, düzenle veya çıkar.</div>
            </div>
            <span class="text-purple-600">→</span>
        </a>
        <a href="{{ route('admin.projects.index') }}"
           class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition flex items-start justify-between">
            <div>
                <div class="font-semibold">Projeleri Yönet</div>
                <div class="text-sm text-gray-500 mt-1">Yarışmadaki projeleri düzenle.</div>
            </div>
            <span class="text-purple-600">→</span>
        </a>
        <a href="{{ route('admin.results.index') }}"
           class="bg-white border border-purple-200 rounded-xl p-5 hover:shadow-lg transition flex items-start justify-between md:col-span-2">
            <div>
                <div class="font-semibold">Sonuçlar</div>
                <div class="text-sm text-gray-500 mt-1">Toplam puana göre sıralanmış proje sıralaması.</div>
            </div>
            <span class="text-purple-600">→</span>
        </a>
    </div>
@endsection
