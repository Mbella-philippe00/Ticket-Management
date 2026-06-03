<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Matériel',
                'icon' => 'heroicon-o-computer-desktop',
                'color' => '#3B82F6',
                'default_priority' => 'medium',
                'children' => [
                    ['name' => 'Ordinateur', 'icon' => 'heroicon-o-computer-desktop', 'default_priority' => 'medium'],
                    ['name' => 'Imprimante', 'icon' => 'heroicon-o-printer', 'default_priority' => 'low'],
                    ['name' => 'Écran', 'icon' => 'heroicon-o-tv', 'default_priority' => 'low'],
                    ['name' => 'Périphérique', 'icon' => 'heroicon-o-cube', 'default_priority' => 'low'],
                    ['name' => 'Téléphone', 'icon' => 'heroicon-o-phone', 'default_priority' => 'medium'],
                ],
            ],
            [
                'name' => 'Logiciel',
                'icon' => 'heroicon-o-code-bracket',
                'color' => '#8B5CF6',
                'default_priority' => 'medium',
                'children' => [
                    ['name' => 'Installation', 'icon' => 'heroicon-o-arrow-down-tray', 'default_priority' => 'low'],
                    ['name' => 'Mise à jour', 'icon' => 'heroicon-o-arrow-path', 'default_priority' => 'medium'],
                    ['name' => 'Bug / Dysfonctionnement', 'icon' => 'heroicon-o-bug-ant', 'default_priority' => 'high'],
                    ['name' => 'Licence', 'icon' => 'heroicon-o-key', 'default_priority' => 'medium'],
                    ['name' => 'Accès / Droits', 'icon' => 'heroicon-o-lock-closed', 'default_priority' => 'high'],
                ],
            ],
            [
                'name' => 'Réseau',
                'icon' => 'heroicon-o-signal',
                'color' => '#10B981',
                'default_priority' => 'high',
                'children' => [
                    ['name' => 'Connexion Internet', 'icon' => 'heroicon-o-globe-alt', 'default_priority' => 'critical'],
                    ['name' => 'Wi-Fi', 'icon' => 'heroicon-o-wifi', 'default_priority' => 'high'],
                    ['name' => 'VPN', 'icon' => 'heroicon-o-shield-check', 'default_priority' => 'high'],
                    ['name' => 'Partage de fichiers', 'icon' => 'heroicon-o-folder-open', 'default_priority' => 'medium'],
                ],
            ],
            [
                'name' => 'Messagerie',
                'icon' => 'heroicon-o-envelope',
                'color' => '#F59E0B',
                'default_priority' => 'high',
                'children' => [
                    ['name' => 'Email', 'icon' => 'heroicon-o-envelope', 'default_priority' => 'high'],
                    ['name' => 'Calendrier', 'icon' => 'heroicon-o-calendar', 'default_priority' => 'medium'],
                    ['name' => 'Messagerie instantanée', 'icon' => 'heroicon-o-chat-bubble-left-right', 'default_priority' => 'medium'],
                ],
            ],
            [
                'name' => 'Sécurité',
                'icon' => 'heroicon-o-shield-exclamation',
                'color' => '#EF4444',
                'default_priority' => 'critical',
                'children' => [
                    ['name' => 'Virus / Malware', 'icon' => 'heroicon-o-exclamation-triangle', 'default_priority' => 'critical'],
                    ['name' => 'Mot de passe', 'icon' => 'heroicon-o-key', 'default_priority' => 'high'],
                    ['name' => 'Phishing', 'icon' => 'heroicon-o-shield-exclamation', 'default_priority' => 'critical'],
                    ['name' => 'Accès non autorisé', 'icon' => 'heroicon-o-no-symbol', 'default_priority' => 'critical'],
                ],
            ],
            [
                'name' => 'Demande de service',
                'icon' => 'heroicon-o-hand-raised',
                'color' => '#06B6D4',
                'default_priority' => 'low',
                'children' => [
                    ['name' => 'Nouveau compte', 'icon' => 'heroicon-o-user-plus', 'default_priority' => 'medium'],
                    ['name' => 'Nouveau matériel', 'icon' => 'heroicon-o-shopping-cart', 'default_priority' => 'low'],
                    ['name' => 'Déménagement poste', 'icon' => 'heroicon-o-truck', 'default_priority' => 'low'],
                    ['name' => 'Formation', 'icon' => 'heroicon-o-academic-cap', 'default_priority' => 'low'],
                ],
            ],
        ];

        $sortOrder = 0;
        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $category = Category::create(array_merge($categoryData, [
                'sort_order' => $sortOrder++,
                'is_active' => true,
            ]));

            $childSortOrder = 0;
            foreach ($children as $child) {
                Category::create(array_merge($child, [
                    'parent_id' => $category->id,
                    'color' => $categoryData['color'],
                    'sort_order' => $childSortOrder++,
                    'is_active' => true,
                ]));
            }
        }
    }
}
