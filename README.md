<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# 💎 MyJewelry : Application E-Commerce Full Stack

**Université Abdelmalek Essaâdi** | **Faculté Polydisciplinaire - Larache**  

**Projet :** Application Web E-Commerce

**Filière :** Informatique Appliquée et Méthodes DevOps

**Professeur :** M. KOUISSI Mohamed

**Année Universitaire :** 2025/2026

---

## 📝 Description du Projet

**MyJewelry** est une application e-commerce Full Stack développée avec le framework **Laravel 13** permettant la vente en ligne de bijoux.

L'application propose une interface web dynamique permettant aux clients de consulter un catalogue de produits, rechercher des articles, gérer leur panier et passer des commandes avec paiement à la livraison (*Cash on Delivery*).

Elle intègre également un espace d'administration pour la gestion des produits, des catégories et des commandes, ainsi qu'une **API REST sécurisée** avec Laravel Sanctum.

Le projet met en pratique plusieurs concepts du développement Backend : architecture MVC, authentification, autorisation, validation des données, relations entre modèles, transactions SQL et tests automatisés.

---

## 🎯 Fonctionnalités Principales

### 👤 Authentification & Gestion des Utilisateurs

- **Inscription et connexion :** Création de comptes clients et authentification sécurisée.
- **Gestion des sessions :** Connexion et déconnexion des utilisateurs.
- **Gestion des rôles :** Distinction entre administrateur et client.
- **Protection des routes :** Accès contrôlé selon le rôle et les permissions de l'utilisateur.
- **Espace personnel :** Tableau de bord et consultation des commandes.

### 💍 Catalogue & Gestion des Produits

- **Affichage dynamique :** Récupération des produits depuis la base de données MySQL.
- **Détails des produits :** Consultation des descriptions, prix, images et disponibilités.
- **Gestion CRUD :** Ajout, modification et suppression des produits par l'administrateur.
- **Gestion des images :** Stockage et affichage des images des produits.
- **Recherche :** Recherche de produits par nom.
- **Filtrage :** Filtrage par catégorie et prix.
- **Pagination :** Organisation des résultats pour faciliter la navigation.

### 🗂️ Gestion des Catégories

- Création, modification et suppression des catégories.
- Association des produits à leurs catégories.
- Affichage des produits selon la catégorie sélectionnée.
- Recherche et tri des catégories.
- Pagination des résultats.

### 🛒 Gestion du Panier

- **Ajout au panier :** Ajout des produits sélectionnés.
- **Gestion des quantités :** Modification et suppression des articles.
- **Calcul automatique :** Mise à jour du total du panier.
- **Vérification du stock :** Contrôle des quantités disponibles avant la commande.
- **Persistance :** Conservation du panier dans la base de données pour chaque utilisateur connecté.

### 📦 Commandes & Paiement

- **Validation du panier :** Création d'une commande à partir des articles sélectionnés.
- **Paiement à la livraison :** Utilisation du mode *Cash on Delivery*.
- **Gestion des commandes :** Consultation de l'historique des commandes par les clients.
- **Administration :** Consultation et gestion des commandes par l'administrateur.
- **Gestion des statuts :** Suivi de l'état des commandes.
- **Gestion du stock :** Mise à jour automatique des quantités après confirmation de la commande.
- **Transactions SQL :** Protection de la cohérence des données pendant le processus de commande.

### 🔐 Sécurité & Autorisation

- **Laravel Sanctum :** Authentification sécurisée des requêtes API avec Bearer Tokens.
- **Gates & Policies :** Contrôle des permissions et des accès aux ressources.
- **Form Requests :** Validation centralisée des données reçues.
- **Middleware :** Protection des routes selon l'authentification et les autorisations.
- **Mass Assignment Protection :** Protection des champs sensibles des modèles.
- **Transactions de base de données :** Garantie de la cohérence des opérations critiques.

### 📡 API REST

- **Authentification API :** Inscription, connexion et récupération des informations utilisateur.
- **Gestion des produits :** Consultation et administration du catalogue.
- **Gestion des catégories :** Opérations CRUD et filtrage.
- **Gestion du panier :** Ajout, modification et suppression des articles.
- **Gestion des commandes :** Création et consultation des commandes.
- **Pagination et filtres :** Organisation des résultats API.
- **Documentation interactive :** Génération automatique avec Laravel Scramble.

---

## 🛠️ Architecture Technique

### Architecture du Projet

Le projet suit le modèle architectural **MVC (Model-View-Controller)** de Laravel, avec une séparation entre les interfaces Web et les endpoints API.

```text
MyJewelry/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CartController.php
│   │   │   └── OrderController.php
│   │   │
│   │   └── Requests/          # Validation des données
│   │
│   ├── Models/                # Modèles Eloquent
│   ├── Policies/              # Autorisations
│   └── Providers/             # Gates et configuration
│
├── database/
│   ├── migrations/            # Structure de la base de données
│   ├── seeders/               # Données initiales
│   └── factories/             # Génération de données de test
│
├── resources/
│   └── views/                 # Interfaces Blade
│       ├── auth/
│       ├── products/
│       ├── categories/
│       └── cart/
│
├── routes/
│   ├── web.php                # Routes Web
│   └── api.php                # Routes REST API
│
├── tests/
│   ├── Feature/               # Tests fonctionnels
│   └── Unit/                  # Tests unitaires
│
├── storage/
│   └── app/public/products/  # Images des produits
│
├── public/
├── .env.example
├── composer.json
└── package.json
```

### Technologies Utilisées

- **PHP 8.4** : Langage de programmation Backend.
- **Laravel 13** : Framework PHP basé sur l'architecture MVC.
- **Laravel Sanctum** : Authentification de l'API REST.
- **Laravel Scramble** : Génération de la documentation API.
- **Eloquent ORM** : Gestion des modèles et des relations avec la base de données.
- **MySQL** : Système de gestion de base de données relationnelle.
- **HTML5 / CSS3 / JavaScript** : Développement des interfaces utilisateur.
- **Blade** : Moteur de templates Laravel.
- **Vite** : Compilation des ressources Frontend.
- **Docker** : Environnement de base de données.
- **Composer / NPM** : Gestion des dépendances.
- **Git & GitHub** : Gestion de versions et hébergement du code source.
- **PHPUnit / Pest** : Tests automatisés.

### Modèle de Données

L'application repose sur plusieurs entités principales :

| Entité | Description |
|---|---|
| User | Gestion des clients et administrateurs |
| Category | Organisation des catégories de bijoux |
| Product | Informations des produits |
| Cart | Panier associé à un utilisateur |
| CartItem | Articles contenus dans le panier |
| Order | Informations des commandes |
| OrderItem | Détails des produits commandés |

Les relations entre ces entités sont gérées avec **Eloquent ORM** et les migrations Laravel.

---

## 🚀 Installation & Démarrage

### 1. Cloner le Projet

```bash
git clone https://github.com/iman2122/MyJewelry.git
cd MyJewelry
```

### 2. Installer les Dépendances

```bash
composer install
npm install
```

### 3. Configurer l'Environnement

Créer le fichier `.env` à partir du fichier d'exemple :

```bash
cp .env.example .env
```

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Configurer les informations de connexion MySQL dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shoppingDB
DB_USERNAME=root
DB_PASSWORD=
```

Adapter les paramètres selon la configuration de MySQL et de Docker utilisée.

### 4. Générer la Clé de l'Application

```bash
php artisan key:generate
```

### 5. Initialiser la Base de Données

Créer d'abord la base de données MySQL, puis exécuter :

```bash
php artisan migrate --seed
```

Cette commande crée les tables et insère les données initiales à partir des Seeders.

### 6. Configurer le Stockage des Images

```bash
php artisan storage:link
```

### 7. Compiler les Ressources Frontend

```bash
npm run build
```

### 8. Lancer l'Application

```bash
php artisan serve
```

L'application sera accessible à l'adresse :

**http://127.0.0.1:8000**

---

## 🔌 Documentation de l'API

L'API REST est documentée automatiquement avec **Laravel Scramble**.

Après le démarrage du serveur Laravel, accéder à :

**http://127.0.0.1:8000/docs/api**

### Principaux Endpoints

| Méthode | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Inscription |
| POST | `/api/login` | Connexion |
| GET | `/api/user` | Informations utilisateur |
| GET | `/api/products` | Liste des produits |
| GET | `/api/categories` | Liste des catégories |
| GET | `/api/cart` | Consultation du panier |
| POST | `/api/orders` | Création d'une commande |

Les routes protégées nécessitent une authentification avec **Laravel Sanctum**.

---

## 🧪 Tests Automatisés

Le projet intègre une suite de tests automatisés permettant de vérifier le fonctionnement des principales fonctionnalités.

Les tests couvrent notamment :

- L'authentification et la gestion des utilisateurs.
- La gestion des produits et des catégories.
- Les opérations sur le panier.
- La création et la gestion des commandes.
- La validation des données.
- Les autorisations et la sécurité des routes.
- La vérification du stock.

Pour exécuter tous les tests :

```bash
php artisan test
```

**Résultat obtenu lors de la dernière exécution :**

- **93 tests réussis**
- **280 assertions**
- **0 échec**

---

## 📸 Captures d'écran & Interface Utilisateur

### 🏠 Page d'Accueil

| Page d'accueil | Catalogue des produits |
| :---: | :---: |
| ![Homepage](app/screenshots/Homepage.png) | ![Products](app/screenshots/Products.png) |

### 💍 Catalogue & Détails des Produits

| Liste des produits | Détails d'un produit |
| :---: | :---: |
| ![Products](app/screenshots/Products.png) | ![Product Details](app/screenshots/Product-details.png) |

### 🔐 Authentification

| Connexion | Inscription |
| :---: | :---: |
| ![Login](app/screenshots/Login.png) | ![Register](app/screenshots/Register.png) |

### 🛒 Panier & Commande

| Panier | Confirmation de commande |
| :---: | :---: |
| ![Cart](app/screenshots/Cart.png) | ![Checkout](app/screenshots/Chekout.png) |

**Logique du processus de commande :**

- Vérification des quantités disponibles.
- Calcul du montant total.
- Création de la commande et de ses articles.
- Mise à jour du stock.
- Enregistrement du mode de paiement à la livraison.

### 👨‍💼 Espace Administrateur

| Tableau de bord | Gestion des commandes |
| :---: | :---: |
| ![Admin Dashboard](app/screenshots/Admin-dasheboard.png) | ![Admin Orders](app/screenshots/Admin-orders.png) |

**Fonctionnalités administratives :**

- Gestion du catalogue et des catégories.
- Consultation des commandes.
- Mise à jour du statut des commandes.
- Accès réservé aux administrateurs.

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
Étudiante en Informatique Appliquée et Méthodes DevOps  
Université Abdelmalek Essaâdi – Faculté Polydisciplinaire de Larache

- **GitHub :** [@iman2122](https://github.com/iman2122)
- **Projet :** [MyJewelry](https://github.com/iman2122/MyJewelry)

---

## 📄 Licence

Projet académique réalisé dans le cadre de la formation en Informatique Appliquée et Méthodes DevOps à l'Université Abdelmalek Essaâdi.
