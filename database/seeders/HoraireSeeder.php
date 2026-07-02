<?php

namespace Database\Seeders;


use App\Models\Horaire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HoraireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horaires = ['6h00','7h00',
        '8h00','9h00',
        '10h00','11h00',
        '23h00','00h00',
        '01h00','02h00',
        '03h00','04h00',
        '05h00',
    ];
        foreach ($horaires as $horaire) {
           Horaire::create([
            'hour' => $horaire
           ]);
        }
    }
}
