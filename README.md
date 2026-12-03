# Médiathèque IPNET — Catalogue dynamique (TP1 PHP)

Mini-site en PHP 8+ (sans framework, sans base de données) qui affiche le catalogue de livres de la médiathèque IPNET.
Projet réalisé dans le cadre de l'UE **IT 231 – Développement Web I** (Licence, Semestre 3, année 2026-2027).

## Description

Les livres sont stockés dans un tableau associatif PHP (`data/livres.php`). Les pages génèrent du HTML dynamique à partir de ce tableau : accueil, catalogue avec filtrage par catégorie, détail d'un livre et page « À propos ».

## Prérequis

- PHP **8.0 ou supérieur** (testé avec PHP 8.3)
- Un serveur local : XAMPP, WAMP, MAMP **ou** le serveur intégré de PHP

Vérifier la version de PHP :

```bash
php -v
```

## Installation et lancement

### Option 1 — Serveur intégré de PHP (le plus simple)

```bash
git clone <url-du-depot> mediatheque-mp1
cd mediatheque-mp1
php -S localhost:8000
```

Puis ouvrir <http://localhost:8000> dans le navigateur.

### Option 2 — XAMPP / WAMP / MAMP

1. Copier le dossier `mediatheque-mp1` dans `htdocs` (XAMPP/MAMP) ou `www` (WAMP).
2. Démarrer Apache.
3. Ouvrir <http://localhost/mediatheque-mp1/>.

## Structure du projet

```
mediatheque-mp1/
├── index.php          # Accueil
├── catalogue.php      # Liste + filtrage par catégorie
├── detail.php         # Détail d'un livre (?id=)
├── apropos.php        # Page « À propos »
├── includes/
│   ├── header.php     # En-tête + menu
│   ├── footer.php     # Pied de page
│   └── fonctions.php  # Fonctions utilitaires
├── data/
│   └── livres.php     # Tableau $livres (10 livres)
├── css/
│   └── style.css
└── README.md
```

## Fonctionnalités réalisées

- [x] **Accueil** : message de bienvenue, lien vers le catalogue, nombre de livres disponibles (calculé en PHP).
- [x] **Catalogue** : tous les livres sous forme de cartes (titre, auteur, année, catégorie, prix, disponibilité) + nombre de livres affichés.
- [x] **Filtrage par catégorie** via `catalogue.php?categorie=roman`, avec vérification de la validité du paramètre, message si la catégorie n'existe pas et lien de retour à l'affichage complet.
- [x] **Détail d'un livre** via `detail.php?id=3`, avec vérification de l'identifiant et message d'erreur propre (absent, invalide ou inexistant).
- [x] **À propos** : présentation statique + date du jour via la fonction `dateDuJour()`.
- [x] **Sécurité de base** : toutes les données affichées passent par `htmlspecialchars()` (via le raccourci `e()`), paramètres GET validés.
- [x] Structure en plusieurs fichiers avec `require`.

### Fonctions de `includes/fonctions.php`

| Fonction | Rôle |
|---|---|
| `afficherLivre(array $livre): string` | Génère le HTML d'une carte de livre |
| `filtrerParCategorie(array $livres, string $categorie): array` | Filtre les livres par catégorie |
| `trouverLivreParId(array $livres, int $id): ?array` | Retrouve un livre par son id (ou `null`) |
| `compterLivresDisponibles(array $livres): int` | Compte les livres disponibles |

Fonctions complémentaires : `e()`, `libelleCategorie()`, `formaterPrix()`, `badgeDisponibilite()`, `listerCategories()`, `dateDuJour()`.

## Auteur

AHODOU Ornella — Filière: GL — IPNET Institute of Technology
