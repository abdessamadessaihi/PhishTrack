
# 🛡️ PhishTrack

> Système de gestion des incidents de cybersécurité développé avec Laravel

## 📋 Description
PhishTrack est une application web permettant de signaler et gérer
les incidents de sécurité informatique (phishing, spam, fraude, malware).

## ✨ Fonctionnalités
- 🔐 Authentification sécurisée (Login/Register)
- 📊 Dashboard avec statistiques et graphiques
- 🛡️ CRUD complet des incidents
- 🔍 Recherche et filtres avancés
- 📄 Export PDF des rapports
- 🎨 3 thèmes (Cyber/Clair/Bleu)
- 🔒 Protection SQL injection, XSS, CSRF

## 🛠️ Technologies
- PHP 8.3 / Laravel 13
- MySQL
- Tailwind CSS
- Chart.js
- DomPDF

## ⚙️ Installation
```bash
# Cloner le projet
git clone https://github.com/TON_USERNAME/PhishTrack.git
cd PhishTrack

# Installer les dépendances
composer install

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Configurer la base de données dans .env
# DB_DATABASE=phishtrack
# DB_USERNAME=root
# DB_PASSWORD=...

# Lancer les migrations
php artisan migrate

# Démarrer le serveur
php artisan serve
```

## 👨‍💻 Auteur
**Abdessamad** — ENSA Agadir — SICN1

## 📅 Année
2025-2026

