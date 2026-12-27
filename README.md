# ShopManager — Gestion des produits, des catégories et des commandes

[![GitHub](https://img.shields.io/badge/GitHub-Oussama--Bellahnien-181717?logo=github)](https://github.com/Oussama-Bellahnien)

Application Web développée avec **Laravel 12**, **PHP 8.2**, **MySQL** et **Blade**, dans le
cadre du module *Architecture logicielle et développement web full stack*
(1ère année, cycle d'Ingénierie Informatique et Systèmes Intelligents).

L'application propose deux espaces distincts :

| Espace | Accès | Fonctions |
|---|---|---|
| **Administration** | `/admin` — rôle `admin` | Tableau de bord, CRUD produits, CRUD catégories, gestion des commandes et des statuts |
| **Boutique** | `/` — public et rôle `user` | Catalogue, recherche, filtrage, panier, passage de commande, suivi |

---

## 1. Sommaire

1. [Prérequis](#2-prérequis)
2. [Installation](#3-installation-pas-à-pas)
3. [Comptes de démonstration](#4-comptes-de-démonstration)
4. [Fonctionnalités](#5-fonctionnalités)
5. [Modèle de données](#6-modèle-de-données)
6. [Relations Eloquent](#7-relations-eloquent)
7. [Structure du projet](#8-structure-du-projet)
8. [Routes](#9-routes-principales)
9. [Sécurité](#10-sécurité-et-validation)
10. [Règles de gestion du stock](#11-règles-de-gestion-du-stock)
11. [Commandes utiles](#12-commandes-utiles)
12. [Dépannage](#13-dépannage)
13. [Dépôt GitHub](#15-dépôt-github)

---

## 2. Prérequis

| Outil | Version minimale | Remarque |
|---|---|---|
| PHP | 8.2 | fourni par XAMPP |
| Composer | 2.x | gestionnaire de dépendances PHP |
| MySQL / MariaDB | 5.7 / 10.4 | module **MySQL** de XAMPP |
| Git | 2.x | pour cloner le dépôt |

> Aucune étape **npm / Node.js** n'est nécessaire : l'interface utilise Bootstrap 5,
> Bootstrap Icons et Chart.js chargés par CDN, plus des feuilles de style maison
> dans `public/css`. Le projet fonctionne donc sans compilation d'assets.

---

## 3. Installation pas à pas

### 3.1. Démarrer les services XAMPP

Ouvrez le **panneau de contrôle XAMPP** et démarrez **Apache** et **MySQL**.
(Seul MySQL est indispensable si vous utilisez `php artisan serve`.)

### 3.2. Récupérer le projet

```bash
git clone https://github.com/Oussama-Bellahnien/gestion-commandes.git gestion-commandes
cd gestion-commandes
```

### 3.3. Installer les dépendances PHP

```bash
composer install
```

### 3.4. Créer le fichier d'environnement

```bash
cp .env.example .env        # sous Windows : copy .env.example .env
php artisan key:generate
```

### 3.5. Créer la base de données

Dans **phpMyAdmin** (<http://localhost/phpmyadmin>) créez une base nommée
`gestion_commandes` avec l'interclassement `utf8mb4_unicode_ci`,
ou en ligne de commande :

```bash
mysql -u root -p -e "CREATE DATABASE gestion_commandes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 3.6. Configurer la connexion dans `.env`

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_commandes
DB_USERNAME=root
DB_PASSWORD=            # laissez vide si votre MySQL XAMPP n'a pas de mot de passe
```

### 3.7. Créer les tables et les données de démonstration

```bash
php artisan migrate --seed
```

Cette commande crée les tables `users`, `categories`, `products`, `orders`,
`order_product` (plus les tables techniques de Laravel) et insère :
6 catégories, 26 produits avec leurs images, 5 comptes utilisateurs
et 18 commandes réparties sur les six derniers mois.

### 3.8. Créer le lien symbolique des images

```bash
php artisan storage:link
```

Les images des produits sont stockées dans `storage/app/public/products`
et servies via `public/storage`.

### 3.9. Lancer l'application

```bash
php artisan serve
```

Ouvrez <http://127.0.0.1:8000>.

> **Alternative Apache/XAMPP :** si le projet est placé dans `C:\xampp\htdocs\gestion-commandes`,
> il est aussi accessible à l'adresse <http://localhost/gestion-commandes/public>.
> Dans ce cas, adaptez `APP_URL` dans `.env`.

---

## 4. Comptes de démonstration

Créés par `database/seeders/UserSeeder.php` :

| Rôle | E-mail | Mot de passe | Redirection après connexion |
|---|---|---|---|
| **Administrateur** | `admin@shopmanager.ma` | `admin1234` | `/admin` (tableau de bord) |
| **Client** | `client@shopmanager.ma` | `client1234` | `/` (boutique) |
| Clients secondaires | `youssef@example.ma`, `imane@example.ma`, `karim@example.ma` | `password` | `/` |

La page de connexion comporte des boutons **« Remplir »** qui pré-remplissent
ces identifiants pour la démonstration.

---

## 5. Fonctionnalités

### 5.1. Espace administrateur (`/admin`)

**Tableau de bord**
- Nombre total de produits, de catégories et de commandes
- Commandes en attente, validées et annulées
- Chiffre d'affaires des commandes validées, nombre de clients
- Alertes de stock (ruptures et stocks faibles)
- Graphique du chiffre d'affaires sur 6 mois (Chart.js)
- Répartition des commandes par statut
- Nombre de produits par catégorie
- Dernières commandes, meilleures ventes, stocks à surveiller

**Gestion des catégories** — CRUD complet
- Ajouter, lister (avec recherche et pagination), modifier, supprimer
- Consulter les produits d'une catégorie avec une synthèse de stock
- Suppression bloquée si la catégorie contient des produits

**Gestion des produits** — CRUD complet
- Ajouter, lister, modifier, supprimer
- Téléversement d'image avec aperçu et glisser-déposer
- Prix, quantité en stock, association à une catégorie
- Activation / désactivation rapide depuis la liste
- Recherche, filtre par catégorie, filtre par état de stock
- Fiche produit avec historique des commandes

**Gestion des commandes**
- Liste de toutes les commandes avec pagination
- Filtrage par statut (onglets avec compteurs) et recherche
- Détail : client, adresse, produits, quantités, prix unitaires, montant total
- Modification du statut : **En attente / Validée / Annulée**
- Impression de la commande

### 5.2. Espace client (`/`)

- Page d'accueil avec catégories, nouveautés et produits en vedette
- Catalogue avec recherche, filtre par catégorie, tri (prix, nom, nouveautés),
  filtre « en stock uniquement »
- Page de filtrage par catégorie dédiée (`/categories/{id}`)
- Fiche produit : image, nom, prix, stock disponible, description, suggestions
- **Panier** : ajout, modification des quantités, suppression, vidage,
  calcul automatique du total
- Passage de commande : nom du client, adresse de livraison, téléphone
- Page de confirmation avec référence de commande
- Historique et suivi des commandes personnelles

### 5.3. Mon profil (`/profil`, administrateur et client)

- Photo de profil : téléversement (JPG, PNG, WEBP), aperçu immédiat,
  glisser-déposer, suppression avec modale de confirmation
- **Avatar généré automatiquement** tant qu'aucune photo n'a été téléversée :
  initiales sur un disque coloré, la couleur étant déduite de l'adresse e-mail
  (`App\Support\AvatarImage`) — aucun service externe, aucun fichier à prévoir
- Modification du nom et de l'adresse e-mail (unicité vérifiée)
- Changement de mot de passe facultatif, avec confirmation
- Le rôle n'est jamais modifiable depuis le formulaire

---

## 6. Modèle de données

### Tables

| Table | Rôle |
|---|---|
| `users` | Comptes utilisateurs et administrateurs (colonne `role`) |
| `categories` | Catégories de produits |
| `products` | Produits du catalogue |
| `orders` | Commandes |
| `order_product` | **Table pivot** : lignes de commande |

### Colonnes principales

```
users          : id, name, email, password, role(enum admin|user), avatar(nullable), timestamps
categories     : id, name(unique), slug(unique), description, timestamps
products       : id, category_id(FK), name, slug(unique), description, image,
                 price(decimal 10,2), quantity(unsigned int), is_active(bool), timestamps
orders         : id, user_id(FK), reference(unique), customer_name, address, phone,
                 total(decimal 12,2), status(enum pending|validated|cancelled), timestamps
order_product  : id, order_id(FK), product_id(FK), quantity, unit_price(decimal 10,2), timestamps
                 + index unique (order_id, product_id)
```

### Cardinalités

- `Category (1) → Product (0..*)` — une catégorie contient plusieurs produits ;
  un produit appartient à une seule catégorie
- `User (1) → Order (0..*)` — un utilisateur peut passer plusieurs commandes
- `Order (1) → OrderProduct (1..*)` — une commande contient une ou plusieurs lignes
- `Product (1) → OrderProduct (0..*)` — un produit peut figurer dans plusieurs commandes

### Intégrité référentielle

- `products.category_id` → `restrictOnDelete` : impossible de supprimer une
  catégorie contenant des produits
- `order_product.order_id` → `cascadeOnDelete` : supprimer une commande supprime ses lignes
- `order_product.product_id` → `restrictOnDelete` : impossible de supprimer un
  produit déjà commandé (il doit être désactivé)
- `orders.user_id` → `cascadeOnDelete`

---

## 7. Relations Eloquent

| Modèle | Relation | Méthode |
|---|---|---|
| `Category` | plusieurs produits | `hasMany(Product::class)` |
| `Product` | une catégorie | `belongsTo(Category::class)` |
| `Product` | plusieurs commandes | `belongsToMany(Order::class)->withPivot('quantity','unit_price')` |
| `Order` | plusieurs produits | `belongsToMany(Product::class)->withPivot('quantity','unit_price')` |
| `Order` | un utilisateur | `belongsTo(User::class)` |
| `Order` | ses lignes | `hasMany(OrderProduct::class)` |
| `User` | plusieurs commandes | `hasMany(Order::class)` |

Extrait de `app/Models/Product.php` :

```php
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

public function orders(): BelongsToMany
{
    return $this->belongsToMany(Order::class)
        ->using(OrderProduct::class)
        ->withPivot('quantity', 'unit_price')
        ->withTimestamps();
}
```

La table `order_product` est indispensable : elle conserve **la quantité commandée**
et **le prix unitaire figé au moment de la commande**, afin que l'historique reste
exact même si le prix du produit change par la suite.

---

## 8. Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── CategoryController.php     CRUD catégories
│   │   │   ├── DashboardController.php    statistiques et graphiques
│   │   │   ├── OrderController.php        commandes et statuts
│   │   │   └── ProductController.php      CRUD produits + images
│   │   ├── Auth/
│   │   │   └── AuthController.php         connexion, inscription, déconnexion
│   │   └── Shop/
│   │       ├── CartController.php         panier
│   │       ├── HomeController.php         accueil
│   │       ├── OrderController.php        commandes du client
│   │       └── ProductController.php      catalogue et fiche produit
│   ├── Middleware/
│   │   └── EnsureUserIsAdmin.php          protection des routes /admin
│   └── Requests/
│       ├── CategoryRequest.php
│       ├── LoginRequest.php
│       ├── ProductRequest.php
│       ├── RegisterRequest.php
│       └── StoreOrderRequest.php
├── Models/
│   ├── Category.php
│   ├── Order.php
│   ├── OrderProduct.php                   modèle de pivot
│   ├── Product.php
│   └── User.php
├── Providers/
│   └── AppServiceProvider.php             directive @money, composers de vues
└── Services/
    ├── CartService.php                    panier en session
    └── OrderService.php                   création de commande, transactions, stock

database/
├── factories/     CategoryFactory, ProductFactory, UserFactory
├── migrations/    users(+role), categories, products, orders, order_product
└── seeders/       UserSeeder, CatalogSeeder, OrderSeeder, DatabaseSeeder

public/
├── css/           app.css (socle), admin.css (indigo), shop.css (émeraude)
├── js/            app.js (notifications, modales, panier, images, filtres)
└── images/        placeholder.svg

resources/views/
├── layouts/       admin.blade.php, shop.blade.php, auth.blade.php
├── components/    flash, validation-errors, confirm-modal, stat,
│                  status-badge, empty-state, product-card
├── auth/          login, register
├── admin/
│   ├── dashboard.blade.php
│   ├── categories/  index, create, edit, show, _form
│   ├── products/    index, create, edit, show, _form
│   └── orders/      index, show
└── shop/
    ├── home.blade.php
    ├── products/    index, show
    ├── cart/        index
    └── orders/      index, create, show, confirmation, _detail

routes/
└── web.php
```

---

## 9. Routes principales

### Authentification
| Méthode | URI | Nom |
|---|---|---|
| GET / POST | `/connexion` | `login` / `login.store` |
| GET / POST | `/inscription` | `register` / `register.store` |
| POST | `/deconnexion` | `logout` |

### Boutique
| Méthode | URI | Nom |
|---|---|---|
| GET | `/` | `shop.home` |
| GET | `/produits` | `shop.products.index` |
| GET | `/produits/{product}` | `shop.products.show` |
| GET | `/categories/{category}` | `shop.categories.show` |

### Profil (authentifié)
| Méthode | URI | Nom |
|---|---|---|
| GET | `/profil` | `profile.edit` |
| PUT | `/profil` | `profile.update` |
| DELETE | `/profil/avatar` | `profile.avatar.destroy` |

### Panier et commandes (authentifié)
| Méthode | URI | Nom |
|---|---|---|
| GET | `/panier` | `shop.cart.index` |
| POST | `/panier/ajouter/{product}` | `shop.cart.add` |
| PATCH | `/panier/modifier/{product}` | `shop.cart.update` |
| DELETE | `/panier/retirer/{product}` | `shop.cart.remove` |
| DELETE | `/panier/vider` | `shop.cart.clear` |
| GET | `/commandes` | `shop.orders.index` |
| GET | `/commandes/nouvelle` | `shop.orders.create` |
| POST | `/commandes` | `shop.orders.store` |
| GET | `/commandes/{order}/confirmation` | `shop.orders.confirmation` |

### Administration (`auth` + `admin`)
| Méthode | URI | Nom |
|---|---|---|
| GET | `/admin` | `admin.dashboard` |
| — | `/admin/categories` | `admin.categories.*` (resource) |
| — | `/admin/products` | `admin.products.*` (resource) |
| PATCH | `/admin/products/{product}/toggle` | `admin.products.toggle` |
| GET | `/admin/orders` | `admin.orders.index` |
| GET | `/admin/orders/{order}` | `admin.orders.show` |
| PATCH | `/admin/orders/{order}/status` | `admin.orders.status` |

---

## 10. Sécurité et validation

| Mesure | Mise en œuvre |
|---|---|
| Authentification | `Auth::attempt()`, session régénérée à la connexion |
| Rôles | colonne `users.role`, méthode `User::isAdmin()` |
| Protection des routes admin | middleware `EnsureUserIsAdmin` (alias `admin`) |
| Protection CSRF | `@csrf` sur **tous** les formulaires (middleware Laravel par défaut) |
| Validation serveur | 5 classes `FormRequest` avec messages en français |
| Limitation des tentatives | `RateLimiter` : 5 essais puis blocage 60 s (`LoginRequest`) |
| Élévation de privilèges | le rôle n'est jamais accepté depuis le formulaire d'inscription |
| Accès aux commandes | un client ne peut consulter que ses propres commandes |
| Injection SQL | requêtes Eloquent et liaisons paramétrées uniquement |
| XSS | échappement Blade `{{ }}` par défaut |
| Téléversement | règles `image`, `mimes`, `max:2048`, stockage hors de `public/` |
| Transactions SQL | `DB::transaction()` + `lockForUpdate()` sur les mouvements de stock |
| Mot de passe | hachage automatique (cast `hashed`, bcrypt) |

---

## 11. Règles de gestion du stock

1. La quantité commandée **ne peut jamais dépasser le stock disponible**.
   Le contrôle a lieu trois fois : à l'ajout au panier, à l'affichage du panier,
   et à l'intérieur de la transaction de création de commande.
2. Le **montant total est calculé par le serveur** à partir des prix lus en base,
   jamais à partir de valeurs envoyées par le navigateur.
3. Le **stock est décrémenté dès la création de la commande** (l'article est réservé),
   à l'intérieur d'une transaction SQL avec verrouillage des lignes produits
   (`SELECT ... FOR UPDATE`). Deux clients ne peuvent donc pas acheter
   simultanément le dernier article.
4. Passer une commande au statut **« Annulée » restitue le stock**.
   La réactiver le reprend, et échoue proprement si le stock n'est plus suffisant.
5. Le **prix unitaire est figé** dans `order_product.unit_price` au moment de la
   commande : une hausse de prix ultérieure ne modifie pas l'historique.
6. En cas d'erreur à n'importe quelle étape, la transaction est annulée
   (`ROLLBACK`) : aucune commande partielle ne peut exister en base.

---

## 12. Commandes utiles

```bash
# Réinitialiser complètement la base et recharger les données de démonstration
php artisan migrate:fresh --seed

# Rejouer uniquement les seeders
php artisan db:seed

# Lister toutes les routes
php artisan route:list

# Vider les caches (après modification de .env ou des vues)
php artisan optimize:clear

# Lancer le serveur de développement
php artisan serve
```

---

## 13. Dépannage

| Problème | Solution |
|---|---|
| `SQLSTATE[HY000] [1045] Access denied` | Vérifiez `DB_USERNAME` / `DB_PASSWORD` dans `.env`, puis `php artisan config:clear` |
| `SQLSTATE[HY000] [2002] Connection refused` | Le service **MySQL** de XAMPP n'est pas démarré |
| `Unknown database 'gestion_commandes'` | Créez la base (étape 3.5) |
| Images de produits absentes | Exécutez `php artisan storage:link` |
| Modifications de `.env` sans effet | `php artisan config:clear` |
| Page blanche / erreur 500 | Consultez `storage/logs/laravel.log` |
| `419 Page Expired` | Session expirée : rechargez la page de connexion |

---

## 14. Technologies

- **Laravel 12** (architecture MVC, Eloquent ORM, migrations, seeders, factories)
- **PHP 8.2**
- **MySQL** (XAMPP)
- **Blade** (layouts, composants, directives personnalisées)
- **Bootstrap 5.3** + **Bootstrap Icons 1.11** (CDN)
- **Chart.js 4.4** (graphiques du tableau de bord, CDN)
- **CSS3** maison : deux identités visuelles distinctes (administration / boutique)
- **JavaScript** natif (aucun framework front-end)

---

## 15. Dépôt GitHub

| | |
|---|---|
| **Auteur** | Oussama Bellahnien |
| **Profil GitHub** | <https://github.com/Oussama-Bellahnien> |
| **Dépôt du projet** | <https://github.com/Oussama-Bellahnien/gestion-commandes> |

### Publier le projet sur GitHub

1. Créez un dépôt vide nommé `gestion-commandes` sur <https://github.com/Oussama-Bellahnien>
   (sans README, sans `.gitignore`, sans licence : le projet en contient déjà).
2. Depuis la racine du projet :

```bash
git remote add origin https://github.com/Oussama-Bellahnien/gestion-commandes.git
git branch -M main
git push -u origin main
```

> Le fichier `.env` est volontairement exclu du suivi Git (voir `.gitignore`) car il
> contient le mot de passe de la base de données. Seul `.env.example`, sans aucun
> secret, est versionné.
