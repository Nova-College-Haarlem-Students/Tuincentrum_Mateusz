<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Afdeling extends Model
{
    protected $table = 'afdelingen';

    protected $fillable = ['naam', 'beschrijving'];

    public function planten()
    {
        return $this->hasMany(Plant::class);
    }
    }
