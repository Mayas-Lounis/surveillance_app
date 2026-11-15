# Surveillance App : gestion de caméras IP avec Laravel

Application web de gestion de caméras : ajout de flux vidéo, visionnage en direct, enregistrement de courts extraits avec FFmpeg et gestion des vidéos enregistrées. Projet réalisé seul.

## Fonctionnalités

- Connexion et gestion du compte (kit d'authentification Laravel Breeze).
- Tableau de bord listant les caméras : ajout, modification et suppression d'une caméra (nom et URL du flux).
- Page de visionnage d'une caméra.
- Enregistrement d'un extrait de **5 secondes** via FFmpeg ; le fichier est conservé sur le disque et son chemin est enregistré en base de données.
- Liste des vidéos enregistrées, lecture et suppression.

Une courte démonstration est disponible dans `output.mp4`.

## Technologies

Laravel 12 (PHP 8.2+), SQLite, Blade, Tailwind CSS, Alpine.js, Vite, FFmpeg.

## Installation

Prérequis : PHP 8.2+, Composer, Node.js et npm, FFmpeg accessible dans le `PATH`.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Lancement (deux terminaux) :

```bash
npm run dev
php artisan serve
```

Ouvre ensuite http://localhost:8000, crée un compte, puis ajoute une caméra en indiquant l'URL de son flux.

## Limites connues

- L'enregistrement est limité à 5 secondes.
- Le projet n'est pas conçu pour une mise en production (aucune configuration de déploiement, `APP_DEBUG=true` dans `.env.example`).
- Les tests présents sont ceux fournis par Laravel Breeze pour l'authentification.
