@extends('layout')@section('c')
<div class="flex items-end gap-3 mb-2">
  <div id="maskot" class="text-8xl fl select-none">🐸</div>
  <div id="bicara" class="bg-white rounded-2xl rounded-bl-none shadow-lg p-3 font-bold max-w-xs">Halo! Aku Kodok Pintar. Ayo jawab soalnya! 🌿</div>
</div>
<div class="bg-white/90 backdrop-blur rounded-3xl shadow-xl p-6" id="g">
  <div class="flex justify-between font-bold"><span id="nyawa">❤️❤️❤️</span><span id="skor">⭐ 0</span><span id="no"></span></div>
  <div class="relative h-4 bg-sky-200 rounded-full my-5"><div id="bar" class="h-4 bg-gradient-to-r from-cyan-400 to-emerald-400 rounded-full transition-all duration-500" style="width:0"></div>
    <span id="ikan" class="absolute -top-3 text-2xl transition-all duration-500" style="left:0">🐟</span><span class="absolute -top-4 right-0 text-2xl">🏁</span></div>
  <h2 id="q" class="text-2xl font-extrabold my-4">Memuat soal...</h2><div id="o" class="grid gap-3"></div>
</div>
<script>
(function(){
const $=id=>document.getElementById(id);
window.addEventListener('error',e=>{$('q').textContent='Terjadi error: '+e.message});
const bunyi=k=>{try{if(typeof snd!=='undefined')snd[k]()}catch(e){}};
const S=@json($soal),J={};let i=0,sk=0,ny=3,st=0,kunci=false;
const BENAR=['Hebat sekali! 🤩','Yeay, tepat! 🎉','Kamu pintar! 🌟','Mantap! Terus ya! 💪'],SALAH=['Ups, coba lagi ya 😢','Hampir! Semangat! 🌧️','Jangan menyerah! 🐸'];
const acak=a=>a[Math.random()*a.length|0];
function maskot(e,t,anim){$('maskot').textContent=e;$('bicara').textContent=t;$('maskot').animate(anim,{duration:600})}
function ledak(el){const r=el.getBoundingClientRect();['⭐','🫧','🪷','🐟','✨','🌿','🦋','💧'].forEach((e,n)=>{const s=document.createElement('span');s.textContent=e;
s.style.cssText='position:fixed;left:'+(r.left+r.width/2)+'px;top:'+r.top+'px;font-size:26px;z-index:70;pointer-events:none';document.body.append(s);
const a=n/8*Math.PI*2;s.animate([{transform:'translate(0,0)',opacity:1},{transform:'translate('+Math.cos(a)*120+'px,'+(Math.sin(a)*120-40)+'px) rotate(200deg)',opacity:0}],{duration:1000}).onfinish=()=>s.remove()})}
function tampil(){if(i>=S.length||ny<=0)return selesai();const s=S[i];
$('no').textContent=(i+1)+'/'+S.length;const p=i/S.length*100;$('bar').style.width=p+'%';$('ikan').style.left='calc('+p+'% - 10px)';
$('q').textContent=s.tanya;kunci=false;$('o').innerHTML='';
['a','b','c','d'].forEach((k,n)=>{const b=document.createElement('button');
b.className='pop text-left bg-gradient-to-r from-emerald-100 to-lime-100 border-2 border-emerald-300 rounded-full px-5 py-3 font-semibold';
b.textContent='🪷 '+['A','B','C','D'][n]+'. '+s[k];b.onclick=()=>jawab(n,b);$('o').append(b)})}
function jawab(n,b){if(kunci)return;kunci=true;const s=S[i];J[s.id]=n;const bs=$('o').children;
if(n==s.benar){bunyi('benar');b.classList.add('!bg-emerald-300','!border-emerald-500');st++;sk+=10+Math.min(st,5)*2;$('skor').textContent='⭐ '+sk;ledak(b);
 maskot('🤩',acak(BENAR)+(st>=3?' 🔥 Beruntun '+st+'!':''),[{transform:'translateY(0)'},{transform:'translateY(-50px) rotate(360deg)'},{transform:'translateY(0)'}])}
else{bunyi('salah');b.classList.add('!bg-rose-300','!border-rose-500');bs[s.benar].classList.add('!bg-emerald-300','!border-emerald-500');st=0;ny--;
 $('nyawa').textContent='❤️'.repeat(Math.max(ny,0))||'💔';
 maskot('😢',acak(SALAH),[{transform:'translateX(0)'},{transform:'translateX(-15px)'},{transform:'translateX(15px)'},{transform:'translateX(-15px)'},{transform:'translateX(0)'}])}
i++;setTimeout(tampil,1800)}
async function selesai(){bunyi('menang');$('bar').style.width='100%';$('ikan').style.left='calc(100% - 10px)';
const r=await fetch('/kuis/{{ $materi->id }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:JSON.stringify({jawab:J})}).then(r=>r.json());
maskot(r.nilai>=70?'🏆':'💪',r.nilai>=70?'Luar biasa! Kamu penjaga lahan basah! 🌿':'Ayo belajar lagi, kamu pasti bisa!',[{transform:'scale(1)'},{transform:'scale(1.4)'},{transform:'scale(1)'}]);
$('g').innerHTML='<div class="text-center"><div class="text-8xl fl">'+(r.nilai>=70?'🏆':'🌱')+'</div><h2 class="text-3xl font-extrabold">'+(r.nilai>=70?'Hebat!':'Ayo coba lagi!')+'</h2>'
+'<p class="text-xl my-2">Benar '+r.benar+' dari '+S.length+' · Nilai '+r.nilai+'</p>'
+'<a href="/kuis/{{ $materi->id }}" class="pop inline-block bg-yellow-300 rounded-full px-5 py-2 font-bold">🔁 Main Lagi</a> '
+'<a href="/juara" class="pop inline-block bg-indigo-500 text-white rounded-full px-5 py-2 font-bold">🏆 Papan Juara</a></div>';ledak($('maskot'))}
if(S.length)tampil();else $('q').textContent='Belum ada soal untuk bab ini. Jalankan: php artisan migrate:fresh --seed';
})();
</script>@endsection