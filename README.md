# PrêtTech

Application web de gestion du prêt de matériel de l'école (Symfony 8, Doctrine, MySQL, Twig, Bootstrap 5).

## Prérequis

- PHP 8.4 minimum
- Composer
- Symfony CLI
- MySQL

## Installation

```bash
git clone https://github.com/mariabenadjila-bit/prettech.git prettech
cd prettech
composer install
```

Créer un fichier `.env.local` à la racine (jamais versionné) avec la connexion MySQL, en adaptant l'utilisateur, le mot de passe et la version du serveur :

```dotenv
DATABASE_URL="mysql://root:motdepasse@127.0.0.1:3306/prettech?serverVersion=8.0.32&charset=utf8mb4"
```

Créer la base, puis les tables avec les migrations :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Charger les données de démonstration (ou importer le fichier dans phpMyAdmin). Le script vide les tables avant de les remplir :

```bash
mysql -u root -p prettech < sql/donnees.sql
```

## Lancer l'application

```bash
symfony server:start
```

Puis ouvrir https://127.0.0.1:8000
