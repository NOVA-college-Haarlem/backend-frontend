# Bonusopdracht: Dark Mode 🌙

Wil jij **Dark Mode knop** op je website? Je gebruikt hiervoor een slimme truc met een verborgen checkbox in HTML en de `:checked` selector in CSS.

---

## Hoe werkt de truc?

In HTML kent het checkbox-element. Als je een `<label>` koppelt aan die checkbox, vink je het vakje aan door op het label te klikken. CSS kijkt of het vakje aan staat en past dan de kleuren aan.

```mermaid %%{init: {'themeVariables': { 'fontSize': '12px' }}}%%

flowchart TD
    A[Klik op het label] --> B[Verborgen checkbox wordt aangevinkt]
    B --> C[Is checkbox :checked?]
    C -->|Ja| D[CSS maakt .pagina donker]
    C -->|Nee| E[CSS houdt .pagina licht]
```

<div style="page-break-after: always;"></div>

## Hoe maak je het?

Bouw zelf een werkende Dark Mode knop op je eigen website. Gebruik de bouwstenen en regels hieronder om de puzzel op te lossen.

### 1. De HTML bouwstenen
Zet deze onderdelen op de juiste plek in je `index.html`:

* **De checkbox:** `<input type="checkbox" id="darkmode">`
* **De knop:** `<label for="...">🌙 Dark Mode</label>` (Zet deze in je `<header>`)
* **De container:** `<div class="pagina"> ... </div>`

> **Belangrijke regel:** De `checkbox` en `<div class="pagina">` moeten **siblings** van elkaar zijn. Ze moeten dus allebei direct in de `<body>` staan, op hetzelfde niveau!

### 2. De CSS puzzelstukjes
In je `style.css` heb je deze vier regels nodig. Je moet zelf de juiste selectors en waardes invullen:

1. **Verstop de checkbox:** Gebruik `display: none;` zodat je de checkbox niet meer ziet.
2. **Style je label:** Geef je `<label>` een achtergrondkleur, padding en `cursor: pointer;` zodat het op een echte knop lijkt.
3. **Geef `.pagina` standaard kleuren:** Geef je pagina een lichte achtergrond, zwarte tekst en `min-height: 100vh;`.
4. **De magie (`:checked`):** Gebruik de onderstaande selector om de kleuren van `.pagina` aan te passen als het vinkvakje aan staat:

```css
/* Maak deze regel zelf af! */
#darkmode:checked ~ .pagina {
    /* Welke eigenschappen verander je hier? */
}
```

### Troubleshooting

Werkt de knop niet? Controleer deze drie dingen voordat je hulp vraagt:
1. Staat `for="..."` in je label exact gelijk aan de `id="..."` van je input?
2. Staat de `<input>` **boven** `<div class="pagina">` in je HTML? (De tilde `~` kijkt alleen naar beneden!)
3. Heb je in je eerdere CSS misschien al een `background-color` op de `<body>` gezet? Die kan in de weg zitten.

### Extra uitdaging

* **Vloeiende overgang:** Zoek op wat `transition` doet in CSS en pas dit toe op `.pagina`.
* **Menu & Footer:** Laat ook je `<nav>` en `<footer>` meekleuren in Dark Mode.