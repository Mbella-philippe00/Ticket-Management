# 🎫 HelpDesk Pro — Spécifications Techniques Complètes
> Application de gestion de tickets IT style GLPI  
> Stack : Laravel 12 · Filament 3 · Inertia.js + Vue 3 · Docker · RBAC complet

---

## 1. Vue d'ensemble du projet

### 1.1 Objectifs métier

| Objectif | Description | Priorité |
|---|---|---|
| Centralisation des tickets | Point d'entrée unique pour toutes les demandes IT | HAUTE |
| Inventaire automatisé | Gérer le parc informatique (~50 postes) | HAUTE |
| SLA formalisés | Délais de traitement par priorité avec alertes | MOYENNE |
| Traçabilité complète | Historique de toutes les interventions | HAUTE |
| Reporting DSI | Tableaux de bord mensuels de performance | MOYENNE |
| Évolutivité | Préparer l'intégration Zabbix, Odoo, Grafana | BASSE |

### 1.2 Architecture globale

```
┌─────────────────────────────────────────────────────┐
│                    DOCKER COMPOSE                   │
│                                                     │
│  ┌──────────┐  ┌──────────┐  ┌──────────────────┐  │
│  │  Nginx   │  │  Laravel │  │   PostgreSQL 16  │  │
│  │  :80/443 │→ │  :9000   │→ │   :5432          │  │
│  └──────────┘  └──────────┘  └──────────────────┘  │
│                      │                              │
│               ┌──────┴──────┐                       │
│               │    Redis    │                       │
│               │   :6379     │                       │
│               └─────────────┘                       │
└─────────────────────────────────────────────────────┘
        │                    │
   /admin/*              /app/*
 Filament 3           Inertia + Vue 3
 (Super Admin,        (Agents, Utilisateurs)
  Admin DSI)
```

---

## 2. Stack Technique

### 2.1 Backend
- **PHP 8.3** avec Laravel 12
- **Filament 3** — back-office admin/super-admin
- **Inertia.js v2** + **Vue 3** (Composition API) — interface utilisateurs/agents
- **Spatie Laravel-Permission** — RBAC
- **Laravel Sanctum** — authentification API (pour futures intégrations)
- **Laravel Horizon** — gestion des queues Redis
- **Laravel Telescope** (dev uniquement)
- **Laravel Pulse** — monitoring applicatif

### 2.2 Frontend (côté Inertia)
- **Vue 3** + Composition API
- **Tailwind CSS v4**
- **Shadcn/Vue** ou **PrimeVue** pour les composants UI
- **Vite** comme bundler
- **Pinia** pour le state management

### 2.3 Infrastructure Docker
- **PHP 8.3-FPM**
- **Nginx** (reverse proxy)
- **PostgreSQL 16**
- **Redis 7**
- **Minio** (stockage fichiers/pièces jointes)
- **Mailpit** (dev — mock SMTP)

---

## 3. Structure Docker

### 3.1 `docker-compose.yml`

```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: docker/php/Dockerfile
    volumes:
      - .:/var/www/html
      - ./storage:/var/www/html/storage
    depends_on:
      - postgres
      - redis
    environment:
      - APP_ENV=${APP_ENV}
      - DB_CONNECTION=pgsql

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - .:/var/www/html
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
    depends_on:
      - app

  postgres:
    image: postgres:16-alpine
    environment:
      POSTGRES_DB: ${DB_DATABASE}
      POSTGRES_USER: ${DB_USERNAME}
      POSTGRES_PASSWORD: ${DB_PASSWORD}
    volumes:
      - pgdata:/var/lib/postgresql/data
    ports:
      - "5432:5432"

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"

  minio:
    image: minio/minio
    command: server /data --console-address ":9001"
    environment:
      MINIO_ROOT_USER: ${MINIO_ACCESS_KEY}
      MINIO_ROOT_PASSWORD: ${MINIO_SECRET_KEY}
    ports:
      - "9000:9000"
      - "9001:9001"
    volumes:
      - minio_data:/data

  mailpit:
    image: axllent/mailpit
    ports:
      - "1025:1025"
      - "8025:8025"

  horizon:
    build:
      context: .
      dockerfile: docker/php/Dockerfile
    command: php artisan horizon
    volumes:
      - .:/var/www/html
    depends_on:
      - redis
      - postgres

volumes:
  pgdata:
  minio_data:
```

### 3.2 `docker/php/Dockerfile`

```dockerfile
FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip libpq-dev libzip-dev \
    libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-install pdo pdo_pgsql zip gd opcache

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN pecl install redis && docker-php-ext-enable redis

WORKDIR /var/www/html
```

---

## 4. Modèle de données

### 4.1 Schéma complet des tables

```sql
-- UTILISATEURS & RBAC
users
  - id, name, email, password, avatar
  - department_id (FK)
  - employee_number, phone, location
  - is_active (bool)
  - last_login_at, email_verified_at
  - timestamps

roles (géré par spatie/laravel-permission)
permissions (géré par spatie/laravel-permission)
model_has_roles
model_has_permissions
role_has_permissions

departments
  - id, name, description, manager_id (FK users)
  - timestamps

-- TICKETS
tickets
  - id (ulid), reference (TKT-YYYY-NNNN)
  - title, description (text)
  - status: open|in_progress|pending|resolved|closed
  - priority: low|medium|high|critical
  - type: incident|request|problem|change
  - category_id (FK)
  - subcategory_id (FK)
  - requester_id (FK users)
  - assignee_id (FK users, nullable)
  - team_id (FK teams, nullable)
  - department_id (FK)
  - sla_policy_id (FK)
  - due_at (timestamp, calculé selon SLA)
  - first_response_at, resolved_at, closed_at
  - satisfaction_score (1-5, nullable)
  - parent_ticket_id (FK, pour tickets liés)
  - source: web|email|phone|api
  - timestamps, soft_deletes

ticket_comments
  - id, ticket_id (FK), user_id (FK)
  - content (text)
  - is_internal (bool — note interne vs réponse client)
  - timestamps

ticket_attachments
  - id, ticket_id (FK), comment_id (FK nullable)
  - filename, path, disk, size, mime_type
  - uploaded_by (FK users)
  - timestamps

ticket_history (audit trail)
  - id, ticket_id (FK), user_id (FK)
  - event: created|updated|assigned|commented|status_changed|priority_changed
  - old_values (json), new_values (json)
  - timestamps

ticket_watchers
  - ticket_id, user_id
  - PRIMARY KEY (ticket_id, user_id)

-- CATÉGORIES
categories
  - id, name, description, icon, color
  - parent_id (FK, nullable — sous-catégories)
  - default_priority, default_assignee_id
  - is_active, sort_order
  - timestamps

-- ÉQUIPES
teams
  - id, name, description, lead_id (FK users)
  - timestamps

team_members
  - team_id, user_id
  - role: member|lead
  - PRIMARY KEY (team_id, user_id)

-- SLA
sla_policies
  - id, name, description
  - priority (low|medium|high|critical)
  - response_time_minutes (int)
  - resolution_time_minutes (int)
  - business_hours_only (bool)
  - escalation_rules (json)
  - is_active
  - timestamps

sla_breaches
  - id, ticket_id (FK), policy_id (FK)
  - breach_type: response|resolution
  - breached_at, notified_at
  - timestamps

-- INVENTAIRE PARC INFORMATIQUE
assets
  - id, asset_tag (unique), name
  - type: computer|laptop|printer|server|network|phone|other
  - brand, model, serial_number
  - status: in_use|available|maintenance|retired
  - assigned_to (FK users, nullable)
  - location_id (FK)
  - purchase_date, warranty_until, purchase_price
  - ip_address, mac_address
  - os_name, os_version
  - cpu, ram_gb, storage_gb
  - notes (text)
  - timestamps, soft_deletes

asset_locations
  - id, name, building, floor, room
  - timestamps

asset_maintenance
  - id, asset_id (FK), performed_by (FK users)
  - type: preventive|corrective|upgrade
  - description, cost
  - performed_at, next_due_at
  - timestamps

asset_ticket (pivot — ticket lié à un asset)
  - asset_id, ticket_id

-- NOTIFICATIONS
notifications (table Laravel standard)
  - id, type, notifiable_type, notifiable_id
  - data (json), read_at
  - timestamps

-- CONFIGURATION
settings
  - key (unique), value (json), group, description
  - timestamps

email_templates
  - id, name, slug (unique), subject, body (html)
  - variables (json — liste des variables disponibles)
  - is_active
  - timestamps
```

---

## 5. Système RBAC

### 5.1 Rôles et permissions

```
SUPER_ADMIN
  └── Accès total, gestion multi-tenant, configuration système

ADMIN
  └── Gestion utilisateurs, configuration, rapports DSI
  └── Accès Filament back-office

DSI_MANAGER
  └── Rapports et tableaux de bord en lecture
  └── Gestion SLA, catégories, équipes

TEAM_LEAD
  └── Gérer les tickets de son équipe
  └── Assigner des tickets aux membres
  └── Accès aux rapports de son équipe

AGENT
  └── Traiter les tickets assignés
  └── Commenter, changer le statut, ajouter des pièces jointes
  └── Consulter l'inventaire

USER (demandeur)
  └── Créer des tickets
  └── Suivre ses propres tickets
  └── Commenter ses tickets
  └── Consulter la FAQ/base de connaissance
```

### 5.2 Liste des permissions Spatie

```php
// Tickets
'tickets.view_all'          // Voir tous les tickets
'tickets.view_team'         // Voir les tickets de son équipe
'tickets.view_own'          // Voir ses propres tickets
'tickets.create'            // Créer un ticket
'tickets.edit_any'          // Modifier n'importe quel ticket
'tickets.edit_assigned'     // Modifier les tickets qui lui sont assignés
'tickets.delete'            // Supprimer un ticket
'tickets.assign'            // Assigner/réassigner un ticket
'tickets.close'             // Clôturer un ticket
'tickets.comment.internal'  // Ajouter des notes internes

// Assets
'assets.view'
'assets.create'
'assets.edit'
'assets.delete'

// Users
'users.view'
'users.create'
'users.edit'
'users.delete'
'users.assign_roles'

// Reports
'reports.view'
'reports.export'

// Settings
'settings.manage'
'sla.manage'
'categories.manage'
'teams.manage'
```

---

## 6. Structure Laravel du projet

### 6.1 Arborescence

```
app/
├── Console/Commands/
│   ├── CheckSlaBreachesCommand.php
│   ├── GenerateTicketReferenceCommand.php
│   └── SyncAssetsCommand.php
├── Filament/
│   ├── Resources/
│   │   ├── TicketResource/
│   │   ├── UserResource/
│   │   ├── AssetResource/
│   │   ├── CategoryResource/
│   │   ├── TeamResource/
│   │   ├── SlaResource/
│   │   └── SettingResource/
│   ├── Pages/
│   │   ├── Dashboard.php
│   │   └── Reports/
│   └── Widgets/
│       ├── TicketStatsWidget.php
│       ├── SlaComplianceWidget.php
│       ├── TicketsByStatusChart.php
│       └── RecentTicketsTable.php
├── Http/
│   ├── Controllers/
│   │   ├── TicketController.php
│   │   ├── CommentController.php
│   │   ├── AssetController.php
│   │   ├── DashboardController.php
│   │   └── Api/
│   │       └── WebhookController.php
│   ├── Middleware/
│   │   └── CheckTicketAccess.php
│   └── Requests/
│       ├── StoreTicketRequest.php
│       └── UpdateTicketRequest.php
├── Models/
│   ├── Ticket.php
│   ├── TicketComment.php
│   ├── TicketHistory.php
│   ├── TicketAttachment.php
│   ├── Asset.php
│   ├── Category.php
│   ├── Department.php
│   ├── Team.php
│   ├── SlaPolicy.php
│   └── Setting.php
├── Notifications/
│   ├── TicketCreatedNotification.php
│   ├── TicketAssignedNotification.php
│   ├── TicketCommentNotification.php
│   ├── SlaBreachNotification.php
│   └── TicketResolvedNotification.php
├── Jobs/
│   ├── ProcessTicketCreated.php
│   ├── SendTicketNotification.php
│   └── CheckSlaCompliance.php
├── Services/
│   ├── TicketService.php
│   ├── SlaService.php
│   ├── NotificationService.php
│   └── ReportService.php
├── Observers/
│   └── TicketObserver.php
└── Policies/
    ├── TicketPolicy.php
    └── AssetPolicy.php

resources/
├── js/
│   ├── Pages/
│   │   ├── Dashboard/
│   │   │   └── Index.vue
│   │   ├── Tickets/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   ├── Show.vue
│   │   │   └── Edit.vue
│   │   ├── Assets/
│   │   │   ├── Index.vue
│   │   │   └── Show.vue
│   │   └── Profile/
│   │       └── Index.vue
│   ├── Components/
│   │   ├── Ticket/
│   │   │   ├── TicketCard.vue
│   │   │   ├── TicketStatus.vue
│   │   │   ├── TicketPriority.vue
│   │   │   ├── CommentForm.vue
│   │   │   └── CommentList.vue
│   │   ├── Layout/
│   │   │   ├── AppLayout.vue
│   │   │   ├── Sidebar.vue
│   │   │   └── TopNav.vue
│   │   └── Shared/
│   │       ├── DataTable.vue
│   │       ├── StatusBadge.vue
│   │       └── FileUpload.vue
│   ├── Stores/
│   │   ├── ticketStore.js
│   │   └── notificationStore.js
│   └── app.js
└── views/
    ├── app.blade.php        (Inertia root)
    └── filament/            (overrides Filament)
```

---

## 7. Filament Back-Office (Admin / Super Admin)

### 7.1 Dashboard Filament
- **Widgets stats** : tickets ouverts, en cours, résolus aujourd'hui, violations SLA
- **Graphique** : tickets par statut (7 jours glissants)
- **Tableau** : derniers tickets non assignés
- **Indicateur SLA** : taux de conformité du mois

### 7.2 Resources Filament à implémenter

**TicketResource**
- Liste avec filtres : statut, priorité, type, assigné, catégorie, date
- Colonnes : référence, titre, statut (badge coloré), priorité, assigné, SLA countdown, créé le
- Actions : assigner, changer statut, supprimer
- Vue détail : onglets (Détails, Commentaires, Historique, Assets liés)
- Formulaire création/édition complet

**UserResource**
- CRUD complet
- Gestion des rôles via select multiple
- Avatar upload
- Historique de connexion

**AssetResource**
- CRUD avec import CSV
- Filtres : type, statut, assigné, localisation
- Export Excel/PDF
- Vue détail : historique des maintenances, tickets liés

**SlaResource**
- Configuration des politiques SLA par priorité
- Règles d'escalade configurables (JSON builder)

**ReportsPage (page custom Filament)**
- Rapport mensuel : volume tickets, temps moyen résolution, conformité SLA
- Export PDF/Excel
- Filtres : période, catégorie, équipe, agent

### 7.3 Panels Filament

```php
// Deux panels séparés
// Panel 1 : /admin → AdminPanelProvider (Admin, DSI_Manager)
// Panel 2 : /superadmin → SuperAdminPanelProvider (Super Admin uniquement)
```

---

## 8. Interface Utilisateur (Inertia + Vue 3)

### 8.1 Routes

```php
// routes/web.php (interface Inertia)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tickets
    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/comments', [CommentController::class, 'store']);
    Route::patch('tickets/{ticket}/close', [TicketController::class, 'close']);
    Route::patch('tickets/{ticket}/reopen', [TicketController::class, 'reopen']);

    // Assets (lecture seule pour users)
    Route::get('assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('assets/{asset}', [AssetController::class, 'show'])->name('assets.show');

    // Profil
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
});
```

### 8.2 Pages Vue à implémenter

**Dashboard (différent selon le rôle)**
- User : ses tickets récents, créer un ticket (CTA principal)
- Agent : tickets assignés, file d'attente équipe, SLA en danger
- Team Lead : vue équipe, métriques

**Tickets/Index.vue**
- Tableau avec pagination, filtres, recherche
- Vue Kanban (optionnelle) par statut
- Export filtres actifs

**Tickets/Create.vue**
- Formulaire intuitif : titre, description (rich text), catégorie, priorité, pièces jointes
- Sélection d'asset lié (optionnel)

**Tickets/Show.vue**
- Header : référence, statut, priorité, SLA countdown
- Corps : description, timeline des commentaires
- Sidebar : infos ticket, assigné, dates, assets liés
- Actions selon le rôle : commenter, clôturer, réouvrir, noter la satisfaction

---

## 9. Services métier

### 9.1 TicketService

```php
class TicketService {
    public function create(array $data, User $requester): Ticket
    public function assign(Ticket $ticket, User $agent, User $assignedBy): void
    public function changeStatus(Ticket $ticket, string $status, User $changedBy): void
    public function addComment(Ticket $ticket, string $content, User $author, bool $isInternal): TicketComment
    public function close(Ticket $ticket, User $closedBy): void
    public function generateReference(): string  // TKT-2025-00042
    public function linkAsset(Ticket $ticket, Asset $asset): void
}
```

### 9.2 SlaService

```php
class SlaService {
    public function calculateDueDate(Ticket $ticket, SlaPolicy $policy): Carbon
    public function checkBreaches(): void  // Appelé par le scheduler
    public function getComplianceRate(Carbon $from, Carbon $to): float
    public function notifyBeforeBreach(Ticket $ticket): void
}
```

### 9.3 Scheduling (app/Console/Kernel.php)

```php
$schedule->command('sla:check')->everyFiveMinutes();
$schedule->command('reports:generate-monthly')->monthlyOn(1, '06:00');
$schedule->command('tickets:auto-close-resolved')->dailyAt('02:00'); // Ferme auto après X jours
```

---

## 10. Notifications

### 10.1 Canaux de notification
- **Base de données** (cloche in-app)
- **Email** (via templates configurables)
- **Optionnel** : Slack webhook (paramétrable dans les settings)

### 10.2 Événements → Notifications

| Événement | Destinataires | Canal |
|---|---|---|
| Ticket créé | Équipe/catégorie concernée | DB + Email |
| Ticket assigné | Agent assigné | DB + Email |
| Nouveau commentaire | Watchers, assigné | DB + Email |
| Commentaire interne | Agents seulement | DB |
| SLA à risque (80%) | Agent, Team Lead | DB + Email |
| SLA violé | Agent, Team Lead, Admin | DB + Email |
| Ticket résolu | Demandeur | DB + Email (avec lien satisfaction) |
| Ticket clôturé | Toutes les parties | DB |

---

## 11. API REST (pour intégrations futures)

### 11.1 Routes API

```php
// routes/api.php
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('tickets', Api\TicketController::class);
    Route::apiResource('assets', Api\AssetController::class);
    Route::get('reports/summary', Api\ReportController::class);

    // Webhooks entrants (pour Zabbix, Odoo)
    Route::post('webhooks/zabbix', [WebhookController::class, 'zabbix']);
    Route::post('webhooks/odoo', [WebhookController::class, 'odoo']);
});
```

---

## 12. Tests

### 12.1 Structure des tests

```
tests/
├── Feature/
│   ├── Auth/
│   │   └── AuthenticationTest.php
│   ├── Tickets/
│   │   ├── TicketCreationTest.php
│   │   ├── TicketAssignmentTest.php
│   │   ├── TicketStatusTest.php
│   │   └── TicketPermissionsTest.php
│   ├── Sla/
│   │   └── SlaCalculationTest.php
│   └── Assets/
│       └── AssetCrudTest.php
└── Unit/
    ├── TicketServiceTest.php
    └── SlaServiceTest.php
```

### 12.2 Factories & Seeders

```
database/
├── factories/
│   ├── UserFactory.php
│   ├── TicketFactory.php
│   ├── AssetFactory.php
│   └── CategoryFactory.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── RolesAndPermissionsSeeder.php  ← CRITIQUE : seeder en premier
    ├── DepartmentSeeder.php
    ├── CategorySeeder.php
    ├── SlaSeeder.php
    ├── TeamSeeder.php
    ├── UserSeeder.php                  ← crée un compte par rôle
    └── DemoDataSeeder.php              ← tickets et assets de démo
```

---

## 13. Configuration des settings (table settings)

Voici les clés à pré-peupler :

```php
'app.name'                  => 'HelpDesk Pro'
'app.logo'                  => null
'tickets.auto_close_days'   => 7       // Fermeture auto des tickets résolus
'tickets.allow_reopen'      => true
'tickets.satisfaction'      => true    // Activer le scoring satisfaction
'sla.business_hours_start'  => '08:00'
'sla.business_hours_end'    => '18:00'
'sla.business_days'         => [1,2,3,4,5]  // Lun-Ven
'notifications.email'       => true
'notifications.slack_webhook' => null
'reports.email_recipients'  => []
```

---

## 14. Commandes d'installation

### 14.1 Ordre d'exécution pour Claude Code

```bash
# 1. Structure du projet
composer create-project laravel/laravel helpdesk-pro
cd helpdesk-pro

# 2. Packages backend
composer require \
  filament/filament:"^3.0" \
  spatie/laravel-permission \
  tightenco/ziggy \
  inertiajs/inertia-laravel \
  league/flysystem-aws-s3-v3 \
  laravel/horizon \
  laravel/pulse \
  spatie/laravel-activitylog

# 3. Packages frontend
npm install @inertiajs/vue3 vue@latest @vitejs/plugin-vue \
  tailwindcss @tailwindcss/vite \
  pinia @vueuse/core \
  @tiptap/vue-3 @tiptap/starter-kit \
  lucide-vue-next \
  date-fns

# 4. Installation Filament
php artisan filament:install --panels

# 5. Migrations dans l'ordre
php artisan migrate

# 6. Seeders
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=DepartmentSeeder
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=SlaSeeder
php artisan db:seed --class=TeamSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=DemoDataSeeder

# 7. Storage
php artisan storage:link
```

---

## 15. Comptes de démo à créer par le seeder

| Email | Mot de passe | Rôle |
|---|---|---|
| superadmin@helpdesk.local | password | Super Admin |
| admin@helpdesk.local | password | Admin |
| dsi@helpdesk.local | password | DSI Manager |
| teamlead@helpdesk.local | password | Team Lead |
| agent1@helpdesk.local | password | Agent |
| agent2@helpdesk.local | password | Agent |
| user1@helpdesk.local | password | User |
| user2@helpdesk.local | password | User |

---

## 16. Priorités d'implémentation pour Claude Code

### Phase 1 — Fondations (à faire en premier)
1. Configuration Docker complète (docker-compose + Dockerfiles + nginx.conf)
2. Migrations dans le bon ordre (users → departments → categories → tickets → etc.)
3. Modèles Eloquent avec relations, casts, et scopes
4. `RolesAndPermissionsSeeder` avec toutes les permissions
5. Authentification Laravel Breeze/Jetstream adapté Inertia+Vue

### Phase 2 — Back-office Filament
1. `AdminPanelProvider` et `SuperAdminPanelProvider`
2. `TicketResource` (le plus complexe)
3. `UserResource` avec gestion des rôles
4. `AssetResource`
5. Dashboard avec widgets stats

### Phase 3 — Interface Inertia
1. Layout principal (`AppLayout.vue`) avec sidebar et notifications
2. Dashboard utilisateur/agent
3. CRUD tickets (Create et Show en priorité)
4. Système de commentaires
5. Upload pièces jointes (Minio/S3)

### Phase 4 — Métier avancé
1. `SlaService` + scheduler + notifications de breach
2. `TicketObserver` pour l'audit trail automatique
3. Notifications (DB + Email avec templates)
4. `ReportService` + page rapport Filament

### Phase 5 — Qualité & API
1. Tests Feature pour les cas critiques
2. Routes API v1 + Sanctum
3. Webhooks entrants (Zabbix stub)
4. Documentation des endpoints API

---

## 17. Points d'attention critiques

> **⚠️ IMPORTANT pour Claude Code**

1. **RBAC partout** : toujours vérifier les permissions via `Policy` dans les controllers. Ne jamais bypasser avec `can()` hardcodé dans les vues.

2. **TicketObserver obligatoire** : tous les changements sur un ticket (statut, assigné, priorité) doivent créer une entrée dans `ticket_history` automatiquement.

3. **SLA calculé à la création** : dès qu'un ticket est créé, `due_at` doit être calculé et persisté immédiatement via `SlaService`.

4. **Filament vs Inertia séparés** : les panels Filament sont sur `/admin` et `/superadmin`. L'interface Inertia est sur `/` (après auth). Ne pas mélanger les layouts.

5. **Files de travail (queues)** : toutes les notifications et jobs doivent passer par la queue Redis, jamais en synchrone.

6. **Soft deletes** sur `tickets` et `assets` uniquement.

7. **Référence ticket auto** : format `TKT-YYYY-NNNNN` avec padding 5 chiffres, généré atomiquement (pas de collision).

8. **Commentaires internes** : `is_internal = true` → visible uniquement par les agents/admins, jamais par le demandeur (User).

9. **Upload fichiers** : toujours via Minio (driver `s3` configuré pour pointer Minio en dev). Pas de stockage en `public/`.

10. **Politique de mots de passe** : en production, forcer la validation forte. Le seeder utilise `password` uniquement pour le dev.

---

## 18. Variables d'environnement `.env`

```env
APP_NAME="HelpDesk Pro"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=helpdesk
DB_USERNAME=helpdesk
DB_PASSWORD=secret

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=redis
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS=noreply@helpdesk.local
MAIL_FROM_NAME="HelpDesk Pro"

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=minio_access
AWS_SECRET_ACCESS_KEY=minio_secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=helpdesk
AWS_ENDPOINT=http://minio:9000
AWS_USE_PATH_STYLE_ENDPOINT=true

FILAMENT_FILESYSTEM_DISK=s3
```

---

*Document généré pour Claude Code — Version 1.0*  
*Stack : Laravel 12 · Filament 3 · Inertia.js + Vue 3 · PostgreSQL · Redis · Docker*
