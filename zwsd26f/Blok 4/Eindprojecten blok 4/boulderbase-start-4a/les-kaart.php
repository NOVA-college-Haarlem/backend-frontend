<?php // Eén lessen-kaart. Gebruik binnen een foreach waarin $les bestaat (index.php en voordelig.php). ?>
<div class="card">
    <h3><?php echo htmlspecialchars($les['naam']); ?></h3>
    <p>Niveau: <?php echo htmlspecialchars($les['niveau']); ?></p>
    <p><?php echo htmlspecialchars($les['korte_beschrijving']); ?></p>
    <p>Prijs: € <?php echo number_format($les['prijs'], 2, ',', '.'); ?></p>
    <a href="les-detail.php?id=<?php echo $les['id']; ?>" class="knop-card">Bekijk deze les</a>
</div>
