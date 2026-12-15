# Week 2: Docker

"Bij mij werkt het wel." Dat zegt elke developer een keer. Op jouw laptop staat Herd met PHP 8.4 en SQLite. Op de server staat misschien PHP 8.2, ontbreekt een extensie, of draait MySQL. Dan crasht je app, terwijl er niets mis is met je code.

**Docker** lost dat op. Je beschrijft in één bestand precies wat je app nodig heeft. Docker bouwt daar een **image** van: een pakket met je code, PHP, Apache en alle extensies. Dat image draait op je laptop, op de laptop van je docent en op de server **precies hetzelfde**.

**Je leert:**
- het verschil tussen een image en een container;
- een `Dockerfile` voor Laravel lezen en bouwen;
- secrets buiten je image houden;
- met Docker Compose je app en een MySQL-database samen starten.

---

## Les 1: je app in een container

### Image en container

| Begrip | Betekenis | Vergelijk het met |
|---|---|---|
| **Dockerfile** | Bouwinstructies, regel voor regel | Een bouwtekening |
| **Image** | Het resultaat van het bouwen. Verandert niet meer. | Een kant-en-klaar huis in een fabriek |
| **Container** | Een draaiend exemplaar van een image | Iemand die in het huis woont |
| **Base image** | Het image waarop je verder bouwt, bijvoorbeeld `php:8.4-apache` | De fundering |

Van één image kun je tien containers starten, net zoals je van één class tien objecten maakt.

### Opdracht 1: controleer Docker

Start Docker Desktop. Typ in de terminal:

```bash
docker run --rm hello-world
```

Zie je `Hello from Docker!`? Dan werkt alles. Docker heeft net een image gedownload, er een container van gestart, en die na afloop weer opgeruimd (`--rm`).

### Opdracht 2: wat mag er niet in?

Alles in je projectmap wordt bij het bouwen naar Docker gestuurd, tenzij je het uitsluit. Dat doe je met `.dockerignore`, net zoals `.gitignore` werkt voor Git.

Maak `.dockerignore` in de hoofdmap:

```
.git
.github
node_modules
vendor
public/build
public/hot
storage/logs/*
database/database.sqlite
.env*
!.env.example
```

Leg in je eigen woorden uit, per regel:
- Waarom `vendor` en `node_modules` niet? (Hint: die maakt Docker zelf.)
- Waarom is `.env*` de **belangrijkste** regel? Wat gebeurt er als iemand jouw image downloadt en jouw `.env` zit erin?

### Opdracht 3: de Dockerfile

Maak `Dockerfile` (zonder extensie) in de hoofdmap:

```dockerfile
# ---------- Stap 1: frontend bouwen ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# ---------- Stap 2: de app ----------
FROM php:8.4-apache

# PHP-extensies die Laravel nodig heeft
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Apache moet naar de map public/ wijzen, net als Herd
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && a2enmod rewrite

# Composer erbij halen
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

CMD ["start.sh"]
```

Lees hem samen met je buurman. Beantwoord:

1. Er staan **twee** `FROM`-regels. Dit heet een **multi-stage build**. Wat gebeurt er in stap 1, en wat neemt stap 2 daaruit mee? Waarom zit Node niet in het uiteindelijke image?
2. Waarom kopieert stap 1 **eerst** alleen `package.json` en `package-lock.json`, en pas daarna de rest? (Hint: Docker onthoudt elke stap. Zoek op: *Docker layer cache*.)
3. Waarom `--no-dev` bij `composer install`?
4. Waarom moet `www-data` eigenaar zijn van `storage`? Wat gebeurt er anders als Laravel een logbestand wil schrijven?

### Opdracht 4: het startscript

Een image verandert niet meer na het bouwen. Toch moeten sommige dingen pas gebeuren **als de container start**, omdat de database er bij het bouwen nog niet is.

Maak de map `docker` met daarin `start.sh`:

```sh
#!/bin/sh
set -e

php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Queue-worker op de achtergrond (zie blok 7, hoofdstuk 7)
php artisan queue:work --tries=3 &

exec apache2-foreground
```

- `set -e` betekent: stopt een commando met een fout, stop dan het hele script. Een app met een mislukte migratie wil je niet starten.
- `--force` is nodig omdat Laravel in productie anders vraagt of je het zeker weet. In een container kan niemand "yes" typen.
- `config:cache` en de andere `cache`-commando's maken je app sneller. Dat doe je alleen in productie. Waarom niet tijdens het programmeren?
- Waarom staat `&` achter `queue:work`, en waarom staat er **geen** `&` achter `apache2-foreground`?

> ⚠️ **Windows-gebruikers:** zet in VS Code rechtsonder `CRLF` om naar `LF` voor `start.sh`. Met `CRLF` krijg je de fout `no such file or directory`, terwijl het bestand gewoon bestaat.

### Opdracht 5: bouwen

```bash
docker build -t mijnapp .
```

De eerste keer duurt dit een paar minuten. Lees mee: je ziet elke regel uit je Dockerfile voorbijkomen. Bouw daarna nog een keer zonder iets te veranderen. Waarom is het nu binnen een paar seconden klaar?

Starten kun je hem nog niet: er is nog geen database. Dat los je op in les 2.

**Checkpoint:** `docker images` toont een image met de naam `mijnapp`.

---

## Les 2: Docker Compose met een echte database

Je app heeft een database nodig. Lokaal gebruik je SQLite, maar op de server draait straks **MySQL**. Het is slim om lokaal dezelfde database te gebruiken als in productie. Dan zie je verschillen nu al, en niet pas als je live staat.

**Docker Compose** start meerdere containers tegelijk, die met elkaar kunnen praten.

### Opdracht 6: de Docker-omgeving

Maak `.env.docker` in de hoofdmap. Begin met een kopie van je `.env` en pas deze regels aan:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=app
DB_USERNAME=app
DB_PASSWORD=geheim

LOG_CHANNEL=stderr
```

- `DB_HOST=db`: in Compose heten containers naar hun servicenaam. Je app vindt de database dus op het adres `db`, niet op `127.0.0.1`.
- `LOG_CHANNEL=stderr`: logs gaan niet naar een bestand in de container, maar naar het scherm. Dat heb je straks nodig op de server.

Staat `.env.docker` in `.gitignore`? Controleer het met `git status`. Zie je hem staan, voeg dan `.env.docker` toe aan `.gitignore`.

### Opdracht 7: docker-compose.yml

Maak `docker-compose.yml` in de hoofdmap:

```yaml
services:
  app:
    build: .
    ports:
      - "8080:80"
    env_file: .env.docker
    depends_on:
      db:
        condition: service_healthy

  db:
    image: mysql:8.4
    environment:
      MYSQL_DATABASE: app
      MYSQL_USER: app
      MYSQL_PASSWORD: geheim
      MYSQL_ROOT_PASSWORD: rootgeheim
    volumes:
      - dbdata:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 3s
      retries: 20

volumes:
  dbdata:
```

| Regel | Wat doet het? |
|---|---|
| `ports: "8080:80"` | Poort 8080 op je laptop gaat naar poort 80 in de container (Apache). |
| `depends_on ... service_healthy` | De app start pas als MySQL echt klaar is. Anders mislukt de migratie in `start.sh`. |
| `volumes: dbdata` | De data van MySQL wordt buiten de container bewaard. |

### Opdracht 8: starten

```bash
docker compose up --build
```

Je ziet de logs van beide containers door elkaar. Wacht tot je regels ziet van de migraties en daarna van Apache. Open http://localhost:8080.

Werkt het? Vul de database met je seeders. Open een **tweede** terminal:

```bash
docker compose exec app php artisan db:seed --force
```

`docker compose exec app` betekent: voer dit commando uit **in** de container `app`. Probeer ook:

```bash
docker compose exec app php artisan migrate:status
docker compose exec app php -v
```

Is het PHP-versienummer hetzelfde als op je laptop? Maakt dat uit?

### Opdracht 9: waar blijft je data?

1. Maak in je app een account aan of voeg iets toe.
2. Stop alles met `Ctrl + C` en daarna `docker compose down`.
3. Start opnieuw met `docker compose up`. Is je data er nog?
4. Stop nu met `docker compose down -v` en start opnieuw. Is je data er nog?

Leg uit wat `-v` doet, en waarom de regel `volumes:` in je compose-bestand belangrijk is.

### Opdracht 10: debuggen

Krijg je een witte pagina of `500 Server Error`? Door `APP_DEBUG=false` zie je geen foutmelding in de browser. Goed zo, zo hoort het in productie. Maar waar vind je de fout dan?

```bash
docker compose logs app
```

Zoek de regel met `ERROR` of `Exception`. Dankzij `LOG_CHANNEL=stderr` staat hij hier.

Veelvoorkomende fouten:

| Fout | Oorzaak |
|---|---|
| `No application encryption key has been specified` | `APP_KEY` ontbreekt in `.env.docker` |
| `SQLSTATE[HY000] [2002] Connection refused` | `DB_HOST` staat nog op `127.0.0.1` in plaats van `db` |
| `The stream or file ... could not be opened` | `storage` is niet van `www-data` (zie de Dockerfile) |
| `could not find driver` | `pdo_mysql` ontbreekt in `docker-php-ext-install` |
| CSS ontbreekt | `public/build` is niet gekopieerd uit de `assets`-stage |

### Opdracht 11: committen

```bash
git status
```

Controleer dat **niet** in de lijst staan: `.env`, `.env.docker`, `vendor`, `node_modules`. Commit daarna `Dockerfile`, `.dockerignore`, `docker/start.sh` en `docker-compose.yml`. Is je CI nog groen?

### Extra (als je klaar bent)

- **Hoe groot?** Typ `docker images`. Hoe groot is je image? Haal de regel `COPY --from=assets` weg en verander stap 1 zo dat Node in hetzelfde image zit. Hoeveel groter wordt het? Zet het daarna terug.
- **Mailpit:** voeg een derde service `mailpit` (image `axllent/mailpit`) toe aan Compose. Stel je mail-instellingen in `.env.docker` zo in dat mails van je app daar aankomen in plaats van bij Mailtrap.
- **Docker in CI:** voeg aan je workflow uit week 1 een stap `docker build -t test .` toe. Dan weet je ook meteen of je image nog bouwt.

---

## ✅ Aftekenen week 2

- [ ] `docker compose up --build` start je app en MySQL, en je app werkt op http://localhost:8080.
- [ ] Je kunt laten zien dat `.env` en `.env.docker` niet in Git en niet in je image zitten.
- [ ] Je kunt het verschil tussen image, container en volume uitleggen.
- [ ] Je kunt een fout terugvinden met `docker compose logs`.

## 🎤 Oefenen voor het mondeling (WHWA)

1. **Wat** doet je `Dockerfile`? Loop hem van boven naar beneden door.
2. **Hoe** vindt je app-container de database?
3. **Waarom** draaien de migraties in `start.sh` en niet in de `Dockerfile`?
4. **Alternatief:** je kunt PHP en MySQL ook gewoon op een server installeren, zonder Docker. Wat is het voordeel van Docker, en wat is het nadeel?

## Begrippen

| Begrip | Betekenis |
|---|---|
| **Image** | Pakket met je app en alles wat die nodig heeft, gebouwd uit een `Dockerfile` |
| **Container** | Een draaiend exemplaar van een image |
| **Multi-stage build** | Meerdere `FROM`-regels. Je neemt alleen het resultaat mee naar het eindimage. |
| **Volume** | Opslag buiten de container, zodat data blijft bestaan |
| **Docker Compose** | Meerdere containers tegelijk starten met één bestand |
| **`.dockerignore`** | Bestanden die niet in het image mogen |
