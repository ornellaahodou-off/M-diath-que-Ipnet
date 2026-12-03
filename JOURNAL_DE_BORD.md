# Journal de bord — TP1 PHP : Médiathèque IPNET

**Étudiante :**AHODOU Ornella — **Filière :** GL — **UE :** IT 231 Développement Web I

## Difficultés rencontrées et solutions apportées

| Difficulté | Solution |
|---|---|
| Passer d'un site HTML statique à des pages générées par PHP : savoir où mettre la logique et où mettre l'affichage. | Séparer les données (`data/livres.php`), la logique (`includes/fonctions.php`) et la présentation (`header.php`, `footer.php`, pages). |
| Répéter l'en-tête et le pied de page sur chaque page. | Utiliser `require` pour inclure `header.php` et `footer.php`, avec des variables (`$titrePage`, `$pageActive`) définies avant l'inclusion. |
| Valider les paramètres d'URL (`?categorie=`, `?id=`) : un utilisateur peut taper n'importe quoi. | Pour `id`, utiliser `filter_var(..., FILTER_VALIDATE_INT)` puis `trouverLivreParId()` ; pour `categorie`, comparer à la liste des catégories existantes. Dans les deux cas, afficher un message d'erreur clair au lieu d'une erreur PHP. |
| Afficher correctement les apostrophes et caractères spéciaux (ex. « L'Enfant noir »). | Passer toutes les sorties par `htmlspecialchars()` avec `ENT_QUOTES` et `UTF-8`, regroupé dans la fonction `e()`. |
| Afficher la date en français sans l'extension `intl`. | Écrire `dateDuJour()` avec des tableaux de noms de jours et de mois. |

## Ce que j'ai appris

- Installer et lancer un serveur PHP local (`php -S localhost:8000`).
- Utiliser les tableaux associatifs, les boucles `foreach`, les conditions et les fonctions typées (PHP 8).
- Structurer un mini-site avec `require` et générer du HTML dynamique.
- Ne jamais faire confiance aux données reçues (`$_GET`) : toujours les valider et échapper l'affichage pour éviter les failles XSS.
- Utiliser Git pour suivre l'avancement du projet avec des commits réguliers.
