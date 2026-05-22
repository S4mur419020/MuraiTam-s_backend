<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\kategoriak;

class KategoriakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategoriak::insert([
            [
                'kategoria_nev'=>'zene',
            ],
            [
                'kategoria_nev'=>'tánc',
            ],
            [
                'kategoria_nev'=>'oktatás',
            ],
            [
                'kategoria_nev'=>'kultúra',
            ],
            [
                'kategoria_nev'=>'intenzív sport',
            ],
            [
                'kategoria_nev'=>'mozgás',
            ],
            [
                'kategoria_nev'=>'kirándulás',
            ],
            [
                'kategoria_nev'=>'kreatív/kézműves',
            ],
        ]);
    }
}
