<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
  public function up(): void {
    Schema::table("users", fn(Blueprint $t) => $t->string("role")->default("siswa"));
    Schema::create("materis", function (Blueprint $t) {
      $t->id(); $t->unsignedInteger("bab")->default(1); $t->string("judul"); $t->string("emoji")->default("🔬"); $t->longText("isi"); $t->timestamps();
    });
    Schema::create("soals", function (Blueprint $t) {
      $t->id(); $t->foreignId("materi_id")->constrained()->cascadeOnDelete(); $t->text("tanya");
      $t->string("a"); $t->string("b"); $t->string("c"); $t->string("d"); $t->unsignedTinyInteger("benar"); $t->timestamps();
    });
    Schema::create("skors", function (Blueprint $t) {
      $t->id(); $t->foreignId("user_id")->constrained()->cascadeOnDelete(); $t->foreignId("materi_id")->constrained()->cascadeOnDelete();
      $t->unsignedInteger("nilai")->default(0); $t->timestamps();
    });
  }
};