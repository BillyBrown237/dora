-- =====================================================
-- Dora RH — Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS dora_rh
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dora_rh;

-- Job titles lookup
CREATE TABLE postes (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    UNIQUE KEY uq_poste (libelle)
);

-- Leave types lookup
CREATE TABLE types_conge (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    libelle      VARCHAR(100) NOT NULL,
    jours_par_an INT NULL,
    UNIQUE KEY uq_type_conge (libelle)
);

-- Employees (also app users — role NULL = no login)
-- Created before departements to resolve circular FK
CREATE TABLE employes (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NULL,
    email            VARCHAR(150) NOT NULL,
    telephone        VARCHAR(30)  NULL,
    departement_id   INT NULL,                      -- FK added after departements
    poste_id         INT NULL REFERENCES postes(id) ON DELETE SET NULL,
    type_contrat     ENUM('CDI','CDD','Stage','Alternance','Freelance') NULL,
    date_embauche    DATE NULL,
    date_fin_contrat DATE NULL,
    salaire          DECIMAL(10,2) NULL,
    statut           ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    adresse          TEXT NULL,
    -- App access (NULL = kiosk-only, no login)
    password         VARCHAR(255) NULL,
    role             ENUM('admin','hr','employee') NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_email (email)
);

-- Departments (responsable → employes)
CREATE TABLE departements (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(100) NOT NULL,
    responsable_id INT NULL,
    description    TEXT NULL,
    email          VARCHAR(150) NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_dept_responsable
        FOREIGN KEY (responsable_id) REFERENCES employes(id) ON DELETE SET NULL
);

-- Close the circular FK
ALTER TABLE employes
    ADD CONSTRAINT fk_emp_dept
    FOREIGN KEY (departement_id) REFERENCES departements(id) ON DELETE SET NULL;

-- Kiosk PINs (separate from app password)
CREATE TABLE employe_pins (
    employe_id INT PRIMARY KEY,
    code_hash  VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pin_emp FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE
);

-- Attendance
CREATE TABLE presences (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    employe_id   INT NOT NULL,
    date         DATE NOT NULL,
    heure_entree TIME NULL,
    heure_sortie TIME NULL,
    statut       ENUM('Present','Absent','Holiday') NOT NULL DEFAULT 'Present',
    notes        TEXT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_presence_jour (employe_id, date),
    CONSTRAINT fk_presence_emp FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE
);

-- Leaves
CREATE TABLE conges (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    employe_id     INT NOT NULL,
    type_conge_id  INT NOT NULL,
    date_debut     DATE NOT NULL,
    date_fin       DATE NOT NULL,
    raison         TEXT NULL,
    statut         ENUM('Pending','Approved','Denied') NOT NULL DEFAULT 'Pending',
    approved_by    INT NULL,
    approved_at    TIMESTAMP NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_conge_emp  FOREIGN KEY (employe_id)    REFERENCES employes(id)     ON DELETE CASCADE,
    CONSTRAINT fk_conge_type FOREIGN KEY (type_conge_id) REFERENCES types_conge(id),
    CONSTRAINT fk_conge_by   FOREIGN KEY (approved_by)   REFERENCES employes(id)     ON DELETE SET NULL
);

-- Leave balance allocations per employee per year
CREATE TABLE soldes_conge (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    employe_id    INT NOT NULL,
    type_conge_id INT NOT NULL,
    annee         YEAR NOT NULL,
    jours_alloues DECIMAL(5,1) NOT NULL DEFAULT 0,
    UNIQUE KEY uq_solde (employe_id, type_conge_id, annee),
    CONSTRAINT fk_solde_emp  FOREIGN KEY (employe_id)    REFERENCES employes(id)     ON DELETE CASCADE,
    CONSTRAINT fk_solde_type FOREIGN KEY (type_conge_id) REFERENCES types_conge(id)
);

-- ── Seed data ─────────────────────────────────────────────

INSERT INTO postes (libelle) VALUES
    ('Développeur'), ('Designer'), ('Chef de projet'),
    ('Comptable'), ('Responsable RH'), ('Commercial'),
    ('Assistant'), ('Directeur');

INSERT INTO types_conge (libelle, jours_par_an) VALUES
    ('Congés payés',   25),
    ('Maladie',        NULL),
    ('Personnel',       5),
    ('Maternité/Paternité', NULL),
    ('Formation',      NULL);
