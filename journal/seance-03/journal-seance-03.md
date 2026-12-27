# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |ET003575 |
| **Nom et prénom** | RAKOTOARISOA Miarintsoa Fitia Arindranjahary|
| **Date** |27/12/2026|
| **Durée réelle** | 3h|
| **Dépôt public** |https://github.com/ArindraMiarintsoa/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 08bbc7a Seance 3 : journal auto evaluation |
| **Système et version de PHP** | Windows 11, PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|18:38 | 1 |	Creation du point d'entree unique, creation de la fonction chemin_courant(), declaration des constantes, modification de la connexion PDO | | |
|20:40 | 2 |	Creation de la table des routes, implementation du routeur, creation des actions provisoires, modification du point d'entree, test des routes |Comprendre la transmission des parametres aux actions |Utilisation de preg_match(), array_shift() et de l'operateur ... |
|21:00 | 3 |Migration des anciennes pages, separation de la logique et des affichages, creation des actions et des gabarits, adaptation des liens, ajout du retour de pret, modification de init.php, test des fonctionnalites |Comprendre comment transmettre les donnees aux gabarits |Utilisation de la fonction vue() et de extract() |
|21:40 | 4 |	Test des routes avec curl, verification des codes HTTP, comparaison des resultats avec les codes attendus | | |
|21:50 | 5 |Deplacement temporaire de la base dans public/, modification de DB_FILE, test de l'accessibilite des fichiers, remise en place de la base, restauration de la configuration | | |
|22:00 | 6 |Demarrage de la session, ajout des messages de confirmation, affichage des messages dans le layout, test apres enregistrement et retour d'un pret | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim(), les deux chemins sont different, apres rtrim(), ils deviennent identiques, car la barre finale est supprimee

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : Il permet de transmettre les elements d'un tableau comme arguments individuels a une fonction , Le code 404 indique que le chemin n'existe pas, tandis que le code 405 indique que le chemin existe mais que la methode HTTP utilisee n'est pas autorisee

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier index.php , Chaque ancienne page contenait la connexion a la base de donnees, l'inclusion de l'en-tete et du pied de page

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, les mots de passe et les bases de donnees doivent rester en dehors du dossier public afin d'empecher leur acces direct depuis le navigateur

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` |200 OK |oui |
| `GET /equipements/` |200 OK |oui |
| `GET /equipements/3?q=x` |200 OK |oui |
| `GET /equipements/999` |404 Not Found |oui |
| `GET /equipements/abc` |404 Not Found |oui |
| `POST /equipements` |	405 Method Not Allowed |oui |
| `GET /prets/3/retour` |	405 Method Not Allowed |oui |
| `POST /prets/3/retour` (prêt déjà rendu) |409 Conflict |oui |
| `GET /index.php` |	404 Not Found |oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite, code 200. Le fichier est directement telecharge
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : Code 404 pour les trois adresses
- **Explication du risque** :Un utilisateur peut telecharger la base de donnees et acceder aux informations qu'elle contient
- **Règle d'architecture retenue** :Les fichiers sensibles doivent etre places en dehors du dossier public pour empecher leur acces direct depuis le navigateur

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Niveau 1, guide
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** :Comment fonctionne une variable static en PHP et comment permet-elle d'eviter plusieurs connexions PDO pendant une meme requete ?
- **Réponse retenue (résumé)** : Une variable statique conserve sa valeur entre les appels à une fonction. La connexion est créée uniquement si cette variable vaut null
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de la fonction connecter() et verification de la condition de creation de la connexion
- **Apprentissage (une phrase, avec vos mots)** : reutiliser une même connexion PDO pendant une requête HTTP

### Échange n° 2

- **Partie / niveau** : Partie 3 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** :difficulte a separer la logique PHP de l'affichage HTML
- **Prompt envoyé** : Comment fonctionne la fonction vue() et comment transmettre les donnees aux gabarits ?
- **Réponse retenue (résumé)** : Utiliser extract() pour rendre les donnees accessibles sous forme de variables, ob_start() pour capturer l'affichage et ob_get_clean() pour recuperer le contenu avant de l'inserer dans le layout
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :  Test de l'affichage des pages, de l'enregistrement et du retour d'un pret
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment separer le traitement des donnees de leur affichage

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
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un point d'entree unique est un fichier qui traite toutes les requetes de l'application. Il evite la repetition du code dans plusieurs pages

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour empecher l'acces direct aux fichiers sensibles de l'application

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient le chemin demande et les eventuels parametres. On utilise parse_url() avec PHP_URL_PATH pour isoler le chemin

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> Une erreur 404 indique que la ressource est introuvable. Une erreur 405 indique que la methode HTTP n'est pas autorisee

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() commence a capturer l'affichage et ob_get_clean() recupere le contenu capture

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les fonctions sont globales et les requetes SQL sont directement ecrites dans les actions

---

## 9. Bilan

- **Une notion maintenant claire** : point d'entree unique et du routeur
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.requetes sql directement ecrite dans les actions
  2.fonctions globales
  3.certaines requetes SQL sont repetees dans plusieurs fonctions
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
