-- Création de la base de données
CREATE DATABASE IF NOT EXISTS ulpgl_gestion;
USE ulpgl_gestion;

-- Table Faculté
CREATE TABLE facultes (
    code VARCHAR(10) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    localisation VARCHAR(255) NOT NULL,
    doyen_nom VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table Département
CREATE TABLE departements (
    code VARCHAR(10) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    chef_nom VARCHAR(100) NOT NULL,
    faculte_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (faculte_code) REFERENCES facultes(code) ON DELETE CASCADE
);

-- Table Professeur
CREATE TABLE professeurs (
    matricule VARCHAR(20) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    grade ENUM('ASSISTANT', 'CHEF_DE_TRAVAUX', 'PROFESSEUR_ASSOCIE', 'PROFESSEUR_ORDINAIRE') NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    departement_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (departement_code) REFERENCES departements(code) ON DELETE SET NULL
);

-- Table Étudiant
CREATE TABLE etudiants (
    matricule VARCHAR(20) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    sexe ENUM('M', 'F') NOT NULL,
    adresse TEXT NOT NULL,
    departement_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (departement_code) REFERENCES departements(code) ON DELETE SET NULL
);

-- Table Cours
CREATE TABLE cours (
    code VARCHAR(20) PRIMARY KEY,
    intitule VARCHAR(200) NOT NULL,
    credits INT CHECK (credits BETWEEN 1 AND 6) NOT NULL,
    niveau ENUM('L1', 'L2', 'L3', 'M1', 'M2') NOT NULL,
    professeur_matricule VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (professeur_matricule) REFERENCES professeurs(matricule) ON DELETE SET NULL
);

-- Table Inscription aux cours
CREATE TABLE inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_matricule VARCHAR(20),
    cours_code VARCHAR(20),
    annee_academique VARCHAR(9) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_matricule) REFERENCES etudiants(matricule) ON DELETE CASCADE,
    FOREIGN KEY (cours_code) REFERENCES cours(code) ON DELETE CASCADE,
    UNIQUE KEY unique_inscription (etudiant_matricule, cours_code, annee_academique)
);

-- Table Notes
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscription_id INT,
    note_tp DECIMAL(4,2) CHECK (note_tp BETWEEN 0 AND 20),
    note_examen DECIMAL(4,2) CHECK (note_examen BETWEEN 0 AND 20),
    note_finale DECIMAL(4,2) GENERATED ALWAYS AS (note_tp * 0.4 + note_examen * 0.6) STORED,
    reussi BOOLEAN GENERATED ALWAYS AS (note_tp * 0.4 + note_examen * 0.6 >= 10) STORED,
    FOREIGN KEY (inscription_id) REFERENCES inscriptions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_note (inscription_id)
);

-- Insertion des données de test
INSERT INTO facultes (code, nom, localisation, doyen_nom) VALUES
('FAC001', 'Faculté des Sciences', 'Bâtiment A', 'Prof. Jean MUTOMBO'),
('FAC002', 'Faculté des Lettres', 'Bâtiment B', 'Prof. Marie KABAMBA'),
('FAC003', 'Faculté de Droit', 'Bâtiment C', 'Prof. Pierre LUMUMBA');

INSERT INTO departements (code, nom, chef_nom, faculte_code) VALUES
('DEP001', 'Informatique', 'Dr. Paul KASONGO', 'FAC001'),
('DEP002', 'Mathématiques', 'Dr. Alice MBUYI', 'FAC001'),
('DEP003', 'Langues', 'Dr. Robert KALALA', 'FAC002'); 
