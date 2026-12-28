# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003575 |
| **Nom et prénom** |RAKOTOARISOA Miarintsoa Fitia Arindranjanahary  |
| **Date** | 28/12/26 |
| **Durée réelle** |3h30 |
| **Dépôt public** | https://github.com/ArindraMiarintsoa/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | Seance 4 : finalisation journal|
| **Système et version de PHP** |Windows 11, PHP 8.3.38   |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20:15 | 1 |Creation : Database.php, connexion PDO/SQLite, du modele equipement, ecriture des methodes trouver(), tous(), disponibles(), estDisponible() et decompte() | | |
|20:40 | 2 |	mise en place du chargeur automatique de classes (autoload.php) et adaptation du point d’entrée public/index.php | | |
|21:58 | 3 |Creation de Request, Controller, Router , des 3 controleurs (Accueil, Equipement, Pret)| noms de vues passes a vue() ne correspondaient pas aux fichiers reels, regex {id} acceptait du texte non numerique, redirections ne pointaient pas vers la bonne page apres un pret ou un retour | correction des appels a vue() (suppression des prefixes), regex changee en \d+ dans Router.php, Pret::rendre() renvoie maintenant l'id de l'equipement pour construire la redirection |
|23:05 | 4 | Ecriture de tests/modeles.php | | |
|23:24 | 5 | Ajout de la regle des 14 jours maximum dans Pret::valider(), grep (Database, echo/html, $_GET/$_POST) et verification des codes HTTP des routes | | |
|23:40 | 6 |Defi B prêts en retard| | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static permet d'appeler une méthode sans créer d'objet, connexion est conservée pour éviter de la recréer à chaque appel, self:: accède aux éléments de la classe, tandis que $this-> accède aux éléments d'un objet

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : quand il rencontre une classe qui n’a pas encore été chargée , le fichier ne sera pas trouvé et PHP ne pourra pas charger la classe

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : le router l'appelle depuis l'exterieur de Controller, il n'en est pas une sous-classe ,donc erreur() doit etre public pour que le router y ait acces . la validation devient testable sans navigateur, reutilisable par d'autres controleurs, et le controleur reste court

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : tout ce qui depend d'une vraie requete HTTP reste impossible a tester ,  routage (404/405), la lecture de l'URL et de $_GET/$_POST, les redirections, et le rendu HTML des views

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : app/Models/Pret.php, seance 2, on a du modifier formulaire.php, ou le code est mele avec le HTML et le SQL, ici un seul endroit a changer

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies |11 ecrites, 11 reussies |oui |
| `grep -rn "Database" app/Controllers app/Views` |rien |oui |
| `grep -rnE "echo <html<div" app/Models` |rien |oui |
| `grep -rnE "\$_GET\$_POST" app/Models app/Views` |rien |oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) |tous les codes obtenus (200, 404, 405, 302) correspondent |oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  regle ajoutee dans Pret::valider(), un seul fichier modifie (app/Models/Pret.php)
- **Même modification dans la séance 2 : fichiers concernés** : fichiers concernes : formulaire.php (validation melangee avec le HTML et le SQL de la page)
- **Conclusion sur la séparation des responsabilités** :  separer modele/vue/controleur permet de changer une regle de gestion a un seul endroit, sans toucher au HTML ni aux routes

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  1 / guidé 
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Comment ecrire une requete SQL permettant de rechercher un enregistrement a partir d’un mot ou d’une partie d’un texte, sans devoir saisir le texte complet ?
- **Réponse retenue (résumé)** : Utiliser LIKE avec les caractères % pour effectuer une recherche partielle 
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test requete 
- **Apprentissage (une phrase, avec vos mots)** : utilisation de LIKE et % pour rechercher un texte

### Échange n° 2

- **Partie / niveau** : 3 / 2
- **Essai seul avant le prompt (durée, résultat)** : /equipements/abc affichait quand meme une page au lieu d'un 404
- **Prompt envoyé** : le routeur transforme {id} en (?P<id>[^/]+), qui capture n'importe quel texte. Comment limiter cette capture aux chiffres uniquement ?
- **Réponse retenue (résumé)** : remplacer [^/]+ par \d+ dans le preg_replace du routeur
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : test de /equipements/abc, /equipements/3, /equipements/999 avec curl pour verifier les codes 404/200/404
- **Apprentissage (une phrase, avec vos mots)** : regex


### Échange n° 3

- **Partie / niveau** : 5 / 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : comment avoir la duree entre 2 date 
- **Réponse retenue (résumé)** : $sortie->diff($retour)
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : fonction diff

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** :ajout de Pret::enRetard() dans le modele , ajout route GET /prets/retards, de la methode retards() dans PretController, et de la vue retards.php
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : le calcul du retard se base sur la date du serveur pas sur un fuseau horaire precis , pas de pagination ,   pas de tri 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> modele : gere les donnees et les regles metier , vue : affiche les informations , controleur : reçoit les requetes, appelle les modeles et transmet les donnees aux vues 

**2. Deux règles de dépendance entre modèle, vue et contrôleur** 

> Le modele ne depend pas de la vue et la vue ne communique pas directement avec la base de donnees

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> permet de charger une classe sans écrire manuellement un require à chaque utilisation , il associe le nom de la classe à son chemin de fichier

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Pour verifier directement que les methodes et les regles métier fonctionnent correctement, sans être perturbé par les problèmes d'affichage 

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Static : appartient a la classe et s'appelle sans creer d'objet ex : Equipement::tous() , Instance : appartient e un objet et necessite de creer une instance pour etre appelee, ex : $request->get('equipement_id')

**6. Deux limites de ce MVC fait maison**

> Il ne possède pas toutes les fonctionnalite et protections d'un framework pro , gérer soi-même  la validation, la securite et les erreurs ,...

---

## 9. Bilan

- **Une notion maintenant claire** : MVC
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1.Le routeur fait a la main (Router.php) - les frameworks PHP ont deja un routeur tout fait
  2.La lecture de la requete (Request.php) - lire l'URL, $_GET, $_POST a la main, alors que des bibliotheques font deja ca
  3.L'autoload des classes (autoload.php) - Composer fournit un autoload tout fait, pas besoin de l'ecrire soi meme
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
