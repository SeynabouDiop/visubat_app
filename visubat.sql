CREATE DATABASE IF NOT EXISTS visubat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE visubat;

CREATE TABLE administrateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('digiplanit','promoteur') DEFAULT 'digiplanit',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE sites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    description TEXT NULL,
    admin_site_id INT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_site_id) REFERENCES administrateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE niveaux (
    id INT PRIMARY KEY AUTO_INCREMENT,
    site_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    ordre INT DEFAULT 0,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cameras (
    id INT PRIMARY KEY AUTO_INCREMENT,
    niveau_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    type ENUM('fixe','rotative') DEFAULT 'fixe',
    qualite ENUM('HD','normale') DEFAULT 'HD',
    mode_enregistrement ENUM('continu','optimise') DEFAULT 'continu',
    url_live VARCHAR(255) NULL,
    actif TINYINT(1) DEFAULT 1,
    date_installation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (niveau_id) REFERENCES niveaux(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enregistrements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    camera_id INT NOT NULL,
    fichier VARCHAR(255) NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    taille_ko INT NULL,
    FOREIGN KEY (camera_id) REFERENCES cameras(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE utilisateurs_finaux (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    site_id INT NOT NULL,
    niveau_id INT NULL,
    actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
    FOREIGN KEY (niveau_id) REFERENCES niveaux(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE acces_videos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT NOT NULL,
    camera_id INT NOT NULL,
    mode ENUM('live','replay') NOT NULL,
    date_heure_vue DATETIME NULL,
    adresse_ip VARCHAR(45) NOT NULL,
    date_acces DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs_finaux(id) ON DELETE CASCADE,
    FOREIGN KEY (camera_id) REFERENCES cameras(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE alertes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    camera_id INT NOT NULL,
    type ENUM('mouvement','hors_ligne','autre') NOT NULL,
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_alerte DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (camera_id) REFERENCES cameras(id) ON DELETE CASCADE
) ENGINE=InnoDB;