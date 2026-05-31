# BudgetWise — Application de Gestion Collaborative de Budget

## 🚀 Installation & Configuration

### Prérequis
- **XAMPP** (Apache + MySQL + PHP 8.1+)
- Navigateur web moderne

---

### Étape 1 — Copier les fichiers

Le projet se trouve déjà dans :
```
c:\xampp\htdocs\projet_sem2\
```

---

### Étape 2 — Démarrer XAMPP

1. Ouvrir **XAMPP Control Panel**
2. Démarrer **Apache** et **MySQL**

---

### Étape 3 — Créer la base de données

1. Ouvrir **phpMyAdmin** → http://localhost/phpmyadmin
2. Cliquer sur **Importer**
3. Choisir le fichier : `c:\xampp\htdocs\projet_sem2\database\schema.sql`
4. Cliquer **Exécuter**

> La base `budget_app` sera créée avec toutes les tables et les données initiales.

---

### Étape 4 — Configurer la base de données (si nécessaire)

Éditer `config/database.php` si vos paramètres MySQL diffèrent :

```php
define('DB_HOST',    'localhost');
define('DB_NAME',    'budget_app');
define('DB_USER',    'root');
define('DB_PASS',    '');   // Votre mot de passe MySQL
```

---

### Étape 5 — Accéder à l'application

Ouvrir : **http://localhost/projet_sem2**

---

## 🔑 Compte Administrateur par défaut

| Champ | Valeur |
|-------|--------|
| Email | `admin@budget.app` |
| Mot de passe | `Admin@1234` |

---

## 📁 Structure du Projet

```
projet_sem2/
├── index.php              # Point d'entrée (front controller)
├── .htaccess              # Réécriture d'URL
├── config/
│   ├── config.php         # Constantes de l'application
│   └── database.php       # Connexion MySQL (PDO)
├── app/
│   ├── core/
│   │   ├── Auth.php       # Authentification & rôles
│   │   ├── Router.php     # Routeur HTTP
│   │   ├── Session.php    # Gestion des sessions
│   │   └── helpers.php    # Fonctions utilitaires
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── TransactionController.php
│   │   ├── BudgetController.php
│   │   ├── CategoryController.php
│   │   ├── UserController.php
│   │   ├── AdminController.php
│   │   └── AlertController.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Transaction.php
│   │   ├── Budget.php
│   │   ├── Category.php
│   │   └── Alert.php
│   └── views/
│       ├── auth/          # Login, Register
│       ├── dashboard/     # Tableau de bord
│       ├── transactions/  # CRUD transactions
│       ├── budgets/       # CRUD budgets
│       ├── categories/    # Gestion catégories
│       ├── profile/       # Profil utilisateur
│       ├── admin/         # Administration
│       ├── errors/        # Pages d'erreur
│       └── templates/     # header.php, footer.php
├── public/
│   ├── css/style.css      # Design system complet
│   ├── js/app.js          # JavaScript principal
│   └── images/            # Images & avatars
└── database/
    └── schema.sql         # Schéma MySQL complet
```

---

## ✨ Fonctionnalités

### Authentification
- Inscription / Connexion sécurisée (bcrypt)
- Gestion de session avec CSRF
- Rôles : Utilisateur / Administrateur

### Tableau de Bord
- Résumé revenus, dépenses, solde, taux d'épargne
- Graphique camembert (dépenses par catégorie)
- Graphique linéaire (évolution 6 mois)
- Liste des transactions récentes
- Progression des budgets

### Transactions
- Ajout / Modification / Suppression
- Filtres : type, catégorie, budget, période, recherche
- Attribution automatique à l'auteur

### Budgets
- Budgets personnels et partagés
- Plafonds globaux et par catégorie
- Jauges de progression colorées (vert/orange/rouge)
- Alertes automatiques à 80% et 100%
- Invitation de membres par email

### Catégories
- 12 catégories par défaut (dépenses + revenus)
- Création de catégories personnalisées avec couleur

### Collaboration
- Budget partagé multi-utilisateurs
- Identification de l'auteur de chaque transaction
- Gestion des membres (ajout/retrait)

### Administration
- Vue globale des statistiques
- Gestion des utilisateurs (activer/désactiver/supprimer)
- Changement de rôle (admin ↔ utilisateur)

---

## 🔒 Sécurité

- Mots de passe hachés avec bcrypt (coût 10)
- Tokens CSRF sur tous les formulaires POST
- Requêtes préparées (PDO) — protection injection SQL
- Contrôle d'accès par rôle (RBAC)
- Validation et sanitisation des entrées
- Sessions sécurisées (httponly, samesite)

---

## 🛠️ Technologies

| Couche | Technologie |
|--------|-------------|
| Frontend | HTML5, CSS3 (Vanilla), JavaScript ES6 |
| Backend | PHP 8.1+ (MVC, PDO) |
| Base de données | MySQL 8+ |
| Graphiques | Chart.js 4 |
| Icônes | Lucide Icons |
| Police | Inter (Google Fonts) |
| Serveur | Apache + XAMPP |
