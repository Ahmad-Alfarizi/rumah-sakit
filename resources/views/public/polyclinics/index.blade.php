@extends('layouts.public')
@section('title', 'Pelayanan')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Daftar Poliklinik</h1>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($polyclinics as $p)
            <a href="{{ route('polyclinics.show', $p) }}" class="bg-white rounded-xl p-6 shadow-sm border">
                <h2 class="font-semibold text-teal-700 mb-2">{{ $p->name }}</h2>
                <p class="text-sm text-slate-600">{{ Str::limit($p->description, 120) }}</p>
            </a>
        @endforeach
    </div>
    <div class="mt-6">{{ $polyclinics->links() }}</div>
</div>
@endsection