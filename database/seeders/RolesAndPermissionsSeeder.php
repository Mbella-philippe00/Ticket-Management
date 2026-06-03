<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── Create Permissions ──────────────────────────────

        $permissions = [
            // Tickets
            'tickets.view_all',
            'tickets.view_team',
            'tickets.view_own',
            'tickets.create',
            'tickets.edit_any',
            'tickets.edit_assigned',
            'tickets.delete',
            'tickets.assign',
            'tickets.close',
            'tickets.comment.internal',

            // Assets
            'assets.view',
            'assets.create',
            'assets.edit',
            'assets.delete',

            // Users
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.assign_roles',

            // Reports
            'reports.view',
            'reports.export',

            // Settings
            'settings.manage',
            'sla.manage',
            'categories.manage',
            'teams.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // ─── Create Roles with Permissions ───────────────────

        // Super Admin — full access
        $superAdmin = Role::create(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin — user management, config, reports, full ticket access
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo([
            'tickets.view_all',
            'tickets.create',
            'tickets.edit_any',
            'tickets.delete',
            'tickets.assign',
            'tickets.close',
            'tickets.comment.internal',
            'assets.view',
            'assets.create',
            'assets.edit',
            'assets.delete',
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.assign_roles',
            'reports.view',
            'reports.export',
            'settings.manage',
            'sla.manage',
            'categories.manage',
            'teams.manage',
        ]);

        // DSI Manager — reports, SLA, categories, teams, read all tickets
        $dsiManager = Role::create(['name' => 'dsi_manager']);
        $dsiManager->givePermissionTo([
            'tickets.view_all',
            'tickets.create',
            'tickets.assign',
            'tickets.comment.internal',
            'assets.view',
            'users.view',
            'reports.view',
            'reports.export',
            'sla.manage',
            'categories.manage',
            'teams.manage',
        ]);

        // Team Lead — manage team tickets, assign, reports for team
        $teamLead = Role::create(['name' => 'team_lead']);
        $teamLead->givePermissionTo([
            'tickets.view_all',
            'tickets.view_team',
            'tickets.create',
            'tickets.edit_assigned',
            'tickets.assign',
            'tickets.close',
            'tickets.comment.internal',
            'assets.view',
            'users.view',
            'reports.view',
        ]);

        // Agent — process assigned tickets
        $agent = Role::create(['name' => 'agent']);
        $agent->givePermissionTo([
            'tickets.view_team',
            'tickets.view_own',
            'tickets.create',
            'tickets.edit_assigned',
            'tickets.close',
            'tickets.comment.internal',
            'assets.view',
        ]);

        // User — create and view own tickets
        $user = Role::create(['name' => 'user']);
        $user->givePermissionTo([
            'tickets.view_own',
            'tickets.create',
            'assets.view',
        ]);
    }
}
