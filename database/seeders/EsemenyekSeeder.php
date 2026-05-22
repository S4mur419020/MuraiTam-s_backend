<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\esemenyek;

class EsemenyekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Esemenyek::insert([
            [
                'kategoria_id'=>1,
                'esemeny_nev'=>'Edda Koncert',
                'leiras'=>'nyári szabadkoncert',
                'datum'=>'2026-03-15 14:30:35',
                'resztvevok'=>5,
                'ar'=>5000,
            ],
            [
                'kategoria_id'=>2,
                'esemeny_nev'=>'KIállítás',
                'leiras'=>'Kortárs művészeti kiállítás',
                'datum'=>'2026-03-30 14:30:35',
                'resztvevok'=>1,
                'ar'=>3000,
            ],
            [
                'kategoria_id'=>3,
                'esemeny_nev'=>'Színház',
                'leiras'=>'Klasszikus dráma előadás',
                'datum'=>'2026-03-22 14:30:35',
                'resztvevok'=>3,
                'ar'=>4500,
            ],
            [
                'kategoria_id'=>4,
                'esemeny_nev'=>'Oktatás',
                'leiras'=>'Tanulj meg programozni',
                'datum'=>'2026-03-10 14:30:35',
                'resztvevok'=>5,
                'ar'=>6000,
            ],
        ]);
    }
}
