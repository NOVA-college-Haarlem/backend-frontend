# Les 3 – Modulair denken

*Blok 7 · Inleiding React · 2e-jaars software development · 90 minuten*

## Leerdoelen

Dit is de les waarin je modulair denken voor het eerst toetst. Er komt weinig nieuwe JavaScript bij. De aandacht ligt op opdelen, benoemen en props doorgeven.

Aan het eind van de les kan de student:

- een ontwerp opdelen in componenten en dat vastleggen in een componentenboom;
- uitleggen waarom een component één taak heeft en wanneer je een component hergebruikt;
- props van een parent component doorgeven aan een child component;
- tekst en getallen als prop meegeven (`naam="Sneakers"` en `prijs={80}`);
- zijn werk committen en pushen.

## Voorbereiding docent

- Zoek een screenshot van een bekende app of webshop voor de uitleg.
- Zet de schets van het productoverzicht (zie de opdracht) op het bord of in de leeromgeving.
- Check of studenten hun eigen repo uit les 1 en 2 hebben. Zo niet, laat ze die opnieuw klonen van GitHub.
- Bepaal hoe je de componentenbomen verzamelt. Mijn voorstel: studenten zetten ze in een bestand `componentenboom.md` in hun repo. Dan oefenen ze ook met committen.
- Lijsten en `map()` komen pas in les 4. In deze les schrijven studenten de kaarten bewust nog één voor één uit.
- Print of deel het spiekbriefje van les 3 (onderaan dit document).

## Overzicht van de les

| Tijd | Onderdeel | Vorm |
| --- | --- | --- |
| 0–10 min | Herhaling: objecten en arrow functions | Zelfstandig |
| 10–25 min | Uitleg: modulair denken | Klassikaal |
| 25–35 min | Samen een pagina opdelen | Klassikaal, op het bord |
| 35–80 min | Opdracht: Van ontwerp naar componenten | Zelfstandig, 3 routes |
| 80–90 min | Buurmanreview, commit, push en exitticket | Tweetallen + individueel |

## 0–10 min: Herhaling

Studenten maken drie mini-opgaven in `oefeningen.js`. Ze controleren zelf met de verwachte uitkomst.

1. Maak `const product = { naam: "Sneakers", prijs: 80 };` en toon `product.naam` en `product.prijs` met `console.log`. Verwacht: `Sneakers` en `80`.
2. Schrijf een arrow function `korting` die 10 van een prijs aftrekt. Verwacht: `korting(80)` geeft 70.
3. Schrijf een arrow function `titel` die een product krijgt en de naam teruggeeft. Verwacht: `titel(product)` geeft `Sneakers`.

Opgave 3 lijkt op props: een functie die een object krijgt en daar een property uit leest. Gebruik dit als brug naar de uitleg.

## 10–25 min: Uitleg modulair denken

**Wat is modulair denken?** Je bouwt een pagina uit kleine, losse onderdelen. Elk onderdeel kun je apart maken, testen en hergebruiken. Vraag de klas: hoe doe je dit in Laravel? (Layouts, partials en Blade-componenten.)

**Vier vuistregels voor een goede component:**

1. **Eén component, één taak.** Kun je in één zin zeggen wat hij doet? Zo niet, dan is hij te groot.
2. **Komt het vaker terug?** Dan hoort het in een eigen component. Dus niet kopiëren en plakken.
3. **Is het te groot?** Splits het op in kleinere componenten.
4. **Geef een goede naam.** `ProductCard` zegt wat het is. `Box1` niet.

**Parent en child.** Een component die andere componenten gebruikt, is de parent. De componenten daarbinnen zijn de children. `ProductList` is de parent van `ProductCard`.

**Data stroomt omlaag.** Een parent geeft props aan zijn children. Een child leest die props alleen en past ze niet aan. Zo kun je altijd volgen waar data vandaan komt.

| Laravel | React |
| --- | --- |
| Controller → view → Blade-component | `App` → `ProductList` → `ProductCard` |
| Data gaat van boven naar beneden | Data gaat van boven naar beneden, via props |

**Een nieuw ding: getallen als prop.** Tekst geef je mee met aanhalingstekens. Een getal geef je mee met accolades.

```jsx
<ProductCard naam="Sneakers" prijs={80} />
```

## 25–35 min: Samen een pagina opdelen

Projecteer de screenshot van een bekende app of webshop. Teken samen de componentenboom op het bord. Stel bij elk onderdeel de vragen:

- Is dit één component of meerdere?
- Komt dit vaker terug?
- Wat is een goede naam?

Laat daarna een klein stukje code zien dat past bij de boom:

```jsx
function ProductCard(props) {
  return (
    <div className="product-card">
      <h3>{props.naam}</h3>
      <p>€ {props.prijs}</p>
    </div>
  );
}

function ProductList() {
  return (
    <div className="product-list">
      <ProductCard naam="Sneakers" prijs={80} />
      <ProductCard naam="Pet" prijs={20} />
    </div>
  );
}
```

Leg uit: `ProductList` is de parent. Hij gebruikt `ProductCard` twee keer, met andere props.

## 35–80 min: Opdracht, Van ontwerp naar componenten

**Doel:** je bouwt een productoverzicht van een webshop. Eerst bedenk je de componenten. Dan bouw je ze.

Dit is het ontwerp:

```
+------------------------------------+
| Header: logo en titel van de shop  |
+------------------------------------+
| Productoverzicht                   |
|  +-----------+   +-----------+     |
|  | naam      |   | naam      |     |
|  | prijs     |   | prijs     |  ...|
|  +-----------+   +-----------+     |
+------------------------------------+
| Footer: contactgegevens            |
+------------------------------------+
```

### Stap 1: Bedenk je componentenboom (10 min, voor iedereen)

1. Kijk naar het ontwerp. Teken op papier je eigen componentenboom. Bedenk bij elk onderdeel een goede naam.
2. Vergelijk je boom met je buurman. Verschillen jullie? Bespreek waarom.
3. Neem je boom over in een bestand `componentenboom.md` in je repo. Gebruik tekst, bijvoorbeeld zo:

```
App
├── Header
├── ProductList
│   ├── ProductCard
│   └── ProductCard
└── Footer
```

4. Commit en push:

```bash
git add .
git commit -m "Les 3: componentenboom"
git push
```

Laat na 10 minuten een voorbeeldboom zien. Studenten mogen hun eigen boom aanpassen, maar leg uit waarom ze iets veranderen.

### Stap 2: Bouw het productoverzicht (35 min)

Kies een route. Je mag tussentijds wisselen.

#### Route 1: Basis

1. Maak per component een eigen bestand in `src`, met `export default`.
2. Maak `Header` en `Footer` met vaste tekst.
3. Maak `ProductCard` met de props `naam` en `prijs`.
4. Maak `ProductList` met daarin drie `ProductCard`-componenten, elk met andere props.
5. Zet alles samen in `App` met `import`.
6. Commit en push zodra het werkt.

**Klaar als:** je ziet een pagina met een header, drie producten en een footer, en er zijn geen foutmeldingen.

#### Route 2: Verder

Doe eerst route 1. Daarna:

7. Maak een component `PriceTag` die alleen de prijs toont, bijvoorbeeld `€ 80`. Gebruik die in `ProductCard`. Geef de prijs door als prop: `<PriceTag prijs={props.prijs} />`.
8. Zet alle componenten in een folder `src/components`. Pas de imports aan, bijvoorbeeld `import Header from "./components/Header";`.
9. Geef elke component een eigen CSS-bestand. Gebruik specifieke class names zoals `product-card`. CSS geldt namelijk voor de hele pagina, dus een algemene naam als `card` kan botsen.
10. Commit en push.

**Klaar als:** de prijs komt via twee niveaus binnen (`ProductList` → `ProductCard` → `PriceTag`) en alle bestanden staan netjes in een folder.

#### Route 3: Uitdaging

Doe eerst route 2. Daarna:

11. Kies zelf een ander onderwerp, bijvoorbeeld een playlist, een rooster of een filmoverzicht. Teken een nieuwe componentenboom en laat je buurman die goedkeuren voordat je bouwt.
12. Maak een component `Card` die alles omhult wat je er tussen zet. Dat doe je met `children`:

```jsx
function Card(props) {
  return <div className="card-box">{props.children}</div>;
}
```

Gebruik hem zo:

```jsx
<Card>
  <ProductCard naam="Pet" prijs={20} />
</Card>
```

*Hint:* `props.children` is alles wat tussen `<Card>` en `</Card>` staat.

**Klaar als:** je hebt een eigen onderwerp gebouwd met minstens vier componenten, waaronder `Card` met `children`.

## Veelgemaakte fouten

Handig voor jou als docent. Je kunt er ook een mini-bughunt van maken.

| Fout | Wat zie je? | Oplossing |
| --- | --- | --- |
| `prijs=80` zonder accolades | Foutmelding | Schrijf `prijs={80}` |
| Prop niet doorgegeven aan de child (`<PriceTag />` zonder `prijs`) | De prijs blijft leeg | Schrijf `<PriceTag prijs={props.prijs} />` |
| Alles in `App` gezet | Het werkt, maar `App` wordt lang en rommelig | Splits op in componenten met één taak |
| Zelfde code drie keer gekopieerd in plaats van een component | Het werkt, maar aanpassen kost veel werk | Maak een component en gebruik props |
| Verkeerd pad bij `import` na het verplaatsen naar een folder | Foutmelding dat het bestand niet gevonden wordt | Gebruik `"./components/Header"` |
| Component met kleine letter | Het stukje verschijnt niet, waarschuwing in de console | Naam begint met een hoofdletter |

## 80–90 min: Buurmanreview, commit, push en exitticket

**Buurmanreview (4 min).** Wissel schermen met je buurman. Kijk naar `componentenboom.md` en naar de code. De buurman raadt bij elk component wat hij doet. Lukt dat niet, dan is de naam of de taak niet duidelijk genoeg.

**Commit en push (3 min).**

```bash
git add .
git commit -m "Les 3: productoverzicht met componenten"
git push
```

**Exitticket (3 min, individueel, niet beoordeeld):**

1. Wat is een component met één taak? Geef een voorbeeld uit je eigen boom.
2. Wat is het verschil tussen een parent en een child component?
3. Wat vond je lastig?

Gebruik de antwoorden om les 4 bij te sturen. In les 4 wordt de pagina interactief met state.

## Beoordeling van modulair denken (formatief)

Bekijk de `componentenboom.md` en de code van elke student. Gebruik deze rubric voor feedback. Het is nog geen cijfer. In les 6 gebruik je dezelfde criteria bij de eindopdracht.

| Criterium | Onvoldoende | Voldoende | Goed |
| --- | --- | --- | --- |
| Opdeling | Alles in één component | Logische indeling in componenten | Logische indeling en elke component heeft één duidelijke taak |
| Hergebruik | Code gekopieerd | Eén component meerdere keren gebruikt met props | Ook kleine onderdelen (zoals `PriceTag`) zijn losse componenten |
| Namen | Onduidelijke namen (`Box1`) | Namen zeggen wat het is | Namen zijn duidelijk en consequent |
| Props | Data staat vast in de component | Props gebruikt om data door te geven | Props worden correct doorgegeven via meerdere niveaus |

## Bijlage: spiekbriefje les 3

| Onderdeel | Voorbeeld | Uitleg |
| --- | --- | --- |
| Parent en child | `<ProductList>` gebruikt `<ProductCard />` | `ProductList` is de parent, `ProductCard` is de child |
| Prop met tekst | `naam="Sneakers"` | Tekst met aanhalingstekens |
| Prop met een getal | `prijs={80}` | Een getal met accolades |
| Prop doorgeven | `<PriceTag prijs={props.prijs} />` | Geeft een prop van de parent door aan de child |
| `children` | `{props.children}` | Alles wat tussen de tags van de component staat |
| Import uit een folder | `import Header from "./components/Header";` | Het pad wijst naar de folder |
