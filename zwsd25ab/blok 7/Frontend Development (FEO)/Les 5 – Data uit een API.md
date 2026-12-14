# Les 5 – Data uit een API

*Blok 7 · Inleiding React · 2e-jaars software development · 90 minuten*

## Leerdoelen

In deze les halen studenten echte data op voor het productoverzicht uit les 3 en 4. Ze gebruiken de gratis test-API DummyJSON. Die heeft geen aanmelding of API-key nodig.

Aan het eind van de les kan de student:

- uitleggen wat een API en JSON zijn, en de data van een API bekijken in de browser;
- data ophalen met `fetch` en `useEffect`;
- drie toestanden bijhouden: laden, fout en data;
- data uit een API tonen met `map()`, ook als de property-namen anders zijn dan die van jezelf;
- zijn werk committen en pushen.

## Voorbereiding docent

- Check of `dummyjson.com` bereikbaar is op het schoolnetwerk. Firewalls blokkeren dit soms.
- Bewaar de response van `https://dummyjson.com/products?limit=12` als `public/producten.json` in een kopie van de starter. Dan kunnen studenten `fetch("/producten.json")` gebruiken als de API niet werkt. De structuur is hetzelfde.
- Open de API-response zelf voor de les en check de property-namen (`title`, `price`, `thumbnail`). Data in een API kan veranderen.
- Maak een werkende versie van les 4 beschikbaar voor studenten die achterlopen.
- Print of deel het spiekbriefje van les 5 (onderaan dit document).
- Gebruik de rubric onderaan om het ophalen van data formatief te beoordelen.

## Overzicht van de les

| Tijd | Onderdeel | Vorm |
| --- | --- | --- |
| 0–10 min | Herhaling: JSON uitleggen en een API aanroepen | Zelfstandig |
| 10–25 min | Uitleg: `fetch` en `useEffect` | Klassikaal, live coderen |
| 25–35 min | Uitleg: laden en fout tonen | Klassikaal, live coderen |
| 35–80 min | Opdracht: Echte producten | Zelfstandig, 3 routes |
| 80–90 min | Commit, push, terugblik en exitticket | Klassikaal + individueel |

## 0–10 min: Herhaling

Studenten bekijken eerst de data en halen die daarna op met gewone JavaScript, nog zonder React.

**Eerst JSON uitleggen (3 min, docent).** JSON is een tekstformaat om data te versturen. Het lijkt op een JavaScript-object. Laat dit voorbeeld zien:

```json
{
  "products": [
    { "id": 1, "title": "Pet", "price": 20 },
    { "id": 2, "title": "Rugzak", "price": 45 }
  ],
  "total": 2
}
```

Leg uit wat studenten zien:

- `{ }` is een object en `[ ]` is een lijst.
- `"title": "Pet"` is een property: een naam (key) met een waarde (value).
- Tekst staat tussen aanhalingstekens, getallen niet.
- In JSON staan ook de namen van de properties tussen aanhalingstekens. In JavaScript hoeft dat niet.

Vraag: hoe lees je de titel van het tweede product uit? Antwoord, nadat je `res.json()` hebt gedaan: `data.products[1].title`. `res.json()` zet de JSON-tekst om in een gewoon JavaScript-object.

Daarna blijven ongeveer 7 minuten over voor de opdrachten. Opdracht 4 is voor wie snel klaar is.

1. Open `https://dummyjson.com/products?limit=3` in je browser. Hoeveel producten zie je? Welke properties heeft een product?
2. Zet dit in `oefeningen.js` en draai het met `node oefeningen.js`:

```js
fetch("https://dummyjson.com/products?limit=3")
  .then((res) => res.json())
  .then((data) => console.log(data.products[0].title));
```

3. Pas de code aan zodat je de prijs van het eerste product toont. Verwacht: een getal.
4. Toon alle titels. Gebruik hiervoor `data.products.map((product) => product.title)`. Verwacht: een lijst met drie titels.

In Laravel kan een route ook JSON teruggeven. Nu gebruik je een API van iemand anders.

## 10–25 min: Uitleg fetch en useEffect

**Wat is een API?** Een adres waar je data kunt ophalen. Je vraagt iets, en je krijgt JSON terug. Het antwoord van DummyJSON is een object met daarin een lijst `products`.

**Wie haalt de data op? Het verschil met Laravel.** In Laravel doet de server dit. In React doet de browser (de client) het zelf.

|  | Laravel | React |
| --- | --- | --- |
| Wie vraagt de data op? | De server | De browser (de client) |
| Wanneer? | Voordat de pagina naar de browser gaat | Nadat de pagina is geladen |
| Waar zie je het? | In de code en logs van de server | In het tabblad Network van de browser |

Zet daarom nooit een geheime API-key in React-code. Iedereen kan die lezen. Voor docenten: dit wordt belangrijker in blok 8, als studenten een eigen Laravel-API koppelen (denk aan CORS).

**Waarom `useEffect`?** Data ophalen moet gebeuren nadat het scherm klaar is. Dat doe je in een effect. Een effect is code die React uitvoert nadat de component op het scherm staat.

**Het patroon:**

```jsx
import { useState, useEffect } from "react";

function ProductList(props) {
  const [producten, setProducten] = useState([]);
  const [laden, setLaden] = useState(true);

  useEffect(() => {
    fetch("https://dummyjson.com/products?limit=12")
      .then((res) => res.json())
      .then((data) => {
        setProducten(data.products);
        setLaden(false);
      })
      .catch((error) => {
        console.error(error);
        setLaden(false);
      });
  }, []);

  if (laden) return <p>Laden...</p>;

  return (
    <div className="product-list">
      {producten.map((product) => (
        <ProductCard
          key={product.id}
          naam={product.title}
          prijs={product.price}
          onToevoegen={props.onToevoegen}
        />
      ))}
    </div>
  );
}
```

Leg stap voor stap uit:

- **Twee states:** `producten` (de data) en `laden` (is het nog bezig?).
- **`fetch(...)`:** haalt de data op. `.then` voert code uit als het antwoord binnen is. `.catch` voert code uit als het misgaat. Met `console.error` zie je de fout in de console van de browser.
- **`res.json()`:** zet het antwoord om naar JavaScript.
- **`data.products`:** de lijst zit in de property `products`. Zet je `data` zelf in de state, dan werkt `map()` niet.
- **`[]` aan het eind:** het effect draait alleen één keer, bij het eerste laden. Vergeet je dit, dan blijft React de data steeds opnieuw ophalen.
- **`naam={product.title}`:** de API noemt het `title` en `price`. Jij gebruikt `naam` en `prijs`. Door ze zo door te geven, hoef je `ProductCard` niet aan te passen.

Studenten kopiëren dit patroon. Ze hoeven niet elke regel uit hun hoofd te kennen. Ze moeten wel snappen wat de twee states doen.

## 25–35 min: Uitleg laden en fout tonen

Laat zien wat er gebeurt als de API traag is. Voeg `&delay=2000` toe aan de URL. Je ziet twee seconden "Laden..." en daarna de producten.

Laat daarna zien wat er gebeurt als het misgaat. Verander de URL in `https://dummyjson.com/producten`. Dat adres bestaat niet. Er verschijnt niets bruikbaars op de pagina. De fout staat alleen in de console. Een gebruiker kijkt niet in de console.

**Een foutmelding voor de gebruiker.** Voeg een derde state toe, `fout`, en check of het antwoord goed was met `res.ok`. Bij een verkeerd adres geeft `fetch` zelf geen fout. Met `throw` zorg je dat `.catch` het toch opvangt.

```jsx
const [fout, setFout] = useState(false);

useEffect(() => {
  fetch("https://dummyjson.com/products?limit=12")
    .then((res) => {
      if (!res.ok) {
        throw new Error("Er ging iets mis");
      }
      return res.json();
    })
    .then((data) => {
      setProducten(data.products);
      setLaden(false);
    })
    .catch((error) => {
      console.error(error);
      setFout(true);
      setLaden(false);
    });
}, []);

if (laden) return <p>Laden...</p>;
if (fout) return <p>Er ging iets mis. Probeer het later opnieuw.</p>;
```

Nu zie je bij een verkeerd adres een duidelijke melding op de pagina.

**Twee regels om te onthouden:**

1. Zet alle `useState`- en `useEffect`-regels bovenaan, vóór de `if`-regels met `return`. React wil elke keer dezelfde volgorde zien.
2. Een gebruiker wil altijd weten wat er gebeurt: laadt het nog, is het mislukt of is het klaar?

## 35–80 min: Opdracht, Echte producten

**Doel:** je vervangt de vaste lijst met producten door echte data uit een API. Je werkt in dezelfde repo en in dezelfde bestanden.

Kies een route. Je mag tussentijds wisselen.

### Route 1: Basis

1. Open `ProductList.jsx`. Verwijder de vaste lijst `producten` bovenin.
2. Zet het patroon uit de uitleg in `ProductList`. Check de `import { useState, useEffect } from "react";`.
3. Open de pagina. Zie je de producten uit de API?
4. Test het laden: voeg `&delay=2000` toe aan de URL. Zie je "Laden..."?
5. Voeg de foutmelding toe, zoals in de uitleg van 25–35 min (de state `fout` en de check met `res.ok`). Verander dan de URL in `https://dummyjson.com/producten`. Zie je de melding op de pagina? Zet de URL daarna weer terug.
6. Commit en push.

**Klaar als:** de producten komen uit de API en zowel "Laden..." als de foutmelding werken.

### Route 2: Verder (afbeeldingen en zoeken)

Doe eerst route 1. Daarna maak je het overzicht mooier en handiger.

7. Voeg een afbeelding toe aan `ProductCard`. Geef `thumbnail` door als prop: `afbeelding={product.thumbnail}`. Toon hem met `<img src={props.afbeelding} alt={props.naam} />`.
8. Voeg een zoekveld toe. Zet bovenin `ProductList` een nieuwe state en een filter:

```jsx
const [zoek, setZoek] = useState("");

const zichtbaar = producten.filter((product) =>
  product.title.toLowerCase().includes(zoek.toLowerCase())
);
```

9. Zet een invoerveld boven de lijst:

```jsx
<input
  value={zoek}
  onChange={(e) => setZoek(e.target.value)}
  placeholder="Zoek een product"
/>
```

10. Gebruik `zichtbaar.map(...)` in plaats van `producten.map(...)`.

*Hint:* `filter()` houdt alleen de items over waarvoor de functie `true` geeft. `includes()` checkt of een tekst een andere tekst bevat. `e.target.value` is de tekst die de gebruiker heeft getypt.

11. Commit en push.

**Klaar als:** je ziet producten met afbeeldingen en een zoekveld dat direct filtert.

### Route 3: Uitdaging (bladeren)

Doe eerst route 1. Daarna laat je de gebruiker bladeren door de producten. De API ondersteunt dit met `limit` (hoeveel) en `skip` (hoeveel sla je over).

12. Maak een state `pagina` met de beginwaarde 0.
13. Pas de URL aan met `skip`. Gebruik `+` om de stukken aan elkaar te plakken:

```jsx
fetch("https://dummyjson.com/products?limit=12&skip=" + pagina * 12)
```

14. Zet `pagina` tussen de blokhaken aan het eind van het effect: `}, [pagina]);`. Dan draait het effect opnieuw als `pagina` verandert.
15. Zet `setLaden(true);` als eerste regel in het effect. Zo zie je "Laden..." bij elke nieuwe pagina.
16. Maak twee knoppen, "Vorige" en "Volgende", die `pagina` met 1 verlagen of verhogen. Schakel "Vorige" uit op de eerste pagina met `disabled={pagina === 0}`.
17. Commit en push.

**Klaar als:** je kunt door de producten bladeren en "Vorige" is uitgeschakeld op de eerste pagina.

## Veelgemaakte fouten

Handig voor jou als docent. Je kunt er ook een mini-bughunt van maken.

| Fout | Wat zie je? | Oplossing |
| --- | --- | --- |
| `[]` vergeten aan het eind van `useEffect` | De pagina haalt steeds opnieuw data op, het scherm flikkert | Zet `[]` achter de functie |
| `setProducten(data)` in plaats van `data.products` | Foutmelding dat `map` geen functie is | Gebruik `data.products` |
| `product.naam` terwijl de API `title` gebruikt | Lege kaarten | Kijk naar de property-namen in de response |
| `useEffect` niet geïmporteerd | Foutmelding dat `useEffect` niet bestaat | `import { useState, useEffect } from "react";` |
| `setLaden(false)` vergeten in `.then` of `.catch` | "Laden..." blijft staan | Zet `setLaden(false)` in beide |
| `useState` of `useEffect` na een `if ... return` | Foutmelding over hooks | Zet alle hooks bovenaan |
| Geen verbinding met de API | Foutmelding "Er ging iets mis" of "Failed to fetch" | Check internet en de URL, of gebruik `producten.json` |

## 80–90 min: Commit, push, terugblik en exitticket

**Commit en push (3 min).**

```bash
git add .
git commit -m "Les 5: producten ophalen uit een API"
git push
```

**Klassikaal (3 min):** Wat ziet een gebruiker als de API traag is? Wat als hij niet werkt? Laat studenten het laad- en foutscherm laten zien.

**Exitticket (4 min, individueel, niet beoordeeld):**

1. Welke drie toestanden hou je bij als je data ophaalt?
2. Wat betekent `[]` aan het eind van `useEffect`?
3. Wat vond je lastig?

Gebruik de antwoorden om les 6 bij te sturen. In les 6 werken studenten aan de eindopdracht.

## Beoordeling van het ophalen van data (formatief)

Bekijk de code van elke student. Gebruik deze rubric voor feedback. In les 6 gebruik je dezelfde criteria bij de eindopdracht.

| Criterium | Onvoldoende | Voldoende | Goed |
| --- | --- | --- | --- |
| Data ophalen | Data staat vast in de code | `fetch` in `useEffect` met `[]`, data in state | Ook goed omgaan met wat de API teruggeeft (`data.products`) |
| Laden en fout | Geen melding bij laden of fout | "Laden..." of een foutmelding aanwezig | Beide aanwezig en getest |
| Data tonen | Data wordt niet getoond | Data getoond met `map()` en `key` | Property-namen netjes vertaald naar de eigen componenten |

## Bijlage: spiekbriefje les 5

| Onderdeel | Voorbeeld | Uitleg |
| --- | --- | --- |
| Importeren | `import { useState, useEffect } from "react";` | Beide met accolades |
| `fetch` | `fetch(url).then((res) => res.json())` | Haalt data op en zet het om naar JavaScript |
| `.then()` | `.then((data) => { ... })` | Voert code uit als het antwoord binnen is |
| `.catch()` | `.catch(() => { ... })` | Voert code uit als het misgaat |
| `useEffect` | `useEffect(() => { ... }, []);` | Code die draait nadat het scherm klaar is. `[]` betekent: één keer |
| Drie states | `const [laden, setLaden] = useState(true);` | Laden, fout en data hou je allemaal bij |
| Vroeg stoppen | `if (laden) return <p>Laden...</p>;` | Toont een melding in plaats van de lijst |
| Property uit de API | `product.title` | Kijk in de response hoe het heet |
| Query parameters | `?limit=12&skip=24` | `limit` is hoeveel, `skip` is hoeveel je overslaat |
