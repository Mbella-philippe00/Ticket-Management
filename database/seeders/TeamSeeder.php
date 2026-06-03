<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            [
                'name' => 'Support Niveau 1',
                'description' => 'Premier niveau de support — prise en charge initiale des tickets',
            ],
            [
                'name' => 'Support Niveau 2',
                'description' => 'Support avancé — problèmes complexes et escalades',
            ],
            [
                'name' => 'Infrastructure',
                'description' => 'Gestion des serveurs, réseau et infrastructure IT',
            ],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}
