# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                                                                                                      |
| :----------------------- | :------------------------------------------------------------------------------------------------------------------- |
| **Numéro ETU**           | ETU002604                                                                                                            |
| **Nom et prénom**        | Rasolonjatovo Andriamiafara David                                                                                    |
| **Date**                 | 21/12/2026                                                                                                           |
| **Durée réelle**         |                                                                                                                      |
| **Dépôt public**         | [github.com/Davekun017/m1-pret-materiel-ETU002604.git](https://github.com/Davekun017/m1-pret-materiel-ETU002604.git) |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`                                                                             |
| **Dernier commit**       | **Partie 2 : le formulaire de prêt**                                                                                 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1   | 2     | 3     | 4   |
| :-------------------------------- | :-- | :---- | :---- | :-- |
| Structure d'une page HTML         | ☐   | ☐     | **☒** | ☐   |
| Formulaire HTML                   | ☐   | ☐     | **☒** | ☐   |
| CSS (sélecteurs, boîte, priorité) | ☐   | **☒** | ☐     | ☐   |
| Grille Bootstrap                  | ☐   | **☒** | ☐     | ☐   |
| Tests responsive                  | ☐   | **☒** | ☐     | ☐   |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                      | Difficulté rencontrée                                   | Solution trouvée                                                                  |
| :---- | :----- | :----------------------------------------------------------------------------------------------------- | :------------------------------------------------------ | :-------------------------------------------------------------------------------- |
| 18:40 | 1      | **Squelette liste.html complété (14 trous), 4 équipements saisis, validateur FreeFormatter passé**     |                                                         |                                                                                   |
| 19:00 | 2      | **Squelette formulaire.html complété (4 trous), 4 équipements saisis, validateur FreeFormatter passé** |                                                         |                                                                                   |
| 19:20 | 3      | Habiller avec Bootstrap les éléments dans le cahier des charges                                        | - La marque de lien de navigation active n'apparait pas | - Il fallait utiliser `<nav class="nav nav-tabs">` au lieu de `<nav class="nav">` |
|       | 4      |                                                                                                        |                                                         |                                                                                   |
|       | 5      |                                                                                                        |                                                         |                                                                                   |
|       | 6      |                                                                                                        |                                                         |                                                                                   |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert à adapter l'affichage d'une page web sur n'importe quelle taille d'écran.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : 'id' sert d'identifiant unique d'une balise HTML tandis que 'name' designe le nom à utiliser pour récupérer la valeur siasie lors de la soumission d'un formulaire ou encore de séléctionner une balise spécifique pour le CSS

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se replie à 768 px et la classe responsable est 'd-md-non'

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 1-3 min, j'ai déplacé 'active' et `aria-current="page"` en parcourant sur chaque menu pour vérifier mais aucun changement
- **Prompt envoyé** : J'ai marqué 'Nouveau prêt' comme onglet actif dans le code HTML pourtant ce n'est pas visible dans la page. Quelle est la cause?
- **Réponse retenue** (résumé) : `<nav class="nav">` étant la balise de navigation de base de Bootstrap 5.3 n'a pas aucun style particulier aux liens active. Il fallait utiliser `<nav class="nav nav-tabs">` à la place qui a un style pour le lien actif
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : Essayer des variations de code pour étudier le comportement de la page

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

_(Dupliquez le bloc autant de fois que nécessaire.)_

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :------------------ | :------------ | :--------- | :--------------- |
|                     |               |            |                  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                   | Bootstrap | Tailwind |
| :---------------------------------------- | :-------- | :------- |
| Nombre de classes sur la page liste       |           |          |
| Lisibilité du HTML                        |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation               |           |          |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

**4\. Différence entre `container` et `container-fluid`**

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

**6\. Intérêt et coût d'un framework CSS**

---

## 7\. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence                        | 1   | 2   | 3   | 4   |
| :-------------------------------- | :-- | :-- | :-- | :-- |
| Structure d'une page HTML         | ☐   | ☐   | ☐   | ☐   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | ☐   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☐   | ☐   |
| Grille Bootstrap                  | ☐   | ☐   | ☐   | ☐   |
| Tests responsive                  | ☐   | ☐   | ☐   | ☐   |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
