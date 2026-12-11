# Fonენako

Fonenako is a real estate marketplace project for discovering properties to buy or rent. The application is built with Symfony and currently includes a landing page, account registration and login, and the initial property and user data models.

## Current features

- A home page with a property search form for transaction type, location, property type, and maximum budget.
- Registration and login pages.
- Property data fields for category, type, location, price, living area, and land area.
- Separate routes for buying and renting properties.

The search form and the buy and rent pages are not yet connected to property listings. Publishing and managing property listings are also not implemented.

## Technology

- PHP 8.4 or later
- Symfony 8.2
- Twig
- Doctrine ORM and Doctrine Migrations
- Symfony AssetMapper and Importmap
- Tailwind CSS and FlyonUI
- SQLite for local development

## Requirements

- PHP 8.4+
- Composer
- [Symfony CLI](https://symfony.com/download)
- PHP PDO SQLite extension

## Getting started

1. Install the PHP dependencies:

   ```bash
   composer install
   ```

2. Configure SQLite in `.env.local`:

   ```dotenv
   DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"
   ```

3. Apply the database migrations:

   ```bash
   symfony console doctrine:migrations:migrate
   ```

4. Start the Symfony development server:

   ```bash
   symfony server:start
   ```

   Open the local URL printed by Symfony CLI.

## Useful commands

```bash
# List application routes
symfony console debug:router

# Run the test suite
symfony php bin/phpunit
```

## Main routes

| Route | Description |
| --- | --- |
| `/` | Home page and property search form |
| `/acheter` | Buy page |
| `/louer` | Rent page |
| `/inscription` | Account registration |
| `/connexion` | Account login |

## Project structure

- `src/Controller/` contains the HTTP controllers.
- `src/Entity/` contains the Doctrine entities.
- `src/Enum/` contains property category, property type, and customer enums.
- `templates/` contains the Twig pages and shared components.
- `src/Migrations/` contains database migrations.
