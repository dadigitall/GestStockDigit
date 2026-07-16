# Guide Utilisateur — GestStockDigit Pro v2.4

Plateforme de gestion des stocks et des ventes multi-entreprises, multi-magasins.

---

## Table des matières

1. [Présentation générale](#1-présentation-générale)
2. [Premiers pas](#2-premiers-pas)
3. [Produits et catégories](#3-produits-et-catégories)
4. [Unités et conversions](#4-unités-et-conversions)
5. [Fournisseurs](#5-fournisseurs)
6. [Clients](#6-clients)
7. [Magasins et entrepôts](#7-magasins-et-entrepôts)
8. [Stocks](#8-stocks)
9. [Mouvements de stock](#9-mouvements-de-stock)
10. [Transferts](#10-transferts)
11. [Inventaires](#11-inventaires)
12. [Pertes et casses](#12-pertes-et-casses)
13. [Ventes au détail (POS)](#13-ventes-au-détail-pos)
14. [Ventes en gros](#14-ventes-en-gros)
15. [Commandes clients](#15-commandes-clients)
16. [Devis](#16-devis)
17. [Factures](#17-factures)
18. [Bons de livraison](#18-bons-de-livraison)
19. [Retours clients](#19-retours-clients)
20. [Achats et approvisionnement](#20-achats-et-approvisionnement)
21. [Caisse](#21-caisse)
22. [Paiements](#22-paiements)
23. [Promotions et coupons](#23-promotions-et-coupons)
24. [Grilles de prix](#24-grilles-de-prix)
25. [Rapports et analyses](#25-rapports-et-analyses)
26. [Alertes](#26-alertes)
27. [Import et export de données](#27-import-et-export-de-données)
28. [Utilisateurs et rôles](#28-utilisateurs-et-rôles)
29. [Paramètres](#29-paramètres)
30. [Journal d'audit](#30-journal-daudit)
31. [API](#31-api)
32. [Annexes](#32-annexes)

---

## 1. Présentation générale

### 1.1 Qu'est-ce que GestStockDigit ?

GestStockDigit est une plateforme de gestion des stocks et des ventes conçue pour les PME et grandes distributions. Elle permet de gérer l'intégralité du cycle commercial : approvisionnement, stockage, vente, facturation et reporting.

### 1.2 Architecture

- **Multi-entreprises** : une instance peut gérer plusieurs sociétés indépendantes
- **Multi-magasins** : chaque entreprise peut avoir plusieurs points de vente et entrepôts
- **Multi-utilisateurs** : chaque utilisateur a un rôle et des permissions spécifiques
- **Cloud-ready** : accessible via navigateur web, responsive (mobile, tablette, desktop)

### 1.3 Technologies

| Composant | Technologie |
|-----------|------------|
| Backend | Laravel 13 / PHP 8.3 |
| Frontend | Livewire 3 / Tailwind CSS 3 |
| Base de données | MySQL / SQLite (dev) |
| Auth | Laravel Breeze + email verification |
| Permissions | Spatie Laravel Permission |
| API | Laravel Sanctum (tokens) |
| Export PDF | DomPDF |
| Facturation électronique | e-MECeF DGI Bénin |

---

## 2. Premiers pas

### 2.1 Connexion

1. Ouvrez votre navigateur (Chrome, Firefox, Edge, Safari récent)
2. Accédez à l'URL de votre instance
3. Saisissez votre **adresse email** et votre **mot de passe**
4. Cliquez sur **Se connecter**

Après 5 tentatives échouées, votre compte sera temporairement bloqué pendant quelques secondes.

### 2.2 Tableau de bord

Le tableau de bord est la première page après connexion. Il présente :

**KPIs principaux :**
- CA aujourd'hui, cette semaine, ce mois
- Bénéfice brut et taux de marge
- Nombre de ventes et panier moyen
- Valeur du stock et nombre de produits
- Taux de retour

**KPIs secondaires :**
- Factures impayées / en retard
- Dettes fournisseurs
- Commandes en attente
- Ruptures / Stock bas
- Taux de rupture
- Rotation du stock

**Graphiques et listes :**
- Évolution des ventes (14 jours)
- Ventes par magasin
- Top 10 produits (CA)
- Top 10 clients
- Top 10 fournisseurs
- Produits en rupture / stock bas
- Lots proches d'expiration
- Ventes par vendeur

Des **alertes** s'affichent en haut en cas de situation critique.

### 2.3 Navigation

Le menu latéral gauche donne accès à tous les modules :

```
Vue d'ensemble
Point de vente
Ventes en gros
Produits
Catégories
Stocks
Transferts
Caisses
Inventaires
Pertes et casses
Magasins
Entrepôts
Fournisseurs
Clients
Achats
Facturation
Devis
Bons de livraison
Modèles de documents
Commandes clients
Retours clients
Grilles de prix
Promotions
Coupons
Rapports
Import de données
Export de données
Alertes
Utilisateurs
Rôles & Permissions
Journal d'audit
--- Système ---
Entreprises
Unités
Paramètres
Support
```

### 2.4 Profil utilisateur

Cliquez sur votre nom en haut à droite pour :
- Modifier votre profil
- Changer votre mot de passe
- Vous déconnecter

---

## 3. Produits et catégories

### 3.1 Produits

**Accès :** Menu → Produits

Le module Produits permet de gérer l'ensemble des articles.

**Créer un produit :**
1. Cliquez sur **Nouveau produit**
2. Remplissez les informations :
   - **Nom** (obligatoire)
   - **Référence** (générée automatiquement ou saisie manuellement)
   - **Code-barres** (optionnel, pour scan)
   - **Marque, Famille**
   - **Catégorie**
   - **Fournisseur** (par défaut)
   - **Description**
   - **Image** (téléchargement)
3. Renseignez les prix :
   - Prix d'achat (utilisé pour le calcul du coût de revient)
   - Prix de vente (détail)
   - Prix de gros
   - Prix revendeur
   - Taxe (taux par défaut)
4. Indiquez les caractéristiques physiques (poids, volume, dimensions)
5. Activez le statut **stockable** si le produit est physique
6. Sauvegardez

**Modifier / consulter :** Cliquez sur un produit dans la liste.

**Rechercher :** Utilisez la barre de recherche (nom, référence, code-barres).

**Supprimer :** Un produit peut être supprimé, les mouvements passés sont conservés.

### 3.2 Variantes de produits

Dans le formulaire de création/édition d'un produit, l'onglet **Variantes** permet de créer des déclinaisons (taille, couleur, etc.) :
- Nom de la variante
- SKU / code-barres spécifique
- Prix spécifique
- Stock propre

### 3.3 Catégories

**Accès :** Menu → Catégories

Organisez vos produits par catégories hiérarchiques.

**Créer une catégorie :**
1. Saisissez le **nom**
2. Choisissez une **catégorie parente** (optionnel)
3. Sélectionnez une **couleur** (pour l'affichage)
4. Cliquez sur **Ajouter**

### 3.4 Lots et sérialisés

Pour les produits avec gestion de lots (alimentaire, pharmaceutique) :
- Activez **Gestion des lots** dans Paramètres → Fonctionnalités
- Activez **Suivi des lots** sur la fiche produit
- Lors des achats, saisissez le numéro de lot et la date d'expiration
- Pour les produits sérialisés, activez **Gestion des numéros de série**

---

## 4. Unités et conversions

**Accès :** Menu → Unités

Gérez les unités de mesure et leurs conversions.

**Unités disponibles :** Pièce, Kilogramme, Litre, Mètre, Boîte, Carton, Palette, Sachet, etc.

**Créer une unité :**
1. Saisissez le **nom**
2. Choisissez le **slug** (identifiant court)
3. Sélectionnez la **catégorie** (masse, volume, quantité, etc.)

**Règle de conversion :**
1. Depuis la liste, cliquez sur **Ajouter une conversion**
2. Sélectionnez l'unité source, l'unité cible et le taux
3. Exemple : 1 Carton = 12 Pièces

---

## 5. Fournisseurs

**Accès :** Menu → Fournisseurs

**Créer un fournisseur :**
1. Cliquez sur **Nouveau fournisseur**
2. Remplissez les informations :
   - **Raison sociale / Nom**
   - **Contact, Téléphone, Email**
   - **Adresse** complète
   - **Notes** (optionnel)
3. Sauvegardez

**Évaluation fournisseur :**
Dans la fiche détaillée, notez le fournisseur sur 5 points pour :
- Respect des délais
- Qualité des produits
- Taux de retour
- Relation commerciale
- Prix

**Dettes fournisseurs :** Le solde dû est affiché dans la liste et dans le tableau de bord.

---

## 6. Clients

**Accès :** Menu → Clients

**Créer un client :**
1. Cliquez sur **Nouveau client**
2. Remplissez les informations :
   - **Nom / Raison sociale**
   - **Contact, Téléphone, Email**
   - **Catégorie** (particulier, professionnel, grossiste)
   - **Adresse de livraison** et **adresse de facturation**
   - **Conditions commerciales** (délai de paiement, escompte)
   - **Plafond de crédit**
3. Sauvegardez

**Crédit client :**
- Le plafond de crédit limite le montant total que le client peut devoir
- Les ventes à crédit sont bloquées si le plafond est atteint
- Les échéances sont affichées dans le relevé de compte

**Relevé de compte :** Dans la fiche client, consultez l'historique des ventes, paiements et factures.

---

## 7. Magasins et entrepôts

**Accès :** Menu → Magasins / Entrepôts

### 7.1 Magasins (points de vente)

Les magasins sont des lieux de vente au détail. Types disponibles :
- **Boutique** : point de vente physique
- **Magasin** : surface de vente
- **Point de vente** : stand, kiosque

### 7.2 Entrepôts

Les entrepôts sont des lieux de stockage. Types disponibles :
- **Entrepôt** : stockage principal
- **Dépôt** : stockage secondaire / satellite

### 7.3 Créer un magasin / entrepôt

1. Cliquez sur **Nouveau**
2. Renseignez :
   - **Nom** et **Code**
   - **Type** (selon le module)
   - **Statut** (actif/inactif)
   - **Adresse** et **Contact**
   - **Responsable**
   - **Magasin parent** (pour la hiérarchie)
3. Configurez les **capacités** (stock, vente, caisse)
4. Sauvegardez

### 7.4 Emplacements (entrepôts)

Dans la vue détaillée d'un entrepôt, gérez les emplacements de stockage (allées, rayonnages, casiers) avec une hiérarchie parent/enfant.

---

## 8. Stocks

**Accès :** Menu → Stocks

Le module Stocks est le cœur de l'application. Il est organisé en 4 onglets :

### 8.1 Stock par magasin

Visualisez pour chaque produit :
- Le stock actuel par magasin/entrepôt
- Le stock minimum (alerte de réapprovisionnement)
- La valeur du stock (quantité × prix d'achat moyen pondéré)

**Filtres disponibles :** catégorie, magasin, statut (rupture, stock bas, disponible).

### 8.2 Mouvements

Liste chronologique de tous les mouvements de stock. Chaque mouvement enregistre :
- Type (entrée, sortie, transfert, ajustement, perte, retour)
- Quantité avant et après
- Produit, magasin
- Document de référence
- Utilisateur et date

### 8.3 Valorisation (CMP)

Calcule et affiche le Coût Moyen Pondéré (CMP) pour chaque produit stockable.

### 8.4 Alertes

Visualisez les alertes de stock :
- Produits en rupture (stock = 0)
- Stock bas (stock ≤ seuil minimum)
- Lots proches d'expiration

### 8.5 Ajustement manuel

Pour ajuster un stock (après casse, erreur, don) :
1. Allez dans l'onglet **Stock par magasin**
2. Cliquez sur **Ajuster**
3. Saisissez la nouvelle quantité et la **justification**
4. Un mouvement d'ajustement est créé

---

## 9. Mouvements de stock

Les mouvements sont automatiquement créés par les opérations suivantes :

| Opération | Type de mouvement | Impact |
|-----------|------------------|--------|
| Vente (POS/gros) | `sale` | Sortie de stock |
| Réception d'achat | `purchase_entry` | Entrée en stock |
| Expédition de transfert | `transfer_out` | Sortie vers transit |
| Réception de transfert | `transfer_in` | Entrée depuis transit |
| Ajustement | `adjustment` | Entrée ou sortie |
| Perte / casse | `loss` | Sortie |
| Retour client | `return` | Entrée |
| Livraison commande | `delivery` | Sortie |

Les mouvements sont **horodatés** et **signés** (utilisateur + référence document).

---

## 10. Transferts

**Accès :** Menu → Transferts

Déplacez du stock entre magasins et/ou entrepôts.

### 10.1 Créer un transfert

1. Cliquez sur **Nouveau transfert**
2. Sélectionnez le **magasin source** et le **magasin destination**
3. Ajoutez les produits avec les quantités
4. Soumettez (statut : **brouillon**)

### 10.2 Workflow

```
Brouillon → Demandé → Approuvé → Préparé → Expédié → Partiellement reçu / Reçu → Terminé
                                                                      → Rejeté → Annulé
```

- **Demandé** : le transfert est soumis
- **Approuvé** : validation par un superviseur (permission `approve transfers`)
- **Expédié** : le stock part du magasin source (entrée en stock de transit)
- **Reçu** : le stock arrive à destination (sortie du transit, entrée dans le magasin)
- **Validé** : clôture du transfert

### 10.3 Stock de transit

Pendant le transport, le stock est comptabilisé dans une colonne **transit**. Il n'est ni dans le magasin source (déduit) ni dans le magasin destination (pas encore reçu).

---

## 11. Inventaires

**Accès :** Menu → Inventaires

Comptez physiquement votre stock et corrigez les écarts.

### 11.1 Types d'inventaire

| Type | Description |
|------|-------------|
| **Général** | Tous les produits, tous les magasins |
| **Partiel** | Une sélection de produits |
| **Par magasin** | Un magasin spécifique |
| **Par catégorie** | Une catégorie de produits |
| **Par emplacement** | Un emplacement spécifique |
| **Tournant** | Inventaire rotatif (par zone) |
| **Par lot** | Suivi par lot |

### 11.2 Créer un inventaire

1. Cliquez sur **Nouvel inventaire**
2. Choisissez le **type**
3. Sélectionnez le **magasin**, la **catégorie** ou l'**emplacement** selon le type
4. Les lignes d'inventaire sont générées avec le stock théorique

### 11.3 Saisie des comptages

Pour chaque produit, saisissez :
- **Stock physique** (quantité comptée)
- **Justification** (si écart avec le stock théorique)

### 11.4 Validation

L'inventaire doit être **validé** par un superviseur (permission `validate inventory`). La validation peut se faire par article ou pour l'inventaire complet.

### 11.5 Export

Les inventaires peuvent être exportés en :
- **CSV** → pour traitement tableur
- **Excel XLS** → format Microsoft Excel
- **PDF** → pour impression et archivage

Les colonnes exportées : Produit, Référence, Stock théorique, Stock physique, Écart, Valeur écart, Justification, Décision.

---

## 12. Pertes et casses

**Accès :** Menu → Pertes et casses

Enregistrez les pertes, casses et vols de stock.

**Créer une perte :**
1. Cliquez sur **Nouvelle perte**
2. Recherchez et sélectionnez le produit
3. Saisissez la **quantité**
4. Choisissez le **type** (endommagé, expiré, vol, autre)
5. Ajoutez une **justification**
6. Soumettez

**Approbation :** Les pertes doivent être approuvées par un superviseur (permission `approve stock losses`).
- Approuvée → stock déduit + mouvement créé
- Rejetée → aucun impact stock

---

## 13. Ventes au détail (POS)

**Accès :** Menu → Point de vente

Interface rapide pour les ventes en magasin (caissiers).

### 13.1 Effectuer une vente

1. **Sélectionnez le client** (optionnel si `sale_without_customer` est activé)
2. **Ajoutez des produits** :
   - Scannez le code-barres
   - Ou recherchez par nom
   - Ou naviguez par catégorie
3. **Ajustez les quantités** dans le panier
4. **Appliquez une réduction** (montant ou pourcentage, dans la limite autorisée)
5. **Choisissez le mode de paiement** :
   - Espèces
   - Carte bancaire
   - Mobile money (Orange Money, MTN, etc.)
   - Crédit client
   - Carte cadeau
   - Paiement mixte (plusieurs modes)
6. **Confirmez la vente**
7. Le reçu s'affiche (imprimable)

### 13.2 Règles appliquées

- Le stock est immédiatement **déduit** du magasin sélectionné
- Les produits non stockables (services) ne déduisent pas le stock
- Le stock négatif n'est pas autorisé sauf si activé dans les paramètres
- Les lots expirés ne peuvent pas être vendus (si `track_expiry` activé)
- Une caisse doit être ouverte pour le magasin (si `cash_register` activé)

### 13.3 Retour / annulation de vente

1. Depuis les ventes, trouvez la vente à retourner
2. Cliquez sur **Retourner**
3. Le stock est remis à jour, un mouvement de retour est créé
4. Un avoir ou un remboursement est généré

---

## 14. Ventes en gros

**Accès :** Menu → Ventes en gros

Interface dédiée aux ventes B2B (grossistes, revendeurs).

### 14.1 Effectuer une vente en gros

1. **Sélectionnez le client** (obligatoire)
2. **Ajoutez des produits** avec les prix de gros
3. Les prix sont calculés automatiquement selon la **grille de prix** du client
4. Saisissez la **date de livraison** prévue (optionnel)
5. Choisissez le mode de paiement
6. Confirmez

### 14.2 Réservation de stock

Lors de l'ajout au panier, une **réservation de stock** est effectuée sur le produit. La réservation est :
- **Créée** à l'ajout au panier
- **Mise à jour** si la quantité change
- **Libérée** si le produit est retiré du panier
- **Consommée** à la confirmation de la vente

### 14.3 Crédit client

Si le client a un **plafond de crédit**, la vente à crédit vérifie :
1. Le montant total dû par le client
2. Le plafond autorisé
3. Le montant de la nouvelle vente
4. Blocage si le plafond est dépassé

---

## 15. Commandes clients

**Accès :** Menu → Commandes clients

Prise de commandes avec suivi du workflow complet.

### 15.1 Workflow

```
Brouillon → Confirmée → En préparation → Prête → Livrée → Facturée → Payée
                                                                  → Annulée
```

### 15.2 Créer une commande

1. Sélectionnez le **client**
2. Ajoutez les **produits** (les prix sont calculés selon la grille tarifaire)
3. Précisez la **date de livraison** souhaitée
4. Soumettez (statut : **brouillon**)

### 15.3 Actions par statut

- **Confirmer** → réserve le stock
- **Livrer** → consomme le stock, libère la réservation, crée un mouvement
- **Facturer** → crée une facture associée
- **Payer** → crée un paiement client, décrémente la balance
- **Annuler** → libère la réservation de stock

### 15.4 Prix client

Les prix sont calculés via la fonction `getPriceForCustomer()` qui prend en compte :
- Le client (grille de prix personnalisée)
- La catégorie du produit
- La quantité commandée
- Le magasin
- La période (promotions actives)

---

## 16. Devis

**Accès :** Menu → Devis

Créez et gérez des devis pour vos clients.

### 16.1 Workflow

```
Brouillon → Envoyé → Accepté / Refusé / Expiré → Converti
                                                → Annulé
```

### 16.2 Créer un devis

1. Sélectionnez le **client**
2. Ajoutez les **produits/services**
3. Définissez la **durée de validité**
4. Ajoutez des **conditions commerciales** (optionnel)
5. Sauvegardez

### 16.3 Actions

- **Imprimer** → Impression du devis au format PDF
- **Convertir en facture** → une fois accepté, crée une facture
- **Envoyer** → marque comme envoyé

---

## 17. Factures

**Accès :** Menu → Facturation

### 17.1 Types de factures

| Type | Usage |
|------|-------|
| **Vente** | Facture standard de vente |
| **Proforma** | Facture proforma (avant-vente) |
| **Acompte** | Facture d'acompte |
| **Solde** | Facture de solde |
| **Avoir** | Note de crédit / avoir |

### 17.2 Statuts

```
Brouillon → Envoyée → Payée / Partiellement payée → En retard
                                                  → Annulée
```

### 17.3 Créer une facture

1. Sélectionnez le **client** (obligatoire)
2. Ajoutez les **articles**
3. Les prix sont repris de la vente ou saisis manuellement
4. Appliquez la **taxe** (TVA configurable)
5. Générez

### 17.4 Paiements

Depuis la facture :
1. Cliquez sur **Ajouter un paiement**
2. Saisissez le **montant**, la **date**, le **mode de paiement**
3. Un paiement client est créé, la balance est mise à jour

### 17.5 Facturation électronique (e-MECeF)

Pour les entreprises assujetties à la DGI Bénin :
- Activez l'intégration e-MECeF dans les paramètres
- Les factures sont automatiquement transmises à la plateforme e-MECeF
- Suivez le statut de validation depuis l'interface

### 17.6 Suppression

Les factures ne peuvent être supprimées qu'aux statuts **Brouillon** et **Annulé**. Une fois envoyée ou payée, la suppression est impossible.

---

## 18. Bons de livraison

**Accès :** Menu → Bons de livraison

### 18.1 Workflow

```
Brouillon → Livré / Partiellement livré → Annulé
```

### 18.2 Créer un bon de livraison

1. Depuis une vente ou commande, cliquez sur **Créer un BL**
2. Ou créez un BL autonome (hors-vente)
3. Ajoutez les articles livrés avec les quantités réelles
4. Imprimez

---

## 19. Retours clients

**Accès :** Menu → Retours clients

### 19.1 Créer un retour

1. Recherchez la **vente** concernée
2. Sélectionnez **un ou plusieurs articles** à retourner
3. Choisissez le **type** (retour, échange)
4. Saisissez le **motif**
5. Précisez la **méthode de remboursement** (espèces, avoir, virement)
6. Validez

### 19.2 Impact

- Le stock est **réintégré** dans le magasin d'origine
- Un mouvement de type `return` est créé
- Un avoir est généré si nécessaire
- La marge est recalculée

---

## 20. Achats et approvisionnement

**Accès :** Menu → Achats

Le module Achats regroupe 4 onglets.

### 20.1 Demandes d'approvisionnement (Réquisitions)

1. Créez une demande avec les produits et quantités souhaités
2. Workflow : `Brouillon → En attente → Approuvée / Rejetée`
3. L'approbation nécessite la permission `approve purchases`

### 20.2 Commandes fournisseurs

1. Créez une commande à partir d'une réquisition approuvée ou directement
2. Sélectionnez le **fournisseur**
3. Ajoutez les **produits** (prix d'achat, quantité)
4. Statut : `En attente → Approuvée → Commandée → Partiellement reçue → Reçue`

### 20.3 Réceptions

1. Depuis une commande, cliquez sur **Réceptionner**
2. Saisissez les **quantités reçues** (peut différer de la commande)
3. Indiquez les **lots** et **dates d'expiration** si applicable
4. La réception :
   - **Incrémente le stock**
   - **Recalcule le CMP** (Coût Moyen Pondéré)
   - **Crée un mouvement** de type `purchase_entry`

### 20.4 Retours fournisseurs

1. Depuis une réception, sélectionnez les articles à retourner
2. Saisissez le motif
3. Le stock est déduit, un avoir fournisseur est créé

### 20.5 Paiements fournisseurs

Dans la fiche commande, enregistrez les paiements effectués au fournisseur.

---

## 21. Caisse

**Accès :** Menu → Caisses

### 21.1 Ouvrir une caisse

1. Cliquez sur **Ouvrir une caisse**
2. Saisissez le **solde d'ouverture** (argent en caisse en début de service)
3. La caisse est liée à un **magasin** et à un **utilisateur**
4. Une seule caisse ouverte par magasin à la fois

### 21.2 Mouvements de caisse

Pendant le service, enregistrez :
- **Entrées** : dépôts, encaissements hors-vente
- **Sorties** : retraits, paiements fournisseurs
- **Transferts** : entre caisses

### 21.3 Fermer la caisse

1. Cliquez sur **Fermer**
2. Saisissez le **solde de clôture** réel
3. Le système calcule l'écart (théorique vs réel)
4. Un superviseur peut **valider** la clôture (permission `close cash register`)

### 21.4 Rapport de caisse

Imprimez le rapport de caisse :
- Par période (poste, jour, semaine, mois)
- Détail des mouvements par mode de paiement
- Totaux des entrées et sorties

---

## 22. Paiements

Les paiements sont intégrés dans plusieurs modules :

| Module | Type de paiement | Enregistrement |
|--------|-----------------|----------------|
| POS | Espèces, carte, mobile money, crédit, carte cadeau | Automatique à la vente |
| Ventes en gros | Espèces, virement, crédit | Automatique à la vente |
| Factures | Tous modes | Depuis la facture |
| Commandes clients | Tous modes | Lors du `markPaid()` |
| Achats fournisseurs | Virement, espèces, chèque | Depuis la commande |

Chaque paiement est tracé :
- Montant, date, mode de paiement
- Référence du document associé
- Utilisateur ayant encaissé
- Balance client/fournisseur mise à jour en temps réel

---

## 23. Promotions et coupons

### 23.1 Promotions

**Accès :** Menu → Promotions

Créez des offres commerciales :

1. Saisissez le **nom** de la promotion
2. Choisissez le **type** :
   - **Pourcentage** de réduction
   - **Montant fixe** de réduction
3. Définissez les **conditions** :
   - Montant minimum d'achat
   - Quantité minimum
   - Produits / catégories concernés
   - Clients cibles
   - Magasins concernés
4. Fixez la **période de validité**
5. Activez

### 23.2 Coupons

**Accès :** Menu → Coupons

Générez des codes promotionnels :

1. **Générez un code** (automatique ou personnalisé)
2. Définissez la **valeur** (montant fixe, pourcentage, livraison gratuite)
3. Associez à une **promotion** existante (optionnel)
4. Limitez le **nombre d'utilisations**
5. Fixez la **date d'expiration**

### 23.3 Grilles de prix

**Accès :** Menu → Grilles de prix

Définissez des prix personnalisés par client/catégorie :

1. Sélectionnez le **client** ou la **catégorie**
2. Choisissez le **produit** (ou laissez vide pour tous)
3. Définissez la **règle** :
   - Prix spécifique
   - Prix d'achat + marge fixe
   - Remise sur prix de vente
4. Priorité : la règle la plus spécifique s'applique

---

## 24. Grilles de prix

**Accès :** Menu → Grilles de prix

Les grilles de prix permettent une tarification avancée :

- **Par client** : prix spécifiques pour un client donné
- **Par catégorie client** : tous les clients d'une catégorie
- **Par quantité** : dégressif selon le volume acheté
- **Par magasin** : prix différents selon le point de vente
- **Périodique** : prix valables sur une période donnée

Le système sélectionne automatiquement le meilleur prix selon les critères.

---

## 25. Rapports et analyses

**Accès :** Menu → Rapports

### 25.1 Onglets disponibles

| Onglet | Contenu | Permission requise |
|--------|---------|-------------------|
| **Ventes** | CA, marges, top produits, évolution | `view reports` |
| **Stock** | Valeur, rotation, ruptures, alertes | `view reports` |
| **Achats** | Dépenses, fournisseurs, tendances | `view reports` |
| **Financier** | Compte de résultat, flux trésorerie | `view financial reports` |
| **Analyses** | ABC analyse, saisonnalité, marges par famille | `view financial reports` + `view margins` |

### 25.2 Filtres

- **Période** : aujourd'hui, hier, semaine, mois, trimestre, année, personnalisé
- **Magasin** : ventes par point de vente
- **Vendeur** : ventes par employé

### 25.3 Export

Chaque rapport peut être exporté en :
- **CSV** → pour analyse tableur
- **Excel XLS** → format natif
- **PDF** → pour présentation

### 25.4 Indicateurs disponibles

- Chiffre d'affaires (journalier, hebdomadaire, mensuel, annuel)
- Marge brute et taux de marge
- Panier moyen
- Nombre de transactions
- Top / Flop produits
- Ventes par catégorie
- Ventes par vendeur
- Ventes par magasin
- Taux de retour
- Rotation du stock
- Valeur du stock
- ABC analyse (classification des produits)
- Saisonnalité des ventes

---

## 26. Alertes

**Accès :** Menu → Alertes

Le système génère automatiquement des alertes pour :

- **Rupture de stock** : produits dont le stock est à 0
- **Stock bas** : produits sous le seuil minimum
- **Expiration proche** : lots dont l'expiration est dans les 30 jours
- **Factures en retard** : impayés au-delà de la date d'échéance
- **Dettes fournisseurs** : soldes dus aux fournisseurs

Les alertes sont visibles :
- Dans le **tableau de bord** (bannière en haut)
- Dans le **menu latéral** (badge de comptage)
- Dans la page **Alertes** (liste complète avec filtres)

Actions possibles : marquer comme lue, supprimer.

---

## 27. Import et export de données

### 27.1 Import

**Accès :** Menu → Import de données

Importez des données en masse depuis des fichiers CSV :

1. Sélectionnez le **type d'entité** (produits, clients, fournisseurs, etc.)
2. Téléchargez le **fichier CSV**
3. Mappez les colonnes (faites correspondre les colonnes du fichier aux champs du système)
4. Prévisualisez et validez
5. Confirmez l'importation

**Modèle disponible :** Téléchargez un fichier modèle pour connaître le format attendu.

### 27.2 Export

**Accès :** Menu → Export de données

Exportez les données de la plateforme :

1. Sélectionnez le **type d'entité**
2. Choisissez le **format** (CSV, Excel)
3. Définissez les **filtres** (période, statut, etc.)
4. Téléchargez

---

## 28. Utilisateurs et rôles

### 28.1 Utilisateurs

**Accès :** Menu → Utilisateurs

**Créer un utilisateur :**
1. Cliquez sur **Nouvel utilisateur**
2. Saisissez **nom, prénom, email**
3. Définissez un **mot de passe** (min. 8 caractères)
4. Assignez un **rôle**
5. Sélectionnez le(s) **magasin(s)** d'affectation
6. Activez ou désactivez le compte

**Modification :** Les champs modifiables sont le nom, l'email, le rôle, les magasins et le statut.

### 28.2 Rôles et permissions

**Accès :** Menu → Rôles & Permissions

**Rôles disponibles :**

| Rôle | Description |
|------|-------------|
| **Super Admin** | Accès intégral à toutes les fonctionnalités |
| **Admin** | Accès intégral (sauf paramètres super-admin) |
| **Store Manager** | Gère les opérations quotidiennes du magasin |
| **Warehouse Manager** | Gère les stocks, achats, transferts, inventaires |
| **Cashier** | Effectue les ventes, gère la caisse |
| **Salesperson** | Ventes et gestion clients |
| **Stock Manager** | Gestion des stocks et transferts |
| **Accountant** | Facturation, finances, rapports |
| **Auditor** | Consultation seule + journal d'audit |

**Créer un rôle :**
1. Cliquez sur **Nouveau rôle**
2. Saisissez le **nom**
3. Cochez les **permissions** souhaitées (regroupées par module)
4. Sauvegardez

### 28.3 Permissions disponibles

- **Dashboard** : `view dashboard`
- **Produits** : `view`, `create`, `edit`, `delete products`
- **Catégories** : `view`, `create`, `edit`, `delete categories`
- **Stock** : `view stock`, `create stock movements`, `adjust stock`
- **Ventes** : `view sales`, `create sales`, `cancel sales`
- **Achats** : `view purchases`, `create purchases`, `receive purchases`
- **Factures** : `view invoices`, `create invoices`, `edit invoices`, `delete invoices`
- **Clients** : `view`, `create`, `edit`, `delete customers`
- **Fournisseurs** : `view`, `create`, `edit`, `delete suppliers`
- **Transferts** : `view transfers`, `create transfers`, `approve transfers`
- **Inventaire** : `view inventory`, `create inventory`, `validate inventory`
- **Pertes** : `view stock losses`, `create stock losses`, `approve stock losses`
- **Caisse** : `view cash register`, `manage cash register`, `close cash register`
- **Rapports** : `view reports`, `export reports`, `view financial reports`, `view margins`
- **Administration** : `manage users`, `manage roles`, `manage settings`, `manage companies`
- **Audit** : `view audit log`
- **Tarifs** : `view`, `create`, `edit`, `delete price tiers`
- **Promotions** : `view`, `create`, `edit`, `delete promotions`
- **Coupons** : `view`, `create`, `edit`, `delete coupons`

---

## 29. Paramètres

**Accès :** Menu → Paramètres

### 29.1 Général

| Champ | Description |
|-------|-------------|
| Logo | Image du logo de l'entreprise |
| Nom commercial | Nom affiché sur les documents |
| Raison sociale | Nom juridique |
| N° fiscal / RC / IFU | Identifiants fiscaux |
| Contact | Téléphone, email, site web |
| Adresse | Adresse complète |
| Devise | XAF, XOF, EUR, USD, GBP |
| Fuseau horaire | Africa/Douala, Europe/Paris, etc. |
| Format date | jj/mm/aaaa ou mm/jj/aaaa |
| Langue | Français, English |

### 29.2 Facturation

Préfixes des documents :
- Facture, Vente, Achat, Livraison, Devis, Avoir, Transfert
- Personnalisables selon votre séquentiel

Pied de page et CGV : texte personnalisé sur les documents imprimés.

### 29.3 Stock et finances

- **Taux de taxe** par défaut
- **Remise maximale** autorisée (%)
- **Plafond de crédit** par défaut pour les clients
- **Seuil d'alerte** stock global
- **Multi-devises** (activer/désactiver)

### 29.4 Fonctionnalités (toggle ON/OFF)

**Stock & Entrepôts :**
- Multi-magasins
- Multi-entrepôts
- Gestion des lots (alimentaire, pharma)
- Gestion des numéros de série
- Gestion des dates d'expiration
- Validation des inventaires
- Stock négatif

**Ventes :**
- Vente à crédit
- Prix de gros
- Promotions
- Vente sans client

**Finance & Caisse :**
- Gestion de la taxe
- Multi-devises
- Module caisse
- Clôture quotidienne obligatoire

### 29.5 Périphériques

- Lecteur code-barres
- Imprimante tickets
- Imprimante A4
- Tiroir-caisse
- Terminal de paiement
- Balance électronique
- Écran client

---

## 30. Journal d'audit

**Accès :** Menu → Journal d'audit

Toutes les actions importantes sont enregistrées dans le journal d'audit :
- Création, modification, suppression d'enregistrements
- Connexions et déconnexions
- Modifications de permissions
- Opérations sensibles (validation, approbation)

**Filtres disponibles :**
- Type d'action
- Module concerné
- Période
- Utilisateur
- Recherche textuelle

Le journal est en **lecture seule** : aucune modification ni suppression n'est possible.

---

## 31. API

### 31.1 Endpoints REST

L'API REST permet d'intégrer GestStockDigit avec des systèmes externes (site e-commerce, application mobile, ERP).

**Authentification :** Tokens Laravel Sanctum.

**Endpoints disponibles :**

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/auth/login` | Authentification |
| POST | `/api/auth/logout` | Déconnexion |
| GET | `/api/products` | Liste des produits |
| GET | `/api/products/{id}` | Détail d'un produit |
| POST | `/api/products` | Créer un produit |
| PUT | `/api/products/{id}` | Modifier un produit |
| DELETE | `/api/products/{id}` | Supprimer un produit |
| GET | `/api/products/{id}/stock` | Stock d'un produit |
| GET | `/api/sales` | Liste des ventes |
| POST | `/api/sales` | Créer une vente |
| GET | `/api/sales/{id}` | Détail d'une vente |
| GET | `/api/invoices` | Liste des factures |
| GET | `/api/invoices/{id}` | Détail d'une facture |
| GET | `/api/stock` | État des stocks |
| PUT | `/api/stock/sync` | Synchronisation stock (e-commerce) |
| GET | `/api/customers` | Liste des clients |
| POST | `/api/customers` | Créer un client |
| GET | `/api/suppliers` | Liste des fournisseurs |

### 31.2 Facturation électronique (e-MECeF)

Module optionnel pour la facturation électronique conforme à la DGI Bénin.
- Transmission automatique des factures à la plateforme e-MECeF
- Suivi des statuts de validation
- Tableau de bord dédié

---

## 32. Annexes

### 32.1 Workflows récapitulatifs

**Transferts :**
```
Brouillon → Demandé → Approuvé → Préparé → Expédié → [Transit] → Reçu → Validé
                                                              → Rejeté
                                                              → Annulé
```

**Inventaires :**
```
Brouillon → En cours → Gelé → Terminé → Validé
                                       → Annulé
```

**Commandes fournisseurs :**
```
Brouillon → En attente → Approuvée → Commandée → Partiellement reçue → Reçue
                                                                    → Annulée
```

**Commandes clients :**
```
Brouillon → Confirmée → Préparation → Prête → Livrée → Facturée → Payée
                                                              → Annulée
```

**Devis :**
```
Brouillon → Envoyé → Accepté → Converti en facture
                   → Refusé
                   → Expiré
                   → Annulé
```

**Factures :**
```
Brouillon → Envoyée → Payée / Partiellement payée → En retard
                                                  → Annulée
```

**Pertes :**
```
Brouillon → En attente → Approuvée
                       → Rejetée
```

**Réquisitions d'achat :**
```
Brouillon → En attente → Approuvée → Convertie en commande
                       → Rejetée
```

### 32.2 Règles de gestion

| # | Règle | Description |
|---|-------|-------------|
| 1 | **Historisation** | Toute opération de stock crée un mouvement horodaté et signé |
| 2 | **Stock non stockable** | Les produits non stockables (services) ne déduisent pas le stock |
| 3 | **CMP** | Le Coût Moyen Pondéré est recalculé à chaque réception |
| 4 | **Stock de transit** | Les transferts expédiés sont en transit jusqu'à réception |
| 5 | **Justification inventaire** | Tout écart d'inventaire doit être justifié |
| 6 | **Annulation tracée** | L'annulation d'une vente crée un retour et un avoir |
| 7 | **Stock négatif** | Configurable : bloqué ou autorisé |
| 8 | **Prix variables** | Tarification par client, catégorie, quantité, période |
| 9 | **Factures non supprimées** | Suppression logique uniquement (aux statuts brouillon/annulé) |
| 10 | **Soft delete** | Tous les documents critiques utilisent la suppression logique |
| 11 | **Numérotation** | Documents numérotés de manière unique et chronologique |
| 12 | **Accès marges** | Restreint aux rôles avec permission `view margins` |
| 13 | **Clôture caisse** | Fermeture obligatoire avant nouvelle ouverture |
| 14 | **Produits expirés** | Blocage de vente si `track_expiry` et lot expiré |
| 15 | **Plafond crédit** | Vérification avant vente à crédit |
| 16 | **Alertes expiration** | Alertes automatiques pour lots proches d'expiration |
| 17 | **Permissions critiques** | Transferts, inventaires, caisses, achats nécessitent approbation |

### 32.3 Raccourcis et astuces

- **Recherche rapide** : la plupart des listes ont une barre de recherche avec auto-complétion
- **Filtres** : utilisez les filtres combinés pour affiner les listes (statut + date + magasin)
- **Pagination** : toutes les listes sont paginées (15 à 30 éléments par page)
- **Scan code-barres** : au POS, scannez directement le code-barres pour ajouter un produit
- **Impression** : les documents (factures, devis, BL) ont un bouton d'impression dédié
- **Export** : les rapports et inventaires peuvent être exportés en CSV, Excel ou PDF
- **Mode sombre** : l'interface supporte le mode sombre (selon les préférences du système)

### 32.4 Compatibilité navigateurs

| Navigateur | Version minimale |
|------------|------------------|
| Google Chrome | 90+ |
| Microsoft Edge | 90+ |
| Mozilla Firefox | 88+ |
| Safari | 14+ |

### 32.5 Support

**Accès :** Menu → Support

Pour toute assistance :
- Consultez ce guide utilisateur
- Utilisez la page Support depuis l'application
- Contactez l'administrateur de votre instance

---

*Document généré le 15 juin 2026 — GestStockDigit Pro v2.4*
