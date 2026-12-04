# TP1 - Développement Web I : Catalogue dynamique « Médiathèque IPNET »

## Description du projet
Ce projet consiste en la création d'un site web dynamique en PHP pur (sans framework) pour la gestion d'un catalogue de livres de la médiathèque de l'institut. Les données sont stockées dans un tableau associatif PHP et manipulées via une architecture modulaire.

## Fonctionnalités réalisées
* **Page d'accueil (`index.php`)** : Message de bienvenue et affichage dynamique du nombre de livres disponibles.
* **Catalogue (`catalogue.php`)** : Affichage de l'ensemble des ouvrages sous forme de cartes et filtrage dynamique par catégorie via les paramètres URL (`$_GET`).
* **Page de détail (`detail.php`)** : Affichage complet d'un livre sélectionné avec gestion des erreurs si l'identifiant est absent ou invalide.
* **Page À propos (`apropos.php`)** : Présentation de la médiathèque et affichage dynamique de la date du jour en PHP.
* **Sécurité & Modularité** : Utilisation d'inclusions (`include` / `require`) et sécurisation des affichages contre les failles XSS via `htmlspecialchars()`.

## Prérequis et installation
1. Installer un serveur local compatible PHP 8+ (WampServer, XAMPP, etc.).
2. Placer le dossier du projet dans la racine du serveur (ex: `C:/wamp64/www/mediatheque-tp1/`).
3. Lancer WampServer et s'assurer que les services Apache sont actifs (icône verte).
4. Ouvrir le navigateur et accéder à l'adresse : `http://localhost/mediatheque-tp1/index.php`