# Week 3: Live zetten

Je app draait in een container. Die container kan op elke computer draaien met Docker, dus ook op een server in een datacenter. Deze week zet je hem live op **Railway**, een platform dat je `Dockerfile` herkent, het image bouwt en de container start.

Daarna maak je het af: bij elke push naar `main` wacht Railway tot je CI groen is en zet dan automatisch de nieuwe versie live. Dat is **Continuous Deployment**.

**Je leert:**
- environment variables instellen op een server;
- een live app debuggen zonder foutmeldingen in de browser;
- waarom een app achter een proxy anders werkt;
- automatisch deployen na groene CI, en een kapotte versie terugdraaien.

> 💡 Railway geeft je een proefperiode met gratis tegoed. Dat is genoeg voor deze drie weken. Kijk op de site van Railway wat er daarna gebeurt, voordat je er je portfolio op bouwt.

---

## Les 1: live zetten

### Opdracht 1: project en database

1. Ga naar [railway.com](https://railway.com) en log in met **GitHub**.
2. Klik op **New Project → Deploy from GitHub repo** en kies je repository.
   > Staat je repo niet in de lijst? Je repo staat in de organisatie van school. Railway moet daar toegang toe krijgen. Kies **Configure GitHub App** en vraag toegang aan. Je docent keurt dat goed.
3. Railway ziet je `Dockerfile` en begint te bouwen. Laat hem gaan. De eerste deploy **mislukt** waarschijnlijk, want er zijn nog geen instellingen.
4. Klik in je project op **Create → Database → MySQL**.

Je hebt nu twee blokken in je project: je app en MySQL. Net als in je `docker-compose.yml`.

### Opdracht 2: environment variables

Op de server is er geen `.env`-bestand. Je instellingen zet je in het dashboard. Railway geeft ze als **environment variables** aan je container. Laravel leest ze op dezelfde manier als de regels uit `.env`.

Maak eerst een **nieuwe** `APP_KEY` voor productie:

```bash
php artisan key:generate --show
```

Ga naar je app → **Variables** en voeg toe:

| Variable | Waarde | Waarom? |
|---|---|---|
| `APP_ENV` | `production` | |
| `APP_DEBUG` | `false` | Geen foutdetails voor bezoekers (OWASP kaart 5) |
| `APP_KEY` | jouw nieuwe sleutel | Versleutelt sessies en cookies |
| `APP_URL` | vul je in bij opdracht 3 | |
| `DB_CONNECTION` | `mysql` | |
| `DB_URL` | `${{MySQL.MYSQL_URL}}` | Railway vult hier zelf het adres, de gebruiker en het wachtwoord van je database in |
| `LOG_CHANNEL` | `stderr` | Logs verschijnen in het dashboard |
| `SESSION_SECURE_COOKIE` | `true` | Je sessie-cookie gaat alleen over HTTPS |

Vergelijk dit met je `.env.docker` uit week 2. Wat is hetzelfde, wat is anders, en waarom?

> ⚠️ Gebruik **niet** dezelfde `APP_KEY` als op je laptop. Lekt je lokale `.env` ooit uit, dan is je live app nog steeds veilig.

### Opdracht 3: een adres

1. Ga naar je app → **Settings → Networking → Generate Domain**.
2. Railway vraagt op welke **poort** je app luistert. Vul `80` in, want Apache luistert in je container op poort 80.
3. Je krijgt een adres zoals `mijnapp-production.up.railway.app`. Zet dat met `https://` ervoor in `APP_URL`.

Railway start na elke wijziging in de variables een nieuwe deploy. Kijk bij **Deployments** naar de **Build Logs** en daarna de **Deploy Logs**. Zie je je migraties voorbijkomen?

### Opdracht 4: open je app... en de CSS ontbreekt

Open je adres. Grote kans dat je pagina er kaal uitziet: geen opmaak. Open de **Console** in de DevTools van je browser. Je ziet iets als:

```
Mixed Content: The page at 'https://...' was loaded over HTTPS,
but requested an insecure stylesheet 'http://.../build/assets/app.css'.
```

**Wat is er aan de hand?** De bezoeker praat via HTTPS met Railway. Railway stuurt het verzoek daarna via gewoon HTTP door naar jouw container. Zo'n tussenstation heet een **proxy**. Laravel ziet dus alleen HTTP, en maakt al zijn links met `http://`. De browser blokkeert die op een HTTPS-pagina.

**De fix:** vertel Laravel dat hij de proxy mag vertrouwen. Die geeft in een header door dat de bezoeker HTTPS gebruikt. Open `bootstrap/app.php` en zoek `->withMiddleware(`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->trustProxies(at: '*');
})
```

Staat er al iets in de functie? Zet de regel er dan bij. Push, wacht op de deploy en herlaad. Je opmaak is terug.

> 💡 `at: '*'` betekent: vertrouw elke proxy. Dat is hier veilig, want je container is alleen via Railway bereikbaar. Op een server die direct aan het internet hangt, zou je het IP-adres van de proxy invullen.

### Opdracht 5: testen

Loop je app door als bezoeker:

- [ ] Je kunt registreren en inloggen.
- [ ] Je kunt iets aanmaken, bewerken en verwijderen.
- [ ] Een pagina die niet bestaat geeft jouw eigen 404-pagina, zonder foutdetails.
- [ ] Werkt het ook op je telefoon, via 4G in plaats van de schoolwifi?

Wil je testdata? Zet tijdelijk `php artisan db:seed --force` in `start.sh`, direct na de migratie. Push, wacht tot de deploy klaar is, en haal de regel daarna weer weg. Waarom moet je hem weer weghalen? Wat gebeurt er anders bij elke volgende deploy?

**Checkpoint:** je app staat live op een `https://`-adres en je kunt inloggen.

---

## Les 2: automatisch deployen, kapot maken en terugdraaien

### Opdracht 6: deployen na groene CI

Op dit moment deployt Railway bij elke push naar `main`, ook als je tests rood zijn. Dan staat er kapotte code live.

1. Ga naar je app → **Settings**, naar het deel over de koppeling met GitHub.
2. Zet **Wait for CI** aan.

Vanaf nu wacht Railway tot je workflow uit week 1 klaar is. Groen: deployen. Rood: niets doen. De oude versie blijft draaien.

Teken in je schrift het hele pad van `git push` tot live, met alle stappen uit week 1, 2 en 3. Dit is je **pipeline**.

### Opdracht 7: rode push, niets aan de hand

1. Laat een test falen, net als in week 1. Push naar `main`, of merge via een PR als je `main` hebt beschermd. Lukt dat laatste niet? Goed zo, dan werkt je bescherming. Zet die voor deze opdracht even uit.
2. Kijk in Actions: rood.
3. Kijk in Railway bij **Deployments**: geen nieuwe deploy, of een deploy die is overgeslagen.
4. Je live app werkt nog gewoon.

Herstel de test en push. Kijk hoe de nieuwe versie live gaat.

### Opdracht 8: een fout die de tests níet vangen

Tests vangen niet alles. Soms gaat er toch iets kapot in productie.

1. Zet in een view een fout die geen test raakt, bijvoorbeeld op een pagina waar je geen test voor hebt: `{{ $bestaatNiet->naam }}`.
2. Push. CI is groen, Railway deployt.
3. Open die pagina live. Je ziet `500 Server Error`, zonder details.
4. **Zoek de fout** in Railway: **Deployments → Deploy Logs** van de actieve deploy. Vind de regel met `Undefined variable`.
5. **Draai terug.** Ga in Railway naar een eerdere, werkende deploy en kies **Redeploy** of **Rollback**. Binnen een minuut werkt je app weer. Dit is wat je in een bedrijf als eerste doet: eerst de gebruikers helpen, dan pas de oorzaak oplossen.
6. **Repareer echt.** Haal de fout weg met `git revert`:
   ```bash
   git log --oneline
   git revert <hash-van-de-foute-commit>
   git push
   ```
7. **Voorkom herhaling.** Schrijf een test die die pagina opent en `assertOk()` controleert. Zet de fout terug op een branch: is je test nu rood? Haal de fout weer weg.

> 💡 Waarom `git revert` en niet `git reset`? `revert` maakt een **nieuwe** commit die de fout ongedaan maakt. De geschiedenis blijft kloppen, ook voor je teamgenoten die de foute commit al hebben binnengehaald.

### Opdracht 9: health check

Laravel heeft een ingebouwde route `/up`. Open `https://jouw-adres/up`. Je ziet een groene pagina zolang je app goed opstart.

Zet in Railway bij je app → **Settings → Healthcheck Path** de waarde `/up`. Railway zet een nieuwe versie nu pas live als `/up` antwoordt. Start je nieuwe versie niet goed op? Dan blijft de oude draaien.

Probeer het: verander tijdelijk `DB_URL` in een fout adres. Wat gebeurt er met je deploy? Wat gebeurt er met je live app? Zet `DB_URL` daarna terug.

### Extra (als je klaar bent)

- **Scheduler:** draait je app taken uit `routes/console.php` (blok 7, hoofdstuk 7)? Op je laptop gebruik je `schedule:work`. Zoek uit hoe je dat in je container regelt. Waarom is één container met Apache, de worker én de scheduler eigenlijk geen goed idee? Zoek op: *one process per container*.
- **Logs met inhoud:** voeg aan een belangrijke actie (bijvoorbeeld een bestelling of het verwijderen van iets) een regel `Log::info(...)` toe met het id van de gebruiker. Bekijk hem live in Railway. Wat heeft dit te maken met OWASP A09?
- **Eigen domein:** heb je een eigen domeinnaam? Zoek uit hoe je die aan Railway koppelt.

---

## ✅ Aftekenen week 3

- [ ] Je app staat live op een `https://`-adres en is volledig opgemaakt.
- [ ] `APP_DEBUG` staat op `false` en een fout laat geen details zien.
- [ ] Een rode build wordt niet gedeployd (laat de run in Actions en de deploys in Railway zien).
- [ ] Je hebt een fout gevonden in de logs, teruggedraaid en met een test afgedekt.
- [ ] Je live URL staat in de README van je repo, naast je badge.

## 🎤 Oefenen voor het mondeling (WHWA)

1. **Wat** gebeurt er tussen `git push` en het moment dat een gebruiker je nieuwe versie ziet? Noem alle stappen.
2. **Hoe** komt je app in productie aan het databasewachtwoord, als het niet in Git en niet in je image staat?
3. **Waarom** was `trustProxies` nodig, terwijl het lokaal en in Docker gewoon werkte?
4. **Alternatief:** je kunt ook via FTP je bestanden op een server zetten. Noem drie dingen die dan mis kunnen gaan die met jouw pipeline niet mis kunnen gaan.

## Begrippen

| Begrip | Betekenis |
|---|---|
| **CD** | Na groene CI automatisch live zetten |
| **Environment variable** | Instelling die de server aan je app geeft, in plaats van een `.env`-bestand |
| **Proxy** | Tussenstation tussen bezoeker en je app, bijvoorbeeld voor HTTPS |
| **Rollback** | Terug naar een vorige, werkende versie |
| **`git revert`** | Nieuwe commit die een oude commit ongedaan maakt |
| **Health check** | Een adres dat de server controleert om te zien of je app goed draait |
| **Pipeline** | Het hele pad van push tot live: CI → build → deploy |
