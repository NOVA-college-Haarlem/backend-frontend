# Week 7: Interactieve HTML-elementen

## Leerdoelen
Na deze les kan de student:
- Een uitklapbaar onderdeel maken met `<details>` en `<summary>`
- Uitleggen wanneer een uitklapbaar onderdeel handig is
- Een `<dialog>` herkennen als HTML-element voor een dialoogvenster
- Een dialoogvenster openen met `showModal()` en sluiten met een knop
- Uitleggen dat `<dialog>` JavaScript nodig heeft om interactief te openen

## Lesopbouw (90 minuten)

### 1. Start: informatie tonen wanneer nodig (10 min)

Bespreek voorbeelden waarbij niet alle informatie meteen zichtbaar hoeft te zijn:
- Veelgestelde vragen
- Extra uitleg bij een opdracht
- Contactgegevens in een dialoogvenster

Vraag studenten wanneer verbergen helpt en wanneer belangrijke informatie juist direct zichtbaar moet zijn.

### 2. Uitklapbare informatie met `<details>` (25 min)

Met `<details>` maakt HTML zelf een onderdeel dat open en dicht kan. Hiervoor is geen JavaScript nodig. Het zichtbare opschrift staat in `<summary>`.

```html
<section class="faq">
    <h2>Veelgestelde vragen</h2>

    <details class="faq-item">
        <summary>Welke bestanden lever ik in?</summary>
        <p>Lever je HTML-bestand en je externe CSS-bestand in.</p>
    </details>

    <details class="faq-item">
        <summary>Mag ik mijn eigen ontwerp kiezen?</summary>
        <p>Ja. Zorg wel dat je aan alle eisen van de opdracht voldoet.</p>
    </details>
</section>
```

```css
.faq {
    max-width: 700px;
    margin: 0 auto;
}

.faq-item {
    padding: 16px 0;
    border-bottom: 1px solid #cccccc;
}

.faq-item summary {
    cursor: pointer;
    font-weight: bold;
}

.faq-item p {
    margin-bottom: 0;
}
```

**Oefening:**
Maak drie veelgestelde vragen over een hobby, game of schoolopdracht. Gebruik voor elke vraag een eigen `<details>`-element.

### 3. Een dialoogvenster met `<dialog>` (20 min)

Een `<dialog>` is geschikt voor korte informatie of een actie die boven de pagina verschijnt. Een modal dialoogvenster opent met `showModal()`. Daarvoor is een klein stukje JavaScript nodig.

```html
<button class="open-dialog" type="button">Bekijk contactgegevens</button>

<dialog class="contact-dialog" aria-labelledby="dialog-title">
    <h2 id="dialog-title">Contactgegevens</h2>
    <p>Stuur een bericht naar student@example.com.</p>

    <form method="dialog">
        <button type="submit">Sluiten</button>
    </form>
</dialog>
```

```css
.contact-dialog {
    max-width: 32rem;
    border: 0;
    border-radius: 8px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
}

.contact-dialog::backdrop {
    background-color: rgba(0, 0, 0, 0.5);
}
```

```javascript
const dialog = document.querySelector(".contact-dialog");
const openButton = document.querySelector(".open-dialog");

openButton.addEventListener("click", () => {
    dialog.showModal();
});
```

De knop in het formulier sluit het dialoogvenster. Een modal dialoogvenster kan ook met de Escape-toets worden gesloten.

> **Voor de docent:** als studenten nog geen JavaScript hebben gehad, geef dan het script als kant-en-klaar voorbeeld. Leg uit wat de knop doet, zonder `addEventListener` uitgebreid te behandelen.

### 4. Praktische opdracht: FAQ en contactvenster (25 min)

Maak een pagina met:
- Een FAQ met minimaal vier vragen in `<details>`-elementen
- Een knop die een `<dialog>` opent
- Contactinformatie in het dialoogvenster
- Een knop om het dialoogvenster te sluiten
- Een extern CSS-bestand voor de vormgeving
- Een extern JavaScript-bestand voor het openen van het dialoogvenster

Koppel het JavaScript-bestand met `defer`:

```html
<script src="script.js" defer></script>
```

### 5. Testen en afronden (10 min)

Laat studenten controleren:
- Kan de FAQ met muis en toetsenbord worden geopend?
- Is de tekst van elke `<summary>` duidelijk?
- Opent de knop het dialoogvenster?
- Kan het venster met de sluitknop en Escape worden gesloten?

## Huiswerk

Voeg een FAQ toe aan een bestaande pagina. Voeg optioneel een dialoogvenster toe met extra informatie of een contactformulier.

## Controlelijst voor docent
- [ ] Studenten gebruiken `<summary>` binnen `<details>`
- [ ] Studenten begrijpen dat `<details>` zonder JavaScript werkt
- [ ] Studenten kunnen uitleggen waar `<dialog>` voor dient
- [ ] Studenten weten dat `showModal()` JavaScript nodig heeft
- [ ] Het dialoogvenster heeft een duidelijke titel en sluitmogelijkheid

## Tips voor docent
- Gebruik `<details>` niet om belangrijke informatie te verstoppen.
- Laat zien dat de browser de open- en sluitbediening van `<details>` verzorgt.
- Maak duidelijk dat `<dialog open>` zichtbaar is, maar niet hetzelfde is als een modal die met `showModal()` opent.
- Houd JavaScript beperkt tot het openen van het dialoogvenster als dit nieuw is voor de klas.
