<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vacacion;

class VacacionSeeder extends Seeder
{
    public function run(): void
    {
        $vacaciones = [
            [
                'titulo' => 'Caribe Paradisíaco - 7 Días',
                'descripcion' => 'Disfruta de playas de arena blanca, aguas cristalinas y un resort todo incluido en el Caribe. Incluye actividades acuáticas, excursiones y entretenimiento nocturno.',
                'precio_por_persona' => 1299.99,
                'idtipo' => 1, // Playa
                'pais' => 'República Dominicana',
            ],
            [
                'titulo' => 'Aventura en los Alpes - 5 Días',
                'descripcion' => 'Experimenta la emoción de esquiar en los Alpes suizos con clases incluidas, alojamiento en chalet de montaña y vistas espectaculares.',
                'precio_por_persona' => 1899.99,
                'idtipo' => 2, // Montaña
                'pais' => 'Suiza',
            ],
            [
                'titulo' => 'París Romántico - 4 Días',
                'descripcion' => 'Descubre la ciudad del amor con tours guiados, cena en la Torre Eiffel y entradas a los principales museos. Incluye hotel 4 estrellas en el centro.',
                'precio_por_persona' => 999.99,
                'idtipo' => 3, // Ciudad
                'pais' => 'Francia',
            ],
            [
                'titulo' => 'Safari en Tanzania - 10 Días',
                'descripcion' => 'Explora la vida salvaje africana en el Serengueti, Ngorongoro y Tarangire. Incluye alojamiento en lodges de lujo y guías especializados.',
                'precio_por_persona' => 3499.99,
                'idtipo' => 4, // Aventura
                'pais' => 'Tanzania',
            ],
            [
                'titulo' => 'Templos de Japón - 8 Días',
                'descripcion' => 'Sumérgete en la cultura japonesa visitando Tokio, Kioto y Osaka. Incluye ceremonia del té, visitas a templos históricos y experiencias gastronómicas.',
                'precio_por_persona' => 2299.99,
                'idtipo' => 5, // Cultural
                'pais' => 'Japón',
            ],
            [
                'titulo' => 'Spa & Wellness en Bali - 6 Días',
                'descripcion' => 'Relájate en un resort de lujo en Bali con spa, yoga, meditación y tratamientos de bienestar. Incluye todas las comidas saludables.',
                'precio_por_persona' => 1599.99,
                'idtipo' => 6, // Relax
                'pais' => 'Indonesia',
            ],
            [
                'titulo' => 'Escapada a Barcelona - 3 Días',
                'descripcion' => 'Descubre la arquitectura de Gaudí, disfruta de la playa urbana y saborea la gastronomía catalana. Hotel boutique incluido.',
                'precio_por_persona' => 599.99,
                'idtipo' => 3, // Ciudad
                'pais' => 'España',
            ],
            [
                'titulo' => 'Crucero por el Mediterráneo - 7 Días',
                'descripcion' => 'Navega por las costas de Italia, Grecia y Croacia. Todo incluido con entretenimiento, restaurantes gourmet y excursiones en cada puerto.',
                'precio_por_persona' => 1799.99,
                'idtipo' => 8, // Crucero
                'pais' => 'Varios',
            ],
        ];

        foreach ($vacaciones as $vacacion) {
            Vacacion::create($vacacion);
        }
    }
}