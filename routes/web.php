<?php
use App\Http\Controllers\AppController as C;
use Illuminate\Support\Facades\Route;
Route::middleware("guest")->group(function () {
  Route::get("/masuk", fn() => view("auth"))->name("login");
  Route::post("/masuk", [C::class, "login"]);
  Route::post("/daftar", [C::class, "daftar"]);
});
Route::middleware("auth")->group(function () {
  Route::get("/", [C::class, "home"])->name("home");
  Route::get("/materi/{materi}", [C::class, "materi"]);
  Route::get("/kuis/{materi}", [C::class, "kuis"]);
  Route::post("/kuis/{materi}", [C::class, "simpan"]);
  Route::get("/juara", [C::class, "juara"]);
  Route::post("/keluar", [C::class, "keluar"]);
  Route::get("/guru", [C::class, "guru"]);
  Route::post("/guru/materi", [C::class, "tambahMateri"]);
  Route::delete("/guru/materi/{materi}", [C::class, "hapusMateri"]);
  Route::post("/guru/soal", [C::class, "tambahSoal"]);
  Route::delete("/guru/soal/{soal}", [C::class, "hapusSoal"]);
});