<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    protected $table = 'planten';

    protected $fillable = [
        'nederlandse_naam',
        'latijnse_naam',
        'prijs_in_centen',
        'voorraad',
        'standplaats',
        'verzorgingstip',
        'afdeling_id',
        'kweker_id',
    ];

    public function afdeling()
    {
        return $this->belongsTo(Afdeling::class);
    }

    public function kweker()
    {
        return $this->belongsTo(Kweker::class);
    }

    public function prijsInEuro()
    {
        return '€ ' . number_format($this->prijs_in_centen / 100, 2, ',', '.');
    }
}
