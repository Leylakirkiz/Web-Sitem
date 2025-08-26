<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class İletisim extends Model
{
    protected $table="ilet";
    protected $fillable=["name","email","phone_number"];
}
