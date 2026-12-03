<?php
/**
 * En-tête commun à toutes les pages.
 * Variables attendues (définies avant l'include) :
 *   $titrePage  : titre de l'onglet
 *   $pageActive : nom du fichier de la page courante (pour surligner le menu)
 */
$titrePage  = $titrePage ?? 'Médiathèque IPNET';
$pageActive = $pageActive ?? '';

$menu = [
    'index.php'     => 'Accueil',
    'catalogue.php' => 'Catalogue',
    'apropos.php'   => 'À propos',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> | Médiathèque IPNET</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="entete">
    <div class="conteneur">
        <a class="logo" href="index.php">📚 Médiathèque IPNET</a>
        <nav>
            <?php foreach ($menu as $fichier => $libelle): ?>
                <a href="<?= e($fichier) ?>"<?= $pageActive === $fichier ? ' class="actif"' : '' ?>><?= e($libelle) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="conteneur">
