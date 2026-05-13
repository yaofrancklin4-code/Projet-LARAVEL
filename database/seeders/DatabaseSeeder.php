<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed des filières
        DB::table('filieres')->insert([
            [
                'nom_filiere'         => 'TWIN',
                'description_filiere' => 'Technologies du Web et Image Numérique',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'nom_filiere'         => 'GLSI',
                'description_filiere' => 'Génie Logiciel et Systèmes Informatiques',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'nom_filiere'         => 'RETEL',
                'description_filiere' => 'Réseaux et Télécommunications',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // Seed des étudiants de démonstration
        DB::table('etudiants')->insert([
            [
                'nom'          => 'AKA',
                'prenoms'      => 'Jean-Eudes',
                'sexe'         => 'M',
                'email'        => 'jeaneudesaka@gmail.com',
                'contact'      => '0701010101',
                'quartier'     => 'Cocody',
                'presentation' => 'Étudiant passionné par le développement web et les nouvelles technologies.',
                'photo'        => null,
                'filiere_id'   => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nom'          => 'KONÉ',
                'prenoms'      => 'Mamadou',
                'sexe'         => 'M',
                'email'        => 'mamadoukone@gmail.com',
                'contact'      => '0702020202',
                'quartier'     => 'Abobo',
                'presentation' => 'Passionné de réseaux et de cybersécurité.',
                'photo'        => null,
                'filiere_id'   => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nom'          => 'BOUA',
                'prenoms'      => 'Edwige',
                'sexe'         => 'F',
                'email'        => 'bouaedwige@gmail.com',
                'contact'      => '0703030303',
                'quartier'     => 'Bingerville',
                'presentation' => 'Étudiante motivée, intéressée par le design et l\'expérience utilisateur.',
                'photo'        => null,
                'filiere_id'   => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
