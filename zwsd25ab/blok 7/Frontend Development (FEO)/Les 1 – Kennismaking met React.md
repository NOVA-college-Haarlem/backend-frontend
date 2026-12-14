# Les 1 – Kennismaking met React

*Blok 7 · Inleiding React · 2e-jaars software development · 90 minuten*

## Leerdoelen

Deze les heeft bewust weinig nieuwe begrippen: `const`, functies, arrow functions en de eerste component. Props en `import`/`export` komen in les 2. Template strings komen pas in blok 8.

Aan het eind van de les kan de student:

- een `const` maken en gebruiken;
- een functie en een arrow function schrijven en aanroepen;
- uitleggen wat een component is;
- een eerste component in de starter aanpassen en meerdere keren gebruiken;
- de starter-repo klonen en zijn werk committen en pushen.

## Voorbereiding docent

- Controleer dat de template-repo klaarstaat: https://github.com/NOVA-college-Haarlem/react-starter. Studenten maken er een eigen repo van en klonen die (zie 50–60 min).
- Spreek af hoe studenten hun repo noemen (bijvoorbeeld `react-voornaam`) en of die public of private is. Bij private repos moeten studenten jou toevoegen als collaborator, anders kun je hun werk niet bekijken.
- Check vooraf of Git en Node (versie 20.19+ of 22.12+) werken op de laptops, en of elke student een GitHub-account heeft en kan inloggen.
- Print of deel het spiekbriefje (onderaan dit document).
- Optioneel: laat studenten vooraf een korte JS-startcheck doen (10 vragen over variabelen en functies). Zo zie je wie extra hulp nodig heeft.
- Zoek een Blade-component uit een Laravel-project van de studenten. Je gebruikt die in de opening als vergelijking.

## Overzicht van de les

| Tijd | Onderdeel | Vorm |
| --- | --- | --- |
| 0–10 min | Opening: waarom React? | Klassikaal |
| 10–25 min | Uitleg JS-bouwstenen | Klassikaal, live coderen |
| 25–50 min | JS-oefeningen | Zelfstandig, 3 routes |
| 50–60 min | Eigen repo maken, klonen en starten | Zelfstandig |
| 60–80 min | Je eerste component | Klassikaal + zelfstandig |
| 80–90 min | Commit, push, terugblik en exitticket | Klassikaal + individueel |

## 0–10 min: Opening, waarom React?

**Startvraag:** Je hebt een Laravel-pagina met een menu, een kaart en een lijst. Je wilt alleen één knop veranderen. Wat gebeurt er nu? (De hele pagina laadt opnieuw.)

**React lost dit op:** de pagina bestaat uit losse stukjes (componenten). Alleen het stukje dat verandert, wordt bijgewerkt.

Laat kort (2 minuten) zien wat ze aan het eind van de serie bouwen: een kleine app met data uit een API. Dat geeft een doel.

**Vergelijk met wat ze kennen:**

| Laravel (Blade) | React |
| --- | --- |
| `<x-groet />` | `<Groet />` |
| Component staat in `resources/views/components` | Component is een JavaScript-functie |
| Data geef je mee als attributes | Data geef je mee als props (les 2) |

## 10–25 min: Uitleg JS-bouwstenen

Je legt drie dingen uit. Doe het live, in een bestand `oefeningen.js`. Draai het met `node oefeningen.js`. Laat studenten steeds eerst voorspellen wat er verschijnt.

**1. `const`.** Een naam voor een waarde. Je kunt de waarde daarna niet meer veranderen.

```js
const naam = "Sam";
console.log(naam);
```

**2. Functie.** Een stukje code met een naam. Je geeft er iets aan mee en je krijgt iets terug.

```js
function dubbel(getal) {
  return getal * 2;
}

console.log(dubbel(4));
```

**3. Arrow function.** Een kortere manier om dezelfde functie te schrijven.

```js
const dubbel = (getal) => getal * 2;

console.log(dubbel(4));
```

Laat het verband zien: links van de pijl staat wat erin gaat, rechts wat eruit komt. Arrow functions zie je in React voortdurend terug, dus het is belangrijk dat ze goed zitten.

## 25–50 min: JS-oefeningen

Studenten werken in `oefeningen.js` en kiezen een route. Ze mogen wisselen. Loop rond en laat studenten elkaar helpen.

### Route 1: Basis (oefening 1 t/m 5)

**Oefening 1: const.** Maak twee `const`-variabelen, `naam` en `opleiding`, en toon ze met `console.log`. Probeer daarna `naam = "Alex";` toe te voegen. Wat gebeurt er? (Je krijgt een foutmelding: een `const` kun je niet veranderen.)

**Oefening 2: functie met een getal.** Schrijf de functies `dubbel(getal)` en `kwadraat(getal)`. Test ze met `console.log`. Verwacht: `dubbel(4)` geeft 8 en `kwadraat(5)` geeft 25.

**Oefening 3: functie met tekst.** Schrijf `groet(naam)`. Die geeft `"Hoi Sam"` terug als je `groet("Sam")` aanroept. Schrijf daarna `afscheid(naam)`, die `"Doei Sam"` teruggeeft.

**Oefening 4: arrow function.** Schrijf `dubbel`, `kwadraat` en `groet` opnieuw als arrow function. Verwacht: dezelfde uitkomsten als bij oefening 2 en 3.

**Oefening 5: meer arrow functions.** Schrijf elke functie als arrow function. Controleer met de verwachte uitkomst.

```js
// halveer(10)         verwacht: 5
// plusTien(5)         verwacht: 15
// uitroep("Hoi")      verwacht: "Hoi!"
// begroetKlas("4B")   verwacht: "Welkom, klas 4B"
```

Bedenk daarna zelf een functie en schrijf de verwachte uitkomst erbij. Laat je buurman hem maken en controleren.

**Klaar als:** alle functies werken en geven de verwachte uitkomst, zowel als gewone functie als arrow function.

### Route 2: Verder (oefening 6 en 7)

Doe eerst route 1.

**Oefening 6: raad de uitkomst.** Schrijf eerst op wat je verwacht. Draai het daarna.

```js
const plusTwee = (x) => x + 2;

console.log(plusTwee(5));
console.log(plusTwee(plusTwee(5)));
console.log("Hoi " + plusTwee(1));
```

Voor de docent: de uitkomsten zijn 7, 9 en `Hoi 3`.

**Oefening 7: fouten zoeken.** Er zitten drie fouten in deze code. Zoek ze en los ze één voor één op.

```js
const naam = "Sam";
naam = "Alex";

function dubbel(getal) {
  getal * 2;
}

const kwadraat = (x) => x * x;
console.log(kwadraat);
```

Voor de docent: een `const` opnieuw een waarde geven, `return` vergeten, en haakjes vergeten bij het aanroepen (`kwadraat(3)`).

**Klaar als:** de code draait zonder foutmeldingen en je kunt uitleggen wat er fout was.

### Route 3: Uitdaging (oefening 8 en 9)

Doe eerst route 2.

**Oefening 8: twee parameters.** Schrijf `stelVoor(naam, hobby)`. Die geeft bijvoorbeeld `"Hoi, ik ben Sam en ik hou van gamen."` terug. Gebruik `+` om de teksten aan elkaar te plakken. Schrijf de functie ook als arrow function.

**Oefening 9: een functie die een andere functie gebruikt.** Schrijf `groetTwee(naam1, naam2)`. Die gebruikt `groet` twee keer en geeft bijvoorbeeld `"Hoi Sam en Hoi Alex"` terug.

**Klaar als:** beide functies werken en je kunt uitleggen hoe `groetTwee` `groet` gebruikt.

## 50–60 min: Eigen repo maken, klonen en starten

Studenten maken hun eigen repo van de template, klonen die en starten het project. Loop rond: voor veel studenten is dit nog onwennig. Het installeren duurt ongeveer een minuut, dus laat ze dit in één keer afmaken.

**Stap 1.** Ga naar https://github.com/NOVA-college-Haarlem/react-starter. Klik op **Use this template** en kies **Create a new repository**.

**Stap 2.** Kies jezelf als owner en geef de repo een naam, bijvoorbeeld `react-voornaam`. Klik op **Create repository**.

**Stap 3.** Kopieer op de pagina van je nieuwe repo de URL via de groene knop **Code**. Open een terminal in de folder waar je je projecten bewaart en kloon je repo:

```bash
git clone <url-van-je-eigen-repo>
```

**Stap 4.** Ga de folder in en installeer de packages:

```bash
cd <naam-van-je-repo>
npm install
```

**Stap 5.** Start het project met `npm run dev`. Open het adres uit de terminal in je browser (meestal `http://localhost:5173`).

**Klaar als:** je ziet de startpagina in je browser.

## 60–80 min: Je eerste component

Nu gebruiken studenten wat ze net geleerd hebben in React.

**Uitleg (5 min).** Een component is een functie die een stukje pagina teruggeeft. Dat stukje heet JSX. Het lijkt op HTML, maar het is JavaScript. De naam van een component begint altijd met een hoofdletter.

Laat de starter zien. Het project draait al (stap 5 hierboven). Leg `export default App;` nog niet uit. Zeg alleen dat dit erbij hoort en dat je het in les 2 bekijkt.

```jsx
function Groet() {
  return <p>Hoi, welkom bij React!</p>;
}

function App() {
  return (
    <div>
      <Groet />
    </div>
  );
}

export default App;
```

Een component kun je ook als arrow function schrijven. Dat doen studenten zelf in de opdracht.

```jsx
const Welkom = () => <p>Fijn dat je er bent!</p>;
```

Wijs op drie dingen:

- `Groet` is een functie, net als `dubbel`;
- `<Groet />` gebruikt de component, als een eigen HTML-tag;
- alles staat in één `div`, want een component geeft maar één element terug.

**Opdracht (15 min).**

1. Open de folder van je eigen repo in je editor.
2. Zet de component `Groet` uit de uitleg in `App.jsx` en pas de tekst aan, bijvoorbeeld met je eigen naam.
3. Zet `<Groet />` drie keer onder elkaar in `App`. Wat zie je?
4. Schrijf een tweede component, `Afscheid`, als arrow function. Laat die een andere tekst tonen. Gebruik hem ook in `App`.

**Uitdaging:** maak een component `Kaart` die `<Groet />` en `<Afscheid />` onder elkaar toont in één `div`. Gebruik in `App` alleen `<Kaart />`.

**Klaar als:** je ziet meerdere teksten in de browser, gemaakt met je eigen componenten, zonder foutmeldingen.

## Veelgemaakte fouten

Handig voor jou als docent. Je kunt er ook een mini-bughunt van maken: geef een kapot stukje code en laat studenten de fout zoeken.

| Fout | Wat zie je? | Oplossing |
| --- | --- | --- |
| Een `const` opnieuw een waarde geven | Foutmelding over een constante variabele | Maak een nieuwe `const` of pas de eerste aan |
| `return` vergeten in een functie | De uitkomst is `undefined` | Zet `return` voor de waarde |
| Haakjes vergeten bij het aanroepen (`dubbel` in plaats van `dubbel(4)`) | Je ziet de functie zelf in plaats van een uitkomst | Schrijf `dubbel(4)` |
| Component met kleine letter (`groet`) | Het stukje verschijnt niet, waarschuwing in de console | Naam begint met een hoofdletter |
| Twee elementen naast elkaar zonder `div` eromheen | Foutmelding over "adjacent JSX elements" | Zet er één element omheen |
| Tag niet gesloten (`<Groet>` in plaats van `<Groet />`) | Foutmelding over een niet gesloten tag | Schrijf `<Groet />` |

## 80–90 min: Commit, push, terugblik en exitticket

**Commit en push (3 min).** Studenten bewaren hun werk in Git. Laat ze dit aan het eind van elke les doen. Een goede commit message zegt wat je hebt gedaan.

```bash
git add .
git commit -m "Les 1: eerste component"
git push
```

Tip: commit ook tussendoor, bijvoorbeeld zodra een opdracht werkt. Dat is beter dan één grote commit aan het eind.

**Klassikaal (3 min):**

- Wat doet `const`?
- Wat is het verschil tussen een functie en een arrow function?
- Wat is een component?

**Exitticket (4 min, individueel, niet beoordeeld):**

1. Schrijf `dubbel` als arrow function.
2. Wat is een component? Leg het uit in eigen woorden.
3. Wat ging goed en wat vond je lastig?

Gebruik de antwoorden om les 2 bij te sturen. Zie je dat veel studenten vastlopen op arrow functions? Begin les 2 dan met een korte herhaling.

## Bijlage: spiekbriefje les 1

| Onderdeel | Voorbeeld | Uitleg |
| --- | --- | --- |
| `const` | `const naam = "Sam";` | Een naam voor een waarde die niet verandert |
| Functie | `function dubbel(getal) { return getal * 2; }` | Doet iets en geeft iets terug |
| Arrow function | `const dubbel = (getal) => getal * 2;` | Kortere manier om een functie te schrijven |
| Aanroepen | `dubbel(4)` | Voert de functie uit. De haakjes zijn nodig |
| Component | `function Groet() { return <p>Hoi!</p>; }` | Een functie die een stukje pagina teruggeeft. De naam begint met een hoofdletter |
| Component gebruiken | `<Groet />` | Zet het stukje op de pagina |
| Git: ophalen | `git clone <url>` | Haalt een project op |
| Git: klaarzetten | `git add .` | Zet je wijzigingen klaar |
| Git: bewaren | `git commit -m "tekst"` | Bewaart je wijzigingen met een korte beschrijving |
| Git: delen | `git push` | Stuurt je commits naar GitHub |
