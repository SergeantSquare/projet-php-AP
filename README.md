# Documentation du projet — Application GED (PHP)

## a) Documentation des fonctions fournies

### 1. `lire()`
* **Finalité :** Servir de moteur de lecture et d'analyse (*parser*) pour convertir le fichier texte brut en une structure de données PHP exploitable par le reste de l'application.
* **Paramètres :** Aucun
* **Fonctionnement :** Vérifie l'existence du fichier `data/ressources.txt`. S'il est absent, le script s'arrête (`exit`). Lit le fichier ligne par ligne (`file()`). Parcourt les lignes, valide la syntaxe `clé:"valeur"` avec une regex (`preg_match`), et gère la reconstruction des valeurs multilignes jusqu'au guillemet fermant `"`. Sépare chaque document lorsqu'une ligne vide est rencontrée.
* **Valeur de retour :** `array` — Tableau multidimensionnel contenant l'ensemble des documents sous forme de tableaux associatifs.

### 2. `ecrire(array $documents)`
* **Finalité :** Assurer la persistance des données en convertissant l'état actuel des documents PHP au format texte structuré avant sauvegarde physique dans le fichier.
* **Paramètres :** `$documents` (`array`) : Le tableau de tous les documents à enregistrer.
* **Fonctionnement :** Parcourt chaque document et chaque paire clé/valeur. Normalise les retours à la ligne en format Unix (`\n`). Reconstruit la chaîne globale en insérant une ligne vide entre chaque document. Écrase le fichier `data/ressources.txt` avec le nouveau contenu via `file_put_contents()`.
* **Valeur de retour :** `void` (Aucun retour).

### 3. `getDocumentById($id)`
* **Finalité :** Permettre l'accès direct et rapide à un document précis (par exemple pour afficher sa fiche détaillée ou remplir un formulaire d'édition).
* **Paramètres :** `$id` (`int|string`) : L'identifiant unique du document à retrouver.
* **Fonctionnement :** Lit l'ensemble de la base via `lire()`. Parcourt la liste à la recherche d'un document dont la clé `'id'` correspond à `$id`. Renvoie immédiatement le document s'il est trouvé.
* **Valeur de retour :** `array|null` — Le tableau associatif du document trouvé, ou `null` si aucun document ne porte cet ID.

### 4. `ajouter(array $document)`
* **Finalité :** Créer une nouvelle ressource dans la GED en lui garantissant un identifiant unique (auto-incrémenté) et en sauvegardant directement le changement.
* **Paramètres :** `$document` (`array`) : Tableau associatif contenant les données de la nouvelle ressource (sans l'ID).
* **Fonctionnement :** Lit les documents existants via `lire()`. Calcule le plus grand ID existant et ajoute 1 (ou attribue 1 si la base est vide). Place la clé `'id'` en première position dans le tableau du document. Ajoute la ressource à la liste et réécrit le fichier avec `ecrire()`.
* **Valeur de retour :** `int` — Le nouvel identifiant attribué.

### 5. `modifier($id, array $document)`
* **Finalité :** Mettre à jour partiellement ou totalement les champs d'un document existant tout en préservant l'intégrité de son identifiant unique.
* **Paramètres :**
  * `$id` (`int|string`) : L'identifiant du document à mettre à jour.
  * `$document` (`array`) : Tableau associatif contenant les champs à modifier avec leurs nouvelles valeurs.
* **Fonctionnement :** Charge la liste des documents via `lire()`. Parcourt la liste par référence (`&$doc`) et recherche l'ID correspondant. Applique les modifications champ par champ en bloquant toute tentative de modifier la clé `'id'`. Garantit que l'ID reste en première position du tableau associatif. Réécrit le fichier via `ecrire()` si une modification a eu lieu.
* **Valeur de retour :** `bool` — `true` si le document a été trouvé et modifié, `false` sinon.

### 6. `supprimer($id)`
* **Finalité :** Retirer une ressource de la base et effectuer un nettoyage sur le serveur en supprimant les éventuels fichiers physiques qui y étaient associés (ex. documents joints).
* **Paramètres :** `$id` (`int|string`) : L'identifiant du document à supprimer.
* **Fonctionnement :** Charge la liste des documents via `lire()`. Identifie le document correspondant à l'ID. Si la clé `'fichier'` existe et n'est pas vide, supprime le fichier physique stocké dans le dossier `uploads/` via `unlink()`. Reconstruit la liste sans le document concerné et réécrit le fichier texte via `ecrire()`.
* **Valeur de retour :** `bool` — `true` si un document a été supprimé, `false` sinon.

### 7. `normaliser(string $texte)`
* **Finalité :** Préparer des chaînes de caractères pour les moteurs de recherche ou les filtres afin de rendre les comparaisons insensibles à la casse, aux accents et aux espaces superflus.
* **Paramètres :** `$texte` (`string`) : La chaîne brute à nettoyer.
* **Fonctionnement :** Supprime les espaces inutiles (`trim`) et passe le texte en minuscules (`mb_strtolower`). Retire l'intégralité des accents (via la classe `Normalizer` et une regex Unicode si l'extension `intl` est disponible, ou via une table de remplacement `strtr` en mode fallback).
* **Valeur de retour :** `string` — La chaîne nettoyée, en minuscules et sans accents.

---

## b) Choix ergonomiques et techniques

* **Mise en page avec `display: flex` :** Choix d'une mise en page en `display: flex` pour apporter un peu de dynamisme à l'interface sans avoir à mettre en place de *responsive design*.
* **Code couleur des boutons d'action :** Association du vert au bouton **ajouter**, du rouge à **supprimer**, de l'orange à **modifier** et du bleu à **voir**.

---

## c) Liste des tests réalisés et résultats

| Ajout d'une ressource avec un/des champs vides | Rejet de l'enregistrement et affichage des erreurs de validation | Renvoie des erreurs du type : « *Le type de ressource est invalide.* » / « *Le titre ne peut pas être vide.* » |
| Ajout d'une ressource valide | Création de la fiche avec un nouvel ID auto-incrémenté | Ressource enregistrée dans `data/ressources.txt` |
| Modification d'une ressource existante | Mise à jour des champs modifiés sans altérer l'ID | La modification d'une ressource se fait bien sans altérer l'ID attribué |
| Suppression d'une ressource avec fichier joint | Retrait de la fiche et suppression physique dans `uploads/` | Suppression d'une ressource fonctionnelle, elle n'est plus dans `data/ressources.txt` |
| Recherche avec majuscules et accents + ordre aléatoire des mots-clés | Retrouve les documents correspondants grâce à `normaliser()` |  |
| Recherche avec bouts de mots | Le filtre de mots-clés prend en compte des mots complets et non pas des bouts de mots | Une recherche avec `addr` ne fonctionne pas comme prévu |

---

## d) Usage de l'IA

L'IA a été utilisée pour **structurer et rédiger la documentation (`README.md`)** à partir de mes notes et de l'analyse de mes fonctions PHP.

L'IA a été également utilisée pour m'aider à **construire le filtre de mots-clés**.

---

## e) Retour du camarade testeur

Je n'ai fait tester mon code à personne. Cependant, j'ai eu des retours du professeur qui encadre ce projet.

---

## f) Difficultés rencontrées et solutions

* **Création du filtre de mots-clés :**
  * *Problème :* La recherche était au départ sensible aux majuscules, aux accents et aux espaces en trop, ce qui faisait manquer des résultats pertinents lorsqu'un utilisateur saisissait un mot-clé approximatif (ex. : *« resume »* ne trouvait pas *« Résumé »*). Il fallait aussi gérer la recherche sur plusieurs champs sans alourdir le code.
  * *Solution :* Utilisation de la fonction `normaliser()` (qui applique `trim`, `mb_strtolower` et supprime les accents via `Normalizer` ou `strtr` en secours) autant sur le mot-clé saisi par l'utilisateur que sur les champs de chaque document avant de les comparer.

* **Récupération de l'ID pour la modification d'une ressource :**
  * *Problème :* Lors de la bascule du formulaire en mode édition, il fallait transmettre correctement l'identifiant unique de la ressource sélectionnée, pré-remplir les champs avec ses données existantes, et surtout éviter que l'ID ne soit perdu ou écrasé à la validation du formulaire.
  * *Solution :* Récupération de l'ID passé en paramètre (ex. dans l'URL et un champ caché `hidden`) pour charger la fiche correspondante.
