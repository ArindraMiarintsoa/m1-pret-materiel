# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU003575|
| **Nom et prénom** |RAKOTOARISOA Miarintsoa Fitia Arindranjanahary |
| **Date** |22/12/2026|
| **Durée réelle** |4h|
| **Dépôt public** |https://github.com/ArindraMiarintsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |9fcc91a - Seance 2 : finalisation journal |
| **Système et version de PHP** |Windows 11, PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|15:40 | 1 |Completion du schema.sql| | |
|15:45 | 1 |Completion init.php et db.php|savoir les commandes pour faire executer une requete|prompt pour savoir utiliser fetchcolumn |
|16:30 | 2 |Completion liste.php | | |
|19:45 | 3 |formulaire.php  | | |
|20:30 | 4 |detail.php | | |
|20:40 | 5 |inc: header et footer| | |
|21:00 | 6 |experience injection sql et faille XSS | | |
|21:20 | 7 |Tableau de bord index.php | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : premiere execution cree les tables et donnees , la deuxieme execution supprime d abord les tables existante avant de les recreer avec les donnees . PDO::ERRMODE_EXCEPTION permet de faire une exception s il y a erreur SQL . le fichier .sqlite n est pas versionee car il est exclu du git par le fichier .gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :Pas de difference , pour que l id dans l url est bien int

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection, F5 actualise seulement la liste. Sans redirection, le navigateur demande de renvoyer le formulaire

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 43 lignes (header + footer ), include continue l'exécution si le fichier manque, alors que require l'arrete, c est fragile quand une variable est oubliée ou mal nommée

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : comportement : une alerte « XSS » s'affiche, car le navigateur exécute le code JavaScript saisi au lieu de l'afficher comme du texte, Non, les requêtes préparées protègent contre les injections SQL et l'échappement HTML contre les XSS

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |Les messages d'erreur s'affichent |Oui |
| E-mail invalide |Un message d'erreur s'affiche |Oui |
| Retour antérieur à la sortie |	Un message d'erreur s'affiche |Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié |modifié	Le prêt est enregistre et l'etat passe prete |Oui |
| Actualisation (F5) après enregistrement |La liste s'actualise sans renvoyer le formulaire |Oui|
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |Un message d'erreur s'affiche et le pret n'est pas enregistre | oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation = '" . $q . "'";
- **Recherche normale** (valeur saisie et résultat) : Vidéoprojecteur. Seul le vidéoprojecteur s'affiche .
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE designation = '' OR '1'='1' , tous les équipements s'affichent car la condition 1 = 1 est vraie 
- **Correction appliquée** (copiez la ligne de code) :
$sql = $pdo->prepare("SELECT * FROM equipements WHERE designation = :q");
$sql->execute(['q' => $q]);
- **Résultat après correction** : Aucun équipement ne s'affiche

### Expérience B : faille XSS

- **Ligne de code sans échappement** :<?= $pret['emprunteur'] ?>
- **Valeur enregistrée** :<script>alert('XSS')</script>
- **Comportement observé dans la page** :Une alerte « XSS » s'affiche
- **Explication** :Le navigateur interprète et exécute le code JavaScript
- **Correction appliquée et résultat** :Ajout de <?= e($pret['emprunteur']) ?> , le code s'affiche comme du texte sans être exécuté

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : normalement que vient apres not null d une script sql
- **Réponse retenue** (résumé) : - UNIQUE : interdit les doublons.
- DEFAULT : définit une valeur par défaut.
- CHECK : impose une condition.
- REFERENCES : définit une clé étrangère
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) : savoir les syntaxe possible apres not null dans une script sql. 

### Échange n° 2

- **Partie / niveau** : 1
- **Essai seul avant le prompt** :
- **Prompt envoyé** : que veut dire les attributs ATTR_ERRMODE et ATTR_DEFAULT_FETCH_MODE 
- **Réponse retenue** : PDO::ATTR_ERRMODE	Définit la manière de gérer les erreurs SQL.
PDO::ATTR_DEFAULT_FETCH_MODE	Définit le format de récupération des données.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : savoir les attributs de pdo


### Échange n° 3

- **Partie / niveau** : 1
- **Essai seul avant le prompt** :
- **Prompt envoyé** : comment  lire et execuer le script dans init.php
- **Réponse retenue** : $sql = file_get_contents(__DIR__ . '/schema.sql'); , $pdo->exec($sql);
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : connaissance du commande exec


### Échange n° 4

- **Partie / niveau** : 1
- **Essai seul avant le prompt** :
- **Prompt envoyé** : comment executer une requete sql par pdo et quelles sont les diferences entre les fetch , fetchall , fecht,...
- **Réponse retenue** : $nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
- fetch() récupère une ligne sous forme de tableau.
- fetchColumn() récupère directement une seule valeur
- fetchAll() Toutes les lignes restantes
- **Réponse rejetée ou modifiée** : $stmt = $pdo->query('SELECT * FROM equipements');
$equipements = $stmt->fetchAll();
- **Vérification effectuée** :
- **Apprentissage** : faire et executer une requete 

### Échange n° 5

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : comment utiliser get pour revcevoir une donnee id int venant un autre page 
- **Réponse retenue** : $id = (int) ($_GET['id'] ?? 0);
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : utilisation du methode get 

### Échange n° 6

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : comment verifier que c est bien inserer dans la base sqlite
- **Réponse retenue** : php -r "require 'inc/db.php'; print_r(connecter()->query('SELECT * FROM prets')->fetchAll());"
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : select dans la base sqllite

### Échange n° 7

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : comment faire une transaction avec pdo
- **Réponse retenue** : beginTransaction()	Démarre la transaction
commit()	Valide définitivement les opérations
rollBack()	Annule les opérations
- try : tente d'exécuter les opérations.
- catch : intercepte une éventuelle exception SQL.
- commit() : est atteint uniquement si les deux requêtes réussissent.
- rollBack() : annule les modifications si une requête échoue.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : transaction avec pdo


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|PDOException: SQLSTATE[HY000]: General error: 25 column index out of range (formulaire.php, ligne 23) |7 valeurs pour 6 parametres SQL |Suppression du null en trop |Verifier le nombre de parametres |
|PHP Parse error: Unclosed '(' in Command line code on line 1|Mauvaise gestion des guillemets dans PowerShell|Correction des guillemets|Verifier la syntaxe de la commande|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : requête SQL avec COUNT(*) et GROUP BY
- **Résultat** (captures dans `journal/seance-02/captures/`) :nombre d'équipements pour chaque état
- **Limites constatées** :états qui ne contiennent aucun équipement ne sont pas affichés

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET sert a recuperer des donnee (ex: rechercher un equipement). POST sert a envoyer des donnees (ex: enregistrer un pret)

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requete prepare permet de separer les donnees du code SQL pour eviter les injections SQL

**3. Rôle de `htmlspecialchars`, et faille évitée**

>htmlspecialchars transforme les caracteres speciaux HTML pour eviter les failles XSS lors de l'affichage

**4. Pourquoi rediriger après un POST réussi ?**

>pour eviter de renvoyer le formulaire lors de l'actualisation de la page

**5. Différence entre `include` et `require`**

>include continue l'execution si le fichier est introuvable, alors que require l'arrete

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>le code PHP, SQL et HTML est dans un meme fichier ,repetition des codes dans les fichiers (appel connecter()) 

---

## 9. Bilan

- **Une notion maintenant claire** : injection sql et faille XSS
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.Le code PHP, SQL et HTML est melange dans les memes fichiers
  2.requetes SQL se repetent dans plusieurs pages
  3.gestion des erreurs est faite separement dans chaque page.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
