<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Petualangan Lahan Basah</title><script src="https://cdn.tailwindcss.com"></script>
<style>
body{background:linear-gradient(180deg,#7dd3fc 0%,#bae6fd 45%,#bbf7d0 100%);min-height:100vh;font-family:ui-rounded,system-ui,sans-serif}
.pop{transition:.2s}.pop:hover{transform:translateY(-4px) scale(1.03)}.pop:active{transform:scale(.95)}
@keyframes fl{50%{transform:translateY(-10px)}}.fl{animation:fl 3s infinite}
@keyframes drift{from{transform:translateX(-25vw)}to{transform:translateX(125vw)}}
@keyframes ombak{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes loncat{0%,70%{transform:translate(0,40px) rotate(0);opacity:0}75%{opacity:1}85%{transform:translate(60px,-90px) rotate(-40deg)}95%{transform:translate(120px,30px) rotate(60deg);opacity:1}100%{transform:translate(130px,60px);opacity:0}}
@keyframes goyang{50%{transform:rotate(6deg)}}
@keyframes rip{from{transform:scale(0);opacity:.9}to{transform:scale(1);opacity:0}}
@keyframes putar{to{transform:rotate(360deg)}}
.awan{position:absolute;animation:drift linear infinite;opacity:.9}
.ombak{position:absolute;left:0;width:200%}
.hw{position:absolute;pointer-events:auto;cursor:pointer;user-select:none;transition:transform .15s}
.hw:hover{transform:scale(1.25)}.hw:active{transform:scale(1.5) rotate(-12deg)}
.rip{position:fixed;width:90px;height:90px;margin:-45px 0 0 -45px;border:4px solid #fff;border-radius:50%;pointer-events:none;animation:rip .8s forwards;z-index:50}
.pohon{display:inline-block;transform-origin:bottom;animation:goyang 5s ease-in-out infinite}
</style></head><body class="text-slate-800">

<!-- ====== PEMANDANGAN LAHAN BASAH ====== -->
<div id="bg" class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
  <div class="absolute top-3 right-6 text-8xl" style="animation:putar 60s linear infinite">☀️</div>
  <div class="awan text-7xl" style="top:6%;animation-duration:70s">☁️</div>
  <div class="awan text-6xl" style="top:16%;animation-duration:95s;animation-delay:-40s">☁️</div>
  <div class="awan text-4xl" style="top:12%;animation-duration:30s;animation-delay:-10s">🕊️</div>
  <div class="awan text-3xl" style="top:24%;animation-duration:45s;animation-delay:-25s">🦅</div>
  <!-- bukit jauh -->
  <svg class="absolute bottom-[26%] left-0 w-full" viewBox="0 0 1440 200" preserveAspectRatio="none" height="200"><path fill="#86efac" opacity=".7" d="M0 120 Q200 20 420 100 T820 90 T1200 80 T1440 110 V200 H0Z"/><path fill="#4ade80" opacity=".8" d="M0 160 Q300 80 600 150 T1100 140 T1440 150 V200 H0Z"/></svg>
  <!-- pohon bakau & tanaman di tepi rawa -->
  <div class="absolute bottom-[21%] left-0 w-full flex justify-between px-2 items-end">
    <span class="pohon text-8xl">🌳</span><span class="pohon text-6xl" style="animation-delay:-1s">🌴</span><span class="pohon text-7xl" style="animation-delay:-2s">🌳</span>
    <span class="pohon text-5xl hidden md:inline" style="animation-delay:-3s">🌿</span><span class="pohon text-8xl hidden md:inline" style="animation-delay:-1.5s">🌴</span>
    <span class="pohon text-6xl" style="animation-delay:-2.5s">🌾</span><span class="pohon text-8xl" style="animation-delay:-.5s">🌳</span><span class="pohon text-6xl" style="animation-delay:-4s">🌴</span>
  </div>
  <!-- rawa & sungai -->
  <svg class="ombak" style="bottom:12%;animation:ombak 18s linear infinite" viewBox="0 0 1440 120" preserveAspectRatio="none" height="120"><path fill="#22d3ee" opacity=".7" d="M0 60 Q90 10 180 60 T360 60 T540 60 T720 60 T900 60 T1080 60 T1260 60 T1440 60 V120 H0Z"/></svg>
  <svg class="ombak" style="bottom:6%;animation:ombak 11s linear infinite" viewBox="0 0 1440 120" preserveAspectRatio="none" height="120"><path fill="#38bdf8" opacity=".85" d="M0 60 Q90 10 180 60 T360 60 T540 60 T720 60 T900 60 T1080 60 T1260 60 T1440 60 V120 H0Z"/></svg>
  <svg class="ombak" style="bottom:0;animation:ombak 7s linear infinite" viewBox="0 0 1440 120" preserveAspectRatio="none" height="100"><path fill="#0ea5e9" d="M0 60 Q90 10 180 60 T360 60 T540 60 T720 60 T900 60 T1080 60 T1260 60 T1440 60 V120 H0Z"/></svg>
  <!-- teratai & ikan loncat -->
  <span class="absolute fl text-4xl" style="bottom:9%;left:15%">🪷</span><span class="absolute fl text-3xl" style="bottom:11%;left:45%;animation-delay:-1s">🪷</span>
  <span class="absolute fl text-4xl" style="bottom:8%;left:78%;animation-delay:-2s">🪷</span>
  <span class="absolute text-4xl" style="bottom:10%;left:25%;animation:loncat 7s infinite">🐟</span>
  <span class="absolute text-4xl" style="bottom:9%;left:62%;animation:loncat 9s infinite;animation-delay:-4s">🐠</span>
</div>

<!-- hewan yang bisa diklik -->
<div class="fixed bottom-0 left-0 w-full h-28 pointer-events-none z-[5]">
  <span class="hw text-6xl" style="bottom:20px;left:6%" onclick="hewan(this,'kodok')" title="Kodok">🐸</span>
  <span class="hw text-5xl" style="bottom:14px;left:26%" onclick="hewan(this,'bebek')" title="Bebek">🦆</span>
  <span class="hw text-5xl" style="bottom:24px;left:48%" onclick="hewan(this,'ikan')" title="Ikan">🐟</span>
  <span class="hw text-6xl" style="bottom:12px;left:68%" onclick="hewan(this,'buaya')" title="Buaya">🐊</span>
  <span class="hw text-5xl" style="bottom:30px;left:88%" onclick="hewan(this,'burung')" title="Burung">🦜</span>
</div>

@auth<nav class="bg-white/80 backdrop-blur sticky top-0 z-10 shadow px-4 py-3 flex flex-wrap gap-3 items-center">
<a href="/" class="font-extrabold text-xl text-teal-700">🦜 Petualangan Lahan Basah</a><a href="/juara" class="pop font-bold">🏆 Juara</a>
@if(auth()->user()->role=='guru')<a href="/guru" class="pop font-bold text-pink-600">🧑‍🏫 Panel Guru</a>@endif
<span class="ml-auto text-sm">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
<form method="post" action="/keluar">@csrf<button class="bg-rose-500 text-white rounded-full px-3 py-1 pop">Keluar</button></form></nav>@endauth
<main class="max-w-5xl mx-auto p-4 pb-40">@yield('c')</main>
<button id="mus" class="fixed top-20 right-4 z-20 bg-white rounded-full shadow-xl w-14 h-14 text-2xl pop">🎵</button>

<script>
function $(i){return document.getElementById(i)}
const AC=new (window.AudioContext||window.webkitAudioContext)();
function bip(f,d=.12,t='sine',s=0,v=.15){const o=AC.createOscillator(),g=AC.createGain();o.type=t;o.frequency.value=f;g.gain.setValueAtTime(v,AC.currentTime+s);g.gain.exponentialRampToValueAtTime(.001,AC.currentTime+s+d);o.connect(g);g.connect(AC.destination);o.start(AC.currentTime+s);o.stop(AC.currentTime+s+d)}
const snd={klik:()=>bip(660,.08),benar:()=>{bip(523,.12,'triangle');bip(784,.2,'triangle',.12)},salah:()=>bip(220,.25,'sawtooth'),menang:()=>[523,659,784,1047].forEach((f,i)=>bip(f,.25,'triangle',i*.15))};
// suara & aksi hewan
const SUARA={kodok:['Kwek kwek!',()=>[0,.12,.24].forEach(s=>bip(180,.08,'square',s))],bebek:['Kwek!',()=>{bip(520,.1,'square');bip(420,.15,'square',.1)}],
ikan:['Plung! 💦',()=>[1000,800,600,400].forEach((f,i)=>bip(f,.06,'sine',i*.05))],buaya:['Grrr!',()=>bip(90,.5,'sawtooth',0,.2)],burung:['Cuit cuit!',()=>[1200,1500,1300,1600].forEach((f,i)=>bip(f,.08,'triangle',i*.09))]};
function teks(x,y,t){const e=document.createElement('div');e.textContent=t;e.style.cssText=`position:fixed;left:${x}px;top:${y}px;z-index:60;font-weight:800;background:#fff;border-radius:12px;padding:4px 10px;box-shadow:0 4px 12px #0003;pointer-events:none`;document.body.append(e);e.animate([{transform:'translateY(0)',opacity:1},{transform:'translateY(-60px)',opacity:0}],{duration:1100}).onfinish=()=>e.remove()}
function hewan(el,j){AC.resume();SUARA[j][1]();const r=el.getBoundingClientRect();teks(r.left,r.top-30,SUARA[j][0]);
el.animate([{transform:'translateY(0)'},{transform:'translateY(-60px) rotate(-15deg)'},{transform:'translateY(0)'}],{duration:500,easing:'ease-out'})}
// musik latar
const NADA=[261.6,293.7,329.6,392,440,523.3,587.3];let musT=null;
function musikOn(){if(musT)return;AC.resume();let n=0;musT=setInterval(()=>{bip(NADA[Math.random()*NADA.length|0],1.4,'sine',0,.06);if(n++%4==0)bip(NADA[Math.random()*3|0]/2,2.2,'triangle',0,.05)},650);$('mus').textContent='🎵';localStorage.setItem('musik','on')}
function musikOff(){clearInterval(musT);musT=null;$('mus').textContent='🔇';localStorage.setItem('musik','off')}
$('mus').onclick=e=>{e.stopPropagation();musT?musikOff():musikOn()};
document.addEventListener('click',e=>{AC.resume();
 const r=document.createElement('div');r.className='rip';r.style.left=e.clientX+'px';r.style.top=e.clientY+'px';document.body.append(r);setTimeout(()=>r.remove(),800);
 if(e.target.closest('button,a')&&e.target.id!='mus')snd.klik();
 if(!musT&&localStorage.getItem('musik')!='off')musikOn()},true);
</script></body></html>