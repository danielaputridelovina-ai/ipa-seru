@extends('layout')@section('c')
<h1 class="text-3xl font-extrabold text-center my-4">🏆 Papan Juara</h1>
<div class="bg-white rounded-3xl shadow-xl p-4 space-y-2">
@forelse($rank as $r)<div class="pop flex items-center gap-4 rounded-2xl p-3 {{ $loop->first?'bg-yellow-200':($loop->index<3?'bg-sky-100':'bg-slate-50') }}">
<span class="text-3xl w-10 text-center">{{ ['🥇','🥈','🥉'][$loop->index] ?? $loop->iteration }}</span>
<span class="font-bold flex-1">{{ $r->user->name }}</span><span class="font-extrabold text-indigo-600">{{ $r->total }} poin</span></div>
@empty<p class="text-center">Belum ada juara. Jadilah yang pertama! 🎮</p>@endforelse</div>@endsection