# GoalHub — Funksionaliteti i Plotë i Platformës

> Dokumentim i detajuar i secilit rol, moduleve dhe nënmoduleve.
> Bazuar tërësisht në kodin ekzistues të platformës.

---

## ROLET E PLATFORMËS

| Roli | Prefiks URL | Ngjyra |
|------|-------------|--------|
| Administrator | `/admin` | #1a9e5c (Jeshil) |
| Trajner | `/trainer` | #1a9e5c (Jeshil) |
| Lojtar | `/player` | #f5a623 (Portokalli) |
| Prind / Kujdestar | `/parent` | #534ab7 (Vjollcë) |
| Financier | `/finance` | #185fa5 (Blu) |

---

---

# 1. ADMINISTRATORI

> Roli kryesor i platformës. Administratori krijon dhe menaxhon të gjitha
> të dhënat bazë — lojtarët, ekipet, llogaritë, kuotat. Të gjitha rolet
> e tjera punojnë mbi të dhënat e krijuara nga administratori.

---

## 1.1 Dashboard

Faqja kryesore e administratorit me pamje të përgjithshme të gjendjes
aktuale të klubit.

**Çfarë shfaqet:**
- Numri total i lojtarëve aktiv
- Numri i ekipeve
- Kuotat e papaguara (me statusin e tyre)
- Lëndimet aktive
- Stërvitjet e planifikuara
- Ndeshjet e ardhshme
- Aktiviteti i fundit i platformës

---

## 1.2 Lojtarët

Moduli qendror i platformës. Administratori ka kontroll të plotë mbi
çdo lojtar.

### 1.2.1 Lista e Lojtarëve (`/admin/players`)
- Shfaq të gjithë lojtarët e regjistruar
- Filtrim sipas ekipit, pozicionit dhe statusit shëndetësor
- Kërkim me emër
- Shfaq numrin e fanellës, pozicionin, ekipin dhe statusin
- Çdo lojtar ka badge me ngjyrën e ekipit të tij

### 1.2.2 Regjistro Lojtar të Ri (`/admin/players/create`)
**Të dhënat që regjistrohen:**
- Emri i plotë (krijon llogari automatike me email)
- Emri i përdoruesit dhe fjalëkalimi
- Data e lindjes (DD/MM/YYYY)
- Nacionaliteti
- Numri i fanellës
- Pozicioni (PO, MB, ML, SU)
- Ekipi
- Licenca FFK
- Lloji i kontratës (Anëtarësi ose Kontraktual)
- Fillimi dhe mbarimi i kontratës
- Gjenerimi automatik i kuotave mujore pas regjistrimit

### 1.2.3 Profili i Lojtarit (`/admin/players/{player}`)
- Të dhënat personale dhe sportive
- Statusi shëndetësor aktual (Aktiv / I Lënduar / Rehabilitim / Pezulluar)
- Ndryshim i drejtpërdrejtë i statusit shëndetësor

### 1.2.4 Edito Lojtarin (`/admin/players/{player}/edit`)
- Ndryshim i të gjitha të dhënave të regjistrimit
- Ndryshim i ekipit, pozicionit, numrit të fanellës
- Ndryshim i të dhënave të kontratës

### 1.2.5 Mjekësorja e Lojtarit (`/admin/players/{player}` → tab mjekësor)
- Regjistrim i lëndimeve të reja drejtpërdrejt nga profili
- Historia e plotë mjekësore e lojtarit
- Ndryshimi i statusit mjekësor ndikon automatikisht në `health_status`

### 1.2.6 Statistikat e Lojtarit (`/admin/players/statistics`)
- Statistikat e ndeshjes: gola, asiste, minuta të luajtura, karta
- Statistikat e stërvitjes: prezenca, mungesa

### 1.2.7 Vlerësimet e Lojtarit (`/admin/players/ratings`)
- Lista e të gjitha vlerësimeve të dhëna nga trajnerët
- Shfaq notën mesatare dhe notat për secilën kategori
- Administratori mund të shtojë edhe ai vetë vlerësim

### 1.2.8 Fshi Lojtar
- Fshirje e llogarisë dhe të gjitha të dhënave të lidhura

---

## 1.3 Ekipet

### 1.3.1 Lista e Ekipeve (`/admin/teams`)
- Të gjitha ekipet me ngjyrën identifikuese
- Numri i lojtarëve per ekip
- Trajneri i caktuar
- Sezoni aktiv

### 1.3.2 Krijo / Edito Ekip
- Emri i ekipit
- Ngjyra (hex) — e përdorur gjithandej për identifikim visual
- Caktimi i trajnerit kryesor
- Sezoni

### 1.3.3 Detajet e Ekipit (`/admin/teams/{team}`)
- Lista e lojtarëve me pozicionet dhe numrat e fanellave
- Informacione mbi trajnerin

### 1.3.4 Transferimet (`/admin/teams/transfers`)
- Lëvizja e lojtarëve ndërmjet ekipeve
- Zgjedhja e lojtarit dhe ekipit të destinacionit
- Regjistrim i datës së transferimit

### 1.3.5 Statistikat e Ekipit (`/admin/teams/statistics`)
- Statistika grupe për të gjithë ekipin
- Prezenca mesatare në stërvitje
- Gola dhe asiste si ekip

---

## 1.4 Llogaritë e Përdoruesve

### 1.4.1 Lista e Përdoruesve (`/admin/users`)
- Të gjithë përdoruesit e platformës (të gjitha rolet)
- Filtrim sipas rolit
- Statusi aktiv/joaktiv
- Data e hyrjes së fundit

### 1.4.2 Krijo Llogari të Re
- Emri, email, fjalëkalimi
- Roli (administrator, trajner, financier, prind etj.)
- Gjuha e ndërfaqes (shqip/anglisht)

### 1.4.3 Edito / Fshi Llogari
- Ndryshim i të dhënave personale
- Aktivizim / Çaktivizim i llogarisë (toggle)

### 1.4.4 Ndrysho Rolin (`/admin/users/{user}/change-role`)
- Ndryshim i rolit të çdo përdoruesi
- Pamja e të gjitha roleve dhe numri i përdoruesve per rol

### 1.4.5 Aktiviteti i Përdoruesve (`/admin/users/activity`)
- Log i veprimeve të kryera nga çdo llogari

---

## 1.5 Ndeshjet

### 1.5.1 Lista e Ndeshjeve (`/admin/matches`)
- Të gjitha ndeshjet: të ardhshme, të luajtura, të anuluara
- Filtrim sipas statusit dhe ekipit
- Rezultati dhe kundërshtari

### 1.5.2 Planifiko Ndeshje të Re
**Të dhënat:**
- Ekipi
- Kundërshtari
- Kompeticion
- Vendi (Shtëpi / Jashtë)
- Data dhe ora
- Ora e transportit (nëse ka)
- Shënime

### 1.5.3 Edito / Regjistro Rezultat
- Ndryshim i të dhënave të ndeshjës
- Regjistrimi i golave: për dhe kundër

### 1.5.4 Detajet e Ndeshjës (`/admin/matches/{match}`)
- Rezultati final
- Statistikat e lojtarëve: gola, asiste, minuta, karta, vlerësim

---

## 1.6 Mjekësorja

### 1.6.1 Lista e Lëndimeve (`/admin/medical`)
- Të gjitha lëndimet aktive nëpër të gjitha ekipet
- Statusi: I Lënduar / Rehabilitim / Shëruar
- Lojtari, lloji i lëndimit, data

### 1.6.2 Detajet e Lëndimit (`/admin/medical/{injury}`)
- Informacioni i plotë i lëndimit
- Historia e ndryshimeve të statusit

---

## 1.7 Financat (Pamja Administrative)

### 1.7.1 Dashboard Financiar (`/admin/finance`)
- Pasqyrë e gjendjes financiare
- Kuotat e papaguara, të vonuara, kritike
- Të ardhurat e muajit aktual

### 1.7.2 Lista e Kuotave (`/admin/finance/fees`)
- Të gjitha kuotat mujore të lojtarëve
- 4 statuse:
  - **unpaid** — e papaguar, brenda afatit
  - **delayed** — e vonuar (kaloi afatin, ≤30 ditë)
  - **critical** — kritike (>30 ditë pas afatit)
  - **paid** — e paguar
- Filtrim sipas statusit, ekipit, muajit

### 1.7.3 Detajet dhe Pagesa (`/admin/finance/{fee}`)
- Shfaq kuotën specifike
- Regjistrim pagese me metodë:
  - **Cash** → numri i faturës
  - **Transfer bankar** → numri i transaksionit
  - **Kartë** → numri i autorizimit
- Shtimi i dokumentit dëshmi

### 1.7.4 Raportet (`/admin/finance/reports`)
- Statistika financiare sipas periudhës
- Totali i mbledhur vs. i papaguar

---

## 1.8 Raportet

### 1.8.1 Raportet Kryesore (`/admin/reports`)
- Pasqyrë e të gjitha kategorive

### 1.8.2 Raportet e Ndeshjeve (`/admin/reports/matches`)
- Statistikat e ndeshjeve sipas ekipit dhe kompeticionit
- Gola, fitore, humbje, barazime

### 1.8.3 Raportet Financiare (`/admin/reports/finance`)
- Historiku i pagesave
- Kuotat sipas statusit dhe periudhës

### 1.8.4 Aktiviteti i Platformës (`/admin/reports/activity`)
- Veprimet e kryera nga të gjithë përdoruesit

---

## 1.9 Komunikimi

### 1.9.1 Njoftime (`/admin/communication`)
- Dërgim njoftimesh te grupe përdoruesish (sipas rolit)
- Njoftimet shfaqen te çdo përdorues i adresuar

### 1.9.2 Mesazhet Direkte (`/admin/communication/messages`)
- Bisedë 1-me-1 me çdo përdorues të platformës
- Lista e kontakteve me mesazhin e fundit dhe njoftimet e palexuara
- Kërkim dhe filtrim sipas rolit

### 1.9.3 Kanali i Ekipit (`/admin/communication/channels`)
- Mesazhe grupore me çdo ekip
- Të gjithë anëtarët e ekipit shohin mesazhet e kanalit

---

## 1.10 Klubi

### 1.10.1 Profili i Klubit (`/admin/club/profili`)
- Emri, logo, adresa, telefoni, email, viti i themelimit
- Përshkrimi i klubit

### 1.10.2 Sezoni (`/admin/club/sezoni`)
- Lista e sezoneve të regjistruara
- Krijo sezon të ri (emri, data fillim/mbarim, kompeticionet)
- Aktivizo sezonin aktual
- Fshi sezon

### 1.10.3 Fushat e Stërvitjes (`/admin/club/fushat`)
- Lista e fushave
- Krijo / Edito fushë: emri, lloji (artificiale/natyrale/sallë),
  statusi, adresa, kapaciteti, ndriçimi, zhveshtëtoret
- Disponibiliteti i fushës sipas orarit (i përdorur nga trajnerët
  kur planifikojnë stërvitje)

---

## 1.11 Kompeticionet

- Lista e kompeticioneve aktive dhe joaktive
- Shto kompeticion të ri (emri)
- Aktivizo / Çaktivizo kompeticion
- Fshi kompeticion

---

## 1.12 Cilësimet

### 1.12.1 Llogaria (`/admin/settings/llogaria`)
- Ndryshim i emrit dhe të dhënave personale
- Ndryshim i email-it
- Ndryshim i fjalëkalimit

### 1.12.2 Klubi (`/admin/settings/klubi`)
- Redaktim i informacionit të klubit

### 1.12.3 Sezoni (`/admin/settings/sezoni`)
- Shfaq dhe krijon sezon direkt nga cilësimet (modal)

### 1.12.4 Njoftimet (`/admin/settings/njoftimet`)
- Cilësimet e preferencave të njoftimeve

### 1.12.5 Siguria (`/admin/settings/siguria`)
- Opsionet e sigurisë së llogarisë

---

---

# 2. TRAJNERI

> Trajneri menaxhon ekipin e tij në aspektin sportiv dhe mjekësor.
> Nuk ka akses në financat dhe nuk mund të krijojë/fshijë llogari.
> Gjithçka e tij ka të bëjë me ekipin, stërvitjet, ndeshjet dhe lojtarët.

---

## 2.1 Dashboard

**Çfarë shfaqet:**
- Ekipi i tij me statusin e lojtarëve
- Stërvitja e ardhshme (data, ora, fusha)
- Ndeshja e ardhshme
- Lojtarë me lëndime aktive
- Prezenca e fundit e stërvitjes
- Njoftime të palexuara

---

## 2.2 Stërvitjet

### 2.2.1 Lista e Stërvitjeve (`/trainer/trainings`)
- Të gjitha stërvitjet e ekipit të tij
- Filtrim sipas tipit dhe statusit të prezencës
- Shfaq: data, ora, fusha, lloji, numri i prezentëve

### 2.2.2 Planifiko Stërvitje të Re (`/trainer/trainings/create`)
**Të dhënat:**
- Lloji: Rregullt / Taktike / Fizike / Rikuperim
- Data (DD/MM/YYYY) dhe Ora (HH:MM)
- Kohëzgjatja në minuta
- Fusha — me kontroll disponibiliteti në kohë reale (AJAX):
  shfaq statusin e çdo fushe (E lirë / E zënë / Jashtë orarit)
  bazuar në datën, orën dhe kohëzgjatjen e zgjedhur
- Shënime

### 2.2.3 Detajet e Stërvitjes (`/trainer/trainings/{training}`)
- Informacioni i plotë i stërvitjes
- Lista e prezencës me statusin e çdo lojtari
- Shfaq arsyen e mungesës nëse është dhënë

### 2.2.4 Regjistro Prezencën (`/trainer/trainings/{training}/attendance`)
- Shëno çdo lojtar si: Prezent / Mungues
- Kalo me shpejtësi nëpër listë
- Pas finalizimit, data dhe ora nuk mund të ndryshohen

### 2.2.5 Edito Stërvitjen
- Ndryshim i të dhënave (nëse prezenca nuk është finalizuar)
- Nëse prezenca është finalizuar, data/ora bëhen vetëm lexim

---

## 2.3 Ndeshjet

> Trajneri sheh ndeshjet e ekipit të tij — nuk i krijon (i krijon Admini).

### 2.3.1 Lista e Ndeshjeve (`/trainer/matches`)
- Ndeshjet e ekipit të tij: të ardhshme dhe të luajtura
- Rezultati, kundërshtari, kompetizioni, vendi

### 2.3.2 Detajet e Ndeshjës (`/trainer/matches/{match}`)
- Informacioni i plotë
- Statistikat ekzistuese të lojtarëve
- Ora e transportit nëse është vendosur

### 2.3.3 Statistikat e Ndeshjës (`/trainer/matches/{match}/stats`)
- Regjistron statistikat e çdo lojtari:
  - Gola, Asiste
  - Minuta të luajtura
  - Karta të verdha / të kuqe
  - Vlerësim i lojës (decimal)

---

## 2.4 Mjekësorja

### 2.4.1 Lista e Lëndimeve (`/trainer/medical`)
- Të gjitha lëndimet aktive të ekipit të tij
- Statusi: I Lënduar / Rehabilitim
- Lojtari, lloji i lëndimit, data e lëndimit, kthimi i pritshëm

### 2.4.2 Regjistro Lëndim (`/trainer/medical/create`)
**Të dhënat:**
- Lojtari (zgjedhje nga lista e ekipit)
- Lloji i lëndimit (tekst i lirë)
- Ndodhi gjatë: Stërvitje / Ndeshje / Tjetër
- Statusi fillestar: I Lënduar / Rehabilitim
- Data e lëndimit (DD/MM/YYYY)
- Kthimi i pritshëm (DD/MM/YYYY, opsional)
- Përshkrimi i lëndimit
- Trajnimi i rekomanduar / Mjekimi
- Opsion: Njoftoni administratorin (dërgon automatikisht njoftim)
- **Automatizim:** ndryshohet `health_status` i lojtarit menjëherë

### 2.4.3 Detajet e Lëndimit (`/trainer/medical/{injury}`)
- Informacioni i plotë
- Historiku i ndryshimeve

### 2.4.4 Edito Lëndimin
- Ndryshim i statusit, datave, përshkrimit, trajnimit
- Statusi mund të ndryshohet: I Lënduar → Rehabilitim → Shëruar

### 2.4.5 Regjistro Shërim (`/trainer/medical/{injury}/recover`)
- Data e shërimit (nuk mund të jetë para datës së lëndimit)
- Shënime nga raporti i mjekut
- **Automatizim:** `health_status` i lojtarit kthehet në `active`

---

## 2.5 Ekipi — Menaxhimi

### 2.5.1 Lista e Ekipit (`/trainer/team`)
- Të gjithë lojtarët e ekipit të tij
- Pozicioni, numri i fanellës, statusi shëndetësor
- Lidhje e shpejtë te profili dhe vlerësimi i çdo lojtari

### 2.5.2 Profili i Lojtarit (`/trainer/team/{player}`)
- Të dhënat personale dhe sportive (vetëm lexim)
- Statistikat: gola, asiste, prezenca
- Lëndimet aktive dhe historiku mjekësor
- Vlerësimet e dhëna

### 2.5.3 Vlerëso Lojtar (`/trainer/team/{player}/rate`)
**5 kritere vlerësimi (shkallë 1.0 – 10.0):**
- Teknika
- Fiziku
- Taktika
- Vazhdueshmëria
- Puna në ekip
- Data e vlerësimit (DD/MM/YYYY)
- Koment (opsional)
- **Automatizim:** llogaritet mesatarja (STORED GENERATED në DB)

### 2.5.4 Vlerësimet e Ekipit (`/trainer/team/ratings`)
- Lista e të gjitha vlerësimeve
- Renditja sipas mesatares
- Filtrim sipas lojtarit dhe datës

### 2.5.5 Prezenca e Ekipit (`/trainer/team/attendance`)
- Pamje e prezencës të gjithë ekipit njëherësh
- Statistikat: % e prezencës për çdo lojtar

### 2.5.6 Historiku i Prezencës (`/trainer/team/attendance/history`)
- Lista e stërvitjeve me prezencën e regjistruar
- Mundësi editimi të prezencës historike

---

## 2.6 Tavola Taktike

### 2.6.1 Lista e Skenave (`/trainer/tactical`)
- Të gjitha skenat taktike të krijuara
- Statusi i ndarjes (i ndarë / privat)
- Data e krijimit dhe e modifikimit të fundit

### 2.6.2 Krijo Skenë të Re (`/trainer/tactical/create` → editor)
**Editori:**
- Fushë futbolli 2D horizontale e vizatuar me Fabric.js
- Vendos lojtarë (numri i fanellës) duke zvarritur
- Cakto pozicion tekstual për çdo lojtar
- Kursori lëviz, rrotullohet, zvogëlohet / zmadhohet
- Vendos objekte taktike: shigjeta (sulmuese/mbrojtëse), zona
- Ruaj skenën (JSON me koordinata relative)
- Pamje fullscreen gjatë editimit
- Butoni "Shiko" shfaqet pas ruajtjes së parë

### 2.6.3 Shiko Skenë (`/trainer/tactical/{scene}`)
- Pamje fullscreen e skenës së ruajtur
- Madhësia e lojtarëve mbetet konstante në fullscreen
- Navigim me butonat Para / Prapa nëse ka keyframe-s
- Shfaqet formacioni dhe pozicionet

### 2.6.4 Edito Skenë
- Ndryshim i çdo elementi të skenës
- Rishpërndarje e lojtarëve

### 2.6.5 Ndaj / Mos Ndaj Skenë
- Toggle: skenat e ndara janë të dukshme edhe për lojtarët

---

## 2.7 Akademia e Trajnimeve

### 2.7.1 Lista e Materialeve (`/trainer/academy`)
- Të gjitha materialet e ngarkuara: video, PDF, GIF
- Filtrim sipas kategorisë dhe nivelit

### 2.7.2 Shto Material të Ri (`/trainer/academy/create`)
**Të dhënat:**
- Titulli
- Niveli: Fillestar / Mesatar / Avancuar
- Kategoria
- Përshkrimi
- Skedari (mp4, gif, pdf)
- Ndaj me lojtarët (toggle)

### 2.7.3 Videot (`/trainer/academy/videos`)
- Vetëm materialet e tipit video

### 2.7.4 Sesionet (`/trainer/academy/sessions`)
- Materiale trajnimesh të organizuara si sesione

### 2.7.5 Edito / Fshi Material
- Vetëm trajneri që e ka ngarkuar mund ta editojë ose fshijë

---

## 2.8 Komunikimi

### 2.8.1 Mesazhet Direkte (`/trainer/communication`)
- Bisedë 1-me-1 me: Administrator, Trajnerë të tjerë,
  Asistentë, Staf Teknik, Financier, Lojtarë, Prindër
- Kërkim dhe filtrim sipas rolit
- Njoftime për mesazhe të palexuara (badge i kuq)
- Mesazhet e palexuara shënohen si të lexuara automatikisht
  kur hapet biseda

### 2.8.2 Kanali i Ekipit (`/trainer/communication/channel`)
- Mesazhe grupore: trajneri shkruan, e shohin të gjithë lojtarët
- Historiku i postimeve

### 2.8.3 Grupet (`/trainer/groups`)
- Krijon grupe me përdorues të zgjedhur
- Dërgon mesazhe në grup
- Fshi grup

### 2.8.4 Njoftimet (`/trainer/communication/notifications`)
- Lista e të gjitha njoftimeve të marra
- Të lexuara / Të palexuara

---

## 2.9 Cilësimet

- Ndryshim i emrit dhe informacionit personal
- Ndryshim i fjalëkalimit

---

---

# 3. LOJTARI

> Lojtari ka akses vetëm te të dhënat e tij. Nuk mund të editojë
> profilin, nuk sheh informacione të lojtarëve të tjerë (pos kanalit
> të ekipit), dhe nuk ka akses në financa.

---

## 3.1 Dashboard

**Çfarë shfaqet:**
- Statusi i tij shëndetësor aktual
- Stërvitja e ardhshme e ekipit
- Ndeshja e ardhshme
- Prezenca e tij: % e stërvitjeve të ndjekura
- Vlerësimi i fundit i marrë
- Njoftime të palexuara

---

## 3.2 Profili Im

**Vetëm lexim — asnjë editim nuk lejohet.**

Çfarë shfaqet:
- Të dhënat personale: emri, data e lindjes, nacionaliteti
- Të dhënat sportive: pozicioni, numri i fanellës, ekipi
- Kontrata: lloji, fillimi, mbarimi
- Licenca FFK
- Statusi shëndetësor aktual
- Statistikat e sezonit: gola, asiste, minuta, karta, ndeshje
- Vlerësimet e marra (mesatarja dhe secili kriter)
- Lëndimet: aktuale dhe historiku

---

## 3.3 Stërvitjet

### 3.3.1 Lista e Stërvitjeve (`/player/trainings`)
- Stërvitjet e ekipit të tij
- Statusi i prezencës së tij për secilin (Prezent / Mungues / Pakonfirmuar)
- Data, ora, fusha, lloji i stërvitjes

### 3.3.2 Detajet e Stërvitjes (`/player/trainings/{training}`)
- Informacioni i plotë
- Statusi aktual i prezencës së tij

### 3.3.3 Raporto Mungesë
- Lojtari raporton paraprakisht nëse nuk mund të vijë
- Mund ta anulojë raportimin e mungesës nëse vendos të vijë

---

## 3.4 Ndeshjet

### 3.4.1 Lista e Ndeshjeve (`/player/matches`)
- Ndeshjet e ekipit të tij
- Rezultati, kundërshtari, vendi, statusi

### 3.4.2 Detajet e Ndeshjës (`/player/matches/{match}`)
- Informacioni i ndeshjës
- Statistikat e tij vetjake (gola, asiste, minuta, karta)

---

## 3.5 Akademia

- Shikon vetëm materialet me `is_shared = true`
- Nuk mund të ngarkojë, editojë apo fshijë materiale
- Shfaqen: video, PDF, GIF të ndara nga trajneri

---

## 3.6 Tavola Taktike

- Shikon skenat taktike që trajneri i ka ndarë me ekipin
- Shikon skenën në pamje fullscreen
- Nuk mund të krijojë, editojë apo fshijë skenë

---

## 3.7 Komunikimi

### 3.7.1 Mesazhet Direkte (`/player/messages`)
- Mund të komunikojë **vetëm me Trajnerin dhe Administratorin**
- Jo me lojtarë të tjerë
- Kërkim i kontakteve

### 3.7.2 Kanali i Ekipit (`/player/channel`)
- Shikon dhe dërgon mesazhe në kanalin e ekipit
- Sheh mesazhet e trajnerit dhe lojtarëve të tjerë

### 3.7.3 Grupet (`/player/groups`)
- Shikon grupet ku është shtuar
- Dërgon mesazhe brenda grupit

### 3.7.4 Njoftimet (`/player/notifications`)
- Njoftime nga platforma, trajneri, administratori
- Shënohen si të lexuara automatikisht

---

## 3.8 Cilësimet

- Ndryshim i fjalëkalimit (e vetmja gjë e editueshme)

---

---

# 4. PRINDI / KUJDESTARI

> Prindi sheh **vetëm të dhënat e fëmijës** së tij të lidhur.
> Asgjë nuk mund të editohet. Lidhja Prind–Fëmijë bëhet nga
> Administratori (tabela pivot `parent_player`).

---

## 4.1 Dashboard

**Çfarë shfaqet:**
- Emri dhe statusi i fëmijës
- Stërvitja e ardhshme
- Ndeshja e ardhshme
- Statusi i kuotës mujore (paid / unpaid / delayed / critical)
- Prezenca e fëmijës (%)
- Vlerësimi i fundit

---

## 4.2 Fëmija Im

### 4.2.1 Profili i Fëmijës (`/parent/child/{player}`)
**Vetëm lexim.**
- Të dhënat personale dhe sportive
- Ekipi, pozicioni, numri i fanellës
- Kontrata
- Statusi shëndetësor
- Statistikat e sezonit

### 4.2.2 Prezenca (`/parent/child/{player}/attendance`)
- Historia e plotë e prezencës në stërvitje
- Statusi: Prezent / Mungues
- Arsyeja e mungesës nëse është dhënë

### 4.2.3 Vlerësimet (`/parent/child/{player}/ratings`)
- Të gjitha vlerësimet e dhëna nga trajneri
- Notat per 5 kritere dhe mesatarja
- Komenti i trajnerit

### 4.2.4 Kuotat (`/parent/child/{player}/fees`)
- Lista e kuotave mujore me statusin e tyre
- Shikon statusin (paid/unpaid/delayed/critical)
- **Nuk mund të paguajë — vetëm shikon statusin**

---

## 4.3 Komunikimi

### 4.3.1 Mesazhet Direkte (`/parent/messages`)
- Mund të komunikojë **vetëm me Trajnerin dhe Administratorin**
- Nuk mund të kontaktojë lojtarë ose prindër të tjerë

### 4.3.2 Njoftimet (`/parent/notifications`)
- Njoftime nga platforma, trajneri dhe administratori

---

## 4.4 Cilësimet

- Ndryshim i fjalëkalimit

---

---

# 5. FINANCIERI

> Financieri menaxhon kuotat e anëtarësisë dhe financat e klubit.
> Nuk ka akses në aspektin sportiv (stërvitje, ndeshje, vlerësime).

---

## 5.1 Dashboard

**Çfarë shfaqet:**
- Totali i kuotave të muajit aktual
- Kuotat e paguara vs. të papaguara
- Lojtarët me kuota kritike (>30 ditë vonë)
- Të ardhurat e muajit

---

## 5.2 Kuotat

### 5.2.1 Lista e Kuotave (`/finance/fees`)
- Të gjitha kuotat e të gjithë lojtarëve
- 4 statuse me ngjyra:
  - 🟢 **paid** — e paguar
  - ⚪ **unpaid** — e papaguar
  - 🟡 **delayed** — e vonuar (≤30 ditë)
  - 🔴 **critical** — kritike (>30 ditë)
- Filtrim sipas statusit, ekipit, lojtarit, muajit
- Automatizim nëse cron job është aktiv:
  unpaid → delayed → critical sipas ditëve pas afatit

### 5.2.2 Detajet e Kuotës (`/finance/fees/{fee}`)
- Informacioni i plotë i kuotës
- Historiku i pagesave

### 5.2.3 Regjistro Pagesë (`/finance/fees/{fee}/payment`)
**Sipas metodës:**

- **Cash:**
  - Numri i faturës
  - Dokument dëshmi (upload)

- **Transfer bankar:**
  - Numri i transaksionit
  - Dokument dëshmi

- **Kartë krediti/debiti:**
  - Numri i autorizimit
  - Dokument dëshmi

Pas regjistrimit: statusi ndryshon automatikisht në `paid`,
vendoset `paid_at = today()`.

---

## 5.3 Raportet (`/finance/reports`)

- Statistika financiare sipas periudhës
- Totali i mbledhur, i papaguar, i vonuar
- Filtrim sipas muajit dhe ekipit

---

## 5.4 Komunikimi

### 5.4.1 Mesazhet Direkte (`/finance/communication/messages`)
- Komunikon me: **Administrator, Trajner, Lojtarë**
- Mesazhet me lojtarët për çështje pagese ose keqkuptime
- Lista e kontakteve me filtrim sipas rolit

### 5.4.2 Njoftimet (`/finance/communication/notifications`)
- Njoftime nga platforma dhe administratori

---

## 5.5 Cilësimet

- Ndryshim i fjalëkalimit

---

---

# AUTOMATIZMAT E PLATFORMËS

| Ngjarje | Veprimi Automatik |
|---------|-------------------|
| Regjistrohet lëndim | `players.health_status` ndryshon në `injured` ose `rehabilitation` |
| Shënohet shërim | `players.health_status` kthehet në `active` |
| Regjistrohet lojtar i ri | Gjenerohen kuotat mujore automatikisht |
| Kalon `due_date` (≤30 ditë) | `membership_fees.status` → `delayed` |
| Kalon `due_date` (>30 ditë) | `membership_fees.status` → `critical` |
| Lëndim me `notify_admin=true` | Dërgohet njoftim te Administratori |
| Hapet bisedë | Mesazhet e palexuara shënohen si të lexuara |

---

# KUFIZIMET SIPAS ROLIT

| Veprim | Admin | Trajner | Lojtar | Prind | Financier |
|--------|-------|---------|--------|-------|-----------|
| Krijo lojtar | ✅ | ❌ | ❌ | ❌ | ❌ |
| Edito profil lojtar | ✅ | ❌ | ❌ | ❌ | ❌ |
| Planifiko stërvitje | ❌ | ✅ | ❌ | ❌ | ❌ |
| Planifiko ndeshje | ✅ | ❌ | ❌ | ❌ | ❌ |
| Regjistro prezencë | ❌ | ✅ | vetëm tën | ❌ | ❌ |
| Regjistro lëndim | ✅ | ✅ | ❌ | ❌ | ❌ |
| Vlerëso lojtar | ✅ | ✅ | ❌ | ❌ | ❌ |
| Shih kuotat | ✅ | ❌ | ❌ | shikim | ✅ |
| Regjistro pagesë | ✅ | ❌ | ❌ | ❌ | ✅ |
| Ngarko akademi | ❌ | ✅ | ❌ | ❌ | ❌ |
| Tavola taktike | ❌ | ✅ | shikim | ❌ | ❌ |
| Menaxho llogaritë | ✅ | ❌ | ❌ | ❌ | ❌ |
| Dërgo njoftime | ✅ | ❌ | ❌ | ❌ | ❌ |

---

*GoalHub Platform — Dokumentim i brendshëm*
