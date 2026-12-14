# Les 2 – Props en de profielkaart

*Blok 7 · Inleiding React · 2e-jaars software development · 90 minuten*

## Leerdoelen

Deze les heeft één nieuw JS-begrip (een object uitlezen met een punt) en twee nieuwe React-begrippen: props en `import`/`export`. Het begint met een korte herhaling van `const` en arrow functions.

Aan het eind van de les kan de student:

- uitleggen wat een prop is en een prop meegeven aan een component;
- een prop gebruiken in een component met `{props.naam}`;
- een component in een eigen bestand zetten met `export default` en ophalen met `import`;
- dezelfde component meerdere keren gebruiken met andere props;
- zijn werk regelmatig committen en pushen met een duidelijke commit message.

## Voorbereiding docent

- Studenten werken verder in hun eigen repo uit les 1. Heeft iemand die niet meer, laat die dan zijn eigen repo opnieuw klonen van GitHub.
- Zet een voorbeeld van de eindkaart klaar in de browser, zodat studenten zien waar ze naartoe werken.
- Print of deel het spiekbriefje van les 2 (onderaan dit document).
- Destructuring (`{ naam }` in plaats van `props.naam`) en template strings komen later. Laat ze in deze les bewust weg.

## Overzicht van de les

| Tijd | Onderdeel | Vorm |
| --- | --- | --- |
| 0–10 min | Herhaling: `const` en arrow functions | Zelfstandig |
| 10–25 min | Uitleg: props | Klassikaal, live coderen |
| 25–35 min | Uitleg: eigen bestand met `import` en `export` | Klassikaal, live coderen |
| 35–80 min | Opdracht: Mijn profielkaart | Zelfstandig, 3 routes |
| 80–90 min | Commit, push, terugblik en exitticket | Klassikaal + individueel |

## 0–10 min: Herhaling

Studenten maken drie mini-opgaven in `oefeningen.js`. Ze controleren zelf met de verwachte uitkomst.

1. Maak een `const stad` met de naam van je woonplaats en toon die met `console.log`.
2. Schrijf een arrow function `tripel` die een getal keer 3 doet. Verwacht: `tripel(4)` geeft 12.
3. Schrijf een arrow function `groet` die `"Hoi "` plus een naam teruggeeft. Verwacht: `groet("Sam")` geeft `Hoi Sam`.

Loop rond. Wie dit niet lukt, krijgt hulp van een buurman of van jou. Gebruik wat je ziet om les 1 waar nodig kort te herhalen.

## 10–25 min: Uitleg props

**Het probleem.** In les 1 zei `Groet` altijd hetzelfde. Wat als je elke keer een andere naam wilt? Dan geef je de component data mee. Die data noem je props.

**Eerst een stukje JavaScript: een object.** Een object bewaart data bij elkaar, in properties. Je leest een property uit met een punt.

```js
const speler = { naam: "Sam", opleiding: "Software Developer" };

console.log(speler.naam);
console.log(speler.opleiding);
```

Laat studenten voorspellen wat er verschijnt. Dit is precies hoe props werken: React stopt alle properties in één object, `props`.

**Nu in een component.**

```jsx
function Groet(props) {
  return <p>Hoi {props.naam}!</p>;
}

function App() {
  return (
    <div>
      <Groet naam="Sam" />
      <Groet naam="Alex" />
    </div>
  );
}

export default App;
```

Wijs op drie dingen:

- `naam="Sam"` geeft een prop mee. Je kiest zelf de naam van de prop.
- `props.naam` leest de prop uit, net als `speler.naam`.
- Accolades `{}` in JSX betekenen: hier komt JavaScript.

Laat het verband zien met wat ze kennen:

| Functie | React-component | Blade |
| --- | --- | --- |
| `groet("Sam")` | `<Groet naam="Sam" />` | `<x-groet naam="Sam" />` |
| Data geef je als argument mee | Data geef je als prop mee | Data geef je als attribute mee |

Laat ook zien dat dit als arrow function kan:

```jsx
const Groet = (props) => <p>Hoi {props.naam}!</p>;
```

De studenten proberen het zelf: pas `App` aan en geef een derde `Groet` een eigen naam.

## 25–35 min: Uitleg import en export

**Het probleem.** Als alle componenten in `App.jsx` staan, wordt dat bestand snel lang en onoverzichtelijk. Daarom zet je elke component in een eigen bestand, net als je in Laravel elke class in een eigen bestand zet.

**Je kent dit al uit Laravel.** Daar haal je een class uit een ander bestand binnen met `use`. In JavaScript doe je dat met `import`. Er is één verschil: in JavaScript moet je ook zelf aangeven wat een bestand beschikbaar maakt. Dat doe je met `export`.

|  | Laravel (PHP) | React (JavaScript) |
| --- | --- | --- |
| Binnenhalen | `use App\Models\User;` | `import Groet from "./Groet";` |
| Beschikbaar maken | Niets nodig (autoloading) | `export default Groet;` |
| Wat haal je binnen? | Een class | Een component |
| Waar staat het? | In een namespace (`App\Models`) | In een bestandspad (`./Groet`) |

**Stap 1: maak een bestand** `src/Groet.jsx` en zet de component erin. Voeg onderaan `export default Groet;` toe.

```jsx
function Groet(props) {
  return <p>Hoi {props.naam}!</p>;
}

export default Groet;
```

**Stap 2: haal de component op** in `App.jsx` met `import`. Het pad begint met `./`, want het bestand staat in dezelfde folder.

```jsx
import Groet from "./Groet";

function App() {
  return (
    <div>
      <Groet naam="Sam" />
    </div>
  );
}

export default App;
```

Leg nu ook uit wat `export default App;` uit les 1 deed: dat maakt `App` beschikbaar voor `main.jsx`. Zo hoort het ook bij elke eigen component.

## 35–80 min: Opdracht, Mijn profielkaart

**Doel:** je maakt een kaart met informatie over jezelf. In les 3 leer je hoe je een hele pagina opdeelt in componenten.

Kies een route. Je mag tussentijds wisselen.

### Route 1: Basis

1. Maak een bestand `src/ProfileCard.jsx` met een component `ProfileCard`.
2. Laat de component een `div` teruggeven met een `h2` en twee `p`-tags.
3. Gebruik props voor de naam, de opleiding en de hobby: `{props.naam}`, `{props.opleiding}` en `{props.hobby}`.
4. Zet `export default ProfileCard;` onderaan het bestand.
5. Importeer de component in `App.jsx`: `import ProfileCard from "./ProfileCard";`
6. Gebruik `ProfileCard` drie keer in `App`, met andere props (jij en twee klasgenoten).

**Klaar als:** je ziet drie verschillende kaarten in de browser en er zijn geen foutmeldingen.

**Commit en push.** Werkt route 1? Bewaar je werk in Git. Doe dit ook na route 2 en route 3.

```bash
git add .
git commit -m "ProfileCard met props"
git push
```

### Route 2: Verder

Doe eerst route 1. Daarna:

7. Voeg een vierde prop toe, bijvoorbeeld je favoriete game of vak.
8. Maak een bestand `src/ProfileCard.css` en importeer het bovenin `ProfileCard.jsx`: `import "./ProfileCard.css";`
9. Geef de `div` de class `profile-card`: `<div className="profile-card">`. CSS geldt voor de hele pagina, dus kies een specifieke naam. Een algemene naam als `card` kan botsen met andere componenten. Gebruik deze CSS als start:

```css
.profile-card {
  border: 2px solid #333;
  border-radius: 12px;
  padding: 16px;
  margin: 8px;
}
```

10. Schrijf `ProfileCard` als arrow function.

**Klaar als:** de kaart heeft vier props, ziet er netjes uit en staat in een eigen bestand.

### Route 3: Uitdaging

Doe eerst route 2. Daarna:

11. Voeg een optionele prop `badge` toe, bijvoorbeeld "Nieuw". Toon de badge alleen als hij is meegegeven:

```jsx
{props.badge && <span className="badge">{props.badge}</span>}
```

*Hint:* `&&` betekent hier: als links iets staat, toon dan wat rechts staat.

12. Geef één kaart een badge en de andere kaarten niet.
13. Stuur een kleur mee als prop en gebruik die als achtergrond: `style={{ backgroundColor: props.kleur }}`.

**Klaar als:** sommige kaarten hebben een badge en een eigen kleur, en de rest niet.

## Veelgemaakte fouten

Handig voor jou als docent. Je kunt er ook een mini-bughunt van maken: geef een kapot stukje code en laat studenten de fout zoeken.

| Fout | Wat zie je? | Oplossing |
| --- | --- | --- |
| Accolades vergeten: `<h2>props.naam</h2>` | Je ziet letterlijk `props.naam` | Schrijf `{props.naam}` |
| Andere propnaam in `App` en in de component (`naam` en `props.Naam`) | De plek blijft leeg | Gebruik overal exact dezelfde naam, let op hoofdletters |
| `export default` vergeten | Foutmelding bij het importeren | Zet `export default ProfileCard;` onderaan |
| `import` zonder `./` (`"ProfileCard"`) | Foutmelding dat het bestand niet gevonden wordt | Schrijf `"./ProfileCard"` |
| `class` in plaats van `className` | Waarschuwing in de console | Gebruik `className` |
| Component met kleine letter (`profileCard`) | De kaart verschijnt niet, waarschuwing in de console | Naam begint met een hoofdletter |

## 80–90 min: Commit, push, terugblik en exitticket

**Commit en push (3 min).** Laat studenten hun werk committen met een duidelijke commit message, bijvoorbeeld `Les 2: ProfileCard in eigen bestand`. Loop langs: een message als "aaa" of "update" zegt niets over wat er veranderd is.

```bash
git add .
git commit -m "Les 2: ProfileCard in eigen bestand"
git push
```

**Klassikaal (3 min):**

- Wat is een prop?
- Waarom zet je een component in een eigen bestand?
- Wat doen `export default` en `import`?

**Exitticket (4 min, individueel, niet beoordeeld):**

1. Wat is een prop? Geef een voorbeeld uit je eigen kaart.
2. Waar zet je `export default` en waar zet je `import`?
3. Wat ging goed en wat vond je lastig?

Gebruik de antwoorden om les 3 bij te sturen. Les 3 gaat over modulair denken: een hele pagina opdelen in componenten. Dat bouwt direct voort op deze kaart.

## Bijlage: spiekbriefje les 2

| Onderdeel | Voorbeeld | Uitleg |
| --- | --- | --- |
| Object | `const speler = { naam: "Sam" };` | Data bij elkaar, elke property met een naam |
| Property uitlezen | `speler.naam` | Geeft `"Sam"` |
| Prop meegeven | `<Groet naam="Sam" />` | Werkt zoals een argument bij een functie |
| Prop gebruiken | `{props.naam}` | Accolades betekenen: hier komt JavaScript |
| `export` | `export default Groet;` | Maakt de component beschikbaar in andere bestanden |
| `import` | `import Groet from "./Groet";` | Haalt de component uit een ander bestand |
