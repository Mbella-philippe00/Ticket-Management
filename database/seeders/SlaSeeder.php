<?php

namespace Database\Seeders;

use App\Models\SlaPolicy;
use Illuminate\Database\Seeder;

class SlaSeeder extends Seeder
{
    public function run(): void
    {
        $policies = [
            [
                'name' => 'SLA Priorité Basse',
                'description' => 'Temps de traitement pour les tickets de priorité basse',
                'priority' => 'low',
                'response_time_minutes' => 480, // 8h
                'resolution_time_minutes' => 1440, // 24h
                'business_hours_only' => true,
                'escalation_rules' => [
                    ['at_percentage' => 80, 'notify' => ['assignee', 'team_lead']],
                    ['at_percentage' => 100, 'notify' => ['assignee', 'team_lead', 'admin']],
                ],
            ],
            [
                'name' => 'SLA Priorité Moyenne',
                'description' => 'Temps de traitement pour les tickets de priorité moyenne',
                'priority' => 'medium',
                'response_time_minutes' => 240, // 4h
                'resolution_time_minutes' => 480, // 8h
                'business_hours_only' => true,
                'escalation_rules' => [
                    ['at_percentage' => 70, 'notify' => ['assignee', 'team_lead']],
                    ['at_percentage' => 90, 'notify' => ['assignee', 'team_lead', 'admin']],
                    ['at_percentage' => 100, 'notify' => ['assignee', 'team_lead', 'admin', 'dsi_manager']],
                ],
            ],
            [
                'name' => 'SLA Priorité Haute',
                'description' => 'Temps de traitement pour les tickets de priorité haute',
                'priority' => 'high',
                'response_time_minutes' => 60, // 1h
                'resolution_time_minutes' => 240, // 4h
                'business_hours_only' => true,
                'escalation_rules' => [
                    ['at_percentage' => 50, 'notify' => ['assignee', 'team_lead']],
                    ['at_percentage' => 80, 'notify' => ['assignee', 'team_lead', 'admin']],
                    ['at_percentage' => 100, 'notify' => ['assignee', 'team_lead', 'admin', 'dsi_manager']],
                ],
            ],
            [
                'name' => 'SLA Priorité Critique',
                'description' => 'Temps de traitement pour les tickets critiques — urgence maximale',
                'priority' => 'critical',
                'response_time_minutes' => 15, // 15min
                'resolution_time_minutes' => 60, // 1h
                'business_hours_only' => false, // 24/7
                'escalation_rules' => [
                    ['at_percentage' => 50, 'notify' => ['assignee', 'team_lead', 'admin']],
                    ['at_percentage' => 80, 'notify' => ['assignee', 'team_lead', 'admin', 'dsi_manager']],
                    ['at_percentage' => 100, 'notify' => ['assignee', 'team_lead', 'admin', 'dsi_manager']],
                ],
            ],
        ];

        foreach ($policies as $policy) {
            SlaPolicy::create(array_merge($policy, ['is_active' => true]));
        }
    }
}
