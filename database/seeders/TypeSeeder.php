<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['manger','detente','loisir'];
        foreach ($types as  $type) {
            Type::create([
                'label'=>$type
            ]);
        }
    }
}
