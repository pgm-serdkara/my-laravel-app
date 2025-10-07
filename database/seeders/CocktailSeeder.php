<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CocktailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cocktails')->insert([
            [
                'name' => 'Mojito',
                'description' => 'A refreshing mix of white rum, sugar, lime juice, soda water, and mint.'
            ],
            [
                'name' => 'Margarita',
                'description' => 'A classic cocktail consisting of tequila, orange liqueur, and lime juice.'
            ],
            [
                'name' => 'Cosmopolitan',
                'description' => 'A sophisticated blend of vodka, triple sec, cranberry juice, and freshly squeezed or sweetened lime juice.'
            ]
        ]);
    }
}
