<?php

namespace Database\Seeders;

use App\Models\Ville;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $villes = ['Ouagadougou','Bobo','Ziniaré','lombila','Koubri'];
        foreach ($villes as  $ville) {
            Ville::create([
                'label'=>$ville
            ]);
        }
    }
}
