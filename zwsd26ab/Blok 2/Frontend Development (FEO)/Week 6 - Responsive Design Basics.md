# Week 6: Responsive Design Basics

## Algemene informatie
- **Doelgroep:** MBO-4 studenten (SE & SD)
- **Lesduur:** 90 minuten
- **Voorkennis:** HTML, CSS-selectoren en een eigen website uit week 4-5
- **Benodigdheden:** VS Code, browser en DevTools

## Leerdoelen
Na deze les kan de student:
- Uitleggen waarom een website op een klein scherm anders kan worden weergegeven
- De viewport-meta-tag controleren en toevoegen
- Een eenvoudige media query schrijven
- De eigen website testen op een klein en een groot scherm

## Lesopbouw (90 minuten)

### 1. De eigen website bekijken (10 minuten)

Open de eigen website in de browser. Bekijk de pagina eerst op een breed scherm en daarna op een smal scherm met DevTools.

Bespreek kort:
- Is alle tekst goed leesbaar?
- Past de navigatie op het scherm?
- Moet je horizontaal scrollen?

### 2. De viewport-meta-tag controleren (15 minuten)

De viewport-meta-tag vertelt de browser de breedte van het scherm te gebruiken. Controleer of deze regel in `<head>` staat:

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

Ontbreekt de regel? Voeg hem toe aan het HTML-bestand.

### 3. Eén aanpassing met een media query (15 minuten)

Een media query past CSS toe als het scherm aan een voorwaarde voldoet. In dit voorbeeld veranderen we de navigatie en de titel op smalle schermen:

```css
@media (max-width: 600px) {
    .main-nav li {
        display: block;
    }

    .main-nav a {
        padding: 12px;
    }

    header h1 {
        font-size: 28px;
    }
}
```

De CSS binnen de media query geldt hier voor schermen van maximaal 600 pixels breed. We gebruiken 600 pixels als oefenwaarde; er is niet één vaste grens die voor iedere website past.

### 4. De eigen website aanpassen (35 minuten)

Pas de eigen website aan voor een smal scherm:
1. Controleer of de viewport-meta-tag aanwezig is.
2. Voeg één media query toe aan het externe CSS-bestand.
3. Pas bijvoorbeeld de navigatie, titel of witruimte aan.
4. Gebruik de juiste selectors uit je eigen HTML en CSS.

### 5. Testen (10 minuten)

Test met DevTools op een smal scherm, bijvoorbeeld 375 pixels breed, en daarna op een breder scherm.

Controleer:
- Is de tekst leesbaar?
- Past de inhoud binnen het scherm?
- Werkt de navigatie?
- Is horizontaal scrollen niet nodig?

### 6. Afronden (5 minuten)

Bespreek welke aanpassing het meeste verschil maakte. De basiskennis uit deze les kan in het eindproject van week 8 worden toegepast.

## Controlelijst voor de docent
- [ ] Studenten controleren of de viewport-meta-tag aanwezig is
- [ ] Studenten voegen één werkende media query toe aan hun externe stylesheet
- [ ] Studenten testen hun website op smalle en brede schermen

## Tips voor de docent
- Laat studenten werken aan hun bestaande website.
- Houd de uitleg bij één media query en een paar kleine CSS-aanpassingen.
- De selectors in het voorbeeld (`.main-nav` en `header h1`) kunnen per website verschillen.
- Behandel Flexbox, meerdere breakpoints en mobile-first niet in deze les; die verdieping volgt in Blok 4.
