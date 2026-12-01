<?php
$menuItems = [
    'Lessen' => 'index.php#lessen',
    'Voordelig' => 'voordelig.php',
    'Abonnementen' => 'index.php#abonnementen',
    'Contact' => 'index.php#contact'
];
?>
<header>
    <div class="logo">Boulder Base</div>
    <nav>
        <?php foreach ($menuItems as $label => $url): ?>
            <a href="<?php echo $url; ?>"><?php echo $label; ?></a>
        <?php endforeach; ?>
    </nav>
    <button id="dark-mode-toggle">🌙 Dark mode</button>
</header>
