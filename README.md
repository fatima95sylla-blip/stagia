# STAGIA - Plateforme de Gestion de Stages

STAGIA est une plateforme SaaS complete de gestion de stages qui connecte les etudiants, les entreprises, les encadreurs et les administrateurs en Guinee.

## Fonctionnalites

### Multi-roles (4 roles)
- **Administrateur** : Tableau de bord analytique, gestion des utilisateurs, statistiques, blockchain
- **Etudiant** : Recherche d'offres, candidatures, suivi des stages, conventions
- **Entreprise** : Publication d'offres, gestion des candidatures, evaluations
- **Encadreur** : Suivi des etudiants, evaluations, rapports

### Modules principaux
- **Authentification** : Connexion, inscription en 3 etapes, connexion rapide demo
- **Offres de stages** : Recherche, filtrage, candidature en ligne
- **Candidatures** : Pipeline complet (Soumise -> En revue -> Entretien -> Acceptee)
- **Stages** : Suivi avec barre de progression, rapports
- **Conventions** : Signatures electroniques multi-parties (Etudiant, Entreprise, Universite)
- **Blockchain** : Horodatage immuable des conventions avec SHA-256
- **Evaluations** : Grilles d'evaluation avec criteres ponderes
- **Statistiques** : Graphiques Chart.js, exports CSV/Excel/PDF
- **Utilisateurs** : Gestion CRUD avec filtres par role

### Qualite Premium
- Dark mode avec glassmorphism
- Design responsive (mobile first)
- Animations et micro-interactions
- Graphiques interactifs (Chart.js)
- Interface pixel-perfect

## Stack Technique

| Couche | Technologie |
|--------|-------------|
| Backend | Laravel 12, PHP 8.3 |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Base de donnees | MySQL 8 |
| Graphiques | Chart.js |
| Icons | Font Awesome 6 |
| Fonts | Inter, Playfair Display |

## Installation

### Prerequis
- PHP 8.3+
- MySQL 8+
- Composer
- Node.js 20+

### Etapes

```bash
# 1. Cloner le projet
git clone https://github.com/votre-org/stagia.git
cd stagia

# 2. Installer les dependances PHP
composer install

# 3. Installer les dependances JS
npm install

# 4. Copier le fichier d'environnement
cp .env.example .env

# 5. Generer la cle d'application
php artisan key:generate

# 6. Configurer la base de donnees dans .env
# DB_DATABASE=stagia
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 7. Executer les migrations
php artisan migrate

# 8. Executer les seeders
php artisan db:seed

# 9. Compiler les assets
npm run build

# 10. Lancer le serveur
php artisan serve
```

### Acces demo
| Role | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@stagia.gn | Admin@123 |
| Etudiant | fatima95sylla@gmail.com | Fatima@123 |
| Entreprise | contact@guineetech.gn | Entreprise@123 |
| Encadreur | kaba@uganc.edu.gn | Encadreur@123 |

## Architecture

```
stagia/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controllers (Auth, Dashboard, CRUD)
│   │   └── Middleware/      # CheckRole, EnsureEmailIsVerified
│   ├── Models/              # Eloquent Models avec relations
│   ├── Services/            # Logique metier
│   └── Providers/
├── database/
│   ├── migrations/          # 16 migrations
│   └── seeders/             # 10 seeders avec donnees demo
├── resources/
│   ├── views/               # Templates Blade
│   │   ├── layouts/         # Layouts par role
│   │   ├── admin/           # Pages admin
│   │   ├── auth/            # Login, Register
│   │   └── offres/          # Offres (public)
│   ├── css/
│   └── js/
├── routes/
│   └── web.php              # Routes avec middleware
└── config/
```

## Licence

Proprietaire - STAGIA 2025