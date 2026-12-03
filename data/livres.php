<?php
declare(strict_types=1);

/**
 * Données du catalogue de la Médiathèque IPNET.
 * Aucune base de données : les livres sont stockés dans un tableau associatif PHP.
 *
 * Clés : id, titre, auteur, annee, categorie, prix (en FCFA), disponible.
 * Les catégories sont écrites en minuscules, sans espace (ex. « science-fiction »)
 * afin de pouvoir être utilisées telles quelles dans l'URL.
 */
$livres = [
    [
        'id'         => 1,
        'titre'      => 'Une si longue lettre',
        'auteur'     => 'Mariama Bâ',
        'annee'      => 1979,
        'categorie'  => 'roman',
        'prix'       => 4500,
        'disponible' => true,
    ],
    [
        'id'         => 2,
        'titre'      => "L'Enfant noir",
        'auteur'     => 'Camara Laye',
        'annee'      => 1953,
        'categorie'  => 'roman',
        'prix'       => 4000,
        'disponible' => false,
    ],
    [
        'id'         => 3,
        'titre'      => 'Le Petit Prince',
        'auteur'     => 'Antoine de Saint-Exupéry',
        'annee'      => 1943,
        'categorie'  => 'jeunesse',
        'prix'       => 3500,
        'disponible' => true,
    ],
    [
        'id'         => 4,
        'titre'      => 'Clean Code',
        'auteur'     => 'Robert C. Martin',
        'annee'      => 2008,
        'categorie'  => 'informatique',
        'prix'       => 28000,
        'disponible' => true,
    ],
    [
        'id'         => 5,
        'titre'      => 'Introduction à l\'algorithmique',
        'auteur'     => 'Thomas H. Cormen',
        'annee'      => 1990,
        'categorie'  => 'informatique',
        'prix'       => 35000,
        'disponible' => false,
    ],
    [
        'id'         => 6,
        'titre'      => 'Fondation',
        'auteur'     => 'Isaac Asimov',
        'annee'      => 1951,
        'categorie'  => 'science-fiction',
        'prix'       => 6000,
        'disponible' => true,
    ],
    [
        'id'         => 7,
        'titre'      => 'Dune',
        'auteur'     => 'Frank Herbert',
        'annee'      => 1965,
        'categorie'  => 'science-fiction',
        'prix'       => 7500,
        'disponible' => true,
    ],
    [
        'id'         => 8,
        'titre'      => 'Sapiens : Une brève histoire de l\'humanité',
        'auteur'     => 'Yuval Noah Harari',
        'annee'      => 2011,
        'categorie'  => 'histoire',
        'prix'       => 9500,
        'disponible' => true,
    ],
    [
        'id'         => 9,
        'titre'      => 'Le monde s\'effondre',
        'auteur'     => 'Chinua Achebe',
        'annee'      => 1958,
        'categorie'  => 'roman',
        'prix'       => 5000,
        'disponible' => true,
    ],
    [
        'id'         => 10,
        'titre'      => 'Les Fleurs du mal',
        'auteur'     => 'Charles Baudelaire',
        'annee'      => 1857,
        'categorie'  => 'poesie',
        'prix'       => 3000,
        'disponible' => false,
    ],
];
