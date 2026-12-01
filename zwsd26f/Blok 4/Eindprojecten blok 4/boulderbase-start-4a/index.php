<?php
require 'database.php';

$niveaus = ['Beginner', 'Gevorderd', '8-14 jaar'];

// De kolom (niveau) staat vast in de query en de waarde moet in $niveaus staan.
// Zo komt er nooit zomaar tekst uit de URL in de query terecht.
if (isset($_GET['filter']) && isset($_GET['value']) && in_array($_GET['value'], $niveaus)) {
    $value = $_GET['value'];
    $query = "SELECT * FROM lessen WHERE niveau = '$value'";
} elseif (isset($_GET['sort']) && $_GET['sort'] == 'prijs-laag') {
    $query = "SELECT * FROM lessen ORDER BY prijs ASC";
} elseif (isset($_GET['sort']) && $_GET['sort'] == 'prijs-hoog') {
    $query = "SELECT * FROM lessen ORDER BY prijs DESC";
} else {
    $query = "SELECT * FROM lessen";
}

$result = mysqli_query($conn, $query);
$lessen = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boulder Base - Klimhal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require 'menu.php'; ?>

<section class="hero">
    <h1>Klim jezelf sterker</h1>
    <p>De grootste boulderhal van de regio - voor beginners en gevorderden</p>
    <a href="#abonnementen" class="knop-hero">Bekijk abonnementen</a>
</section>

<section id="lessen" class="lessen">
    <h2>Onze lessen</h2>

    <div class="filters">
        <span>Niveau:</span>
        <a href="index.php">Alle lessen</a>
        <?php foreach ($niveaus as $niveau): ?>
            <a href="index.php?filter=niveau&value=<?php echo urlencode($niveau); ?>"><?php echo $niveau; ?></a>
        <?php endforeach; ?>
    </div>

    <div class="filters">
        <span>Sorteren:</span>
        <a href="index.php">Standaard</a>
        <a href="index.php?sort=prijs-laag">Prijs laag - hoog</a>
        <a href="index.php?sort=prijs-hoog">Prijs hoog - laag</a>
    </div>

    <p class="aantal"><?php echo count($lessen); ?> lessen gevonden</p>

    <?php foreach ($lessen as $les): ?>
        <?php include 'les-kaart.php'; ?>
    <?php endforeach; ?>
</section>

<section id="abonnementen">
    <h2>Abonnementen</h2>

    <div class="plan">
        <h3>Los ticket</h3>
        <p>Eenmalig klimmen, inclusief schoenverhuur</p>
        <p>12,50</p>
        <a href="#" class="knop-plan">Kies dit abonnement</a>
    </div>

    <div class="plan">
        <h3>Maandabonnement</h3>
        <p>Onbeperkt klimmen, elke maand opzegbaar</p>
        <p>44,95</p>
        <a href="#" class="knop-plan">Kies dit abonnement</a>
    </div>

    <div class="plan">
        <h3>Jaarabonnement</h3>
        <p>Onbeperkt klimmen, 2 maanden gratis</p>
        <p>449,-</p>
        <a href="#" class="knop-plan">Kies dit abonnement</a>
    </div>
</section>

<footer id="contact">
    <p>Boulder Base - Muurstraat 8, Haarlem</p>
    <p>info@boulderbase.nl - 023 1234567</p>
    <p>Open: ma-vr 09:00-23:00, weekend 10:00-20:00</p>

    <form class="contact-form">
        <label for="naam">Naam</label>
        <input type="text" id="naam" name="naam">

        <label for="bericht">Bericht</label>
        <textarea id="bericht" name="bericht"></textarea>

        <button type="submit">Versturen</button>
        <p id="form-feedback" aria-live="polite"></p>
    </form>
</footer>

<script src="js/script.js" defer></script>

</body>
</html>
