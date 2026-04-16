# BoatCare — Application de gestion d'entretien des bateaux

Application web Laravel permettant aux moniteurs d'un club nautique de remplir et consulter des fiches d'entretien pour chaque bateau de la flotte.

## Membres du groupe

- Romain Bouillard

---

## Installation

### Prérequis
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL ou SQLite

### Étapes

```bash
# 1. Créer le projet Laravel et installer Breeze
composer create-project laravel/laravel boatcare
cd boatcare
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build

# 2. Copier les fichiers du dépôt dans le projet
#    (remplace les fichiers existants)

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Configurer la base de données dans .env
#    DB_CONNECTION=mysql
#    DB_DATABASE=boatcare
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Enregistrer le middleware Admin dans bootstrap/app.php
#    (voir section ci-dessous)

# 6. Migrations et données de test
php artisan migrate:fresh --seed

# 7. Lancer le serveur
php artisan serve
```

### Enregistrer le middleware Admin

Dans `bootstrap/app.php`, ajouter l'alias dans `withMiddleware` :

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

---

## Comptes de test

| Rôle       | Email                  | Mot de passe |
|------------|------------------------|--------------|
| **Admin**  | admin@boatcare.fr      | password     |
| Moniteur   | jean@boatcare.fr       | password     |
| Moniteur   | sophie@boatcare.fr     | password     |

---

## Fonctionnalités

### Tous les utilisateurs authentifiés
- Consulter la liste des bateaux et leur historique
- Créer, modifier et supprimer **leurs propres** fiches d'entretien
- Tableau de bord avec statistiques personnelles

### Admin uniquement
- Ajouter, modifier, supprimer des bateaux
- Voir toutes les fiches d'entretien de tous les moniteurs
- Tableau de bord global

---

## Structure de la base de données

| Table | Description |
|---|---|
| `users` | Moniteurs et administrateurs (`is_admin`) |
| `boats` | Bateaux de la flotte |
| `categories` | Types d'intervention (Moteur, Coque, Sécurité…) |
| `maintenances` | Fiches d'entretien |
| `category_maintenance` | Pivot N:N entre fiches et catégories |

**Relations :**
- `User` → `Maintenances` : 1:N
- `Boat` → `Maintenances` : 1:N
- `Maintenance` ↔ `Categories` : N:N

---

## Stack technique

- **Framework :** Laravel 11
- **Auth :** Laravel Breeze (Blade)
- **Front :** Bootstrap 5 + Bootstrap Icons
- **BDD :** MySQL
