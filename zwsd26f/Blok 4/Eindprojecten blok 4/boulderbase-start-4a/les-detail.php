<?php
require 'database.php';

// (int) maakt van alles in de URL een heel getal: ?id=abc wordt 0, en les 0 bestaat niet.
$id = (int) ($_GET['id'] ?? 0);

$query = "SELECT * FROM lessen WHERE id = $id";
$result = mysqli_query($conn, $query);
$les = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boulder Base - Lesdetail</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require 'menu.php'; ?>

<section id="les-detail">
    <?php if ($les === null): ?>
        <h2>Les niet gevonden</h2>
        <p>Deze les bestaat niet.</p>
    <?php else: ?>
        <h2><?php echo htmlspecialchars($les['naam']); ?></h2>
        <p class="detail-intro"><?php echo htmlspecialchars($les['lange_beschrijving']); ?></p>

        <dl class="detail-gegevens">
            <dt>Niveau</dt>
            <dd><?php echo htmlspecialchars($les['niveau']); ?></dd>

            <dt>Prijs</dt>
            <dd>€ <?php echo number_format($les['prijs'], 2, ',', '.'); ?></dd>

            <dt>Duur</dt>
            <dd><?php echo $les['duur_weken']; ?> weken</dd>

            <dt>Groepsgrootte</dt>
            <dd><?php echo htmlspecialchars($les['groepsgrootte']); ?></dd>

            <dt>Instructeur</dt>
            <dd><?php echo htmlspecialchars($les['instructeur']); ?></dd>

            <dt>Benodigdheden</dt>
            <dd><?php echo htmlspecialchars($les['benodigdheden']); ?></dd>
        </dl>
    <?php endif; ?>

    <a href="index.php" class="knop-terug">← Terug naar overzicht</a>
</section>

<footer id="contact">
    <p>Boulder Base - Muurstraat 8, Haarlem</p>
    <p>info@boulderbase.nl - 023 1234567</p>
    <p>Open: ma-vr 09:00-23:00, weekend 10:00-20:00</p>
</footer>

<script src="js/script.js" defer></script>

</body>
</html>
