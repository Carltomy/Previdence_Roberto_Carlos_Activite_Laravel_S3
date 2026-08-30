Mini Catalogue de Produits — Laravel

Présentation

Ce projet est une application web de mini-catalogue de produits réalisée avec Laravel.

L'application permet de consulter les produits disponibles dans une boutique et fournit également une interface d'administration permettant de gérer les produits.

Le projet a été réalisé dans le cadre de l'activité Laravel S3.

Fonctionnalités réalisées

Catalogue public

La partie publique permet de :

Afficher la liste des produits.

Afficher uniquement les informations utiles de chaque produit.

Voir l'image du produit.

Voir le nom du produit.

Voir sa description.

Voir son prix en Gourdes (G).

Voir la disponibilité du produit.

Consulter la page de détail d'un produit.

Filtrer les produits selon leur visibilité.

Trier les produits selon les options disponibles.

Page détail d'un produit

Chaque produit possède une page dédiée permettant d'afficher :

Le nom du produit.

Sa description.

Son prix.

Le stock disponible.

Son état de visibilité.

Son image.

Un lien permettant de revenir au catalogue.

Exemple d'URL :

/shop/t-shirt-digital-1

Administration des produits

Une interface d'administration permet de gérer les produits.

Les fonctionnalités réalisées sont :

Afficher la liste des produits.

Ajouter un produit.

Modifier un produit.

Supprimer un produit.

Gérer le prix.

Gérer le stock.

Activer ou désactiver la visibilité d'un produit.

Ajouter une image lors de la création.

Remplacer l'image lors de la modification.

Afficher des messages de confirmation après certaines actions.

Technologies utilisées

PHP

Laravel

Blade

Eloquent ORM

MySQL

HTML / CSS

MAMP pour l'environnement local

Structure principale du projet

app/
├── Http/
│   └── Controllers/
│       └── ProduitController.php
└── Models/
    └── Produit.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── shop/
    │   ├── index.blade.php
    │   └── show.blade.php
    └── admin/
        └── produits/
            ├── index.blade.php
            ├── create.blade.php
            └── edit.blade.php

routes/
└── web.php

storage/
└── app/
    └── public/
        └── produits/

Routes principales

Catalogue

GET /shop

Affiche le catalogue des produits.

GET /shop/{slug}-{id}

Affiche le détail d'un produit.

Administration

GET /admin/produits

Liste les produits.

GET /admin/produits/create

Affiche le formulaire d'ajout.

POST /admin/produits

Enregistre un nouveau produit.

GET /admin/produits/{produit}/edit

Affiche le formulaire de modification.

PUT /admin/produits/{produit}

Met à jour un produit.

DELETE /admin/produits/{produit}

Supprime un produit.

Modèle Produit

La table des produits contient notamment les informations suivantes :

Champ

Description

id

Identifiant du produit

nom

Nom du produit

slug

Identifiant URL du produit

description

Description du produit

prix

Prix du produit

stock

Quantité disponible

est_visible

Indique si le produit est visible

image

Chemin de l'image du produit

created_at

Date de création

updated_at

Date de modification

Produits utilisés pour les tests

Plusieurs produits ont été utilisés pour tester les fonctionnalités du catalogue et de l'administration, notamment :

T-shirt Digital — 1 500,00 G — stock : 20

Mug personnalisé — 1 000,00 G — stock : 12

Carnet professionnel — 800,00 G — stock : 0

Les produits peuvent être visibles ou masqués depuis l'administration.

Installation et lancement

1. Installer les dépendances

Depuis le dossier du projet :

composer install

2. Configurer l'environnement

Créer le fichier .env à partir de .env.example :

cp .env.example .env

Puis configurer les informations de connexion à la base de données dans .env.

3. Générer la clé Laravel

php artisan key:generate

4. Préparer la base de données

php artisan migrate

5. Créer le lien de stockage

php artisan storage:link

Cette étape permet d'afficher les images stockées dans storage/app/public.

6. Lancer le serveur

php artisan serve

L'application peut ensuite être consultée à l'adresse :

http://127.0.0.1:8000

Accès à l'application

Boutique

http://127.0.0.1:8000/shop

Administration

http://127.0.0.1:8000/admin/produits

Vérifications réalisées

Le fonctionnement des routes et des données a été vérifié avec Laravel Artisan.

Par exemple :

php artisan route:list --path=shop

Les routes du catalogue sont bien enregistrées :

GET|HEAD /shop
GET|HEAD /shop/{slug}-{id}

Les données des produits ont également été vérifiées avec Tinker.

Exemple :

use App\Models\Produit;

Produit::select('id', 'nom', 'slug')->get();

Résultat

Le projet permet donc de gérer un mini-catalogue complet avec :

une partie publique pour consulter les produits ;

une page détail produit ;

une partie administration ;

l'ajout, la modification et la suppression des produits ;

la gestion du stock, du prix, de la visibilité et des images.

Auteur

Roberto Carlos Previdence

Projet réalisé dans le cadre de l'activité Laravel S3.