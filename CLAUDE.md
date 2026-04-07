# CLAUDE.md — GoalHub Platform
## Udhëzues i Plotë për Implementim me Claude Code

> **Ky dokument i tregon Claude Code saktësisht çfarë të ndërtojë, si ta strukturojë
> dhe në çfarë radhe — faza pas faze.**

---

## STACK DHE KONFIGURIMI

```
Backend:   Laravel 11 (PHP 8.3+)
Frontend:  Blade + Tailwind CSS + Alpine.js
Databaza:  MySQL 8.0+
Auth:      Laravel Sanctum
Server:    Apache / Nginx
```

---

## STRUKTURA E FOLDERËVE

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          ← 9 kontrollues (Admin)
│   │   ├── Trainer/        ← 8 kontrollues (Trajner)
│   │   ├── Player/         ← 5 kontrollues (Lojtar)
│   │   ├── Parent/         ← 4 kontrollues (Prind)
│   │   ├── Finance/        ← 5 kontrollues (Financier)
│   │   └── Auth/           ← login, logout, reset
│   ├── Middleware/
│   │   └── RoleMiddleware.php
│   └── Requests/           ← FormRequest për validim
├── Models/                 ← 13 modele
├── Services/               ← logjika e biznesit (e ndarë nga kontrolluesit)
│   ├── InjuryService.php
│   ├── FeeService.php
│   ├── AttendanceService.php
│   └── NotificationService.php
└── Policies/               ← autorizimet per model

resources/
└── views/
    ├── admin/
    ├── trainer/
    ├── player/
    ├── parent/
    ├── finance/
    ├── auth/
    └── layouts/
        ├── admin.blade.php
        ├── trainer.blade.php
        ├── player.blade.php
        ├── parent.blade.php
        └── finance.blade.php

routes/
├── web.php                 ← route kryesore
├── admin.php               ← route të Administratorit
├── trainer.php             ← route të Trajnerit
├── player.php              ← route të Lojtarit
├── parent.php              ← route të Prindit
└── finance.php             ← route të Financierit

database/
├── migrations/             ← 13 tabela
└── seeders/
    ├── DatabaseSeeder.php
    ├── UserSeeder.php
    └── ClubSeeder.php
```

---

## ROLET DHE AKSESI

| Roli | Vlera në DB | Ngjyra Badge | Middleware |
|------|-------------|--------------|------------|
| Administrator | `administrator` | #1a9e5c | `role:administrator` |
| Trajner Kryesor | `trainer` | #1a9e5c | `role:trainer` |
| Lojtar | `player` | #f5a623 | `role:player` |
| Prind / Kujdestar | `parent` | #534ab7 | `role:parent` |
| Financier | `financier` | #185fa5 | `role:financier` |

---

## NGJYRAT E IDENTITETIT (përdor gjithmonë këto)

```
GREEN       = #1a9e5c   ← ngjyra kryesore e platformës
GREEN_LIGHT = #e8f7f0   ← sfond i lehte jeshil
GREEN_DARK  = #0d5c36   ← tekst mbi sfond jeshil
BLUE        = #185fa5   ← Financier / badge blu
ORANGE      = #f5a623   ← Lojtar / kujdes
RED         = #e24b4a   ← gabim / lëndim
PURPLE      = #534ab7   ← Prind
DARK        = #1a1a1a   ← tekst kryesor
GRAY        = #6b6b6b   ← tekst dytësor
```

**Ngjyrat e ekipeve:**
```
Ekipi i Parë = #1a9e5c
U21          = #185fa5
U17          = #ba7517
U15          = #993556
U13          = #534ab7
```

---

## TË DHËNAT DEMO (për seeder)

```
Klubi:     FC Prishtina
Trajner:   Rexhep Hyseni (RH)
Lojtarë:   Ardit Llapashtica (SU, Nr.9), Mergim Berisha (ML, Nr.8), Dren Hyseni (MB, Nr.5)
Prind:     Besnik Gashi — prind i Agon Gashit (ML, Nr.7)
Financier: Faton Krasniqi
```

---

---

# FAZAT E IMPLEMENTIMIT

---

## FAZA 1 — Setup, Databaza dhe Autentikimi

### Çfarë bëhet në këtë fazë:
- Instalimi i Laravel 11
- Konfigurimi i `.env` (DB, mail, app)
- Krijimi i të gjitha migrimeve (13 tabela)
- Seeders me të dhëna demo
- Sistemi i autentikimit me role
- Middleware `RoleMiddleware`
- Layouts bazë për secilin rol

### Migracionet — radha e krijimit:

```
1.  users
2.  clubs
3.  teams
4.  players
5.  trainings
6.  training_attendance
7.  matches
8.  match_player_stats
9.  injuries
10. membership_fees
11. player_ratings
12. messages
13. notifications
14. training_library
```

### Skema e tabelave:

#### users
```sql
id, name, email, password, role (ENUM: administrator|trainer|player|parent|financier),
avatar, language (ENUM: sq|en), is_active (BOOL DEFAULT 1),
last_login_at (TIMESTAMP NULL), remember_token, timestamps
```

#### clubs
```sql
id, name, logo, address, phone, email, founded_year, timestamps
```

#### teams
```sql
id, club_id (FK→clubs), name, color_hex, trainer_id (FK→users NULL),
season, timestamps
```

#### players
```sql
id, user_id (FK→users), team_id (FK→teams), jersey_number (TINYINT),
position (ENUM: PO|MB|ML|SU), date_of_birth, nationality,
contract_start (DATE NULL), contract_end (DATE NULL),
ffk_license (VARCHAR NULL),
health_status (ENUM: active|injured|rehabilitation|suspended DEFAULT active),
timestamps
```

#### trainings
```sql
id, team_id (FK→teams), trainer_id (FK→users),
type (ENUM: tactical|physical|recovery|regular),
field, scheduled_at (DATETIME), duration_minutes (SMALLINT),
notes (TEXT NULL), timestamps
```

#### training_attendance
```sql
id, training_id (FK→trainings), player_id (FK→players),
status (ENUM: present|absent|unconfirmed DEFAULT unconfirmed),
reason (TEXT NULL), confirmed_at (TIMESTAMP NULL), timestamps
```

#### matches
```sql
id, team_id (FK→teams), opponent, competition,
venue (ENUM: home|away), scheduled_at (DATETIME),
goals_for (TINYINT NULL), goals_against (TINYINT NULL),
status (ENUM: upcoming|played|cancelled DEFAULT upcoming),
transport_at (DATETIME NULL), notes (TEXT NULL), timestamps
```

#### match_player_stats
```sql
id, match_id (FK→matches), player_id (FK→players),
goals (TINYINT DEFAULT 0), assists (TINYINT DEFAULT 0),
minutes_played (SMALLINT NULL), yellow_cards (TINYINT DEFAULT 0),
red_cards (TINYINT DEFAULT 0), rating (DECIMAL(4,1) NULL), timestamps
```

#### injuries
```sql
id, player_id (FK→players), injury_type, occurred_during (ENUM: training|match|other),
injury_date, expected_return (DATE NULL),
status (ENUM: injured|rehabilitation|recovered),
description (TEXT NULL), treatment (TEXT NULL),
notify_admin (BOOL DEFAULT 1), timestamps
```

#### membership_fees
```sql
id, player_id (FK→players), month (DATE), amount (DECIMAL 8,2),
due_date (DATE), paid_at (DATE NULL),
status (ENUM: paid|unpaid|delayed|critical DEFAULT unpaid),
payment_method (ENUM: cash|bank_transfer|card NULL),
invoice_number (VARCHAR 50 NULL),
transaction_number (VARCHAR 100 NULL),
authorization_number (VARCHAR 100 NULL),
document_path (VARCHAR 255 NULL), timestamps
```

#### player_ratings
```sql
id, player_id (FK→players), trainer_id (FK→users),
technique (DECIMAL 4,1), physical (DECIMAL 4,1),
tactics (DECIMAL 4,1), consistency (DECIMAL 4,1), teamwork (DECIMAL 4,1),
average (DECIMAL 4,2 STORED GENERATED),
comment (TEXT NULL), rated_at (DATE), timestamps
```

#### messages
```sql
id, sender_id (FK→users), receiver_id (FK→users),
body (TEXT), is_read (BOOL DEFAULT 0), read_at (TIMESTAMP NULL), timestamps
```

#### notifications
```sql
id, user_id (FK→users), type (VARCHAR 100), title (VARCHAR 200),
body (TEXT NULL), source (ENUM: admin|trainer|platform),
is_read (BOOL DEFAULT 0), read_at (TIMESTAMP NULL), created_at
```

#### training_library
```sql
id, trainer_id (FK→users), title, level (ENUM: beginner|intermediate|advanced),
category (VARCHAR 100), description (TEXT NULL),
file_path (VARCHAR NULL), file_type (ENUM: mp4|gif|pdf NULL),
is_shared (BOOL DEFAULT 0), timestamps
```

### RoleMiddleware:

```php
// app/Http/Middleware/RoleMiddleware.php
public function handle($request, Closure $next, string $role): Response
{
    if (!auth()->check() || auth()->user()->role !== $role) {
        abort(403);
    }
    return $next($request);
}
```

### Route grupimet:

```php
// routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::middleware('role:administrator')->prefix('admin')
         ->group(base_path('routes/admin.php'));
    Route::middleware('role:trainer')->prefix('trainer')
         ->group(base_path('routes/trainer.php'));
    Route::middleware('role:player')->prefix('player')
         ->group(base_path('routes/player.php'));
    Route::middleware('role:parent')->prefix('parent')
         ->group(base_path('routes/parent.php'));
    Route::middleware('role:financier')->prefix('finance')
         ->group(base_path('routes/finance.php'));
});
```

### Rezultati i Fazës 1:
- [ ] Laravel 11 i instaluar dhe konfiguruar
- [ ] 13 tabela + migrimet e ekzekutuara
- [ ] Seeders me të dhëna demo
- [ ] Login / Logout funksional
- [ ] Redirect sipas rolit pas hyrjes
- [ ] Layouts bazë për secilin rol
- [ ] Middleware aktiv

---

## FAZA 2 — Modulet e Administratorit (9 module)

> **Pse i pari?** Administratori krijon të gjitha të dhënat bazë — lojtarët,
> ekipet, kuotat. Të gjitha rolet e tjera i lexojnë ose editojnë këto të dhëna.

### Modulet dhe kontrolluesit:

```
Admin\DashboardController       ← dashboard me statistika
Admin\ClubController            ← info klubi
Admin\UserController            ← menaxhimi i llogarive
Admin\TeamController            ← menaxhimi i ekipeve
Admin\PlayerController          ← CRUD lojtarësh
Admin\FinanceController         ← pamja financiare
Admin\CommunicationController   ← mesazhe + njoftime
Admin\ReportController          ← eksportim raportesh
Admin\SettingsController        ← cilësimet e platformës
```

### Radha e ndërtimit brenda fazës:

```
1. PlayerController   ← baza e gjithçkaje
2. TeamController     ← ekipet me lojtarët
3. DashboardController ← statistikat mblidhen tani
4. FinanceController  ← kuotat për lojtarët ekzistues
5. UserController     ← llogaritë e reja
6. CommunicationController
7. ReportController
8. ClubController
9. SettingsController
```

### Modelet dhe relacionet:

```php
// User hasOne Player
// Player belongsTo Team, belongsTo User
// Team hasMany Players, belongsTo Club
// Player hasMany Injuries, hasMany MembershipFees, hasMany PlayerRatings
// Training hasMany TrainingAttendances
// Match hasMany MatchPlayerStats
```

### Rregullat e biznesit për Administratorin:

```
- Pas regjistrimit të lëndimit → players.health_status ndryshon automatikisht
- Njoftim automatik kur kuota kalon afatin (queued job çdo natë)
- membership_fees.status ndryshohet automatikisht:
    unpaid → delayed  (pas due_date, ≤30 ditë)
    delayed → critical (>30 ditë pas due_date)
```

### Rezultati i Fazës 2:
- [ ] Dashboard Admin funksional me statistika live
- [ ] CRUD i plotë për lojtarët
- [ ] CRUD i plotë për ekipet
- [ ] Menaxhimi i kuotave me 4 statuse
- [ ] Dëshmi pagese sipas metodës
- [ ] Raportet e eksportueshme
- [ ] Mesazhet dhe njoftimet

---

## FAZA 3 — Modulet e Trajnerit (8 module)

### Modulet dhe kontrolluesit:

```
Trainer\DashboardController
Trainer\TeamController          ← ekipi im (lexim + vlerësime)
Trainer\TrainingController      ← stërvitjet + prezenca
Trainer\MatchController         ← ndeshjet + formacionet
Trainer\MedicalController       ← mjekësorja
Trainer\CommunicationController ← mesazhe + kanali
Trainer\AcademyController       ← Akademia e Trajnimeve
Trainer\SettingsController
```

### Radha e ndërtimit brenda fazës:

```
1. TrainingController + prezenca
2. MatchController
3. MedicalController  ← lëndimet me automatizim
4. TeamController     ← vlerësimet
5. AcademyController  ← upload file
6. DashboardController
7. CommunicationController
8. SettingsController
```

### Rregullat e biznesit për Trajnerin:

```
- Regjistrim lëndimi → players.health_status ndryshon automatikisht
- Notify Admin → dërgon notification te administratori
- Akademia: vetëm trainer mund të uploadojë/editojë/fshijë
- Tavola taktike: ruan formacionin si JSON në DB
```

### Tavola Taktike — struktura JSON:

```json
{
  "formation": "4-3-3",
  "players": [
    { "player_id": 1, "x": 0.5, "y": 0.9, "position": "PO" },
    { "player_id": 2, "x": 0.2, "y": 0.7, "position": "MB" }
  ],
  "canvas_width": 680,
  "canvas_height": 1050
}
```

### Rezultati i Fazës 3:
- [ ] Dashboard Trajner funksional
- [ ] Stërvitjet me konfirmim prezence nga lojtarët
- [ ] Ndeshjet me formacione
- [ ] Mjekësorja me automatizim statusi
- [ ] Vlerësimet 5-kritere
- [ ] Akademia e Trajnimeve me upload
- [ ] Tavola taktike 2D
- [ ] Mesazhet + kanali i ekipit

---

## FAZA 4 — Modulet e Lojtarit (5 module)

### Modulet dhe kontrolluesit:

```
Player\DashboardController
Player\ProfileController        ← profil vetëm lexim + statistika
Player\TrainingMatchController  ← stërvitjet + prezenca ime
Player\CommunicationController  ← mesazhe + njoftime
Player\SettingsController
```

### Radha e ndërtimit brenda fazës:

```
1. ProfileController    ← statistikat, vlerësimet, lëndimet
2. TrainingMatchController ← prezenca ime + ndeshjet
3. DashboardController
4. CommunicationController
5. SettingsController
```

### Kufizime të rëndësishme:

```
- Lojtari NUK mund të editojë të dhënat e profilit (emrin, pozicionin etj.)
- Lojtari konfirmon VETËM prezencën e tij
- Akademia: vetëm shikon — is_shared = 1
- Mesazhe: vetëm me trajner dhe admin (jo me lojtarë të tjerë)
```

### Rezultati i Fazës 4:
- [ ] Dashboard Lojtar
- [ ] Profili vetëm lexim + statistika sezon
- [ ] Konfirmim prezence stërvitje
- [ ] Vlerësimet dhe lëndimet personale
- [ ] Dokumentet zyrtare
- [ ] Mesazhet + kanali ekipit
- [ ] Akademia — vetëm shikim

---

## FAZA 5 — Modulet e Prindit (4 module)

### Modulet dhe kontrolluesit:

```
Parent\DashboardController
Parent\ChildController          ← fëmija im (profil, stat, prezencë, vlerësime)
Parent\CommunicationController  ← mesazhe me trajner/admin
Parent\SettingsController
```

### Radha e ndërtimit brenda fazës:

```
1. ChildController      ← 4 nënmodule
2. DashboardController
3. CommunicationController
4. SettingsController
```

### Kufizime të rëndësishme:

```
- Prindi sheh VETËM të dhënat e fëmijës të lidhur
- Çdo gjë vetëm lexim — asnjë editim
- Kuotat: vetëm shikon statusin, NUK paguan
- Mesazhe: vetëm me trajner dhe admin
```

### Lidhja Prind–Fëmijë:

```sql
-- Tabela: parent_player (pivot)
parent_id (FK→users), player_id (FK→players), PRIMARY KEY (parent_id, player_id)
```

> **Shënim:** Shto këtë tabelë pivot në Fazën 1 me migracionet.

### Rezultati i Fazës 5:
- [ ] Dashboard Prind me kuotën + aktivitetet
- [ ] Profili i fëmijës vetëm lexim
- [ ] Statistikat e fëmijës
- [ ] Prezenca e fëmijës
- [ ] Vlerësimet e fëmijës
- [ ] Mesazhet me trajnerin/administratorin

---

## FAZA 6 — Modulet e Financierit (5 module)

### Modulet dhe kontrolluesit:

```
Finance\DashboardController
Finance\FeeController           ← kuotat + pagesa + dëshmi
Finance\ExpenseController       ← shpenzimet
Finance\ReportController        ← raportet financiare
Finance\SettingsController
```

### Radha e ndërtimit brenda fazës:

```
1. FeeController        ← kuotat me 4 statuse + dëshmi pagese
2. ExpenseController
3. DashboardController
4. ReportController     ← eksportim
5. SettingsController
```

### Logjika e dëshmisë së pagesës:

```php
// FeeService.php
public function registerPayment(MembershipFee $fee, array $data): void
{
    $fee->update([
        'paid_at'                => now(),
        'status'                 => 'paid',
        'payment_method'         => $data['method'],
        'invoice_number'         => $data['invoice_number'] ?? null,      // cash
        'transaction_number'     => $data['transaction_number'] ?? null,  // bank
        'authorization_number'   => $data['authorization_number'] ?? null,// card
        'document_path'          => $data['document'] ?? null,
    ]);
}
```

### Rezultati i Fazës 6:
- [ ] Dashboard Financier me statistika
- [ ] Lista kuotave me 4 statuse
- [ ] Regjistrim pagese me dëshmi sipas metodës
- [ ] Shpenzimet me kategori
- [ ] Raportet mujore/vjetore
- [ ] Eksportim Excel + PDF

---

## FAZA 7 — Testimi, Optimizimi dhe Deploy

### Testimi:

```
- Unit tests: Services (InjuryService, FeeService, AttendanceService)
- Feature tests: çdo route me autorizim
- UAT: testo me të gjitha 5 rolet
```

### Optimizimi:

```php
// Eager loading gjithmonë (shmang N+1)
Player::with(['team', 'injuries', 'ratings', 'fees'])->get();

// Cache për statistika dashboard
Cache::remember('admin_stats', 300, fn() => $this->buildStats());

// Indekset MySQL të rëndësishme
players: team_id, health_status
membership_fees: player_id, status, due_date
trainings: team_id, scheduled_at
notifications: user_id, is_read
```

### Deploy checklist:

```
- [ ] .env production (APP_ENV=production, APP_DEBUG=false)
- [ ] php artisan config:cache
- [ ] php artisan route:cache
- [ ] php artisan view:cache
- [ ] Cron job për automatizim kuotash
- [ ] Queue worker për njoftime
- [ ] Storage link (php artisan storage:link)
- [ ] Backup databaze
```

---

## SHËRBIME (Services) — Logjika e Biznesit

### InjuryService — pas regjistrimit të lëndimit:

```php
public function register(array $data): Injury
{
    $injury = Injury::create($data);

    // 1. Ndrysho statusin e lojtarit
    $injury->player->update(['health_status' => $data['status']]);

    // 2. Njofto administratorin nëse është zgjedhur
    if ($data['notify_admin']) {
        $this->notificationService->send(
            type: 'injury_registered',
            source: 'trainer',
            title: "{$injury->player->user->name} — lëndim i regjistruar",
        );
    }

    return $injury;
}
```

### FeeStatusService — ekzekutohet çdo natë (Cron):

```php
public function updateStatuses(): void
{
    MembershipFee::where('status', '!=', 'paid')
        ->where('due_date', '<', today())
        ->each(function ($fee) {
            $days = today()->diffInDays($fee->due_date);
            $fee->update([
                'status' => $days > 30 ? 'critical' : 'delayed'
            ]);
        });
}
```

### NotificationService:

```php
public function send(string $type, string $source, string $title,
                     int $userId, ?string $body = null): void
{
    Notification::create([
        'user_id' => $userId,
        'type'    => $type,
        'source'  => $source,
        'title'   => $title,
        'body'    => $body,
    ]);
}
```

---

## RREGULLAT E KODIT

```
1. Çdo kontrollues ka VETËM metodat: index, show, create, store, edit, update, destroy
2. Logjika e biznesit shkon GJITHMONË në Services — kurrë në kontrollues
3. Validimi bëhet GJITHMONË me FormRequest — kurrë inline
4. Autorizioni kontrollohet me Policies — kurrë me if në kontrollues
5. Eager loading GJITHMONË — kurrë lazy loading në listim
6. Emërtimi: CamelCase për klasa, snake_case për kolona DB, kebab-case për routes
```

---

## GJENDJA AKTUALE

| Faza | Statusi |
|------|---------|
| Faza 1 — Setup + DB + Auth | ⏳ Radhë |
| Faza 2 — Administratori | ⏳ Radhë |
| Faza 3 — Trajneri | ⏳ Radhë |
| Faza 4 — Lojtari | ⏳ Radhë |
| Faza 5 — Prindi | ⏳ Radhë |
| Faza 6 — Financieri | ⏳ Radhë |
| Faza 7 — Deploy | ⏳ Radhë |

---

## FILLIMI — Komanda e parë

```bash
composer create-project laravel/laravel goalhub
cd goalhub
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

**Pastaj fillo me Fazën 1.**
