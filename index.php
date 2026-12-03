<?php
declare(strict_types=1);

// Page d'accueil : message de bienvenue, lien vers le catalogue, statistiques.
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage  = 'Accueil';
$pageActive = 'index.php';

// Nombres calculés à partir du tableau PHP
$nbTotal       = count($livres);
$nbDisponibles = compterLivresDisponibles($livres);

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Bienvenue à la Médiathèque IPNET</h1>
    <p>Découvrez notre catalogue de livres : romans, science-fiction, informatique, histoire et bien plus encore.</p>
    <p class="stat">
        <strong><?= e($nbDisponibles) ?></strong> livre(s) disponible(s)
        sur <strong><?= e($nbTotal) ?></strong> au catalogue.
    </p>
    <a class="bouton" href="catalogue.php">Consulter le catalogue</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
