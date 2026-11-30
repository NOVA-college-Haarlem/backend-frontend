# Eindproject Blok 4A - Boulder Base krijgt formulieren (Projectweek 1)

## 📋 Projectomschrijving

In Blok 3 heb je de **Boulder Base-website** een backend gegeven: de lessen komen uit de database en elke les heeft een detailpagina. Tot nu toe kan een bezoeker alleen **kijken**. In dit project gaat er voor het eerst data de andere kant op: van de gebruiker **naar** de database.

Je bouwt drie dingen:
1. Een **beheerpagina** waar een medewerker een nieuwe les kan toevoegen - die les staat daarna meteen op de homepage
2. Een **registratieformulier** waarmee een bezoeker lid wordt van Boulder Base
3. Een **events-blok** dat met JavaScript uit een JSON-bestand wordt opgebouwd

Je leert in dit project niets nieuws: alles heb je bij De Smaakmakers gezien in Hoofdstuk 1 t/m 3 van **BEO**, **FEO (HTML & CSS)** en **FEO (JavaScript)**. Het verschil is dat je het nu zelf toepast op een site die je al kent.

## ✅ Startpunt (uit Blok 3)

- Je eigen fork van de `boulderbase-start`-repository, met Blok 3A en 3B af
- `index.php`, `les-detail.php`, `database.php`, `menu.php`
- Docker-omgeving en de tabel `lessen` (`sql/lessen.sql`)

> Werkt iets hiervan nog niet? Maak het eerst af. Blok 4A bouwt erop verder.

Start de omgeving met `docker compose up -d` en controleer dat http://localhost de lessen nog uit de database toont.

## 🛠️ Wat je moet bouwen

### 1. Lessen beheren (Verplicht, BEO Hoofdstuk 1)

Maak `lessen_beheer.php` met een **tabel** van alle lessen, zoals `workshops_overzicht.php` bij De Smaakmakers.

**Vereisten:**
- Kolommen: naam, niveau, prijs, duur (weken) en instructeur
- De prijs netjes als `€ 49,00` met `number_format`
- Boven de tabel een knop **"Nieuwe les"** naar `les_create.php`
- Voeg de pagina toe aan de array in `menu.php`
- Gebruik `htmlspecialchars` bij alle tekst uit de database

### 2. Nieuwe les toevoegen (Verplicht, BEO Hoofdstuk 1 en 2, FEO Hoofdstuk 1 t/m 3)

Maak `les_create.php`: formulier en verwerking in **één bestand**, zoals `workshop_create.php` aan het eind van BEO Hoofdstuk 2.

Kijk in PHPMyAdmin naar de structuur van `lessen`: alle kolommen zijn `NOT NULL`, dus alle velden zijn verplicht.

**Het formulier (FEO):**

| Veld | `name` | Soort veld |
|---|---|---|
| Naam | `naam` | `text` |
| Niveau | `niveau` | `<select>` met `Beginner`, `Gevorderd`, `8-14 jaar` |
| Korte beschrijving | `korte_beschrijving` | `text` |
| Prijs (€) | `prijs` | `number`, `step="0.01"` |
| Uitgebreide beschrijving | `lange_beschrijving` | `<textarea>` |
| Duur (weken) | `duur_weken` | `number` |
| Groepsgrootte | `groepsgrootte` | `text`, bijv. `Max. 8 personen` |
| Instructeur | `instructeur` | `text` |
| Benodigdheden | `benodigdheden` | `text` |

- Elk veld heeft een `<label>` met `for`/`id` - een placeholder is geen label (FEO H1)
- Verdeel de velden over twee `<fieldset>`'s met een `<legend>`: **"Op de kaart"** (naam, niveau, korte beschrijving, prijs) en **"Op de detailpagina"** (de rest) (FEO H2)
- Validatie-attributen: `required` op alle velden, `minlength`/`maxlength` op de naam, `min`/`max` op prijs en duur (FEO H3)
- Bovenaan: "Velden met * zijn verplicht", en een `*` bij elk label (FEO H3)
- Fout ingevulde velden worden rood met `:user-invalid`, **niet** al vóórdat de gebruiker iets heeft gedaan (FEO H3)

**De verwerking (BEO):**
- `if ($_SERVER['REQUEST_METHOD'] === 'POST')` bovenaan, waarden ophalen met `?? ''`
- Fouten verzamelen in een `$fouten`-array met een sleutel per veld
- Na een fout staat de foutmelding **onder het juiste veld** en staan de ingevulde waarden er nog in (`value="..."` met `htmlspecialchars`, `selected` bij de `<select>`)
- De opties van de `<select>` komen uit een array `$niveaus` met een `foreach`

**Controles op de server:**

| Veld | Controle |
|---|---|
| Naam | 3 tot en met 100 tekens, en bestaat nog niet (`SELECT` + `mysqli_num_rows`) |
| Niveau | Komt voor in `$niveaus` (`in_array`) |
| Korte beschrijving | Niet leeg, maximaal 255 tekens |
| Prijs | Een getal (`is_numeric`) van 0 tot en met 500 |
| Duur (weken) | Een heel getal (`ctype_digit`) van 1 tot en met 12 |
| Overige velden | Niet leeg (na `trim`) |

- Opslaan met een `INSERT` met **`?`** en `mysqli_execute_query` - nooit een variabele direct in de SQL
- Na het opslaan: `header('Location: lessen_beheer.php');` en `exit;`

**Test:** voeg een les toe. Staat hij in `lessen_beheer.php`, op `index.php` én op zijn eigen detailpagina?

### 3. Lid worden (Verplicht, BEO Hoofdstuk 3, FEO Hoofdstuk 1 t/m 3)

Maak eerst de tabel. Maak het bestand `sql/leden.sql` met deze inhoud en importeer het in PHPMyAdmin:

```sql
CREATE TABLE leden (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voornaam VARCHAR(50) NOT NULL,
    achternaam VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    wachtwoord VARCHAR(255) NOT NULL,
    niveau VARCHAR(50) NOT NULL,
    rol ENUM('lid', 'admin') NOT NULL DEFAULT 'lid',
    aangemaakt_op DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

Maak daarna `registreren.php`, met dezelfde opzet als `les_create.php`. Voeg de pagina toe aan `menu.php` als **"Lid worden"**.

**Het formulier (FEO):**

| Veld | `name` | Soort veld | Let op |
|---|---|---|---|
| Voornaam | `voornaam` | `text` | `autocomplete="given-name"` |
| Achternaam | `achternaam` | `text` | `autocomplete="family-name"` |
| E-mailadres | `email` | `email` | `autocomplete="email"` |
| Wachtwoord | `wachtwoord` | `password` | `autocomplete="new-password"`, `minlength="8"` |
| Herhaal wachtwoord | `wachtwoord_herhaal` | `password` | `autocomplete="new-password"` |
| Ervaring | `niveau` | **radio buttons** | `Beginner`, `Gevorderd`, `8-14 jaar` - allemaal dezelfde `name` |
| Akkoord met de huisregels | `voorwaarden` | **checkbox** | verplicht |

- Labels, `*` bij verplichte velden en `:user-invalid`-feedback, net als bij `les_create.php`
- De radio buttons staan in een eigen `<fieldset>` met `<legend>`Ervaring`</legend>`
- Na een fout: wachtwoorden **niet** terugzetten, de gekozen radio button wel (`checked`)

**Controles op de server:**
1. Voornaam en achternaam niet leeg (na `trim`)
2. E-mail geldig met `filter_var($email, FILTER_VALIDATE_EMAIL)`
3. E-mail nog niet in gebruik (`SELECT id FROM leden WHERE email = ?`)
4. Wachtwoord minstens 8 tekens, en beide wachtwoorden gelijk
5. Niveau komt voor in `$niveaus`
6. De checkbox is aangevinkt: `isset($_POST['voorwaarden'])` (kijk terug naar FEO H2: wat wordt er verstuurd als een checkbox níet is aangevinkt?)

**Opslaan:**
- Het wachtwoord met `password_hash($wachtwoord, PASSWORD_DEFAULT)` - nooit leesbaar in de database
- `INSERT` met `?`, **zonder** `rol` (die krijgt de standaardwaarde `lid`)
- Daarna `header('Location: registreren.php?gelukt=1');` en boven het formulier de melding **"Welkom bij Boulder Base! Je account is aangemaakt."**

### 4. Komende events met JavaScript (Verplicht, JSO Hoofdstuk 1 t/m 3)

Boulder Base organiseert naast de lessen ook losse events (een boulderwedstrijd, een filmavond, een jeugdklimdag). Die staan niet in de database, maar in een JSON-bestand.

**Data:**
- Maak `data/events.json` met een array van **minimaal 4** event-objecten
- Elk object heeft: `id`, `titel`, `datum` (bijv. `"14 december"`), `prijs` (getal), `plekken` (getal)
- Minstens één event heeft `"plekken": 0`

**HTML:** voeg op `index.php` een sectie "Komende events" toe met een lege container (`<div id="events"></div>`) en een lege `<select id="event-keuze">` met een `<label>`. Geef de sectie een kop en style hem in de stijl van de site.

**JavaScript (in `js/script.js`):**
- `formatPrijs(prijs)` - **geeft terug** (`return`) een tekst als `€ 12,50` (`toFixed(2)` en `replace`) (JSO H1)
- `maakEventCard(event)` - **geeft terug** de HTML van één card als template literal, met titel, datum, `formatPrijs(event.prijs)` en het aantal plekken. Bij `plekken === 0` staat er **"Vol!"** op de card (JSO H1 + H3)
- `vulSelect(events)` - maakt per event een `<option>` met `document.createElement` en `appendChild`, met `option.value = event.id` en `option.textContent = event.titel` (JSO H2)
- `laadEvents()` - haalt `data/events.json` op met `fetch`, zet alle cards met een `forEach` in `#events` en roept `vulSelect` aan (JSO H3)
- Als de bezoeker iets kiest in de `<select>`, verschijnt onder de select: **"Je koos: Boulderwedstrijd op 14 december - € 12,50"**. Maak de tekst met een functie die een template literal **teruggeeft**, en zet hem op de pagina met `textContent`

**Test:** voeg een vijfde event toe aan `events.json`. Verschijnt hij als card én in de select, zonder dat je HTML of JS hebt aangepast? Controleer in DevTools → **Network** dat `events.json` wordt opgehaald.

> **Let op:** gebruik `innerHTML` alleen voor je eigen data uit `events.json`, nooit voor tekst die een bezoeker heeft ingetypt (JSO H2).

## 📁 Bestandsstructuur

```
jouw-project/
├── index.php              # + sectie "Komende events" (aangepast)
├── les-detail.php         # Uit Blok 3 (ongewijzigd)
├── lessen_beheer.php      # Tabel met alle lessen (nieuw)
├── les_create.php         # Formulier + verwerking nieuwe les (nieuw)
├── registreren.php        # Formulier + verwerking lid worden (nieuw)
├── database.php           # Database connectie (al gemaakt)
├── menu.php               # Uitgebreid met "Lessen beheren" en "Lid worden"
├── css/
│   └── style.css          # + formulier-feedback (:user-invalid) en events-cards
├── js/
│   └── script.js          # + formatPrijs, maakEventCard, vulSelect, laadEvents
├── data/
│   └── events.json        # Eigen event-data (nieuw)
├── docker-compose.yml
└── sql/
    ├── lessen.sql         # Al geïmporteerd
    └── leden.sql          # Tabel leden (nieuw)
```

## 🎓 Technieken uit Hoofdstuk 1 t/m 3

Je **moet** de volgende technieken gebruiken:

### BEO Hoofdstuk 1 - POST en CREATE
- ✅ Formulier met `method="post"`, waarden uitlezen met `$_POST`
- ✅ `INSERT` met `?` en `mysqli_execute_query`
- ✅ `header('Location: ...')` + `exit` na het opslaan
- ✅ `number_format` voor de prijs

### BEO Hoofdstuk 2 - Server-side validatie
- ✅ Formulier en verwerking in één bestand (`$_SERVER['REQUEST_METHOD']`)
- ✅ `$fouten`-array met een sleutel per veld, fout onder het juiste veld
- ✅ Ingevulde waarden terugzetten (`value`, `selected`, `checked`) met `htmlspecialchars`
- ✅ `trim`, `strlen`, `in_array`, `is_numeric`, `ctype_digit`
- ✅ Eerst zoeken (`SELECT` + `mysqli_num_rows`), dan pas opslaan

### BEO Hoofdstuk 3 - Registreren
- ✅ `filter_var` met `FILTER_VALIDATE_EMAIL`
- ✅ Uniek e-mailadres controleren
- ✅ `password_hash` - geen leesbare wachtwoorden in de database

### FEO HTML & CSS Hoofdstuk 1 t/m 3
- ✅ `<label>` met `for`/`id`, `name` op elk veld, juiste input-types
- ✅ `<select>`, `<textarea>`, radio buttons (zelfde `name`), checkbox
- ✅ `<fieldset>` en `<legend>`
- ✅ `required`, `minlength`/`maxlength`, `min`/`max`
- ✅ `:user-invalid` en `:focus`, verplichte velden met `*`

### FEO JavaScript Hoofdstuk 1 t/m 3
- ✅ Functies met parameters en `return`
- ✅ Template literals
- ✅ `document.createElement` + `appendChild`
- ✅ Objecten en een array van objecten met `forEach`
- ✅ `fetch` van een JSON-bestand

## 🚀 Stappenplan (Projectweek 1)

**Dag 1 - Nieuwe les toevoegen**
1. 📝 Start Docker, controleer dat je Blok 3-site nog werkt
2. 📝 Maak `lessen_beheer.php` en zet hem in `menu.php`
3. 📝 Maak het formulier van `les_create.php` (labels, fieldsets, validatie-attributen)
4. 📝 Eerst opslaan zonder controles: komt de les in de database en op `index.php`?

**Dag 2 - Valideren en registreren**
5. 📝 Voeg de server-side controles en het terugzetten van waarden toe aan `les_create.php`
6. 📝 Test met DevTools: haal `required` weg, verander een `value`. Komt er nog iets fouts in de database?
7. 📝 Importeer `sql/leden.sql` en bouw `registreren.php`
8. 📝 Style de feedback-states (`:user-invalid`, `:focus`, `*`)

**Dag 3 - Events en afronden**
9. 📝 Maak `data/events.json` en de lege sectie op `index.php`
10. 📝 Schrijf `formatPrijs` en `maakEventCard`, test ze eerst in de console
11. 📝 Schrijf `laadEvents` en `vulSelect`, en de "Je koos"-tekst
12. 📝 Code opschonen, final check met de checklist

## ✅ Checklist voor Inleveren

Geen punten of percentages - de docent loopt onderstaande checklist met je na, en je moet elk afgevinkt onderdeel kort kunnen toelichten: wat het doet, en waarom je het zo hebt opgelost.

**Functionaliteit:**
- [ ] `lessen_beheer.php` toont alle lessen in een tabel met een nette prijs
- [ ] Een nieuwe les komt in de database, op `index.php` en op een eigen detailpagina
- [ ] Een les met een bestaande naam wordt tegengehouden
- [ ] Registreren werkt, een bestaand e-mailadres wordt tegengehouden
- [ ] Wachtwoorden staan als hash in de database
- [ ] De events-cards en de select komen uit `events.json`, een vol event toont "Vol!"
- [ ] Geen PHP-errors en geen fouten in de console

**Validatie:**
- [ ] Elke fout staat onder het juiste veld, ingevulde waarden blijven staan
- [ ] Met DevTools (`required` weg, `value` aangepast) komt er geen ongeldige les of ongeldig lid in de database
- [ ] Wachtwoorden worden na een fout niet teruggezet

**Formulieren (FEO):**
- [ ] Elk veld heeft een gekoppeld `<label>` (klik op de tekst: springt de cursor in het veld?)
- [ ] Juiste input-types, radio buttons met dezelfde `name`, fieldsets met legend
- [ ] Verplichte velden hebben een `*`, foute velden worden pas rood nadat de gebruiker iets heeft gedaan

**Code Kwaliteit:**
- [ ] Alle queries met gebruikersdata gebruiken `?`
- [ ] `htmlspecialchars` bij alles wat je terug op de pagina zet
- [ ] JS-functies die iets teruggeven (`return`) en functies die iets op de pagina zetten zijn gescheiden
- [ ] Duidelijke variabele- en functienamen, nette indentatie

**Behoud van het Boulder Base-design:**
- [ ] Nieuwe pagina's, formulieren en event-cards passen bij de stijl van de rest van de site

**Git:**
- [ ] Reguliere commits met duidelijke messages
- [ ] Code gepusht naar GitHub

## 💡 Tips

1. **Kijk terug**: `les_create.php` is bijna hetzelfde als `workshop_create.php` (BEO H2), `registreren.php` bijna hetzelfde als die van De Smaakmakers (BEO H3), en de events werken zoals de workshops-cards (JSO H3)
2. **`var_dump($_POST);`** bovenaan laat zien wat er binnenkomt. Mist er een veld? Controleer de `name`
3. **Tel je vraagtekens**: het aantal `?` in de `INSERT` moet gelijk zijn aan het aantal waarden in de array, in dezelfde volgorde
4. **Let op hoofdletters**: `Beginner` in je `$niveaus` moet precies zo geschreven zijn als in de database
5. **Test je JS-functies los** in de console: `formatPrijs(12.5)`, `maakEventCard({ titel: "Test", datum: "1 januari", prijs: 5, plekken: 0 })`
6. **AI mag**, maar je moet elke regel aan je docent kunnen uitleggen

## 📚 Referenties

- **BEO H1**: `workshops_overzicht.php`, `$_POST`, `INSERT` met `?`, `header('Location')`
- **BEO H2**: `workshop_create.php` in één bestand, `$fouten`, waarden terugzetten, bestaat-hij-al-check
- **BEO H3**: `registreren.php`, `filter_var`, `password_hash`
- **FEO H1**: labels, `name`, input-types, GET vs. POST
- **FEO H2**: radio buttons, checkboxes, `<select>`, `<textarea>`, `<fieldset>`
- **FEO H3**: validatie-attributen, `:user-invalid`, verplicht vs. optioneel
- **JSO H1**: functies met `return`, template literals, `formatPrijs`
- **JSO H2**: `createElement`, `appendChild`, `innerHTML` vs. `textContent`
- **JSO H3**: objecten, `maakCard`, `fetch`, `vulSelect`

## 📅 Deadline

**Inleverdatum**: Zie planning van je docent

**Inleveren via**: Submit je project in GitHub
