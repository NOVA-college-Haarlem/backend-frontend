<?php
require 'database.php';

// prijs is een DECIMAL in euro's (49.00), dus 50 is gewoon 50 euro.
$query = "SELECT * FROM lessen WHERE prijs < 50 ORDER BY prijs ASC";
$result = mysqli_query($conn, $query);
$lessen = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boulder Base - Voordelige lessen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require 'menu.php'; ?>

<section class="lessen">
    <h2>Voordelige lessen (onder € 50)</h2>

    <p class="aantal"><?php echo count($lessen); ?> lessen gevonden</p>

    <?php foreach ($lessen as $les): ?>
        <?php include 'les-kaart.php'; ?>
    <?php endforeach; ?>
</section>

<footer id="contact">
    <p>Boulder Base - Muurstraat 8, Haarlem</p>
    <p>info@boulderbase.nl - 023 1234567</p>
    <p>Open: ma-vr 09:00-23:00, weekend 10:00-20:00</p>
</footer>

<script src="js/script.js" defer></script>

</body>
</html>
