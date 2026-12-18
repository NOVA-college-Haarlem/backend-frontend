# Week 3: Grid en Flexbox

## Leerdoelen
Na deze les kan de student:
- In eenvoudige woorden uitleggen wat het verschil is tussen Flexbox en Grid
- Kiezen welk layoutsysteem bij een eenvoudige layout past
- Een rij items maken met Flexbox
- Een overzicht met rijen en kolommen maken met Grid
- Een layout aanpassen voor een kleiner scherm

## Lesopbouw (90 minuten)

### 1. Start: hoe staan onderdelen op een pagina? (10 min)

Bekijk samen voorbeelden van een navigatiebalk en een rij projectkaarten.

Vraag bij elk voorbeeld:
- Staan de onderdelen vooral naast elkaar of onder elkaar?
- Moeten onderdelen in rijen én kolommen netjes uitlijnen?
- Welk systeem zou hierbij kunnen helpen?

### 2. Twee systemen voor layout (15 min)

CSS heeft twee veelgebruikte systemen om onderdelen op een pagina te plaatsen:

| Systeem | Handig voor | Voorbeeld |
|---|---|---|
| Flexbox | Items in één richting: een rij of een kolom | Navigatie, knoppen of inhoud in een card |
| Grid | Items verdelen over rijen én kolommen | Projectkaarten of een dashboard |

**Vuistregel:**
- Flexbox helpt onderdelen in één richting uit te lijnen.
- Grid helpt een indeling met rijen en kolommen te maken.
- Dit is een vuistregel, geen harde regel. Soms kunnen beide systemen werken.
- Je kunt ze ook combineren: bijvoorbeeld Grid voor kaarten en Flexbox in een kaart.

### 3. Een rij maken met Flexbox (20 min)

Met de standaardinstelling zet Flexbox de directe kinderen van een container naast elkaar. Met `gap` komt er ruimte tussen de items.

**HTML:**
```html
<nav class="site-nav" aria-label="Hoofdnavigatie">
    <a class="site-logo" href="#">Mijn portfolio</a>
    <ul class="nav-links">
        <li><a href="#about">Over mij</a></li>
        <li><a href="#projects">Projecten</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>
```

**CSS:**
```css
.site-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.nav-links {
    display: flex;
    gap: 20px;
    list-style: none;
    margin: 0;
    padding: 0;
}
```

Bespreek:
- `display: flex` zet de onderdelen in een rij.
- `justify-content` verdeelt de ruimte in de rij.
- `align-items` lijnt de onderdelen over de andere richting uit.
- `gap` maakt ruimte tussen de onderdelen.

**Oefening:**
Pas `.nav-links` aan. Zet de links onder elkaar op een klein scherm met `flex-direction: column`.

### 4. Rijen en kolommen maken met Grid (20 min)

Grid verdeelt onderdelen over kolommen. Nieuwe rijen ontstaan automatisch wanneer er meer items zijn.

**HTML:**
```html
<section class="project-grid" aria-label="Projecten">
    <article class="project-card">Project 1</article>
    <article class="project-card">Project 2</article>
    <article class="project-card">Project 3</article>
    <article class="project-card">Project 4</article>
</section>
```

**CSS:**
```css
.project-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.project-card {
    padding: 20px;
    border: 1px solid #cccccc;
    background-color: #f5f5f5;
}
```

`repeat(3, 1fr)` maakt drie kolommen die de beschikbare ruimte verdelen.

**Oefening:**
- Verander het aantal kolommen.
- Maak de tweede kolom twee keer zo breed met `2fr`.
- Kijk wat er gebeurt als je meer kaarten toevoegt.

### 5. Welke kies je? (15 min)

Bespreek samen welk systeem het meest voor de hand ligt:

1. Logo en links in een navigatiebalk
2. Acht projectkaarten in drie kolommen
3. Een rij knoppen
4. Een pagina met een header, sidebar en hoofdinhoud

**Responsive maken:**
Een layout moet ook op een smal scherm passen. Bij Grid kan het aantal kolommen met een media query veranderen:

```css
@media (max-width: 700px) {
    .project-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .project-grid {
        grid-template-columns: 1fr;
    }
}
```

### 6. Afsluiting (10 min)

Laat studenten een navigatie en een projectoverzicht maken. Ze leggen bij beide uit waarom ze Flexbox of Grid hebben gekozen.

## Huiswerk

Maak een eenvoudige portfolio-pagina met:
- Een navigatiebalk met Flexbox
- Een overzicht met minimaal zes projectkaarten met Grid
- Een media query waardoor het overzicht op een klein scherm één kolom heeft

## Controlelijst voor docent
- [ ] Studenten kunnen het verschil tussen Flexbox en Grid in eigen woorden uitleggen
- [ ] Studenten herkennen layouts waarvoor Flexbox of Grid handig is
- [ ] Studenten kunnen een eenvoudige Flexbox-container maken
- [ ] Studenten kunnen een eenvoudige Grid-container maken
- [ ] Studenten kunnen het aantal Grid-kolommen aanpassen met een media query

## Tips voor docent
- Benadruk dat 1D en 2D een handige vuistregel zijn, geen strikte beperking.
- Laat de Grid-overlay in DevTools zien.
- Vraag studenten steeds waarom ze een bepaald systeem kiezen.
- Bewaar het plaatsen van items over meerdere Grid-cellen voor Week 5.
