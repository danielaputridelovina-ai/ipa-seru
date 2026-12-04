@extends('layout')@section('c')
<h1 class="text-3xl font-extrabold my-4">Halo, {{ auth()->user()->name }}! 👋 Pilih petualanganmu</h1>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
@foreach($materis as $m)@php $c=['from-sky-400 to-blue-500','from-pink-400 to-rose-500','from-amber-400 to-orange-500','from-emerald-400 to-teal-500','from-violet-400 to-purple-500'][$loop->index%5]@endphp
<div class="pop rounded-3xl shadow-lg bg-gradient-to-br {{ $c }} text-white p-5">
<div class="text-6xl fl">{{ $m->emoji }}</div><div class="text-xs opacity-80 mt-2">BAB {{ $m->bab }}</div><h2 class="font-extrabold text-lg">{{ $m->judul }}</h2>
<p class="text-sm my-2">{{ $m->soals_count }} soal @isset($done[$m->id]) · ⭐ nilai terbaik {{ $done[$m->id] }} @endisset</p>
<div class="flex gap-2"><a href="/materi/{{ $m->id }}" class="bg-white text-slate-800 rounded-full px-4 py-1 font-bold">📖 Belajar</a>
<a href="/kuis/{{ $m->id }}" class="bg-yellow-300 text-slate-800 rounded-full px-4 py-1 font-bold">🎮 Kuis</a></div></div>@endforeach</div>@endsection