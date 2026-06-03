<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Direction des Systèmes d\'Information',
                'description' => 'Service informatique, infrastructure et support',
            ],
            [
                'name' => 'Ressources Humaines',
                'description' => 'Gestion du personnel et recrutement',
            ],
            [
                'name' => 'Finance & Comptabilité',
                'description' => 'Gestion financière et comptable',
            ],
            [
                'name' => 'Marketing & Communication',
                'description' => 'Marketing, communication interne et externe',
            ],
            [
                'name' => 'Direction Générale',
                'description' => 'Direction et management exécutif',
            ],
            [
                'name' => 'Commercial',
                'description' => 'Ventes et relations clients',
            ],
            [
                'name' => 'Production',
                'description' => 'Opérations et production',
            ],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
