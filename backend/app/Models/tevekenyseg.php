<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tevekenyseg extends Model
{
    protected $fillable = ['tevekenyseg_nev', 'pontszam'];
    public function bejegyzesek()
    {
        return $this->hasMany(bejegyzes::class);
    }
}
