# Deployment: je eigen app live

**Klas:** zwsd25f, Blok 8
**Tijd:** 3 lesweken van 2 × 1,5 uur
**Wat je nodig hebt:** je eigen Laravel-app uit blok 6/7 in een GitHub-repository, Laravel Herd, Docker Desktop, een account op [railway.com](https://railway.com) (inloggen met GitHub)

## 📋 Wat ga je doen?

Je app werkt. Op **jouw** laptop. Typ je `http://mijnapp.test` op de telefoon van je moeder, dan krijg je niets. Een bedrijf heeft niets aan code die alleen op de laptop van de developer draait.

In deze drie weken leg je de weg van laptop naar internet af, zoals dat in een echt bedrijf gaat:

```
 git push ──▶ GitHub Actions ──▶ tests groen? ──▶ Docker-image ──▶ live op internet
              (week 1: CI)                        (week 2)         (week 3: CD)
```

| Begrip | Betekenis |
|---|---|
| **CI** (Continuous Integration) | Bij elke push controleert een server automatisch of je code goed is: tests, codestijl, build. |
| **Container** | Een afgesloten doos met je app én alles wat die nodig heeft (PHP, Apache, extensies). Draait overal hetzelfde. |
| **CD** (Continuous Deployment) | Is CI groen? Dan gaat je code automatisch live. |

Aan het eind heb je een **live URL** en een repo waarin elke push automatisch getest en uitgerold wordt.

## 🗓️ Planning

| Week | Les 1 | Les 2 | Bestand |
|------|-------|-------|---------|
| 1 | Je eerste workflow: tests in de cloud | Codestijl, pull requests en een badge | [Week 1 - CI met GitHub Actions](Week%201%20-%20CI%20met%20GitHub%20Actions.md) |
| 2 | Je app in een container | Docker Compose met een echte database | [Week 2 - Docker](Week%202%20-%20Docker.md) |
| 3 | Live zetten op Railway | Automatisch deployen, kapot maken en terugdraaien | [Week 3 - Live zetten](Week%203%20-%20Live%20zetten.md) |

> ⚠️ Elke week eindigt met een **✅ Aftekenen**-lijstje. Wat in de les niet af is, maak je thuis af. Je laat een week aftekenen voordat je aan de volgende begint.

## 🚀 Voorbereiding (vóór les 1)

1. Je app staat op GitHub en `git push` werkt.
2. `php artisan test` draait lokaal en er zijn **minstens 3 tests**. Heb je er minder? Schrijf ze erbij, zie [Introductie testen](../OWASP%20in%20de%20praktijk/Introductie%20testen.md).
3. Installeer **Docker Desktop** en start het. Typ in de terminal `docker --version`. Zie je een versienummer, dan ben je klaar.

## ⚠️ Spelregels

- **Je `.env` gaat nooit naar GitHub en nooit in een Docker-image.** Daarin staan je wachtwoorden en je `APP_KEY`. Gelekte `.env`-bestanden zijn een van de meest voorkomende oorzaken van datalekken. Bots scannen GitHub de hele dag op zulke bestanden.
- In productie staat `APP_DEBUG` **altijd** op `false`. Waarom? Dat heb je gezien bij OWASP kaart 5.
- Je zet alleen je **eigen** app online, zonder echte persoonsgegevens. Testdata uit je seeders is prima.

## Hoe hangt dit samen met het mondeling?

De assessor kan vragen: "Hoe komt jouw code bij de gebruiker?" of "Hoe weet je dat een wijziging niets kapotmaakt?" Na deze reeks wijs je je workflow-bestand, je `Dockerfile` en je live URL aan en leg je ze uit volgens het WHWA-model uit [Je code mondeling toelichten](../Je%20code%20mondeling%20toelichten.md). Aan het eind van elke week staan oefenvragen.
