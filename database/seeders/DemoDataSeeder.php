<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\AssetMaintenance;
use App\Models\Category;
use App\Models\Setting;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedLocations();
        $this->seedAssets();
        $this->seedTickets();
        $this->seedSettings();
    }

    private function seedLocations(): void
    {
        $locations = [
            ['name' => 'Siège Social', 'building' => 'Bâtiment A', 'floor' => 'RDC', 'room' => 'Accueil'],
            ['name' => 'Siège Social', 'building' => 'Bâtiment A', 'floor' => '1er', 'room' => 'Open Space IT'],
            ['name' => 'Siège Social', 'building' => 'Bâtiment A', 'floor' => '2ème', 'room' => 'RH'],
            ['name' => 'Siège Social', 'building' => 'Bâtiment A', 'floor' => '3ème', 'room' => 'Finance'],
            ['name' => 'Siège Social', 'building' => 'Bâtiment B', 'floor' => 'SS1', 'room' => 'Salle Serveur'],
            ['name' => 'Siège Social', 'building' => 'Bâtiment B', 'floor' => 'RDC', 'room' => 'Salle de réunion'],
        ];

        foreach ($locations as $loc) {
            AssetLocation::create($loc);
        }
    }

    private function seedAssets(): void
    {
        $users = User::all();
        $locations = AssetLocation::all();

        $assets = [
            ['asset_tag' => 'PC-001', 'name' => 'Dell OptiPlex 7090', 'type' => 'computer', 'brand' => 'Dell', 'model' => 'OptiPlex 7090', 'serial_number' => 'DELL-SN-001', 'status' => 'in_use', 'os_name' => 'Windows', 'os_version' => '11 Pro', 'cpu' => 'Intel i7-11700', 'ram_gb' => 16, 'storage_gb' => 512, 'purchase_price' => 1200.00],
            ['asset_tag' => 'PC-002', 'name' => 'Dell OptiPlex 7090', 'type' => 'computer', 'brand' => 'Dell', 'model' => 'OptiPlex 7090', 'serial_number' => 'DELL-SN-002', 'status' => 'in_use', 'os_name' => 'Windows', 'os_version' => '11 Pro', 'cpu' => 'Intel i7-11700', 'ram_gb' => 16, 'storage_gb' => 512, 'purchase_price' => 1200.00],
            ['asset_tag' => 'LT-001', 'name' => 'Lenovo ThinkPad T14s', 'type' => 'laptop', 'brand' => 'Lenovo', 'model' => 'ThinkPad T14s Gen 3', 'serial_number' => 'LEN-SN-001', 'status' => 'in_use', 'os_name' => 'Windows', 'os_version' => '11 Pro', 'cpu' => 'Intel i7-1260P', 'ram_gb' => 32, 'storage_gb' => 1024, 'purchase_price' => 1800.00],
            ['asset_tag' => 'LT-002', 'name' => 'MacBook Pro 14"', 'type' => 'laptop', 'brand' => 'Apple', 'model' => 'MacBook Pro 14" M3', 'serial_number' => 'APL-SN-001', 'status' => 'in_use', 'os_name' => 'macOS', 'os_version' => 'Sonoma 14.2', 'cpu' => 'Apple M3 Pro', 'ram_gb' => 18, 'storage_gb' => 512, 'purchase_price' => 2399.00],
            ['asset_tag' => 'LT-003', 'name' => 'Dell Latitude 5540', 'type' => 'laptop', 'brand' => 'Dell', 'model' => 'Latitude 5540', 'serial_number' => 'DELL-SN-003', 'status' => 'available', 'os_name' => 'Windows', 'os_version' => '11 Pro', 'cpu' => 'Intel i5-1345U', 'ram_gb' => 16, 'storage_gb' => 256, 'purchase_price' => 1100.00],
            ['asset_tag' => 'PRN-001', 'name' => 'HP LaserJet Pro M404dn', 'type' => 'printer', 'brand' => 'HP', 'model' => 'LaserJet Pro M404dn', 'serial_number' => 'HP-SN-001', 'status' => 'in_use', 'ip_address' => '192.168.1.100', 'purchase_price' => 350.00],
            ['asset_tag' => 'PRN-002', 'name' => 'Canon imageRUNNER C3530i', 'type' => 'printer', 'brand' => 'Canon', 'model' => 'imageRUNNER C3530i', 'serial_number' => 'CAN-SN-001', 'status' => 'maintenance', 'ip_address' => '192.168.1.101', 'purchase_price' => 2800.00],
            ['asset_tag' => 'SRV-001', 'name' => 'Dell PowerEdge R740', 'type' => 'server', 'brand' => 'Dell', 'model' => 'PowerEdge R740', 'serial_number' => 'DELL-SN-SRV-001', 'status' => 'in_use', 'ip_address' => '10.0.0.10', 'os_name' => 'Ubuntu Server', 'os_version' => '22.04 LTS', 'cpu' => '2x Xeon Silver 4214R', 'ram_gb' => 128, 'storage_gb' => 4000, 'purchase_price' => 8500.00],
            ['asset_tag' => 'SW-001', 'name' => 'Cisco Catalyst 2960-X', 'type' => 'network', 'brand' => 'Cisco', 'model' => 'Catalyst 2960-X 48 ports', 'serial_number' => 'CISCO-SN-001', 'status' => 'in_use', 'ip_address' => '10.0.0.1', 'purchase_price' => 3200.00],
            ['asset_tag' => 'TEL-001', 'name' => 'iPhone 15 Pro', 'type' => 'phone', 'brand' => 'Apple', 'model' => 'iPhone 15 Pro 256GB', 'serial_number' => 'APL-SN-TEL-001', 'status' => 'in_use', 'purchase_price' => 1199.00],
        ];

        foreach ($assets as $index => $assetData) {
            $assetData['purchase_date'] = now()->subMonths(rand(1, 24))->toDateString();
            $assetData['warranty_until'] = now()->addMonths(rand(6, 36))->toDateString();
            $assetData['location_id'] = $locations->random()->id;

            if ($assetData['status'] === 'in_use' && $users->count() > 0) {
                $assetData['assigned_to'] = $users->random()->id;
            }

            $asset = Asset::create($assetData);

            // Add a maintenance record for some assets
            if ($index % 3 === 0) {
                AssetMaintenance::create([
                    'asset_id' => $asset->id,
                    'performed_by' => $users->where('email', 'agent1@helpdesk.local')->first()?->id ?? $users->first()->id,
                    'type' => ['preventive', 'corrective', 'upgrade'][rand(0, 2)],
                    'description' => 'Maintenance de routine — vérification et nettoyage',
                    'cost' => rand(50, 500),
                    'performed_at' => now()->subDays(rand(1, 60)),
                    'next_due_at' => now()->addMonths(3),
                ]);
            }
        }
    }

    private function seedTickets(): void
    {
        $users = User::all();
        $categories = Category::whereNotNull('parent_id')->get();
        $slaPolicies = SlaPolicy::all();

        $user1 = $users->where('email', 'user1@helpdesk.local')->first();
        $user2 = $users->where('email', 'user2@helpdesk.local')->first();
        $agent1 = $users->where('email', 'agent1@helpdesk.local')->first();
        $agent2 = $users->where('email', 'agent2@helpdesk.local')->first();
        $teamLead = $users->where('email', 'teamlead@helpdesk.local')->first();

        $ticketsData = [
            [
                'title' => 'Impossible de me connecter à ma session Windows',
                'description' => "Depuis ce matin, je n'arrive plus à me connecter à mon poste. Le message d'erreur indique que mon mot de passe est incorrect, mais je suis sûr(e) qu'il est correct. J'ai essayé plusieurs fois sans succès.",
                'status' => 'in_progress',
                'priority' => 'high',
                'type' => 'incident',
                'requester' => $user1,
                'assignee' => $agent1,
            ],
            [
                'title' => 'Demande d\'installation de Adobe Creative Suite',
                'description' => "J'aurais besoin de l'installation d'Adobe Creative Suite sur mon poste pour les besoins de création de supports marketing. Le logiciel comprend Photoshop, Illustrator et InDesign.",
                'status' => 'open',
                'priority' => 'low',
                'type' => 'request',
                'requester' => $user2,
                'assignee' => null,
            ],
            [
                'title' => 'Imprimante du 2ème étage en panne',
                'description' => "L'imprimante Canon du 2ème étage affiche un message d'erreur 'bourrage papier' depuis hier. Nous avons essayé de retirer le papier coincé mais le problème persiste.",
                'status' => 'pending',
                'priority' => 'medium',
                'type' => 'incident',
                'requester' => $user1,
                'assignee' => $agent2,
            ],
            [
                'title' => 'VPN ne fonctionne pas en télétravail',
                'description' => "Je suis en télétravail aujourd'hui et le VPN refuse de se connecter. J'ai le message d'erreur 'Connection timed out'. J'ai redémarré mon ordinateur et ma box internet sans succès.",
                'status' => 'resolved',
                'priority' => 'high',
                'type' => 'incident',
                'requester' => $user2,
                'assignee' => $agent1,
            ],
            [
                'title' => 'Demande de nouveau poste pour nouvel employé',
                'description' => "Un nouvel employé arrive le mois prochain dans le service comptabilité. Nous avons besoin d'un poste complet : ordinateur, écran, clavier, souris, et les logiciels métiers (SAP, Excel).",
                'status' => 'open',
                'priority' => 'medium',
                'type' => 'request',
                'requester' => $user1,
                'assignee' => $teamLead,
            ],
            [
                'title' => 'Écran bleu récurrent sur mon poste',
                'description' => "Mon ordinateur affiche un écran bleu (BSOD) au moins 2 fois par jour depuis la dernière mise à jour Windows. L'erreur mentionne 'DRIVER_IRQL_NOT_LESS_OR_EQUAL'.",
                'status' => 'in_progress',
                'priority' => 'critical',
                'type' => 'problem',
                'requester' => $user2,
                'assignee' => $agent1,
            ],
            [
                'title' => 'Accès refusé au dossier partagé Finance',
                'description' => "Je n'ai plus accès au dossier partagé \\\\serveur\\finance depuis ce matin. Le message d'erreur est 'Accès refusé'. Mes collègues du même service y ont toujours accès.",
                'status' => 'open',
                'priority' => 'high',
                'type' => 'incident',
                'requester' => $user2,
                'assignee' => null,
            ],
            [
                'title' => 'Mise à jour Microsoft Office demandée',
                'description' => "Ma version d'Office est obsolète (2019). J'aurais besoin de la mise à jour vers Microsoft 365 pour pouvoir collaborer avec les documents partagés par l'équipe.",
                'status' => 'closed',
                'priority' => 'low',
                'type' => 'request',
                'requester' => $user1,
                'assignee' => $agent2,
            ],
            [
                'title' => 'Wifi instable dans la salle de réunion B',
                'description' => "Le wifi dans la salle de réunion du Bâtiment B est très instable. Les connexions sont fréquemment interrompues lors des visioconférences, ce qui pose des problèmes lors des réunions avec nos clients.",
                'status' => 'in_progress',
                'priority' => 'medium',
                'type' => 'incident',
                'requester' => $user1,
                'assignee' => $agent1,
            ],
            [
                'title' => 'Suspicion de phishing — email suspect reçu',
                'description' => "J'ai reçu un email suspect prétendant venir de la direction demandant un virement urgent. L'adresse email semble fausse. Je n'ai cliqué sur aucun lien mais je préfère signaler.",
                'status' => 'resolved',
                'priority' => 'critical',
                'type' => 'incident',
                'requester' => $user2,
                'assignee' => $teamLead,
            ],
        ];

        $ticketNumber = 1;
        foreach ($ticketsData as $data) {
            $category = $categories->isNotEmpty() ? $categories->random() : null;
            $slaPolicy = $slaPolicies->where('priority', $data['priority'])->first();

            $createdAt = now()->subDays(rand(0, 30))->subHours(rand(0, 8));

            $ticket = Ticket::create([
                'reference' => 'TKT-' . date('Y') . '-' . str_pad($ticketNumber, 5, '0', STR_PAD_LEFT),
                'title' => $data['title'],
                'description' => $data['description'],
                'status' => $data['status'],
                'priority' => $data['priority'],
                'type' => $data['type'],
                'category_id' => $category?->id,
                'requester_id' => $data['requester']->id,
                'assignee_id' => $data['assignee']?->id,
                'department_id' => $data['requester']->department_id,
                'sla_policy_id' => $slaPolicy?->id,
                'due_at' => $slaPolicy ? $createdAt->copy()->addMinutes($slaPolicy->resolution_time_minutes) : null,
                'source' => 'web',
                'first_response_at' => $data['assignee'] ? $createdAt->copy()->addMinutes(rand(5, 60)) : null,
                'resolved_at' => in_array($data['status'], ['resolved', 'closed']) ? $createdAt->copy()->addHours(rand(1, 24)) : null,
                'closed_at' => $data['status'] === 'closed' ? $createdAt->copy()->addDays(rand(1, 3)) : null,
                'satisfaction_score' => in_array($data['status'], ['resolved', 'closed']) ? rand(3, 5) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Add history entry for creation
            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'user_id' => $data['requester']->id,
                'event' => 'created',
                'new_values' => ['status' => $data['status'], 'priority' => $data['priority']],
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Add comments to some tickets
            if ($data['assignee']) {
                TicketComment::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $data['assignee']->id,
                    'content' => 'J\'ai pris en charge ce ticket. Je vais investiguer et revenir vers vous rapidement.',
                    'is_internal' => false,
                    'created_at' => $createdAt->copy()->addMinutes(rand(10, 120)),
                ]);

                // Add internal note for some
                if (rand(0, 1)) {
                    TicketComment::create([
                        'ticket_id' => $ticket->id,
                        'user_id' => $data['assignee']->id,
                        'content' => 'Note interne : Vérifier la configuration du poste. Possible problème de driver.',
                        'is_internal' => true,
                        'created_at' => $createdAt->copy()->addMinutes(rand(30, 180)),
                    ]);
                }
            }

            $ticketNumber++;
        }
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'app.name', 'value' => 'HelpDesk Pro', 'group' => 'app', 'description' => 'Nom de l\'application'],
            ['key' => 'app.logo', 'value' => null, 'group' => 'app', 'description' => 'Logo de l\'application'],
            ['key' => 'tickets.auto_close_days', 'value' => 7, 'group' => 'tickets', 'description' => 'Nombre de jours avant fermeture auto des tickets résolus'],
            ['key' => 'tickets.allow_reopen', 'value' => true, 'group' => 'tickets', 'description' => 'Autoriser la réouverture des tickets clôturés'],
            ['key' => 'tickets.satisfaction', 'value' => true, 'group' => 'tickets', 'description' => 'Activer le scoring de satisfaction'],
            ['key' => 'sla.business_hours_start', 'value' => '08:00', 'group' => 'sla', 'description' => 'Début des heures ouvrées'],
            ['key' => 'sla.business_hours_end', 'value' => '18:00', 'group' => 'sla', 'description' => 'Fin des heures ouvrées'],
            ['key' => 'sla.business_days', 'value' => [1, 2, 3, 4, 5], 'group' => 'sla', 'description' => 'Jours ouvrés (1=Lundi, 7=Dimanche)'],
            ['key' => 'notifications.email', 'value' => true, 'group' => 'notifications', 'description' => 'Activer les notifications par email'],
            ['key' => 'notifications.slack_webhook', 'value' => null, 'group' => 'notifications', 'description' => 'URL du webhook Slack'],
            ['key' => 'reports.email_recipients', 'value' => [], 'group' => 'reports', 'description' => 'Destinataires des rapports par email'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
