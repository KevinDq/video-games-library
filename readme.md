# 🎮 Video Games Library

Application web de gestion de bibliothèque de jeux vidéo développée en PHP natif.

Ce projet a été réalisé dans le but de consolider mes bases en développement backend avant d'apprendre Symfony.

---

# 🚀 Fonctionnalités

## 📚 Gestion des jeux

- Liste des jeux
- Page détail
- Création / modification / suppression (CRUD)
- Upload d'image
- Prévisualisation image avant upload
- Pagination
- Tri alphabétique

---

## 🏷️ Catégories

- Gestion des catégories
- Relation many-to-many jeux ↔ catégories
- Attribution de plusieurs catégories à un jeu
- Édition des catégories d'un jeu

---

## 🔐 Authentification

- Connexion utilisateur
- Sessions PHP
- Protection des routes admin
- Logout

---

## 🎨 Interface

- Layout global
- CSS personnalisé
- Responsive de base

---

# 🛠️ Technologies utilisées

- PHP 8
- MySQL
- HTML5
- CSS3
- JavaScript

---

# 🧠 Concepts travaillés

- Architecture MVC
- Routing
- Requêtes préparées PDO
- Validation serveur
- Upload de fichiers
- Sessions et authentification
- Relations SQL many-to-many
- Pagination SQL
- Tri dynamique

---

# 📂 Structure du projet

```text
/public
    index.php
    /assets
    /uploads

/src
    /Controller
    /Middleware
    /Table

/views
    /layouts
    /items
    /categories
    /auth

/config
```

---

# ⚙️ Installation

## 1. Cloner le projet

```bash
git clone <url-du-repo>
```

---

## 2. Créer la base de données

Créer une base MySQL nommée :

```text
video_games_library
```

Puis importer le schéma SQL.

---

## 3. Configurer la connexion

Modifier :

```text
/config/database.php
```

avec vos identifiants MySQL.

---

## 4. Lancer le serveur PHP

```bash
php -S localhost:8000 -t public
```

---

# 🔑 Compte administrateur

Créer un utilisateur dans la table `users` avec un mot de passe hashé via :

```php
password_hash('password', PASSWORD_DEFAULT)
```

---

# 📸 Screenshots

_Ajouter ici des captures d'écran du projet._

---

# 🎯 Objectif du projet

Ce projet a été réalisé afin de :

- renforcer mes bases en PHP natif
- comprendre le fonctionnement d'une architecture MVC
- préparer l'apprentissage de Symfony

---

# 📌 Améliorations possibles

- recherche
- filtres avancés
- responsive avancé
- système de rôles
- refactorisation avec autoload PSR-4
- migration vers Symfony

---

# 👨‍💻 Auteur

Kévin
Développeur web
