<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Pièce', 'slug' => 'piece', 'base_unit' => true, 'type' => 'standard'],
            ['name' => 'Carton', 'slug' => 'carton', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Paquet', 'slug' => 'paquet', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Boîte', 'slug' => 'boite', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Kilogramme', 'slug' => 'kg', 'base_unit' => true, 'type' => 'weight'],
            ['name' => 'Gramme', 'slug' => 'g', 'base_unit' => false, 'type' => 'weight'],
            ['name' => 'Litre', 'slug' => 'litre', 'base_unit' => true, 'type' => 'volume'],
            ['name' => 'Mètre', 'slug' => 'm', 'base_unit' => true, 'type' => 'length'],
            ['name' => 'Sac', 'slug' => 'sac', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Palette', 'slug' => 'palette', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Caisse', 'slug' => 'caisse', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Bouteille', 'slug' => 'bouteille', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Rouleau', 'slug' => 'rouleau', 'base_unit' => false, 'type' => 'standard'],
            ['name' => 'Unité', 'slug' => 'unite', 'base_unit' => false, 'type' => 'standard'],
        ];

        $companyId = Company::value('id');

        if ($companyId) {
            foreach ($units as $unit) {
                Unit::firstOrCreate(
                    ['company_id' => $companyId, 'slug' => $unit['slug']],
                    array_merge($unit, ['company_id' => $companyId])
                );
            }
        }
    }
}
