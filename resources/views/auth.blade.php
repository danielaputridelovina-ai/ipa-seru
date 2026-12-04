@extends('layout')@section('c')
<div class="text-center mt-6"><div class="text-7xl fl">🔬🌍⚡</div><h1 class="text-4xl font-extrabold text-indigo-600 mt-2">IPA Seru Kelas VIII</h1><p>Belajar, main kuis, jadi juara!</p></div>
<div class="grid md:grid-cols-2 gap-6 mt-6">
<form method="post" action="/masuk" class="bg-white rounded-3xl shadow-xl p-6 space-y-3">@csrf<h2 class="text-2xl font-bold">🔑 Masuk</h2>
@if($errors->has('email'))<p class="text-rose-600">{{ $errors->first('email') }}</p>@endif
<input name="email" type="email" placeholder="Email" class="w-full border rounded-xl p-3" required>
<input name="password" type="password" placeholder="Kata sandi" class="w-full border rounded-xl p-3" required>
<button class="w-full bg-indigo-500 text-white font-bold rounded-xl p-3 pop">Masuk</button></form>
<form method="post" action="/daftar" class="bg-white rounded-3xl shadow-xl p-6 space-y-3">@csrf<h2 class="text-2xl font-bold">✨ Daftar</h2>
@foreach($errors->all() as $e)<p class="text-rose-600 text-sm">{{ $e }}</p>@endforeach
<input name="name" placeholder="Nama" value="{{ old('name') }}" class="w-full border rounded-xl p-3" required>
<input name="email" type="email" placeholder="Email" class="w-full border rounded-xl p-3" required>
<input name="password" type="password" placeholder="Kata sandi (min 6)" class="w-full border rounded-xl p-3" required>
<select name="role" class="w-full border rounded-xl p-3"><option value="siswa">Saya Murid</option><option value="guru">Saya Guru</option></select>
<input name="kode" placeholder="Kode guru (khusus guru)" class="w-full border rounded-xl p-3">
<button class="w-full bg-emerald-500 text-white font-bold rounded-xl p-3 pop">Buat Akun</button></form></div>@endsection