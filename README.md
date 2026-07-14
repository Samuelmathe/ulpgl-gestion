# ULPGL Gestion Pédagogique

Application web de gestion académique pour l'**Université Libre des Pays des Grands Lacs** (facultés, départements, professeurs, étudiants, cours, inscriptions et notes).

PHP natif (MVC simple, sans framework) + MySQL, interface Bootstrap 5.

## Fonctionnalités

- **Facultés** : création, édition, suppression
- **Départements** : rattachés à une faculté
- **Professeurs** : rattachés à un département, grade (assistant, chef de travaux, professeur associé/ordinaire)
- **Étudiants** : rattachés à un département
- **Cours** : rattachés à un département/professeur, niveau (L1 → M2)
- **Inscriptions** : un étudiant à un cours pour une année académique donnée
- **Notes** : note de TP + note d'examen, moyenne pondérée et statut de réussite calculés automatiquement par la base de données (colonnes générées)

## Stack technique

| Composant | Détail |
|---|---|
| Backend | PHP (MVC maison, routage par `?controller=...&action=...` dans `index.php`) |
| Base de données | MySQL / MariaDB (PDO) |
| Frontend | Bootstrap 5.1, Bootstrap Icons, CSS custom |
| Accès BDD | `config/database.php` (PDO, `ulpgl_gestion`, utilisateur `root`) |

## Structure

```
ulpgl-gestion/
├── index.php              # routeur (dispatch vers les contrôleurs)
├── config/database.php    # connexion PDO
├── controllers/           # logique par entité (Faculte, Departement, Professeur, Etudiant, Cours, Inscription)
├── models/                # accès aux données (PDO)
├── views/                 # vues PHP (certaines pages sont rendues directement par le contrôleur)
├── assets/css/style.css   # design
└── ulpgl_gestion.sql      # schéma + données de démonstration
```

## Installation locale

1. Créer la base et importer le schéma :
   ```bash
   mysql -u root -e "CREATE DATABASE ulpgl_gestion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root ulpgl_gestion < ulpgl_gestion.sql
   ```
2. Adapter si besoin les identifiants dans `config/database.php` (par défaut : `root` sans mot de passe, comme sous XAMPP).
3. Servir le dossier avec Apache (ex. `/var/www/html/ulpgl-gestion` puis `http://localhost/ulpgl-gestion/`) ou avec le serveur intégré de PHP :
   ```bash
   php -S localhost:8000
   ```

## Design

Interface développée avec l'assistance de Claude (Anthropic) : palette academique bleu profond sur fond blanc, typographie serif (titres) + sans-serif (contenu), cartes et tableaux épurés.

## Auteur

**Samuel Mathe** — Étudiant à l'ULPGL (Génie Informatique)
