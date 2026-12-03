<?php

namespace Database\Seeders;

use App\Models\Afdeling;
use App\Models\Kweker;
use App\Models\Plant;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    public function run(): void
    {
        $kamerplanten = Afdeling::where('naam', 'Kamerplanten')->first();
        $tuinplanten = Afdeling::where('naam', 'Tuinplanten')->first();
        $moestuin = Afdeling::where('naam', 'Moestuin')->first();
        $cactussen = Afdeling::where('naam', 'Cactussen en vetplanten')->first();

        $groeneDuim = Kweker::where('naam', 'Kwekerij De Groene Duim')->first();
        $vanDijk = Kweker::where('naam', 'Van Dijk Planten')->first();
        $zonnig = Kweker::where('naam', 'Cactuskwekerij Zonnig')->first();

        Plant::insert([
            [
                'nederlandse_naam' => 'Monstera', 'latijnse_naam' => 'Monstera deliciosa',
                'prijs_in_centen' => 1495, 'voorraad' => 12, 'standplaats' => 'schaduw',
                'verzorgingstip' => 'Water geven als de bovenste laag droog is.',
                'afdeling_id' => $kamerplanten?->id, 'kweker_id' => $groeneDuim?->id,
            ],
            [
                'nederlandse_naam' => 'Vioolbladplant', 'latijnse_naam' => 'Ficus lyrata',
                'prijs_in_centen' => 2995, 'voorraad' => 5, 'standplaats' => 'zon',
                'verzorgingstip' => null,
                'afdeling_id' => $kamerplanten?->id, 'kweker_id' => $groeneDuim?->id,
            ],
            [
                'nederlandse_naam' => 'Pannenkoekenplant', 'latijnse_naam' => 'Pilea peperomioides',
                'prijs_in_centen' => 895, 'voorraad' => 20, 'standplaats' => 'zon',
                'verzorgingstip' => 'Draai de pot af en toe voor gelijke groei.',
                'afdeling_id' => $kamerplanten?->id, 'kweker_id' => $groeneDuim?->id,
            ],
            [
                'nederlandse_naam' => 'Lavendel', 'latijnse_naam' => 'Lavandula angustifolia',
                'prijs_in_centen' => 599, 'voorraad' => 30, 'standplaats' => 'zon',
                'verzorgingstip' => 'Snoei na de bloei.',
                'afdeling_id' => $tuinplanten?->id, 'kweker_id' => $vanDijk?->id,
            ],
            [
                'nederlandse_naam' => 'Hortensia', 'latijnse_naam' => 'Hydrangea macrophylla',
                'prijs_in_centen' => 1295, 'voorraad' => 8, 'standplaats' => 'schaduw',
                'verzorgingstip' => 'Houd de grond vochtig.',
                'afdeling_id' => $tuinplanten?->id, 'kweker_id' => $vanDijk?->id,
            ],
            [
                'nederlandse_naam' => 'Rozenstruik', 'latijnse_naam' => null,
                'prijs_in_centen' => 1095, 'voorraad' => 15, 'standplaats' => 'zon',
                'verzorgingstip' => null,
                'afdeling_id' => $tuinplanten?->id, 'kweker_id' => $vanDijk?->id,
            ],
            [
                'nederlandse_naam' => 'Tomatenplant', 'latijnse_naam' => 'Solanum lycopersicum',
                'prijs_in_centen' => 349, 'voorraad' => 40, 'standplaats' => 'zon',
                'verzorgingstip' => 'Knijp de zijscheuten weg.',
                'afdeling_id' => $moestuin?->id, 'kweker_id' => $vanDijk?->id,
            ],
            [
                'nederlandse_naam' => 'Basilicum', 'latijnse_naam' => null,
                'prijs_in_centen' => 249, 'voorraad' => 25, 'standplaats' => 'zon',
                'verzorgingstip' => 'Pluk de toppen voor een volle plant.',
                'afdeling_id' => $moestuin?->id, 'kweker_id' => $groeneDuim?->id,
            ],
            [
                'nederlandse_naam' => 'Aardbeienplant', 'latijnse_naam' => 'Fragaria ananassa',
                'prijs_in_centen' => 399, 'voorraad' => 0, 'standplaats' => 'zon',
                'verzorgingstip' => null,
                'afdeling_id' => $moestuin?->id, 'kweker_id' => $vanDijk?->id,
            ],
            [
                'nederlandse_naam' => 'Aloë vera', 'latijnse_naam' => 'Aloe vera',
                'prijs_in_centen' => 799, 'voorraad' => 18, 'standplaats' => 'zon',
                'verzorgingstip' => 'Weinig water, laat de grond uitdrogen.',
                'afdeling_id' => $cactussen?->id, 'kweker_id' => $zonnig?->id,
            ],
            [
                'nederlandse_naam' => 'Schoonmoeders tong', 'latijnse_naam' => 'Sansevieria trifasciata',
                'prijs_in_centen' => 1195, 'voorraad' => 10, 'standplaats' => 'schaduw',
                'verzorgingstip' => null,
                'afdeling_id' => $cactussen?->id, 'kweker_id' => $zonnig?->id,
            ],
            [
                'nederlandse_naam' => 'Echeveria', 'latijnse_naam' => 'Echeveria elegans',
                'prijs_in_centen' => 495, 'voorraad' => 22, 'standplaats' => 'zon',
                'verzorgingstip' => 'Houd de bladeren droog bij het water geven.',
                'afdeling_id' => $cactussen?->id, 'kweker_id' => $zonnig?->id,
            ],
        ]);
    }
}