# Curriculumvoorstel Software Developer, blok 3–8

> **Datum:** 11 december 2026
> **Status:** concept, ter bespreking in het team
> **Bouwt voort op:** [Analyse en vernieuwingsvoorstel 2026](Analyse%20en%20vernieuwingsvoorstel%202026.md)
> **Buiten scope:** blok 1–2 (komt later aan bod) en jaar 3 (stage en proeve)

---

## 1. Samenvatting

1. **SQL zit volledig in jaar 1.** Blok 3 behandelt één tabel, blok 4 de relaties 1-op-veel en veel-op-veel.
2. **Laravel begint in blok 5**, een blok eerder dan nu.
3. **De database-uren in blok 5–6 (4 uur per week) worden twee nieuwe vakken:** *Testen & Softwarekwaliteit* en *Front-End: React*. In blok 7–8 gaat React door met 4 uur. Dat gaat van JavaScript en 2 uur Project af.
4. **Vier leerlijnen lopen door blok 3–8:** testen, OWASP/security, AI en JavaScript → React.
5. **Specialisatie 1 en 2 (keuzedeel Verdieping Software) krijgen een vaste inhoud: drones, geprogrammeerd in Python.** Nu kiezen studenten zelf wat ze doen.
6. **Blok 8 blijft licht**, zodat studenten tijd hebben om een stageplek te zoeken. *OWASP in de praktijk* (LekkerShop) blijft en wordt verbeterd.
7. **Elke week een korte kennistoets in Moodle**, zodat we de kennis van studenten regelmatig meten en niet alleen het eindproduct beoordelen.

---

## 2. Uitgangspunten

| Uitgangspunt | Gevolg |
|---|---|
| Het programma moet sneller, maar met ruimte voor andere vakken | CRUD en relaties gaan van 4 blokken naar 2. De vrijgekomen uren gaan naar testen en React |
| De proeve van bekwaamheid wordt bepaald door het stagebedrijf, zonder vaste stack | We leren concepten die overdraagbaar zijn. Studenten zien meerdere talen: PHP, C#, JavaScript en Python |
| Security & Privacy in blok 1–2 is algemeen (gedeeld met System Engineer) | De webspecifieke OWASP-lijn begint in blok 3 |
| Programmeren (C#) behandelt in jaar 1 de beginselen | OOP in C# komt niet vóór blok 5. Wat Laravel aan OOP vraagt, leren studenten in Back-End zelf |
| Studenten werken met AI | AI wordt geen apart vak, maar een leerlijn met een vast beleid per lesfase |

---

## 3. Urentabel: nu en voorstel

Alle getallen zijn uren per week.

| Vak | Blok 3–4 | Blok 5–6 (nu) | **Blok 5–6 (voorstel)** | Blok 7–8 |
|---|---|---|---|---|
| Back-End Ontwikkeling | 4 | 4 | 4 | 4 |
| Database Ontwerp | 2 | 2 | – | – |
| Database SQL | 2 | 2 | – | – |
| **Testen & Softwarekwaliteit** (nieuw) | – | – | **2** | – |
| Front-End HTML/CSS | 2 | – | – | – |
| Front-End JavaScript | 2 | – | – | – | - |
| **Front-End: React** (nieuw) | – | – | **2** | **4** |
| Programmeren (C#) | 4 | 4 | 4 | – |
| Project | 2 | 4 | 4 | **8** |
| Keuzedeel | Engels of HBO | Specialisatie 1 (4) | **Drones I (Python)** | **Drones II (Python + web)** (4) |

De overige vakken (SLB, Nederlands, Rekenen, Engels, Burgerschap) blijven ongewijzigd.

In blok 7–8 gaan de 2 uur JavaScript plus 2 uur van Project naar **Front-End: React (4 uur)**. Daardoor loopt React door van blok 5 tot en met 8. Project houdt 8 uur.

---

## 4. Inhoud per blok

### Blok 3: het web als systeem, één tabel

| Vak | Inhoud |
|---|---|
| Back-End | PHP, request/response, **volledige CRUD op één tabel**, direct met PDO en prepared statements |
| Database SQL | `SELECT`, `INSERT`, `UPDATE`, `DELETE`, `WHERE`, `ORDER BY`, aggregaties |
| Database Ontwerp | Entiteiten en attributen, eerste ERD |
| JavaScript | DOM, events |
| Testen | Handmatig testen, testgevallen opstellen, debuggen |
| OWASP | SQL-injectie en XSS: zelf laten zien en meteen oplossen |

### Blok 4: relaties en toestand

| Vak | Inhoud |
|---|---|
| Back-End | **1-op-veel** (foreign key, `JOIN`) en **veel-op-veel** (koppeltabel), registreren en inloggen, sessies |
| Database SQL | JOINs, koppeltabellen, subqueries |
| Database Ontwerp | Normaliseren tot 3NF, ERD met relaties. 1-op-1 behandelen we kort als variant, niet als apart onderwerp |
| JavaScript | `fetch`, formulieren |
| Testen | Randgevallen, testdata |
| OWASP | Wachtwoorden hashen, sessiebeveiliging, *broken access control* / IDOR ("is dit record wel van jou?") |

> **Afstemming:** SQL loopt een week voor op Back-End. Een concept wordt eerst in SQL geoefend en pas daarna in PHP gebruikt.

### Blok 5: Laravel basis

| Vak | Inhoud |
|---|---|
| Back-End | Week 1–2: *OOP om Laravel te lezen* (class, object, `$this`, `extends`). Daarna een vergelijkingstabel tussen plain PHP en Laravel, routes, controllers, Blade, migrations, Eloquent-relaties (de SQL eronder kennen studenten al), validatie, Breeze |
| Testen & Softwarekwaliteit | Testpiramide, Pest-featuretests vanaf de eerste Laravel-route, AI-output controleren met tests |
| Front-End: React | Componenten, props, state, events |
| Programmeren (C#) | Ter bepaling door de vakgroep. Suggestie: OOP in blok 5 of 6, met unittests (xUnit) |
| OWASP | Wat Laravel standaard regelt: CSRF, mass assignment, validatie, escaping in Blade |

### Blok 6: Laravel verdieping en de eigen API

| Vak | Inhoud |
|---|---|
| Back-End | Policies en gates, **eigen REST API**, Sanctum, API-resources, HTTP-statuscodes |
| Testen & Softwarekwaliteit | Unit- en featuretests, TDD (eerst een rode test), code review, AI-code reviewen op beveiliging |
| Front-End: React | `fetch` naar een API, routing, formulieren |
| OWASP | Autorisatie, API-authenticatie, rate limiting |

### Blok 7: systemen koppelen

| Vak | Inhoud |
|---|---|
| Back-End | Externe API's, caching, queues en scheduler |
| Front-End: React (4u) | **SPA op de eigen Laravel API**: inloggen met tokens, beschermde routes, state over meerdere componenten (context), laad- en foutstatussen, componenttests (Vitest + React Testing Library) |
| Project (8u) | Full-stack applicatie: Laravel API + React |
| Testen | API-tests, componenttests (Vitest), één E2E-test (Playwright) |
| OWASP | CORS, tokens in de SPA, secrets en `.env`, `composer audit` / `npm audit` |

### Blok 8: in team en in productie

| Vak | Inhoud |
|---|---|
| Back-End | *OWASP in de praktijk* (LekkerShop, verbeterd, zie §7) |
| Front-End: React (4u) | De SPA productierijp maken: toegankelijkheid, formulieren met validatie, build en deploy van de frontend. De React-lekken in LekkerShop sluiten hierop aan |
| Project (8u) | Scrum, Git-branches en PR's, CI (tests bij elke PR), deployen, mondeling verantwoorden (*Je code mondeling toelichten*) |
| Testen | Tests draaien automatisch in CI |

Blok 8 blijft licht, zodat er tijd overblijft om een stageplek te zoeken.

---

## 5. Leerlijnen door blok 3–8

| Blok | Testen | OWASP / security | AI | JavaScript → React |
|---|---|---|---|---|
| 3 | Testgevallen, debuggen | SQL-injectie, XSS | AI-code lezen en voorspellen | DOM, events |
| 4 | Randgevallen, testdata | Hashing, sessies, IDOR | Fouten vinden in AI-code | `fetch`, formulieren |
| 5 | Pest-featuretests | Laravel-standaarden | AI-output toetsen met tests | React: componenten, state |
| 6 | TDD, code review | Policies, API-auth | AI-code reviewen op security | React + API |
| 7 | API, componenten, E2E | CORS, tokens, dependencies | Een prompt schrijven als specificatie, met een agent in een repo werken | SPA op de eigen API |
| 8 | CI | LekkerShop + pentest van elkaars app | AI-PR's reviewen | SPA productierijp + deploy |

### AI: een leerlijn, geen apart vak

- **Een vast beleid per lesfase in alle vakken** (PRIMM, zoals in 26f/26ab). Bij *Predict* en *Investigate* staat AI uit. Bij *Modify* mag AI, met verantwoording. Bij *Make* mag AI, maar de student verantwoordt elke regel.
- **Per blok één expliciet AI-leerdoel** (zie de tabel hierboven).
- **Toetsing die AI-bestendig is:** de wekelijkse kennistoets in Moodle (zie §8), een verantwoordingsgesprek, een live modify-opdracht waarbij AI uit staat, en een reviewtoets met AI-code waarin bewust fouten zitten.
- **Eventueel:** een korte startmodule van ongeveer 4 lessen aan het begin van blok 5 over tools, privacy, licenties en hallucinaties.

---

## 6. Keuzedelen: van vrijblijvend naar een vast dronetraject

**Nu:** studenten doen drie keuzedelen.
- In blok 3–4 kiezen ze Engels of HBO-voorbereiding.
- In blok 5–6 en 7–8 doen ze twee keer Verdieping Software als "Specialisatie", waarbij de student zelf een softwarepakket kiest. Dat is te vrijblijvend.

**Voorstel:** blok 3–4 blijft zoals het is. Specialisatie 1 en 2 krijgen een vaste inhoud, met drones die in **Python** geprogrammeerd worden.

| | Specialisatie 1: Drones I (blok 5–6) | Specialisatie 2: Drones II (blok 7–8) |
|---|---|---|
| Thema | Drone programmeren in Python | Van vlucht naar dashboard |
| Inhoud | Korte vergelijking van de syntax van C# en Python, veiligheid en regelgeving, verbinden en commando's sturen, vliegscripts met loops en functies, status uitlezen, een missie als stappenplan | De Python-client stuurt telemetrie via HTTP naar de eigen **Laravel API**, met een live **React-dashboard** erop en missies die je vanuit de webapp plant |
| Testen | `pytest` met een nep-drone (simulator), zodat scripts getest zijn voordat er iets vliegt | API-tests, een contracttest tussen de Python-client en Laravel |
| Eindproduct | De drone vliegt zelfstandig een parcours | Een werkend systeem in teamverband, met presentatie |

**Waarom Verdieping Software en geen drone-keuzedeel?** In het SBB-register staan drone-keuzedelen, zoals K1386 *Drones toepassen in de beroepspraktijk*, K0860 *Drones – techniek* en K0797 *Droning – toepassingen*. Die beoordelen vliegen, onderhoud en regelgeving. Verdieping Software beoordeelt softwareontwikkeling en sluit daarmee aan bij het beroep.

**Aandachtspunt:** in jaar 2 werken studenten dan met vier talen. Python moet daarom geen nieuwe programmeercursus worden. We bieden het aan als "dezelfde beginselen die je al kent uit C#".

---

## 7. *OWASP in de praktijk* (blok 8) verbeteren

De opzet blijft: per OWASP-categorie hacken, dan een rode test, dan de fix en een groene test, en tot slot een audit van de eigen app. In het nieuwe programma is blok 8 niet meer de eerste kennismaking met security en testen, maar de afsluiting. Daarom:

1. **Introductie testen vervalt.** Studenten testen al sinds blok 5. Dat levert ongeveer een les op.
2. **LekkerShop krijgt een API en een React-frontend**, met lekken zoals IDOR op endpoints, een token in `localStorage`, mass assignment via JSON en een te ruime CORS-instelling.
3. **Een kaart met lekken in AI-code:** "deze feature is door AI geschreven, vind het lek".
4. **De laatste week wordt een echte pentest.** Teams testen elkaars app, met een schriftelijke scope en toestemming. Elke bevinding wordt een GitHub-issue, en de fix gaat via een PR met een test die in CI draait.
5. **Het securityrapport van de eigen app wordt een product voor het mondeling.**

De duur blijft 4 lesweken.

---

## 8. Wekelijkse kennistoets in Moodle

Projecten en verantwoordingsgesprekken laten zien wat een student kan bouwen en uitleggen. Ze laten niet zien of de **kennis** er is. Studenten die veel met AI werken, kunnen een werkend product opleveren zonder de onderliggende kennis te hebben. Een korte wekelijkse toets maakt dat zichtbaar, voor de docent en voor de student zelf.

### Opzet

| Onderdeel | Afspraak |
|---|---|
| **Wanneer** | Elke week, aan het begin van de eerste les van een vak. Dit vervangt de retrieval-start van 5–10 minuten uit het lesformat |
| **Duur** | 10–15 minuten, 8–10 vragen |
| **Per vak** | Eén toets per week voor de vakken van de weblijn: Back-End, Database (blok 3–4), Testen & Softwarekwaliteit en Front-End: React (blok 5–8) |
| **Inhoud** | Ongeveer 70 % over de stof van vorige week, ongeveer 30 % over oudere stof. Het herhalen van oudere stof zorgt ervoor dat kennis blijft hangen |
| **AI** | Uit. De toets wordt in de les gemaakt, in Moodle, eventueel met Safe Exam Browser |
| **Feedback** | Direct na afloop ziet de student welke vragen fout waren, met uitleg. De docent bespreekt in de les de vraag die het vaakst fout ging |

### Soorten vragen

De vragen meten begrip, geen losse feiten. Dit sluit aan bij de PRIMM-aanpak:

| Vraagtype | Voorbeeld | Moodle-vraagtype |
|---|---|---|
| **Voorspel de uitvoer** | "Wat toont deze `foreach` op het scherm?" | Meerkeuze of kort antwoord |
| **Vind de fout** | "Welke regel maakt deze query kwetsbaar voor SQL-injectie?" | Meerkeuze, of een regel aanklikken |
| **Wat geeft deze query terug?** | Een tabel met data plus een `JOIN`. Hoeveel rijen komen er terug? | Numeriek |
| **Zet in de goede volgorde** | De stappen van een request: route → controller → model → view | Slepen en neerzetten |
| **Concept** | "Waarom controleer je invoer altijd op de server?" | Meerkeuze |
| **Herken in AI-code** | Een stuk AI-code: wat ontbreekt er (autorisatie, validatie, escaping)? | Meerkeuze (meerdere goede antwoorden) |

### Vragenbank

- **Eén gedeelde vragenbank in Moodle**, met per vak per week een eigen categorie.
- **Elke toets trekt willekeurige vragen** uit de categorie van vorige week en uit eerdere categorieën. Elke student krijgt zo een andere toets, en de bank is volgend jaar weer te gebruiken.
- **Opbouw:** per week ongeveer 15–20 vragen schrijven, zodat er genoeg te kiezen valt. De vragenbank groeit mee met het uitwerken van de blokken (zie §10).

### Weging

Dit moet het team nog bepalen (zie §9). Mijn voorstel: **formatief, met een voorwaarde**. De wekelijkse toetsen tellen niet mee als cijfer. Een student mag pas deelnemen aan het eindassessment van het blok na **minimaal 80 % van de toetsen gemaakt** te hebben, met **gemiddeld minimaal 55 % goed**. Zo blijft de toets laagdrempelig, maar niet vrijblijvend.

---

## 9. Nog te controleren

- [ ] **Keuzedeelcodes:** welke codes gebruiken we voor Specialisatie 1 en 2? Zijn dat twee verschillende keuzedelen? Hetzelfde keuzedeel twee keer laten meetellen mag waarschijnlijk niet.
- [ ] **Examencriteria:** laten de criteria van Verdieping Software een vaste drone-context toe?
- [ ] **Verplicht keuzedeel:** mag een keuzedeel verplicht zijn? Navragen bij de examencommissie en in de OER, want studenten hebben recht op keuze uit het aanbod.
- [ ] **Hardware:** welke drones zijn programmeerbaar in Python (bijvoorbeeld met `djitellopy`), mogen binnen vliegen en zijn leverbaar? Wat is het budget, uitgaande van één drone per 2–3 studenten?
- [ ] **Programmeren (C#):** wanneer komt OOP aan bod, en kunnen unittests (xUnit) meelopen met het testvak?
- [ ] **Weging van de wekelijkse toets:** formatief met een voorwaarde (zie §8) of als deel van het cijfer? Past dit in de OER?

## 10. Vervolgstappen

1. Dit voorstel bespreken in het team. De punten uit §9 uitzoeken.
2. Blok 3–4 als eerste uitwerken: de CRUD- en SQL-lijn, afgestemd tussen Back-End, Database Ontwerp en SQL. Per week direct ook de vragen voor de Moodle-toets schrijven.
3. De vakbeschrijvingen van *Testen & Softwarekwaliteit* en *Front-End: React* opstellen.
4. Een pilot van Drones I opzetten met een kleine set drones.
5. Daarna blok 1–2 kritisch bekijken.
