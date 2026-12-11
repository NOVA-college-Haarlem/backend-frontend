# Website Uitbreiden & Koppelen

Staat jouw startpagina (`index.html`) al netjes live op GitHub Pages? Top! In deze opdracht bouw je jouw website uit tot een echte website met meerdere pagina's, afbeeldingen en een eigen stijl.

---

## Overzicht van je mappen (Structuur)

Zorg dat jouw projectmap op je laptop er straks zo uitziet. Gebruik **geen spaties** en **geen hoofdletters** in bestandsnamen!

```text
mijn-website/
├── index.html
├── over.html
├── contact.html
├── style.css
└── images/
    ├── foto1.jpg
    └── foto2.png
```

---

## Stap 1: Extra pagina's maken en koppelen

Een echte website bestaat uit meer dan één pagina.

1. Maak twee nieuwe bestanden aan: `over.html` en `contact.html`.
2. Kopieer de basisstructuur (`<header>`, `<nav>`, `<main>`, `<footer>`) vanuit je `index.html` naar beide nieuwe pagina's.
3. Pas de links in je `<nav>` op **alle drie** de pagina's aan zodat je kunt doorklikken.
4. Verplaats de class `class="active"` op elke pagina naar het juiste menu-item.

> **Hint:** In plaats van `<a href="#about">` gebruik je nu de echte bestandsnaam, bijvoorbeeld `<a href="over.html">`.

---

## Stap 2: Afbeeldingen toevoegen

Maak je website visueel door foto's of plaatjes toe te voegen.

1. Maak een nieuwe map aan met de naam `images`.
2. Zet minstens twee afbeeldingen in deze map. Geef ze simpele namen zonder spaties (bijv. `logo.png` of `setup.jpg`).
3. Zet de afbeeldingen op je pagina met de `<img>` tag.
4. Geef je afbeeldingen een nette breedte in je `style.css` (bijvoorbeeld `max-width: 100%;` of `width: 300px;`), zodat ze niet uit het scherm knallen.

> **Let op het pad:** Omdat je plaatje in een map zit, moet je dat vertellen in je HTML: `<img src="images/jouwfoto.jpg" alt="Beschrijving van foto">`

---

## Stap 3: Eigen stijl & Google Fonts

Maak de website echt van jou.

1. Kies een mooi kleurenpalet van maximaal 3 kleuren (bijvoorbeeld via *Coolors.co*).
2. Ga naar **Google Fonts**, kies een lettertype dat bij jouw onderwerp past en plak de `<link>` in de `<head>` van al je HTML-bestanden.
3. Pas het lettertype (`font-family`) en de kleuren toe in je `style.css`.

---

## Stap 4: Alles online zetten (Live check!)

Ben je klaar? Upload je nieuwe bestanden én de map `images` naar je GitHub-repository (`username.github.io`).

* **Check 1:** Werken alle menu-links op je live URL?
* **Check 2:** Zijn alle afbeeldingen zichtbaar op de live website? (Zo niet: controleer hoofdletters in de bestandsnaam!).

### Klaar?

Vind extra uitdaging in de **Bonusopdracht: Dark Mode**!
