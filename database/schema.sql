-- ============================================================
-- Application de Gestion Collaborative de Budget Personnel
-- Schéma de Base de Données MySQL
-- ============================================================

CREATE DATABASE IF NOT EXISTS budget_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE budget_app;

-- -----------------------------------------------
-- Table: users
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                VARCHAR(100) NOT NULL,
    email               VARCHAR(150) NOT NULL UNIQUE,
    password            VARCHAR(255) NOT NULL,
    role                ENUM('user','admin') NOT NULL DEFAULT 'user',
    avatar              VARCHAR(255) DEFAULT NULL,
    is_active           TINYINT(1) NOT NULL DEFAULT 1,
    deletion_requested  TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Workflow §5.2 CdC : demande de suppression utilisateur',
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Migration pour base existante :
-- ALTER TABLE users ADD COLUMN deletion_requested TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Workflow §5.2 CdC';

-- -----------------------------------------------
-- Table: categories
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED DEFAULT NULL COMMENT 'NULL = catégorie par défaut',
    name        VARCHAR(100) NOT NULL,
    icon        VARCHAR(50)  NOT NULL DEFAULT 'tag',
    color       VARCHAR(7)   NOT NULL DEFAULT '#6C63FF',
    type        ENUM('income','expense','both') NOT NULL DEFAULT 'expense',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: budgets
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS budgets (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_id        INT UNSIGNED NOT NULL,
    name            VARCHAR(150) NOT NULL,
    description     TEXT DEFAULT NULL,
    period          ENUM('monthly','weekly','custom') NOT NULL DEFAULT 'monthly',
    start_date      DATE NOT NULL,
    end_date        DATE DEFAULT NULL,
    total_limit     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    is_shared       TINYINT(1) NOT NULL DEFAULT 0,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: budget_members
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS budget_members (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    budget_id   INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    role        ENUM('owner','member') NOT NULL DEFAULT 'member',
    joined_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_member (budget_id, user_id),
    FOREIGN KEY (budget_id) REFERENCES budgets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: budget_category_limits
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS budget_category_limits (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    budget_id       INT UNSIGNED NOT NULL,
    category_id     INT UNSIGNED NOT NULL,
    limit_amount    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    UNIQUE KEY unique_budget_cat (budget_id, category_id),
    FOREIGN KEY (budget_id)   REFERENCES budgets(id)    ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: transactions
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS transactions (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    budget_id       INT UNSIGNED DEFAULT NULL,
    category_id     INT UNSIGNED DEFAULT NULL,
    type            ENUM('income','expense') NOT NULL,
    amount          DECIMAL(12,2) NOT NULL,
    date            DATE NOT NULL,
    description     VARCHAR(255) DEFAULT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)       ON DELETE CASCADE,
    FOREIGN KEY (budget_id)   REFERENCES budgets(id)     ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: alerts
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS alerts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    budget_id   INT UNSIGNED DEFAULT NULL,
    type        ENUM('warning','danger','info') NOT NULL DEFAULT 'info',
    message     VARCHAR(255) NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (budget_id) REFERENCES budgets(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Données initiales
-- ============================================================

-- Catégories par défaut
INSERT INTO categories (user_id, name, icon, color, type) VALUES
(NULL, 'Alimentation',      'shopping-cart',  '#FF6B6B', 'expense'),
(NULL, 'Transport',         'car',            '#FFB347', 'expense'),
(NULL, 'Logement',          'home',           '#6C63FF', 'expense'),
(NULL, 'Santé',             'heart',          '#00D4AA', 'expense'),
(NULL, 'Loisirs',           'music',          '#3FC6F1', 'expense'),
(NULL, 'Éducation',         'book',           '#A78BFA', 'expense'),
(NULL, 'Vêtements',         'shirt',          '#F472B6', 'expense'),
(NULL, 'Épargne',           'piggy-bank',     '#34D399', 'expense'),
(NULL, 'Salaire',           'briefcase',      '#00D4AA', 'income'),
(NULL, 'Freelance',         'laptop',         '#3FC6F1', 'income'),
(NULL, 'Investissements',   'trending-up',    '#A78BFA', 'income'),
(NULL, 'Autres revenus',    'plus-circle',    '#6C63FF', 'income');

-- Administrateur par défaut (mot de passe: Admin@1234)
INSERT INTO users (name, email, password, role) VALUES
('Administrateur', 'admin@budget.app', '$2y$10$sXCe.IkkpMfDNJf7Ly37Fu7rDK4YAHnwU/66dJMU0v7YFPqKTy8Wm', 'admin');
