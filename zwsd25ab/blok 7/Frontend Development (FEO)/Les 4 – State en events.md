# Les 4 – State en events

*Blok 7 · Inleiding React · 2e-jaars software development · 90 minuten*

## Leerdoelen

Dit is de zwaarste les van de serie en de kern van React: state. Houd het tempo rustig en laat studenten veel zelf proberen. Ze bouwen verder aan het productoverzicht uit les 3.

Aan het eind van de les kan de student:

- uitleggen wat state is en wat er op het scherm gebeurt als state verandert;
- `useState` gebruiken en state aanpassen met een event (`onClick`);
- een lijst met objecten tonen met `map()` en `key`;
- bepalen waar de state moet staan als twee componenten dezelfde data nodig hebben (state omhoog tillen);
- een functie als prop doorgeven;
- zijn werk committen en pushen.

## Voorbereiding docent

- Studenten werken verder in hun eigen repo met het productoverzicht uit les 3. Maak een werkende versie van les 3 beschikbaar (bijvoorbeeld als branch of zip) voor studenten die niet klaar waren.
- Beslis welke route minimaal is. Mijn voorstel: route 1 voor iedereen, route 2 als doel voor de meeste studenten, route 3 als uitdaging.
- Teken vooraf op het bord of op een slide hoe state werkt: een component heeft een geheugen. Verandert dat geheugen, dan tekent React de component opnieuw.
- Print of deel het spiekbriefje van les 4 (onderaan dit document).
- Gebruik de rubric onderaan om de state van studenten te beoordelen. Het is formatief. In les 6 gebruik je dezelfde criteria.

## Overzicht van de les

| Tijd | Onderdeel | Vorm |
| --- | --- | --- |
| 0–10 min | Herhaling: arrays | Zelfstandig |
| 10–25 min | Uitleg: state en events | Klassikaal, live coderen |
| 25–35 min | Uitleg: een lijst tonen met `map()` | Klassikaal, live coderen |
| 35–80 min | Opdracht: Een levende webshop | Zelfstandig, 3 routes |
| 80–90 min | Commit, push, terugblik en exitticket | Klassikaal + individueel |

## 0–10 min: Herhaling

Studenten maken drie mini-opgaven in `oefeningen.js`. Ze controleren zelf met de verwachte uitkomst.

1. Maak `const producten = ["Sneakers", "Pet", "Rugzak"];` en toon `producten[0]` en `producten.length`. Verwacht: `Sneakers` en `3`.
2. Schrijf een arrow function `eerste` die een lijst krijgt en het eerste item teruggeeft. Verwacht: `eerste(producten)` geeft `Sneakers`.
3. Voorspel wat `producten[3]` geeft. Test het daarna. Verwacht: `undefined`, want een lijst begint bij 0.

## 10–25 min: Uitleg state en events

**Het probleem.** Maak een knop die een getal ophoogt met een gewone variabele. Klik erop. Er gebeurt niets op het scherm. De variabele verandert wel, maar React tekent de pagina niet opnieuw.

**De oplossing: state.** State is het geheugen van een component. Als de state verandert, tekent React de component opnieuw. Dan zie je het nieuwe getal.

```jsx
import { useState } from "react";

function LikeButton() {
  const [likes, setLikes] = useState(0);

  return (
    <button onClick={() => setLikes(likes + 1)}>
      Like ({likes})
    </button>
  );
}

export default LikeButton;
```

Leg stap voor stap uit:

- `useState(0)` maakt state met de beginwaarde 0.
- `likes` is de waarde. `setLikes` is de functie die de waarde verandert. Je leest `const [likes, setLikes]` voorlopig als: "geef me de waarde en de functie om hem te veranderen". De precieze uitleg komt later.
- `onClick` is een event. Je geeft een functie mee die bij een klik wordt uitgevoerd. Studenten kennen arrow functions al.
- `import { useState }` heeft accolades, anders dan `import App from ...`.

**Twee regels om te onthouden:**

1. Pas state nooit direct aan (`likes = likes + 1`). Gebruik altijd `setLikes`.
2. Elke `LikeButton` heeft zijn eigen state. Zet er drie op de pagina en klik op één: alleen die teller gaat omhoog.

Laat studenten dit zelf proberen voordat je verder gaat.

## 25–35 min: Uitleg lijst met map()

In les 3 schreef je elke `ProductCard` zelf uit. Met 20 producten is dat niet vol te houden. Daarom gebruik je een lijst met data en `map()`.

**Eerst `map()` in gewone JavaScript.** Laat studenten voorspellen wat er verschijnt:

```js
const getallen = [1, 2, 3];
const dubbel = getallen.map((x) => x * 2);

console.log(dubbel);
```

Verwacht: `[ 2, 4, 6 ]`. `map()` loopt door de lijst en maakt van elk item iets nieuws.

**Nu in React.** Je maakt van elk object in de lijst een `ProductCard`:

```jsx
const producten = [
  { id: 1, naam: "Sneakers", prijs: 80 },
  { id: 2, naam: "Pet", prijs: 20 },
  { id: 3, naam: "Rugzak", prijs: 45 },
];

function ProductList() {
  return (
    <div className="product-list">
      {producten.map((product) => (
        <ProductCard
          key={product.id}
          naam={product.naam}
          prijs={product.prijs}
        />
      ))}
    </div>
  );
}
```

Wijs op twee dingen:

- De accolades `{}` zetten JavaScript in je JSX.
- `key` is een unieke waarde per item. React gebruikt die om bij te houden welk item welk is. Zonder `key` krijg je een waarschuwing.

## 35–80 min: Opdracht, Een levende webshop

**Doel:** je maakt het productoverzicht uit les 3 interactief. Je werkt in dezelfde repo en in dezelfde bestanden.

Kies een route. Je mag tussentijds wisselen.

### Route 1: Basis

1. Maak een bestand `LikeButton.jsx` met de component uit de uitleg. Zet het in dezelfde folder als ProductCard.jsx.
2. Gebruik `LikeButton` in `ProductCard`. Elke kaart krijgt een eigen like-knop. Test dit.
3. Zet de producten in een lijst bovenin `ProductList.jsx`, zoals in de uitleg.
4. Vervang de losse `ProductCard`-componenten door `map()`. Vergeet `key` niet.
5. Voeg drie nieuwe producten toe aan de lijst. Je hoeft alleen de lijst aan te passen.
6. Commit en push.

**Klaar als:** alle producten komen uit de lijst, elke kaart heeft een eigen like-teller en er zijn geen foutmeldingen.

### Route 2: Verder (mandje)

Doe eerst route 1. Daarna bouw je een mandje. De header toont hoeveel producten erin zitten. Een knop in elke kaart voegt een product toe.

**Mini-uitleg: state omhoog tillen.** De header en de kaarten hebben dezelfde data nodig: het aantal in het mandje. De state moet dan staan bij de parent die beide kent. Dat is `App`. Data gaat omlaag via props. Een actie gaat omhoog via een functie die je als prop doorgeeft.

```jsx
function App() {
  const [aantal, setAantal] = useState(0);

  return (
    <div>
      <Header aantal={aantal} />
      <ProductList onToevoegen={() => setAantal(aantal + 1)} />
      <Footer />
    </div>
  );
}
```

7. Zet de state `aantal` in `App`, zoals hierboven. Vergeet de `import { useState } from "react";` niet.
8. Laat `Header` de prop `aantal` tonen, bijvoorbeeld `Mandje: {props.aantal}`.
9. Geef `onToevoegen` door in `ProductList` aan elke `ProductCard`: `onToevoegen={props.onToevoegen}`.
10. Zet in `ProductCard` een knop: `<button onClick={props.onToevoegen}>In mandje</button>`.
11. Test: klik op de knop. Gaat het getal in de header omhoog?
12. Commit en push.

**Klaar als:** een klik op een knop in een kaart verhoogt het getal in de header.

### Route 3: Uitdaging

Doe eerst route 2. Daarna bewaar je niet alleen het aantal, maar welke producten er in het mandje zitten.

13. Verander de state in een lijst: `const [mandje, setMandje] = useState([]);`
14. Maak in `App` een functie die een naam toevoegt: `const voegToe = (naam) => setMandje([...mandje, naam]);`

*Hint:* `...mandje` (de spread-operator) kopieert de oude lijst. Daarna voeg je er een nieuw item aan toe. Je maakt dus een nieuwe lijst en past de oude niet aan.

15. Geef `voegToe` door als `onToevoegen`. Pas de knop in `ProductCard` aan zodat die de naam meegeeft: `onClick={() => props.onToevoegen(props.naam)}`.
16. Laat de header het aantal tonen met `mandje.length`.
17. Maak een component `Mandje` die de namen toont met `map()`:

```jsx
function Mandje(props) {
  return (
    <ul>
      {props.items.map((naam, index) => (
        <li key={index}>{naam}</li>
      ))}
    </ul>
  );
}
```

Hier gebruik je `index` als `key`, omdat dezelfde naam meerdere keren in het mandje kan staan.

18. Voeg een knop "Leeg mandje" toe die `setMandje([])` aanroept. Toon "Je mandje is leeg" als `mandje.length === 0`.
19. Commit en push.

**Klaar als:** je ziet de namen van de producten in het mandje, het aantal klopt en je kunt het mandje legen.

## Veelgemaakte fouten

Handig voor jou als docent. Je kunt er ook een mini-bughunt van maken.

| Fout | Wat zie je? | Oplossing |
| --- | --- | --- |
| `import useState from "react"` zonder accolades | Foutmelding dat `useState` geen functie is | Schrijf `import { useState } from "react";` |
| State direct aanpassen: `likes = likes + 1` | Foutmelding of er verandert niets op het scherm | Gebruik `setLikes(likes + 1)` |
| `onClick={setLikes(likes + 1)}` zonder pijl | Foutmelding "Too many re-renders" | Schrijf `onClick={() => setLikes(likes + 1)}` |
| `key` vergeten bij `map()` | Waarschuwing in de console | Voeg `key={product.id}` toe |
| `map()` met accolades maar zonder `return` | Er verschijnt niets op de pagina | Gebruik gewone haakjes `( )` of schrijf `return` |
| Functie niet doorgegeven door `ProductList` aan `ProductCard` | De knop doet niets | Geef `onToevoegen` door op elk niveau |

## 80–90 min: Commit, push, terugblik en exitticket

**Commit en push (3 min).**

```bash
git add .
git commit -m "Les 4: state, map en mandje"
git push
```

**Klassikaal (3 min):** Waar zet je state als twee componenten dezelfde data nodig hebben? Laat een student het uitleggen aan de hand van het mandje.

**Exitticket (4 min, individueel, niet beoordeeld):**

1. Wat is state? Geef een voorbeeld uit je eigen project.
2. Twee componenten hebben dezelfde teller nodig. Waar zet je de state, en waarom?
3. Wat vond je lastig?

Gebruik de antwoorden om les 5 bij te sturen. In les 5 haal je de producten op uit een echte API.

## Beoordeling van state (formatief)

Bekijk de code van elke student. Gebruik deze rubric voor feedback. In les 6 gebruik je dezelfde criteria bij de eindopdracht.

| Criterium | Onvoldoende | Voldoende | Goed |
| --- | --- | --- | --- |
| `useState` gebruiken | Gewone variabele, het scherm verandert niet | State met `useState`, aangepast met de set-functie | State met `useState`, aangepast met de set-functie, en nooit direct |
| Plek van de state | State in een component die hem niet nodig heeft | State staat in een component die hem gebruikt | State staat in de juiste parent als meerdere componenten hem nodig hebben |
| Events en functies als prop | Knop doet niets of veroorzaakt een fout | Event werkt in één component | Functie wordt correct doorgegeven van parent naar child |
| Lijsten | Elk item los uitgeschreven | `map()` gebruikt | `map()` met een unieke `key` |

## Bijlage: spiekbriefje les 4

| Onderdeel | Voorbeeld | Uitleg |
| --- | --- | --- |
| `useState` importeren | `import { useState } from "react";` | Met accolades |
| State maken | `const [likes, setLikes] = useState(0);` | `likes` is de waarde, `setLikes` verandert hem, `0` is de beginwaarde |
| State aanpassen | `setLikes(likes + 1)` | Nooit `likes = likes + 1` |
| Event | `onClick={() => setLikes(likes + 1)}` | Voert de functie uit bij een klik |
| Lijst (array) | `const producten = ["Pet", "Rugzak"];` | Meerdere waarden bij elkaar |
| `map()` | `producten.map((p) => <li key={p}>{p}</li>)` | Maakt voor elk item een element |
| `key` | `key={product.id}` | Een unieke waarde per item |
| Functie als prop | `<ProductList onToevoegen={voegToe} />` | Een child kan de parent laten reageren |
| Spread | `[...mandje, naam]` | Kopieert de lijst en voegt iets toe |
