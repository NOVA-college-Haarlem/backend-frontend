# Frontend Ontwikkeling - Blok 2

## Week 4 en 5: Website Bouwen & Online Zetten

### Algemene Informatie
- **Doelgroep:** MBO-4 studenten (SE & SD)
- **Lesduur:** 90 minuten
- **Voorkennis:** Alles van Week 1-4 (Semantische HTML, CSS)
- **Tools:** VS Codium, GitHub, Browser
- **Eindresultaat:** Je eerste website pagina staat live op het internet! 🚀

---

### Leerdoelen
Na deze les kan de student:
- Een website ontwerpen en bouwen
- Semantische HTML structuur toepassen
- Horizontale navigatie implementeren
- Een website publiceren op GitHub Pages
- Begrijpen hoe websites "live" gaan op het internet

---

### 1. Klassikaal: Horizontale Navigatie (15 min)

**Live Demo - Hoe maak je een horizontaal menu?**

```html
<nav class="main-nav">
    <ul>
        <li><a href="#home" class="active">Home</a></li>
        <li><a href="#about">Over</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>
```

**CSS - Display inline-block:**

```css
html {
    height: 100%;
}

body {
    background-color: darkgreen;
    color: white;
    display: flex;
    flex-direction: column;
    margin: 0;
    min-height: 100vh;
}

body>* {
    padding: 1rem;
}

main {
    flex: 1;
}

.main-nav ul {
    list-style: none;
    padding: 0;
}

.main-nav li {
    display: inline-block;
    /* Items naast elkaar */
}

.main-nav a {
    display: block;
    padding: 10px 15px;
    color: white;
    text-decoration: none;
}

.main-nav a:hover {
    background-color: darkslategray;
}

.main-nav a.active {
    background-color: slategray;
}

footer {
    background-color: darkslategray;
    padding: 20px;
    text-align: center;
}
```

**Klaar!** Jullie weten nu hoe het werkt. Nu gaan jullie zelf websites bouwen.

---

### 2. Zelfstandig: Je Eigen Website Bouwen (45 min)

**Je gaat nu je eigen website maken!** Focus op de **eerste pagina** (Home). Volgende weken kunnen jullie meer pagina's toevoegen.

**Stap 1: Kies je onderwerp**

Wat wil je je website over gaan? Voorbeelden:
- Een hobby/interesse (voetbal, gaming, koken, kunst...)
- Een product of bedrijf (coffeeshop, fotografiebedrijf, game studio...)
- Een wiki/gids over iets wat je leuk vindt
- Je eigen portfolio

**Stap 2: Maak je HTML & CSS**

Zorg dat je hebt:
- Een `<header>` met titel en horizontale navigatie
- Een `<main>` met inhoud
- Een `<footer>` onderaan
- Nette CSS styling (kleuren, padding, fonts)

**Begin simpel.** Je hoeft niet alles perfect te maken. Focus op:
- HTML is semantisch (`<header>`, `<nav>`, `<main>`, `<footer>`)
- Horizontale navigatie werkt
- Pagina ziet er netjes uit

**Stap 3: Test in je browser**

- Navigatie werkt?
- Ziet het er goed uit?
- Kleurcombinaties oké?

---

### 3. Live Zetten op GitHub Pages (30 min)

#### Stap 1: GitHub Account Aanmaken (5 min)

Ga naar https://github.com
- Klik "Sign up"
- Vul email, wachtwoord, gebruikersnaam in
- Verify je email
- Klaar!

**Onthoud je gebruikersnaam!** Je hebt deze straks nodig.

---

#### Stap 2: Repository Aanmaken (5 min) - BELANGRIJK! ⚠️

Ga naar je GitHub profiel en klik **"New repository"**

**Repository naam:**
```
username.github.io
```

**Vervang `username` met jouw GitHub gebruikersnaam!**

**Voorbeelden:**
- Jij heet `janvandijk` → naam: `janvandijk.github.io` ✅
- Jij heet `anna_smith` → naam: `anna_smith.github.io` ✅
- Jij heet `gamer2024` → naam: `gamer2024.github.io` ✅

❌ **Veelgemaakte fout:** `mijn-website.github.io` - dit werkt NIET!
❌ **Veelgemaakte fout:** `jvandijk.github.io` - dit werkt NIET!

⚠️ **Dit moet EXACT `username.github.io` zijn, anders werkt het niet!**

**Andere instellingen:**
- Description: "Mijn eerste website"
- Public (niet Private!)
- Vink "Add a README.md" aan
- Klik "Create repository"

---

#### Stap 3: Je files uploaden (10 min)

**Optie A: Via GitHub Web UI (makkelijk, aanbevolen)**

1. Ga naar je repository
2. Klik "Add file" → "Upload files"
3. Sleep `index.html` en `style.css` naar het upload scherm (of browse)
4. Vul commit message in: `Add website files`
5. Klik "Commit changes"

**Optie B: Via Git Command Line (voor wie al Git kent)**

*Zorg dat Git geïnstalleerd is op je computer*

```bash
cd je-website-folder
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/username/username.github.io.git
git push -u origin main
```

(Vervang `username` met je GitHub gebruikersnaam)

---

#### Stap 4: Website is LIVE! 🎉 (10 min)

Wacht 2-3 minuten, daarna ga je naar:
```
https://username.github.io
```

(Vervang `username` met je GitHub gebruikersnaam)

**Test:**
- [ ] Pagina laadt
- [ ] Navigatie werkt
- [ ] Kleuren zien er goed uit
- [ ] Tekst is leesbaar

**Problemen?**
- Website laadt niet? Wacht nog even + harde refresh (Cmd+Shift+R op Mac / Ctrl+F5 op Windows)
- Styles niet zichtbaar? Harde refresh
- Repository naam verkeerd? Je kan het niet aanpassen - maak een nieuwe aan
- Ziet er raar uit? Check dat je bestand `index.html` heet (kleine letters!)

**Je website staat nu ECHT op het internet!** 🚀

---

## Volgende Weken

Je kan je website verder uitbreiden:
- Voeg meer pagina's toe
- Voeg foto's toe
- Voeg meer content toe
- Verander kleuren/styling naar voorkeur

Elke keer je iets aanpast:
- Pas je `index.html` of `style.css` aan
- Upload opnieuw (Add file → Upload)
- Vernieuw je website in de browser (refresh)

---

## Checklist voor Docent

- [ ] Studenten begrijpen horizontale nav (`display: inline-block`)
- [ ] Studenten kunnen website lokaal bouwen
- [ ] Studenten kunnen GitHub account maken
- [ ] Studenten snappen hoe `username.github.io` werkt (let op: veel foutieve namen!)
- [ ] Alle websites staan live

**Tips:**
- Veel geduld met GitHub account maken (email verify duurt even)
- **Repository naam is #1 veelgemaakte fout** - controleer dit goed!
- Laat studenten hun URL printen/foto maken als bewijs
- Celebrate! Dit moment is speciaal 🎉
- Harde refresh (Cmd+Shift+R / Ctrl+F5) is je beste vriend

---

## Resources

- [GitHub Pages Guide](https://pages.github.com/)
- [MDN: Semantic HTML](https://developer.mozilla.org/en-US/docs/Glossary/Semantic_HTML)
- [CSS Display Property](https://www.w3schools.com/css/css_display_visibility.asp)
