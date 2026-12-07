# 💎 MyJewelry : Application E-Commerce Full Stack avec Laravel

**Université Abdelmalek Essaâdi** | **Faculté Polydisciplinaire - Larache**  
**Projet :** Développement d'une application E-Commerce Full Stack  
**Technologie principale :** Laravel 13  
**Module :** Programmation Full Stack  
**Professeur :** M. KOUISSI Mohamed  
**Année Universitaire :** 2026/2027


---

## 📝 Description du Projet

**MyJewelry** est une application web E-Commerce Full Stack développée avec **Laravel 13**, permettant la gestion complète d'une boutique en ligne spécialisée dans la vente de bijoux.

L'application propose une interface dédiée aux clients pour consulter le catalogue, rechercher des produits, gérer leur panier et passer des commandes avec paiement à la livraison (*Cash on Delivery*).

Elle intègre également un espace d'administration permettant de gérer les produits, les catégories, les commandes et les paiements.

Le projet comprend également une **API REST sécurisée** avec Laravel Sanctum, une architecture MVC, un système de validation des données, des mécanismes d'autorisation basés sur les rôles et une suite de tests automatisés.

---

## 🎯 Fonctionnalités Principales

### 👤 Authentification & Gestion des Utilisateurs

- **Inscription et connexion :** Création de comptes et authentification des utilisateurs.
- **Gestion des sessions :** Connexion, déconnexion et accès à l'espace personnel.
- **Séparation des rôles :** Distinction entre les clients et les administrateurs.
- **Protection des routes :** Accès contrôlé aux fonctionnalités privées.
- **Espace personnel :** Consultation des informations du compte et accès aux fonctionnalités disponibles selon le rôle.

### 📦 Catalogue & Gestion des Produits

- **Catalogue dynamique :** Affichage des produits depuis la base de données MySQL.
- **Détails des produits :** Consultation des informations et caractéristiques des bijoux.
- **Gestion des catégories :** Organisation des produits par catégories.
- **Recherche :** Recherche de produits par nom et description.
- **Filtrage :** Filtrage par catégorie et intervalle de prix.
- **Tri :** Classement des produits par prix.
- **Pagination :** Affichage organisé des résultats.

### 🛒 Panier d'Achat

- **Ajout au panier :** Ajout de produits au panier de l'utilisateur connecté.
- **Gestion des quantités :** Modification des quantités commandées.
- **Calcul automatique :** Calcul du prix total du panier.
- **Suppression :** Suppression d'un article ou vidage complet du panier.
- **Contrôle du stock :** Vérification de la disponibilité avant toute modification.

### 📋 Gestion des Commandes

- **Validation de commande :** Création d'une commande à partir du panier.
- **Calcul du montant :** Calcul du total à partir des prix et quantités des produits.
- **Gestion du stock :** Vérification et décrémentation du stock lors de la commande.
- **Historique :** Consultation des commandes personnelles du client.
- **Détails :** Consultation des produits, quantités et montants d'une commande.
- **Gestion administrative :** Consultation de toutes les commandes et modification de leur statut.

### 💳 Paiement à la Livraison (Cash on Delivery)

- **Mode de paiement :** Paiement uniquement à la livraison.
- **Enregistrement :** Sauvegarde du mode de paiement dans la commande.
- **Statut du paiement :** Gestion des états `pending` et `paid`.
- **Gestion administrative :** Possibilité pour l'administrateur de mettre à jour le statut du paiement.

### 🔐 Sécurité & Autorisation

- **Authentification API :** Utilisation de Laravel Sanctum et des Bearer Tokens.
- **Gates & Policies :** Contrôle des autorisations selon les rôles.
- **Middleware :** Protection des routes réservées aux administrateurs.
- **Form Requests & Validation :** Vérification des données reçues.
- **Protection des ressources :** Un client ne peut consulter que ses propres commandes et son propre panier.
- **Protection des données sensibles :** Contrôle des champs autorisés lors des opérations de création et de modification.

---

## 🛠️ Architecture Technique

### Structure du Projet

```text
MyJewelry/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Contrôleurs Web et API
│   │   ├── Requests/          # Validation des requêtes
│   │   └── Middleware/        # Middlewares
│   │
│   ├── Models/                # Modèles Eloquent
│   ├── Policies/              # Autorisations
│   └── Providers/             # Gates et configuration
│
├── bootstrap/
├── config/
│
├── database/
│   ├── migrations/            # Structure de la base de données
│   ├── factories/             # Factories
│   └── seeders/               # Données initiales
│
├── public/                    # Ressources publiques
│
├── resources/
│   └── views/
│       ├── admin/
│       │   └── orders/        # Gestion administrative des commandes
│       ├── auth/              # Connexion, inscription, dashboard
│       ├── cart/              # Panier
│       ├── categories/        # Catégories
│       ├── orders/            # Checkout et commandes clients
│       └── products/          # Catalogue et produits
│
├── routes/
│   ├── api.php                # Routes REST API
│   └── web.php                # Routes de l'application Web
│
├── tests/
│   ├── Feature/               # Tests fonctionnels
│   └── Unit/                  # Tests unitaires
│
├── composer.json
├── package.json
└── README.md
```

### 🗄️ Modélisation de la Base de Données

La base de données MySQL repose sur les principales entités suivantes :

| Entité | Description |
|---|---|
| User | Gestion des clients et administrateurs |
| Category | Gestion des catégories de bijoux |
| Product | Informations sur les produits |
| Cart | Panier de chaque utilisateur |
| CartItem | Articles contenus dans le panier |
| Order | Informations des commandes |
| OrderItem | Détails des produits commandés |

**Principales relations :**

- Un utilisateur peut posséder un panier et plusieurs commandes.
- Une catégorie peut contenir plusieurs produits.
- Un panier peut contenir plusieurs articles.
- Une commande peut contenir plusieurs lignes de commande.
- Chaque ligne de commande est associée à un produit.

### ⚙️ Technologies Utilisées

| Technologie | Utilisation |
|---|---|
| **PHP 8.4** | Langage backend |
| **Laravel 13** | Framework MVC |
| **MySQL** | Système de gestion de base de données |
| **Eloquent ORM** | Gestion des modèles et relations |
| **Laravel Sanctum** | Authentification API |
| **Laravel Blade** | Templates et rendu des interfaces |
| **HTML5** | Structure des pages |
| **CSS3** | Mise en forme et design responsive |
| **JavaScript** | Interactions frontend |
| **Gates & Policies** | Gestion des autorisations |
| **Form Requests** | Validation des données |
| **Pest / PHPUnit** | Tests automatisés |
| **Scramble** | Documentation API |
| **Docker Compose** | Environnement de base de données |
| **Git & GitHub** | Versionnement et hébergement du code |

---

## 🔌 API REST & Documentation

L'application intègre une API REST permettant d'interagir avec les principales ressources du système.

### Ressources API

| Ressource | Fonctionnalités |
|---|---|
| Authentication | Inscription et connexion |
| Products | Gestion et consultation des produits |
| Categories | Gestion des catégories |
| Cart | Gestion du panier |
| Orders | Création et consultation des commandes |
| Order Items | Gestion des lignes de commande |

### Fonctionnalités API

- Authentification par Bearer Token avec Sanctum.
- Protection des routes avec `auth:sanctum`.
- Contrôle des autorisations.
- Validation des données.
- Pagination des résultats.
- Recherche et filtrage.
- Tri des résultats.
- Vérification du stock.
- Gestion des erreurs et des accès non autorisés.

### 📖 Documentation Interactive

La documentation de l'API est générée avec **Dedoc Scramble**.

Après le démarrage de l'application, elle est accessible à l'adresse :

```text
http://127.0.0.1:8000/docs/api
```

---

## 🚀 Installation & Démarrage

### Prérequis

- PHP 8.4 ou version compatible.
- Composer.
- MySQL.
- Node.js et npm.
- Git.
- Docker Desktop (si vous utilisez la configuration Docker Compose du projet).

### 1. Cloner le Repository

```bash
git clone https://github.com/YOUR_USERNAME/MyJewelry.git

cd MyJewelry
```

### 2. Installer les Dépendances Backend

```bash
composer install
```

### 3. Configurer l'Environnement

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

### 4. Configurer la Base de Données

Créer une base de données MySQL nommée :

```text
shoppingDB
```

Configurer les informations de connexion dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shoppingDB
DB_USERNAME=root
DB_PASSWORD=
```

Adapter les identifiants selon votre environnement.

Si vous utilisez Docker Compose :

```bash
docker compose up -d
```

### 5. Exécuter les Migrations

```bash
php artisan migrate
```

### 6. Installer les Dépendances Frontend

```bash
npm install

npm run build
```

### 7. Démarrer l'Application

```bash
php artisan serve
```

L'application est disponible sur :

**http://127.0.0.1:8000**

La documentation API est disponible sur :

**http://127.0.0.1:8000/docs/api**

---

## 🧪 Tests Automatisés

Le projet intègre une suite de tests permettant de vérifier le bon fonctionnement des principales fonctionnalités.

### Exécution des Tests

```bash
php artisan test
```

### Modules Testés

- Authentification et gestion des accès.
- Gestion des produits.
- Gestion des catégories.
- Gestion du panier.
- Gestion des commandes.
- Gestion des lignes de commande.
- Contrôle des autorisations administrateur/client.
- Validation des données.
- Vérification du stock.
- Pagination, recherche, filtrage et tri.

### ✅ Résultats de la Dernière Exécution

| Indicateur | Résultat |
|---|---:|
| Tests réussis | **93** |
| Assertions | **280** |
| Tests échoués | **0** |
| Durée | **9.35 secondes** |

Tous les tests de la dernière exécution ont été validés avec succès.

---

## 📸 Captures d'Écran

Les captures d'écran suivantes pourront être ajoutées au repository pour présenter visuellement les interfaces de l'application.

Organiser les images dans le dossier :

```text
screenshots/
├── home/
├── products/
├── categories/
├── authentication/
├── cart/
├── orders/
└── admin/
```

### 🏠 Accueil & Catalogue

| Page d'accueil | Catalogue des produits |
| :---: | :---: |
| ![Homepage](screenshots/home/Homepage.png) | ![Products](screenshots/products/Product-details.png) |

### 🔐 Authentification

| Connexion | Inscription |
| :---: | :---: |
| ![Login](screenshots/Login.png) | ![Register](screenshots/Register.png) |

### 🛒 Panier & Commandes

| Panier | Confirmation de commande |
| :---: | :---: |
| ![Cart](screenshots/Cart.png) | ![Order](screenshots/Chekout.png) |

### 🛠️ Administration

| Dashboard administrateur | Gestion des commandes |
| :---: | :---: |
| ![Admin Dashboard](screenshots/Admin-dasheboard.png) | ![Admin Orders](screenshots/admin/orders.png) |

*Les captures d'écran sont des emplacements à compléter avec les images réelles de l'application.*

---

## 🔮 Améliorations Futures

Quelques évolutions possibles :

- Intégration d'une passerelle de paiement en ligne.
- Système d'avis et de notation des produits.
- Liste de souhaits (*Wishlist*).
- Notifications par email concernant les commandes.
- Tableau de bord avec statistiques de vente.
- Amélioration de la gestion des images des produits.

---

## 👩‍💻 Auteur

**Imane El Yemlahi**  
Étudiante en Informatique Appliquée  
Filière : Licence Développement Informatique et Méthodes DevOps

---

## 📄 Licence
Travail académique - Université Abdelmalek Essaâdi.
