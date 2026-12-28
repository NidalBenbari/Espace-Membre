DROP DATABASE IF EXISTS espace_membres;
CREATE DATABASE espace_membres;
USE espace_membres;
CREATE TABLE formation(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE,
    nombre_membres INT DEFAULT 0
);

CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    id_formation INT NOT NULL,

    FOREIGN KEY (id_formation) REFERENCES formation(id)
);

CREATE TABLE connexion(
    id_member INT NOT NULL,
    date_creation DATETIME NOT NULL,

    FOREIGN KEY (id_member) REFERENCES users(id)
);
