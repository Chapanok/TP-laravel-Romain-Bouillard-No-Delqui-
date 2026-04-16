# BoatCare : Application de gestion d'entretien des bateaux

Application web Laravel permettant aux moniteurs d'un club de plongée de remplir des formulaires d'entretients de bateaux et de consulter des fiches pour chaque bateau de la flotte.

J'ai codé cette application dans le cadre de mon alternance. J'ai décidé de reprendre ce sujet et de le refaire en plus simple car je connais déjà le projet.

## Membres du groupe

Romain Bouillard
Noé Delquié


## Comptes de test

Admin : admin@boatcare.fr, password
Moniteur : jean@boatcare.fr, password
Moniteur : sophie@boatcare.fr, password

## Fonctionnalités

### user
- Consulter la liste des bateaux et leur historique
- Créer, modifier et supprimer leurs propres fiches d'entretien
- Tableau de bord avec statistiques personnelles

### Admin
- Ajouter, modifier, supprimer des bateaux
- Voir toutes les fiches d'entretien de tous les moniteurs
- Tableau de bord global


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

## Stack technique

- **Framework :** Laravel 11
- **Auth :** Laravel Breeze (Blade)
- **Front :** Bootstrap 5 + Bootstrap Icons
- **BDD :** MySQL
"# TP-laravel-Romain-Bouillard-No-Delqui-" 
