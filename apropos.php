<?php
declare(strict_types=1);

// Page « À propos » : présentation statique + date du jour via une fonction PHP.
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage  = 'À propos';
$pageActive = 'apropos.php';

require __DIR__ . '/includes/header.php';
?>

<h1>À propos de la Médiathèque IPNET</h1>

<p>
    La Médiathèque IPNET est l'espace de lecture et de ressources documentaires de
    l'IPNET Institute of Technology. Elle met à la disposition des étudiants et du
    personnel des ouvrages de littérature, de sciences, d'informatique et d'histoire.
</p>

<h2>Notre mission</h2>
<p>
    Encourager la lecture, soutenir les études et faciliter l'accès au savoir
    pour toute la communauté de l'institut.
</p>

<h2>Informations pratiques</h2>
<ul>
    <li>Consultation sur place et emprunt selon la disponibilité des ouvrages.</li>
    <li>Catalogue en ligne consultable à tout moment.</li>
    <li>Ce site est un premier prototype réalisé en PHP, sans base de données.</li>
</ul>

<p class="date">Nous sommes le <strong><?= e(dateDuJour()) ?></strong>.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
