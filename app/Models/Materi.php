<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Materi extends Model { protected $guarded = []; public function soals(){ return $this->hasMany(Soal::class); } }