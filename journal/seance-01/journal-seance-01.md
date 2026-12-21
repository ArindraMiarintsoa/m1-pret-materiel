# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003575 |
| **Nom et prénom** | RAKOTOARISOA Miarintsoa Fitia Arindranjanahary |
| **Date** |21/12/20026 |
| **Durée réelle** |4h |
| **Dépôt public** | https://github.com/ArindraMiarintsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |Séance 1 : B Style.css |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20:15 | 1 |Completer liste.html, ajoute des autres equipements | | |
|20:25 | 2 |completer formualire.html en-tete ,navigation ,pieds de page ,main    | | |
|20:45 | 3 |amelioration navigation : Barre responsive avec marque, 2 liens, bouton de repli sur mobile, lien de la page courante visible par bootstrap  | voir quels sont les classes a utilises et ou les mettres|classes navbar, navbar-expand-lg, navbar-brand, navbar-nav et ms-auto pour structurer la navigation. Ajout de navbar-toggler et collapse navbar-collapse pour rendre le menu repliable sur mobile, puis de active pour identifier la page courante |
|22:45 | 3 |habiller avec Bootstrap termine |savoir les classes a utiliser |prompt et documentation bootstrap |
|23:30 | 4 |capture d ecran | | |
|23:50: | 5 |creer detail.html | | |
|00:20 | 6 |definir les couleur primaire de Bootstrap dans style.css | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : le meta viewport sert a indiquer au navigateur la zone d affichage de la page a l ecran de l appareil , utiliser pour le responsive design.
On separe thead et tbody pour structurer semantiquement un tableau html

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id sert a identifier de maniere unique pour css et js , name sert a identifier la donnée envoyée au serveur . Name servira a PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : 992 px , la classe navbar-expand-lg. 

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3 
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : a quoi sert class="navbar navbar-expand-lg bg-body-tertiary" et  class="navbar-nav ms-auto" ?
- **Réponse retenue** (résumé) : navbar	 : Applique la structure et le style d'une barre de navigation Bootstrap.
navbar-expand-lg : Affiche le menu déplié horizontalement à partir de 992 px. En dessous, il peut se replier si le mécanisme de repli est configuré.
bg-body-tertiary : Applique une couleur de fond secondaire et discrète, selon le thème Bootstrap
navbar-nav : Organise et adapte les liens à la barre de navigation.
ms-auto	: Applique une marge automatique au début de l'élément, repoussant les liens vers la droite dans une disposition horizontale.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : amelioration navigation par des classes bootstrap . 

### Échange n° 2

- **Partie / niveau** : 3
- **Essai seul avant le prompt** :
- **Prompt envoyé** : quelles sont les classes dans bootstrap utilise pour la mise en page 
- **Réponse retenue** : container : Conteneur centré dont la largeur maximale s'adapte à l'écran.
container-fluid : Conteneur occupant toute la largeur disponible
mt-3 : Marge supérieure
mb-3 : Marge inférieure
my-3 : Marges supérieure et inférieure
py-3: Espacement intérieur supérieur et inférieur
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : mise en page avec bootstrap


### Échange n° 3

- **Partie / niveau** : 3
- **Essai seul avant le prompt** :
- **Prompt envoyé** : donne moi le lien bootstrap ( documentation pour voir les classes a utilise pour affiché en pastille de couleur)
- **Réponse retenue** : Les classes Bootstrap à utiliser :
badge : Crée une étiquette
rounded-pill : Donne une forme arrondie.
text-bg-success: Fond vert
text-bg-danger	: Fond rouge
text-bg-warning	: Fond jaune-orangé
Documentation : Bootstrap — Badges.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : utilisation du component badge

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|Les deux champs de date superposé |Les deux champs étaient placés dans une seule colonne col-md-6, sans conteneur row |Création d'une row contenant deux colonnes distinctes col-md-6 |Respecter la structure du Grid System Bootstrap|
|La liste déroulante n'occupait pas toute la largeu |Absence de la classe Bootstrap adaptée |Ajout de form-select sur la balise select |Utiliser les classes adaptées à chaque type de champ|

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :B
- **Démarche suivie** : mettre les variables css de bootstrap dans style.css avec les 2 couleurs 
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : modfications insuffisante , pour personaliser, car les variables sont assez globale 


---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : en-tete de page 
> main : contenu principal
> nav : zone de navigation
> footer : pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> permet de relier le label à son champ et de sélectionner le champ en cliquant sur le label

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

>En 500 px l’élément occupe toute la largeur et en 900 px l’élément occupe la moitié de la largeur

**4. Différence entre `container` et `container-fluid`**

>container centre le contenu et limite sa largeur et container-fluid : occupe toute la largeur disponible.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> style.css

**6. Intérêt et coût d'un framework CSS**

>gagner du temps , ca alourdit la page 

---

## 7. Bilan

- **Une notion maintenant claire** : structure d une page html ,grille Bootstrap 
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 25
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☒ |
| Tests responsive | ☐ | ☐ | ☐ | ☒ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
