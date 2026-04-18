CREATE DATABASE hotel_db;
USE hotel_db;

-- Table for users
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'receptionniste', 'client') NOT NULL
);

-- Table for rooms
CREATE TABLE chambres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(50) NOT NULL,
    type ENUM('single', 'double', 'suite') NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    statut ENUM('disponible', 'reserve') NOT NULL
);

-- Table for reservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT,
    chambre_id INT,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('confirmee', 'annulee', 'en_attente') NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (chambre_id) REFERENCES chambres(id)
);


