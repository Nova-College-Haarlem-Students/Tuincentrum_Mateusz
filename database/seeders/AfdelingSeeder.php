<?php

namespace Database\Seeders;

use App\Models\Afdeling;
use Illuminate\Database\Seeder;

class AfdelingSeeder extends Seeder
{
    public function run(): void
    {
        Afdeling::insert([
            [
                'naam' => 'Kamerplanten',
                'beschrijving' => 'Planten voor binnen, van grote bladplanten tot hangplanten.',
            ],
            [
                'naam' => 'Tuinplanten',
                'beschrijving' => 'Struiken, vaste planten en bloeiers voor in de border.',
            ],
            [
                'naam' => 'Moestuin',
                'beschrijving' => 'Groente-, fruit- en kruidenplanten om zelf te oogsten.',
            ],
            [
                'naam' => 'Cactussen en vetplanten',
                'beschrijving' => 'Stevige planten die weinig water nodig hebben.',
            ],
        ]);
    }
}