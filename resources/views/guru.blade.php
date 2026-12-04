@extends('layout')@section('c')
<h1 class="text-3xl font-extrabold my-4">🧑‍🏫 Panel Guru</h1>
<div class="grid md:grid-cols-2 gap-5">
<form method="post" action="/guru/materi" class="bg-white rounded-3xl shadow p-5 space-y-2">@csrf<h2 class="font-bold text-xl">➕ Tambah Materi</h2>
<div class="flex gap-2"><input name="bab" type="number" placeholder="Bab" class="border rounded-xl p-2 w-20" required><input name="emoji" placeholder="Emoji" class="border rounded-xl p-2 w-20"><input name="judul" placeholder="Judul" class="border rounded-xl p-2 flex-1" required></div>
<textarea name="isi" rows="6" placeholder="Isi materi (boleh HTML: &lt;h3&gt;, &lt;ul&gt;&lt;li&gt;, &lt;b&gt;)" class="w-full border rounded-xl p-2" required></textarea>
<button class="bg-emerald-500 text-white font-bold rounded-xl px-4 py-2 pop">Simpan Materi</button></form>
<form method="post" action="/guru/soal" class="bg-white rounded-3xl shadow p-5 space-y-2">@csrf<h2 class="font-bold text-xl">❓ Tambah Soal Kuis</h2>
<select name="materi_id" class="w-full border rounded-xl p-2">@foreach($materis as $m)<option value="{{ $m->id }}">Bab {{ $m->bab }} - {{ $m->judul }}</option>@endforeach</select>
<input name="tanya" placeholder="Pertanyaan" class="w-full border rounded-xl p-2" required>
@foreach(['a','b','c','d'] as $k)<input name="{{ $k }}" placeholder="Pilihan {{ strtoupper($k) }}" class="w-full border rounded-xl p-2" required>@endforeach
<select name="benar" class="w-full border rounded-xl p-2"><option value="0">Jawaban benar: A</option><option value="1">B</option><option value="2">C</option><option value="3">D</option></select>
<button class="bg-indigo-500 text-white font-bold rounded-xl px-4 py-2 pop">Simpan Soal</button></form></div>
<h2 class="font-bold text-xl mt-6">📚 Daftar Materi & Soal</h2>
@foreach($materis as $m)<details class="bg-white rounded-2xl shadow p-4 my-2"><summary class="font-bold cursor-pointer">{{ $m->emoji }} Bab {{ $m->bab }}: {{ $m->judul }} ({{ $m->soals->count() }} soal)</summary>
<form method="post" action="/guru/materi/{{ $m->id }}" class="my-2" onsubmit="return confirm('Hapus materi ini?')">@csrf @method('DELETE')<button class="text-rose-600 text-sm">🗑 Hapus materi</button></form>
@foreach($m->soals as $s)<form method="post" action="/guru/soal/{{ $s->id }}" class="flex justify-between text-sm border-t py-1">@csrf @method('DELETE')<span>{{ $s->tanya }}</span><button class="text-rose-600">Hapus</button></form>@endforeach</details>@endforeach
@endsection