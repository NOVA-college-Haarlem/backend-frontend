# Week 1: CI met GitHub Actions

Je hebt tests geschreven. Maar wie zegt dat je ze ook draait vóór je pusht? Jij niet altijd, je teamgenoot ook niet. In een bedrijf laat je dat daarom over aan een **server**: bij elke push haalt GitHub je code op, installeert alles en draait de tests. Faalt er iets, dan zie je een rood kruis en weet iedereen het.

Dat heet **Continuous Integration (CI)**. De tool die wij gebruiken is **GitHub Actions**: gratis en ingebouwd in GitHub.

**Je leert:**
- wat een workflow, job en step zijn;
- een workflow schrijven die je tests draait;
- een rode build lezen en repareren;
- werken met een pull request die pas mag mergen als CI groen is.

---

## Les 1: je eerste workflow

### Hoe werkt het?

| Begrip | Betekenis | Vergelijk het met |
|---|---|---|
| **Workflow** | Een YAML-bestand in `.github/workflows/` met instructies | Een recept |
| **Trigger** (`on:`) | Wanneer de workflow start, bijvoorbeeld bij een push | "Zodra de gasten binnen zijn" |
| **Runner** | Een lege virtuele computer van GitHub die de workflow uitvoert | Een lege keuken |
| **Job** | Een groep stappen die samen op één runner draaien | Eén gerecht |
| **Step** | Eén commando of één kant-en-klare actie (`uses:`) | Eén regel van het recept |

Belangrijk: de runner is **leeg**. Er staat geen PHP op, geen `vendor`-map, geen `.env`. Alles wat jij op je laptop ooit één keer hebt ingesteld, moet de workflow elke keer zelf doen.

### Opdracht 1: welke PHP-versie heb je?

Typ in de terminal van je project:

```bash
php -v
```

Onthoud het eerste getal na `PHP`, bijvoorbeeld `8.4`. Die versie gebruik je zo in de workflow.

### Opdracht 2: de workflow

Maak in de hoofdmap van je project het bestand `.github/workflows/tests.yml`. Let op de punt voor `github`.

```yaml
name: Tests

on:
  push:
    branches: [main]
  pull_request:

jobs:
  tests:
    runs-on: ubuntu-latest

    steps:
      - name: Code ophalen
        uses: actions/checkout@v4

      - name: PHP installeren
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.4'   # jouw versie uit opdracht 1

      - name: Composer-packages installeren
        run: composer install --no-interaction --prefer-dist

      - name: .env aanmaken
        run: |
          cp .env.example .env
          php artisan key:generate

      - name: Tests draaien
        run: php artisan test
```

Lees de workflow regel voor regel. Bij elke `name:` hoort een stap die je zelf ook ooit hebt gedaan toen je je project op je laptop zette. Welke stap mist er nog? Daar kom je bij opdracht 4 achter.

> 💡 **YAML** werkt met inspringen, net als Python. Gebruik **spaties**, geen tabs. Eén spatie te veel of te weinig en de workflow start niet.

### Opdracht 3: pushen en kijken

```bash
git add .github
git commit -m "ci: tests draaien bij elke push"
git push
```

Ga op GitHub naar je repository en klik op **Actions**. Je ziet je workflow draaien. Klik erop en daarna op de job **tests**. Klap de stappen open: je ziet dezelfde output als in je eigen terminal.

### Opdracht 4: rood? Lees de fout

Grote kans dat je build **rood** is. Dat is de bedoeling: je leert nu wat de runner allemaal niet heeft. Klap de rode stap open en lees de fout **van onder naar boven**.

De meest voorkomende fout is:

```
Vite manifest not found at: /home/runner/work/.../public/build/manifest.json
```

Op je laptop heb je ooit `npm run build` gedaan (of draait `npm run dev`). De runner niet. Elke test die een pagina met `@vite` opent, crasht daarom.

Voeg **vóór** de stap "Composer-packages installeren" deze stappen toe:

```yaml
      - name: Node installeren
        uses: actions/setup-node@v4
        with:
          node-version: 22

      - name: Frontend bouwen
        run: |
          npm ci
          npm run build
```

Push opnieuw. Nog steeds rood? Lees de nieuwe fout en zoek de oorzaak. Vraag pas hulp als je kunt vertellen **welke stap** faalt en **wat er in de fout staat**.

> 💡 `npm ci` is de strenge versie van `npm install`: hij installeert precies wat er in `package-lock.json` staat. Dat wil je op een server, zodat iedereen dezelfde versies krijgt.

**Checkpoint:** in je Actions-tab staat een groen vinkje ✅.

### Opdracht 5: maak het expres kapot

Een CI die altijd groen is, bewijst niets. Laat zien dat hij ook echt alarm slaat.

1. Verander in een van je tests een verwachte waarde, bijvoorbeeld `assertStatus(200)` naar `assertStatus(201)`.
2. Commit en push.
3. Bekijk het rode kruis op GitHub. Kijk ook op de voorpagina van je repo, naast je laatste commit.
4. Zet de test terug, push, en zie hem weer groen worden.

---

## Les 2: codestijl, pull requests en een badge

### Opdracht 6: codestijl controleren met Pint

In een team wil je niet discussiëren over spaties en haakjes. Laravel heeft daarvoor **Pint**: een tool die je code in de officiële Laravel-stijl zet. Hij zit al in je project.

Kijk eerst wat Pint zou veranderen, zonder dat hij iets aanpast:

```bash
vendor/bin/pint --test
```

Voeg deze stap toe aan je workflow, **vóór** "Tests draaien":

```yaml
      - name: Codestijl controleren
        run: vendor/bin/pint --test
```

Push. Rood? Dat klopt, want je code voldoet waarschijnlijk nog niet aan de stijl. Laat Pint het repareren:

```bash
vendor/bin/pint
git diff
```

Bekijk met `git diff` wat Pint heeft veranderd. Commit en push. Je build wordt groen.

> 💡 Waarom staat de stijlcheck vóór de tests? Hij is in een paar seconden klaar. Een fout die snel te vinden is, controleer je als eerste.

### Opdracht 7: werken met een pull request

In een bedrijf push je bijna nooit rechtstreeks naar `main`. Je werkt op een **branch**, opent een **pull request (PR)** en mergt pas als CI groen is.

1. Maak een branch:
   ```bash
   git switch -c feature/footer-jaartal
   ```
2. Maak een kleine wijziging, bijvoorbeeld het jaartal in je footer: `{{ date('Y') }}`.
3. Schrijf er een test bij, bijvoorbeeld:
   ```php
   public function test_de_footer_toont_het_huidige_jaar(): void
   {
       $response = $this->get('/');

       $response->assertSee(date('Y'));
   }
   ```
4. Push de branch:
   ```bash
   git push -u origin feature/footer-jaartal
   ```
5. Open op GitHub de PR. Onderaan de PR zie je de **checks** draaien.
6. Is alles groen? Merge de PR. Haal daarna `main` binnen:
   ```bash
   git switch main
   git pull
   ```

### Opdracht 8: main beschermen

Nu kun je nog steeds mergen met een rode build. Dat zet je uit.

1. Ga op GitHub naar **Settings → Branches → Add branch ruleset** (of **Add rule**).
2. Branch: `main`.
3. Zet aan: **Require a pull request before merging** en **Require status checks to pass**. Kies bij de status checks `tests`.
4. Sla op.

Probeer het uit: maak een branch met een falende test en open een PR. De merge-knop is nu grijs.

> Zie je deze instellingen niet of zijn ze grijs? Dan heb je geen beheerrechten op de repo. Meld het bij je docent en ga verder met opdracht 9.

### Opdracht 9: de badge

Laat in je README zien dat je project getest wordt. Zet bovenaan je `README.md`, met jouw organisatie en repository:

```markdown
![Tests](https://github.com/ORGANISATIE/REPO/actions/workflows/tests.yml/badge.svg)
```

Push en bekijk de voorpagina van je repo. Recruiters en stagebedrijven kijken naar zulke details.

### Extra (als je klaar bent)

- **Sneller:** de runner downloadt elke keer alle Composer-packages opnieuw. Zoek in de documentatie van `actions/cache` hoe je de `vendor`-map bewaart tussen runs. Hoeveel seconden scheelt het?
- **Meerdere PHP-versies:** zoek op wat een `matrix` is en laat je tests draaien op PHP 8.3 én 8.4.
- **Afhankelijkheden controleren:** voeg de stap `composer audit` toe. Wat heeft dit te maken met OWASP kaart 6?

---

## ✅ Aftekenen week 1

- [ ] `.github/workflows/tests.yml` staat in je repo en de laatste run op `main` is groen.
- [ ] Je workflow controleert de codestijl met Pint.
- [ ] Je hebt minstens één PR gemergd met groene checks.
- [ ] Je kunt een rode build laten zien (oude run) en uitleggen wat de oorzaak was.
- [ ] De badge staat in je README.

## 🎤 Oefenen voor het mondeling (WHWA)

1. **Wat** gebeurt er als je pusht naar `main`? Loop je workflow stap voor stap door.
2. **Hoe** komt de runner aan een `.env` als die niet op GitHub staat?
3. **Waarom** draai je `npm run build` in CI terwijl je alleen PHP-tests hebt?
4. **Alternatief:** je kunt ook gewoon zelf `php artisan test` draaien vóór elke push. Waarom is CI beter, vooral in een team?

## Begrippen

| Begrip | Betekenis |
|---|---|
| **CI** | Bij elke push automatisch controleren of de code goed is |
| **Workflow** | YAML-bestand in `.github/workflows/` met de instructies |
| **Runner** | De lege virtuele computer die de workflow uitvoert |
| **Pull request** | Verzoek om een branch in `main` te mergen, met review en checks |
| **Pint** | Laravel-tool die codestijl controleert (`--test`) of repareert |
| **Status check** | Het resultaat van CI bij een PR: groen of rood |
