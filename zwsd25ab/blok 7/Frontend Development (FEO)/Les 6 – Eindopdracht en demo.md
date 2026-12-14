# Les 6 – Eindopdracht en demo

*Blok 7 · Inleiding React · 2e-jaars software development · 90 minuten*

## Leerdoelen

In deze les bouwen studenten zelfstandig een kleine app met data uit een API. Ze gebruiken alles uit les 1 t/m 5. Er komt geen nieuwe stof bij. De les eindigt met een demo in tweetallen.

Aan het eind van de les kan de student:

- een kleine React-app bouwen met data uit een API;
- de app opdelen in componenten en dat uitleggen met een componentenboom;
- state op de juiste plek gebruiken;
- zijn werk in kleine stappen committen en pushen;
- zijn keuzes uitleggen aan een ander.

## Voorbereiding docent

- Check of de Rick and Morty API (`rickandmortyapi.com`) en DummyJSON bereikbaar zijn op het schoolnetwerk.
- Deel de rubric onderaan met de studenten aan het begin van de les. Ze moeten weten waarop ze beoordeeld worden.
- Studenten werken in hun eigen repo. Maak een werkende versie van les 5 beschikbaar voor studenten die achterlopen.
- Reken op nakijktijd na de les. Je bekijkt per student `componentenboom.md`, de commits en de code.
- Beslis of de eindopdracht formatief of summatief is. De rubric is een voorstel. Pas hem aan op jullie beoordelingsmodel.
- Print of deel de checklist (onderaan dit document).

## Overzicht van de les

| Tijd | Onderdeel | Vorm |
| --- | --- | --- |
| 0–10 min | Opening: de opdracht en de beoordeling | Klassikaal |
| 10–20 min | Plan maken | Zelfstandig |
| 20–70 min | Bouwen, met 3 checkpoints | Zelfstandig |
| 70–80 min | Afronden en pushen | Zelfstandig |
| 80–90 min | Demo in tweetallen en terugblik | Tweetallen + individueel |

## 0–10 min: Opening

Leg uit wat de studenten gaan doen: een mini-app bouwen met data uit een API. Ze kiezen zelf welke API en welke uitbreidingen.

**Wat moet er minimaal in?**

- Data uit een API, met "Laden..." en een foutmelding.
- Minstens 3 eigen componenten, elk in een eigen bestand en met props.
- Minstens 1 stuk state met een interactie, bijvoorbeeld een zoekveld.
- Een repo op GitHub met minstens 5 commits en duidelijke commit messages.

Laat de rubric zien (onderaan dit document). Benadruk: **bouw in kleine stappen en commit vaak.** Een kleine app die werkt is beter dan een grote die niet werkt.

## 10–20 min: Plan maken

Studenten vinden het vaak moeilijk om een langere opdracht in te plannen. Laat ze daarom eerst een plan maken. Dat gebeurt in vijf stappen.

**Stap 1: kies je API.**

|  | Optie A: Webshop | Optie B: Rick & Morty |
| --- | --- | --- |
| API | `https://dummyjson.com/products?limit=12` | `https://rickandmortyapi.com/api/character` |
| Waar zit de lijst? | In `products` | In `results` |
| Handige properties | `id`, `title`, `price`, `thumbnail` | `id`, `name`, `status`, `species`, `image` |
| Extra | Bouw door op je productoverzicht uit les 5 | Gebruik `?page=2` om te bladeren en `?name=rick` om te zoeken |

Let op: bij Rick & Morty heet de lijst `results`, niet `products`. Een student die dit niet checkt, krijgt de fout dat `map` geen functie is.

**Stap 2: bekijk de response in je browser.** Waar zit de lijst? Welke properties wil je tonen?

**Stap 3: teken je componentenboom.** Zet hem in `componentenboom.md` in je repo. Heb je al een boom uit les 3? Pas die dan aan.

**Stap 4: schrijf een stappenplan.** Maak een bestand `PLAN.md` met vijf stappen. Vink ze af tijdens het bouwen.

```
- [ ] Data staat op het scherm
- [ ] Componenten staan in eigen bestanden
- [ ] Interactie met state werkt
- [ ] Laden en foutmelding werken
- [ ] Alles is gepusht
```

**Stap 5: commit en push.**

```bash
git add .
git commit -m "Les 6: plan en componentenboom"
git push
```

## 20–70 min: Bouwen

Studenten bouwen volgens hun plan. Kies welk niveau bij je past. Je mag tussentijds uitbreiden.

### Route 1: Basis (voldoende)

- Een lijst met kaarten met data uit de API.
- Minstens 3 eigen componenten in eigen bestanden.
- "Laden..." en een foutmelding.
- Een zoekveld dat de lijst filtert met `filter()`.

### Route 2: Verder (goed)

- Doe eerst het minimale. Voeg dan een functie toe waarbij state omhoog getild wordt. Bijvoorbeeld een mandje (optie A) of een favorietenlijst (optie B) waarvan het aantal in de header staat.
- Toon afbeeldingen.
- Laat de gebruiker bladeren met `page` (optie B) of `skip` (optie A).

### Route 3: Uitdaging

- Doe eerst het niveau "Verder". Voeg dan een detailweergave toe. Als je op een kaart klikt, zie je meer informatie in een component `Detail`. Dat doe je met een state die bijhoudt welk item gekozen is.
- Combineer zoeken met een filter, bijvoorbeeld op status (optie B) of categorie (optie A).

### Drie checkpoints

Loop rond en gebruik deze momenten om te sturen.

| Wanneer | Wat moet klaar zijn? |
| --- | --- |
| Na ongeveer 35 min | De data staat op het scherm |
| Na ongeveer 50 min | Minstens 3 componenten in eigen bestanden en een werkende interactie |
| Na ongeveer 65 min | "Laden..." en foutmelding werken, en er zijn minstens 5 commits |

Wie bij een checkpoint achterloopt, gaat terug naar het minimale niveau. Maak liever een kleiner product af dan een groot product half.

### Veelgemaakte fouten

| Fout | Wat zie je? | Oplossing |
| --- | --- | --- |
| Alles in één keer bouwen | Veel fouten tegelijk en geen idee waar het misgaat | Bouw in kleine stappen en test na elke stap |
| Één grote commit aan het eind | Je kunt niet terug als iets kapotgaat | Commit na elke werkende stap |
| De verkeerde property voor de lijst (`products` of `results`) | Foutmelding dat `map` geen functie is | Kijk in de response waar de lijst zit |
| Te veel features tegelijk | Niets is af | Eerst het minimale, dan uitbreiden |
| Zoeken via de API (`?name=...`) vindt niets | Het kan zijn dat de API een foutstatus teruggeeft | Je foutmelding vangt dat op. Toon een nette melding |

## 70–80 min: Afronden en pushen

Studenten lopen de checklist na. Daarna pushen ze hun werk.

```bash
git add .
git commit -m "Les 6: eindopdracht afgerond"
git push
```

Controleer op GitHub dat alle bestanden en commits er staan.

## 80–90 min: Demo in tweetallen en terugblik

**Demo (6 min).** Studenten laten hun app aan een buurman zien, 3 minuten per student. De buurman stelt de vragen:

1. Wat doet je app? Laat het zien.
2. Leg je componentenboom uit. Welke component doet wat?
3. Waar staat je state en waarom daar?
4. Wat vond je het lastigst?

Loop rond en luister mee. Je hoort snel of studenten hun eigen keuzes kunnen uitleggen.

**Terugblik (4 min, individueel, niet beoordeeld):**

1. Wat is voor jou het grootste verschil tussen React en Laravel?
2. Waar ben je trots op?
3. Wat wil je nog leren?

Gebruik de antwoorden als input voor blok 8.

## Beoordeling (voorstel)

Dit is dezelfde opbouw als de formatieve rubrics van les 3, 4 en 5. Studenten kennen de criteria dus al.

| Onderdeel | Criterium | Onvoldoende | Voldoende | Goed |
| --- | --- | --- | --- | --- |
| Modulair denken | Opdeling en namen | Alles in één component of onduidelijke namen | Logische indeling met duidelijke namen | Elke component heeft één duidelijke taak en ook kleine onderdelen zijn losse componenten |
| Modulair denken | Props en hergebruik | Code gekopieerd | Componenten hergebruikt met props | Props worden correct doorgegeven via meerdere niveaus |
| State | `useState` en plek van de state | Gewone variabele of state op een onlogische plek | State met `useState` in een component die hem gebruikt | State staat in de juiste parent als meerdere componenten hem nodig hebben |
| State | Events en lijsten | Interactie werkt niet of lijsten zijn uitgeschreven | Event werkt en `map()` met `key` | Functie wordt correct doorgegeven van parent naar child |
| Data | Data ophalen en tonen | Data staat vast in de code | `fetch` in `useEffect` met `[]`, getoond met `map()` | Property-namen netjes vertaald naar eigen componenten |
| Data | Laden en fout | Geen melding | "Laden..." of foutmelding aanwezig | Beide aanwezig en getest |
| Git | Commits | Eén commit of geen duidelijke messages | Minstens 5 commits met duidelijke messages | Commits in logische stappen en messages zeggen wat er veranderd is |
| Uitleg | Demo | Kan de eigen keuzes niet uitleggen | Kan de componentenboom en de plek van de state uitleggen | Kan ook uitleggen waarom hij het zo heeft gedaan |

## Vooruitblik blok 8

Onderdelen die bewust zijn weggelaten en goed passen in een vervolg:

- datavisualisatie met een grafiekbibliotheek;
- CSS Modules voor scoped styling;
- Context en `useReducer` voor state die veel componenten delen;
- routing, bijvoorbeeld een aparte pagina per product;
- een eigen Laravel-API koppelen (denk aan CORS);
- foutafhandeling met een "Probeer opnieuw"-knop.

## Bijlage: checklist eindopdracht

- [ ] De app werkt zonder foutmeldingen in de console
- [ ] De data komt uit een API, met "Laden..." en een foutmelding
- [ ] Minstens 3 eigen componenten, elk in een eigen bestand
- [ ] Minstens 1 stuk state met een werkende interactie
- [ ] `componentenboom.md` klopt met mijn code
- [ ] `PLAN.md` is bijgewerkt
- [ ] Minstens 5 commits met duidelijke messages
- [ ] Alles is gepusht naar GitHub
