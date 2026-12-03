<?php
declare(strict_types=1);

// Page détail : affiche un livre via detail.php?id=3
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$pageActive = 'catalogue.php';
$livre      = null;
$erreur     = '';

// --- Validation du paramètre GET « id » ---
if (!isset($_GET['id']) || $_GET['id'] === '') {
    $erreur = 'Aucun identifiant de livre n\'a été fourni.';
    http_response_code(400);
} else {
    // FILTER_VALIDATE_INT renvoie false si ce n'est pas un entier valide
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if ($id === false) {
        $erreur = 'L\'identifiant fourni est invalide : un nombre entier est attendu.';
        http_response_code(400);
    } else {
        $livre = trouverLivreParId($livres, $id);

        if ($livre === null) {
            $erreur = 'Aucun livre ne correspond à cet identifiant.';
            http_response_code(404);
        }
    }
}

$titrePage = $livre !== null ? $livre['titre'] : 'Livre introuvable';

require __DIR__ . '/includes/header.php';
?>

<?php if ($livre === null): ?>
    <h1>Livre introuvable</h1>
    <p class="message erreur"><?= e($erreur) ?></p>
    <p><a href="catalogue.php">← Retour au catalogue</a></p>
<?php else: ?>
    <article class="detail">
        <h1><?= e($livre['titre']) ?></h1>
        <p><?= badgeDisponibilite((bool) $livre['disponible']) ?></p>

        <table class="tableau">
            <tr><th>Identifiant</th><td><?= e($livre['id']) ?></td></tr>
            <tr><th>Titre</th><td><?= e($livre['titre']) ?></td></tr>
            <tr><th>Auteur</th><td><?= e($livre['auteur']) ?></td></tr>
            <tr><th>Année de publication</th><td><?= e($livre['annee']) ?></td></tr>
            <tr><th>Catégorie</th><td><?= e(libelleCategorie($livre['categorie'])) ?></td></tr>
            <tr><th>Prix</th><td><?= e(formaterPrix((int) $livre['prix'])) ?></td></tr>
            <tr><th>Disponibilité</th><td><?= $livre['disponible'] ? 'Disponible' : 'Indisponible' ?></td></tr>
        </table>

        <p>
            <a href="catalogue.php">← Retour au catalogue</a> ·
            <a href="catalogue.php?categorie=<?= urlencode($livre['categorie']) ?>">Voir la catégorie « <?= e(libelleCategorie($livre['categorie'])) ?> »</a>
        </p>
    </article>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
