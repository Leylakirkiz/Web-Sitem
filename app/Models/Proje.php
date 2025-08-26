<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proje extends Model
{
    protected $fillable=["proje_ad", "proje_aciklama","proje_url"];
    protected $table ="projes";
}
