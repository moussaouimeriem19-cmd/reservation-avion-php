# ✈️ Application Web de Réservation de Billets d'Avion (PHP / MySQL)
> **Contexte :** Travail pratique (TP) réalisé dans le cadre de ma formation en apprentissage à l'**INSFP Didouche Mourad annaba**.
Interface web permettant de consulter et réserver des billets d'avion, développée avec **PHP**, **HTML** et **MySQL (XAMPP)**.

## 🛠️ Technologies utilisées
- **Backend :** PHP
- **Frontend :** HTML
- **Base de données :** MySQL (via XAMPP / phpMyAdmin)

## 📁 Fichiers du projet
- `index.php` : page principale d'accueil et d'affichage
- `reserver.php` : gestion et enregistrement des réservations
- `connexion.php` : connexion à la base de données MySQL
- `reservation_avion.sql` : script SQL de la base de données

## 🚀 Installation et lancement en local
1. Copier le dossier `reservation_avion` dans `C:\xampp\htdocs\`.
2. Démarrer **Apache** et **MySQL** dans **XAMPP**.
3. Ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin`), créer la base de données `reservation_avion` et importer le fichier `reservation_avion.sql`.
4. Vérifier les paramètres de connexion dans `connexion.php`.
5. Ouvrir le projet dans le navigateur à l'adresse : `http://localhost/reservation_avion/`.
