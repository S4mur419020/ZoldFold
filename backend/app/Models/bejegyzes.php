<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bejegyzes extends Model
{
    protected $fillable = ['tevekenyseg_id', 'leiras', 'datum'];

    public function tevekenyseg()
    {
        return $this->belongsTo(tevekenyseg::class,'tevekenyseg_id','tevekenyseg_id');
    }
}
