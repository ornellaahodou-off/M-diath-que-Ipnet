<?php
declare(strict_types=1);

// Page catalogue : liste des livres, avec filtrage optionnel par catégorie (?categorie=...).
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage  = 'Catalogue';
$pageActive = 'catalogue.php';

$categories = listerCategories($livres);

// --- Lecture et validation du paramètre GET « categorie » ---
$categorieDemandee = '';
$erreur            = '';

if (isset($_GET['categorie']) && is_string($_GET['categorie'])) {
    $categorieDemandee = strtolower(trim($_GET['categorie']));
}

if ($categorieDemandee === '') {
    // Pas de filtre : on affiche tous les livres
    $livresAffiches = $livres;
} elseif (in_array($categorieDemandee, $categories, true)) {
    // Catégorie valide : on filtre
    $livresAffiches = filtrerParCategorie($livres, $categorieDemandee);
} else {
    // Catégorie inconnue : message d'erreur, aucun livre affiché
    $livresAffiches = [];
    $erreur = 'La catégorie « ' . $categorieDemandee . ' » n\'existe pas.';
    http_response_code(404);
}

$nbAffiches = count($livresAffiches);

require __DIR__ . '/includes/header.php';
?>

<h1>Catalogue des livres</h1>

<!-- Menu de filtrage : liens + retour à l'affichage complet -->
<nav class="filtres" aria-label="Filtrer par catégorie">
    <a href="catalogue.php"<?= $categorieDemandee === '' ? ' class="actif"' : '' ?>>Tous</a>
    <?php foreach ($categories as $categorie): ?>
        <a href="catalogue.php?categorie=<?= urlencode($categorie) ?>"<?= $categorieDemandee === $categorie ? ' class="actif"' : '' ?>>
            <?= e(libelleCategorie($categorie)) ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($erreur !== ''): ?>
    <p class="message erreur"><?= e($erreur) ?></p>
    <p><a href="catalogue.php">← Retour au catalogue complet</a></p>
<?php else: ?>
    <p class="compteur">
        <strong><?= e($nbAffiches) ?></strong> livre(s) affiché(s)
        <?php if ($categorieDemandee !== ''): ?>
            dans la catégorie « <?= e(libelleCategorie($categorieDemandee)) ?> »
            — <a href="catalogue.php">voir tout le catalogue</a>
        <?php endif; ?>
    </p>

    <div class="grille">
        <?php foreach ($livresAffiches as $livre): ?>
            <?= afficherLivre($livre) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
