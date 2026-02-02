<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tipo;

class TipoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            'Playa',
            'Montaña',
            'Ciudad',
            'Aventura',
            'Cultural',
            'Relax',
            'Todo Incluido',
            'Crucero',
        ];

        foreach ($tipos as $tipo) {
            Tipo::create(['nombre' => $tipo]);
        }
    }
}