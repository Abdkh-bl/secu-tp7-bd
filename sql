-- TP7 : exercices 3 à 10 (client SQL MySQL)
-- Lancement du client (exo 3) : mysql -u root -p   (mot de passe vide)

-- Exo 4 : création de la base de données
CREATE DATABASE IF NOT EXISTS db_persons CHARACTER SET utf8mb4;

-- Exo 5 : liste des bases de données
SHOW DATABASES;

-- Exo 6 : sélection de la base puis création de la table person
USE db_persons;

CREATE TABLE IF NOT EXISTS person (
    id     INT AUTO_INCREMENT PRIMARY KEY,  -- identifiant généré automatiquement
    nom    VARCHAR(50) NOT NULL,            -- chaîne de caractères
    prenom VARCHAR(50) NOT NULL,            -- chaîne de caractères
    points FLOAT       NOT NULL             -- nombre
);

-- Exo 7 : liste des tables
SHOW TABLES;

-- Exo 8 : lecture du contenu d'une table (LIMIT limite le nombre de lignes)
SELECT table_catalog, table_name, avg_row_length FROM information_schema.partitions LIMIT 5;
SELECT table_name FROM information_schema.partitions LIMIT 5;

-- Exo 9 : structure d'une table
DESCRIBE person;

-- Exo 10 : CRUD (on affiche la table après chaque requête)
-- On vide la table pour pouvoir relancer le script (efface les lignes existantes)
DELETE FROM person;

-- Insertion de 2 lignes
INSERT INTO person VALUES (1, "JOHN", "DOE", 15);
INSERT INTO person VALUES (2, "BOB", "CARLTON", 9);
SELECT * FROM person;

-- Sélection de 2 colonnes
SELECT nom, prenom FROM person;

-- Suppression de la ligne qui a id=2
DELETE FROM person WHERE id = 2;
SELECT * FROM person;

-- Modification de la colonne points de la ligne qui a id=1
UPDATE person SET points = 18 WHERE id = 1;
SELECT * FROM person;
