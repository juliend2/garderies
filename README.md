# Application Garderies

(CECI A ÉTÉ VIBE-CODÉ)

Application PHP simple pour gérer des garderies (kindergartens) avec SQLite.

## Structure

- `config/database.php` - Configuration de la base de données
- `database/init.php` - Script d'initialisation de la base de données
- `models/Garderie.php` - Modèle pour les garderies
- `index.php` - Page principale (liste des garderies)
- `add.php` - Formulaire d'ajout de garderie

## Installation

1. Assurez-vous d'avoir PHP installé avec l'extension PDO SQLite activée.

2. Initialisez la base de données :
```bash
php database/init.php
```

3. Assurez-vous que le répertoire `database/` est accessible en écriture pour créer le fichier SQLite.

4. Lancez un serveur PHP local :
```bash
php -S localhost:8000
```

5. Ouvrez votre navigateur à `http://localhost:8000`

## Modèle Garderie

Les garderies ont les champs suivants :
- `id` (int) - Identifiant unique
- `name` (string) - Nom de la garderie (requis)
- `address` (string) - Adresse (requis)
- `description` (string, nullable) - Description
- `url` (string, nullable) - URL du site web
- `created_at` (timestamp) - Date de création
- `updated_at` (timestamp) - Date de mise à jour

## Fonctionnalités

- Ajouter une nouvelle garderie
- Lister toutes les garderies
- Interface utilisateur simple et moderne

