<?php
namespace App\Http\Controllers;
use App\Models\{Materi, Soal, Skor, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
class AppController extends Controller {
  private function guruOnly() { abort_unless(Auth::user()->role === "guru", 403); }
  public function login(Request $r) {
    if (Auth::attempt($r->only("email", "password"), true)) { $r->session()->regenerate(); return redirect("/"); }
    return back()->withErrors(["email" => "Email atau kata sandi salah"])->withInput();
  }
  public function daftar(Request $r) {
    $d = $r->validate(["name" => "required", "email" => "required|email|unique:users", "password" => "required|min:6", "role" => "required|in:siswa,guru"]);
    if ($d["role"] === "guru" && $r->kode !== env("KODE_GURU", "GURU2025")) return back()->withErrors(["kode" => "Kode guru salah"])->withInput();
    $u = User::forceCreate(["name" => $d["name"], "email" => $d["email"], "password" => Hash::make($d["password"]), "role" => $d["role"]]);
    Auth::login($u); return redirect("/");
  }
  public function keluar(Request $r) { Auth::logout(); $r->session()->invalidate(); return redirect("/masuk"); }
  public function home() {
    $done = Skor::where("user_id", Auth::id())->pluck("nilai", "materi_id");
    return view("home", ["materis" => Materi::withCount("soals")->orderBy("bab")->get(), "done" => $done]);
  }
  public function materi(Materi $materi) { return view("materi", compact("materi")); }
  public function kuis(Materi $materi) {
    $soal = $materi->soals()->inRandomOrder()->get(["id", "tanya", "a", "b", "c", "d", "benar"]);
    return view("kuis", compact("materi", "soal"));
  }
  public function simpan(Request $r, Materi $materi) {
    $jawab = $r->input("jawab", []); $benar = 0; $n = 0;
    foreach (Soal::where("materi_id", $materi->id)->get() as $s) { $n++; if (($jawab[$s->id] ?? -1) == $s->benar) $benar++; }
    $nilai = $n ? round($benar / $n * 100) : 0;
    $s = Skor::firstOrNew(["user_id" => Auth::id(), "materi_id" => $materi->id]);
    $s->nilai = max($s->nilai ?? 0, $nilai); $s->save();
    return ["benar" => $benar, "nilai" => $nilai];
  }
  public function juara() {
    $rank = Skor::selectRaw("user_id, sum(nilai) as total")->groupBy("user_id")->orderByDesc("total")->with("user")->take(20)->get();
    return view("juara", compact("rank"));
  }
  public function guru() { $this->guruOnly(); return view("guru", ["materis" => Materi::with("soals")->orderBy("bab")->get()]); }
  public function tambahMateri(Request $r) { $this->guruOnly(); Materi::create($r->validate(["bab" => "required|integer", "judul" => "required", "isi" => "required"]) + ["emoji" => $r->emoji ?: "🔬"]); return back(); }
  public function hapusMateri(Materi $materi) { $this->guruOnly(); $materi->delete(); return back(); }
  public function tambahSoal(Request $r) { $this->guruOnly(); Soal::create($r->validate(["materi_id" => "required|exists:materis,id", "tanya" => "required", "a" => "required", "b" => "required", "c" => "required", "d" => "required", "benar" => "required|integer|between:0,3"])); return back(); }
  public function hapusSoal(Soal $soal) { $this->guruOnly(); $soal->delete(); return back(); }
}