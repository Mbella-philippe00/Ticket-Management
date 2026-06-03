<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $dsiDepartment = Department::where('name', 'like', '%Systèmes d\'Information%')->first();
        $hrDepartment = Department::where('name', 'like', '%Ressources Humaines%')->first();
        $financeDepartment = Department::where('name', 'like', '%Finance%')->first();

        // ─── Super Admin ─────────────────────────────────────
        $superAdmin = User::create([
            'name' => 'Super Administrateur',
            'email' => 'superadmin@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $dsiDepartment?->id,
            'employee_number' => 'EMP-001',
            'phone' => '+33 1 00 00 00 01',
            'location' => 'Siège — Bureau 101',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super_admin');

        // ─── Admin ───────────────────────────────────────────
        $admin = User::create([
            'name' => 'Administrateur DSI',
            'email' => 'admin@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $dsiDepartment?->id,
            'employee_number' => 'EMP-002',
            'phone' => '+33 1 00 00 00 02',
            'location' => 'Siège — Bureau 102',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // ─── DSI Manager ─────────────────────────────────────
        $dsiManager = User::create([
            'name' => 'Directeur SI',
            'email' => 'dsi@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $dsiDepartment?->id,
            'employee_number' => 'EMP-003',
            'phone' => '+33 1 00 00 00 03',
            'location' => 'Siège — Bureau 100',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $dsiManager->assignRole('dsi_manager');

        // Update DSI department manager
        if ($dsiDepartment) {
            $dsiDepartment->update(['manager_id' => $dsiManager->id]);
        }

        // ─── Team Lead ───────────────────────────────────────
        $teamLead = User::create([
            'name' => 'Chef d\'Équipe Support',
            'email' => 'teamlead@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $dsiDepartment?->id,
            'employee_number' => 'EMP-004',
            'phone' => '+33 1 00 00 00 04',
            'location' => 'Siège — Open Space IT',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $teamLead->assignRole('team_lead');

        // ─── Agent 1 ─────────────────────────────────────────
        $agent1 = User::create([
            'name' => 'Pierre Dupont',
            'email' => 'agent1@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $dsiDepartment?->id,
            'employee_number' => 'EMP-005',
            'phone' => '+33 1 00 00 00 05',
            'location' => 'Siège — Open Space IT',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $agent1->assignRole('agent');

        // ─── Agent 2 ─────────────────────────────────────────
        $agent2 = User::create([
            'name' => 'Marie Martin',
            'email' => 'agent2@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $dsiDepartment?->id,
            'employee_number' => 'EMP-006',
            'phone' => '+33 1 00 00 00 06',
            'location' => 'Siège — Open Space IT',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $agent2->assignRole('agent');

        // ─── User 1 ─────────────────────────────────────────
        $user1 = User::create([
            'name' => 'Jean Durand',
            'email' => 'user1@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $hrDepartment?->id,
            'employee_number' => 'EMP-010',
            'phone' => '+33 1 00 00 00 10',
            'location' => 'Siège — Bureau 201',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $user1->assignRole('user');

        // ─── User 2 ─────────────────────────────────────────
        $user2 = User::create([
            'name' => 'Sophie Lefèvre',
            'email' => 'user2@helpdesk.local',
            'password' => Hash::make('password'),
            'department_id' => $financeDepartment?->id,
            'employee_number' => 'EMP-011',
            'phone' => '+33 1 00 00 00 11',
            'location' => 'Siège — Bureau 305',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $user2->assignRole('user');

        // ─── Assign Teams ────────────────────────────────────
        $supportN1 = Team::where('name', 'Support Niveau 1')->first();
        $supportN2 = Team::where('name', 'Support Niveau 2')->first();
        $infra = Team::where('name', 'Infrastructure')->first();

        if ($supportN1) {
            $supportN1->update(['lead_id' => $teamLead->id]);
            $supportN1->members()->attach([
                $teamLead->id => ['role' => 'lead'],
                $agent1->id => ['role' => 'member'],
                $agent2->id => ['role' => 'member'],
            ]);
        }

        if ($supportN2) {
            $supportN2->members()->attach([
                $agent1->id => ['role' => 'member'],
            ]);
        }

        if ($infra) {
            $infra->members()->attach([
                $admin->id => ['role' => 'lead'],
            ]);
        }
    }
}
