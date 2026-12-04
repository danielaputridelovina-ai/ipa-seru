@extends('layout')@section('c')
    <style>
        .isi {
            line-height: 1.8;
            font-size: 1.05rem;
            color: #1e293b
        }

        .isi h3 {
            font-size: 1.3rem;
            font-weight: 800;
            color: #db2777;
            margin: 1.2rem 0 .4rem
        }

        .isi p {
            margin: .6rem 0
        }

        .isi ul {
            list-style: disc;
            padding-left: 1.5rem;
            margin: .6rem 0
        }

        .isi li {
            margin: .35rem 0
        }

        .isi b {
            color: #4338ca
        }
    </style>
    <a href="/" class="font-bold text-indigo-600">← Kembali</a>
    <div class="bg-white rounded-3xl shadow-xl p-6 mt-3">
        <div class="text-7xl fl">{{ $materi->emoji }}</div>
        <h1 class="text-3xl font-extrabold text-indigo-600">Bab {{ $materi->bab }}: {{ $materi->judul }}</h1>
        <article class="isi mt-4">
            @if(trim($materi->isi) !== '')
                {!! $materi->isi !!}
            @else
                <p>Materi untuk bab ini belum diisi. Guru dapat menambahkannya di Panel Guru.</p>
            @endif
        </article>
        <a href="/kuis/{{ $materi->id }}"
            class="pop inline-block mt-6 bg-yellow-300 font-extrabold rounded-full px-6 py-3">🎮 Main Kuis Bab Ini!</a>
    </div>
@endsection