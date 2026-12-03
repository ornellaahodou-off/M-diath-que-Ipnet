<?php
declare(strict_types=1);

/**
 * Fonctions utilitaires de la Médiathèque IPNET.
 */

/**
 * Échappe une valeur avant affichage (protection contre les failles XSS).
 * Raccourci de htmlspecialchars() avec les bons paramètres.
 */
function e(string|int|float $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/**
 * Transforme le code d'une catégorie en libellé lisible.
 * Ex. « science-fiction » devient « Science fiction ».
 */
function libelleCategorie(string $categorie): string
{
    return ucfirst(str_replace('-', ' ', $categorie));
}

/**
 * Formate un prix en FCFA. Ex. 4500 devient « 4 500 FCFA ».
 */
function formaterPrix(int $prix): string
{
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

/**
 * Retourne le badge HTML de disponibilité d'un livre.
 */
function badgeDisponibilite(bool $disponible): string
{
    $classe = $disponible ? 'dispo' : 'indispo';
    $texte  = $disponible ? 'Disponible' : 'Indisponible';

    return '<span class="badge ' . $classe . '">' . $texte . '</span>';
}

/**
 * Génère le HTML d'une carte de livre (utilisée dans le catalogue).
 * Toutes les données issues du tableau passent par htmlspecialchars().
 */
function afficherLivre(array $livre): string
{
    $html  = '<article class="carte">' . "\n";
    $html .= '    ' . badgeDisponibilite((bool) $livre['disponible']) . "\n";
    $html .= '    <h3><a href="detail.php?id=' . (int) $livre['id'] . '">'
           . e($livre['titre']) . '</a></h3>' . "\n";
    $html .= '    <p class="auteur">' . e($livre['auteur']) . '</p>' . "\n";
    $html .= '    <ul class="infos">' . "\n";
    $html .= '        <li><strong>Année :</strong> ' . e($livre['annee']) . '</li>' . "\n";
    $html .= '        <li><strong>Catégorie :</strong> '
           . e(libelleCategorie($livre['categorie'])) . '</li>' . "\n";
    $html .= '        <li><strong>Prix :</strong> ' . e(formaterPrix((int) $livre['prix'])) . '</li>' . "\n";
    $html .= '    </ul>' . "\n";
    $html .= '</article>' . "\n";

    return $html;
}

/**
 * Retourne uniquement les livres d'une catégorie donnée.
 * La comparaison ignore la casse (« Roman » = « roman »).
 */
function filtrerParCategorie(array $livres, string $categorie): array
{
    $resultat = [];

    foreach ($livres as $livre) {
        if (strtolower($livre['categorie']) === strtolower($categorie)) {
            $resultat[] = $livre;
        }
    }

    return $resultat;
}

/**
 * Cherche un livre par son identifiant.
 * Retourne le livre, ou null s'il n'existe pas.
 */
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }

    return null;
}

/**
 * Compte les livres actuellement disponibles.
 */
function compterLivresDisponibles(array $livres): int
{
    $total = 0;

    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $total++;
        }
    }

    return $total;
}

/**
 * Retourne la liste (sans doublon, triée) des catégories présentes dans le catalogue.
 */
function listerCategories(array $livres): array
{
    $categories = array_unique(array_column($livres, 'categorie'));
    sort($categories);

    return $categories;
}

/**
 * Retourne la date du jour en français. Ex. « mercredi 11 novembre 2026 ».
 * (Écrite à la main pour ne pas dépendre de l'extension intl.)
 */
function dateDuJour(): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];

    $maintenant = new DateTime();
    $jour       = $jours[(int) $maintenant->format('w')];
    $numeroMois = $mois[(int) $maintenant->format('n')];

    return $jour . ' ' . $maintenant->format('j') . ' ' . $numeroMois . ' ' . $maintenant->format('Y');
}
