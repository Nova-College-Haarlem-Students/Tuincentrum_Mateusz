<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kweker extends Model
{
    protected $fillable = ['naam', 'plaats'];

    public function planten()
    {
        return $this->hasMany(Plant::class);
    }
}
