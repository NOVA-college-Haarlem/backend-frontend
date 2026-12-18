# Week 5: Grid in de praktijk

## Leerdoelen
Na deze les kan de student:
- Uitleggen wat Gridlijnen zijn
- Een Grid-item over meerdere kolommen of rijen laten lopen
- `grid-column`, `grid-row` en `span` gebruiken
- Een eenvoudige fotogalerij met een uitgelicht item bouwen
- De galerij aanpassen voor kleinere schermen

## Lesopbouw (90 minuten)

### 1. Terugblik op de basis (5 min)

Herhaal kort:
- `display: grid` maakt een Grid-container.
- `grid-template-columns` bepaalt de kolommen.
- `gap` maakt ruimte tussen Grid-items.

De basiskeuze tussen Grid en Flexbox is behandeld in Week 3. Vandaag plaatsen we items op specifieke plekken in een Grid.

### 2. Gridlijnen en items plaatsen (25 min)

Een Grid met drie kolommen heeft vier verticale Gridlijnen. Je kunt een item laten beginnen en eindigen op een Gridlijn.

```css
.gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.featured-card {
    grid-column: 1 / 3;
    grid-row: 1 / 3;
}
```

In dit voorbeeld loopt `.featured-card` van Gridlijn 1 tot Gridlijn 3. Het item is daardoor twee kolommen breed en twee rijen hoog.

Je kunt ook `span` gebruiken:

```css
.featured-card {
    grid-column: span 2;
    grid-row: span 2;
}
```

**Oefening:**
- Maak een Grid met drie kolommen.
- Laat één item twee kolommen breed zijn.
- Laat een ander item twee rijen hoog zijn.
- Gebruik de Grid-overlay in DevTools om de lijnen te bekijken.

### 3. Rijen instellen (15 min)

Grid maakt automatisch nieuwe rijen. Met `grid-auto-rows` geef je die rijen een vaste hoogte:

```css
.gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-auto-rows: 160px;
    gap: 16px;
}
```

Een uitgelicht item kan meerdere rijen beslaan. De andere items blijven automatisch op hun plek in de Grid.

### 4. Praktische opdracht: projectgalerij (30 min)

Maak een galerij met zes projecten. Eén project krijgt extra aandacht en beslaat twee kolommen en twee rijen.

**HTML:**
```html
<section class="project-gallery" aria-label="Projecten">
    <article class="project-card project-card--featured">
        <img src="images/project-one.jpg" alt="Schermafbeelding van project één">
        <h2>Project één</h2>
    </article>
    <article class="project-card">
        <img src="images/project-two.jpg" alt="Schermafbeelding van project twee">
        <h2>Project twee</h2>
    </article>
    <article class="project-card">
        <img src="images/project-three.jpg" alt="Schermafbeelding van project drie">
        <h2>Project drie</h2>
    </article>
    <article class="project-card">
        <img src="images/project-four.jpg" alt="Schermafbeelding van project vier">
        <h2>Project vier</h2>
    </article>
    <article class="project-card">
        <img src="images/project-five.jpg" alt="Schermafbeelding van project vijf">
        <h2>Project vijf</h2>
    </article>
    <article class="project-card">
        <img src="images/project-six.jpg" alt="Schermafbeelding van project zes">
        <h2>Project zes</h2>
    </article>
</section>
```

**CSS:**
```css
.project-gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-auto-rows: 180px;
    gap: 16px;
}

.project-card {
    position: relative;
    overflow: hidden;
    margin: 0;
    background-color: #eeeeee;
}

.project-card img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.project-card h2 {
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    margin: 0;
    padding: 12px;
    color: #ffffff;
    background-color: rgba(0, 0, 0, 0.65);
}

.project-card--featured {
    grid-column: span 2;
    grid-row: span 2;
}

@media (max-width: 700px) {
    .project-gallery {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .project-gallery {
        grid-template-columns: 1fr;
    }

    .project-card--featured {
        grid-column: span 1;
        grid-row: span 1;
    }
}
```

**Studenten passen de galerij aan:**
- Verander het aantal kolommen.
- Kies een ander uitgelicht project.
- Pas de breedte en hoogte van het uitgelichte item aan.
- Bekijk de layout op een smal scherm.

### 5. Bespreken en controleren (15 min)

Laat studenten elkaars galerij bekijken:
- Is duidelijk welk project uitgelicht is?
- Past de galerij op een smal scherm?
- Is te zien waar de Gridlijnen lopen?

## Huiswerk

Breid de projectgalerij uit:
- Voeg minimaal twee projecten toe.
- Geef één project een andere Grid-positie.
- Zorg dat alle items op mobiel in één kolom passen.

## Controlelijst voor docent
- [ ] Studenten kunnen Gridlijnen herkennen in DevTools
- [ ] Studenten kunnen een item meerdere kolommen laten beslaan
- [ ] Studenten kunnen een item meerdere rijen laten beslaan
- [ ] Studenten gebruiken `grid-column`, `grid-row` of `span`
- [ ] De galerij blijft bruikbaar op een smal scherm

## Tips voor docent
- Laat studenten eerst de Grid-lijnen tekenen of bekijken voordat ze posities aanpassen.
- Herhaal de basis kort; behandel de keuze tussen Grid en Flexbox niet opnieuw uitgebreid.
- Loop de media queries na op een smal scherm.
