-- 1. Créer la base de données pour mon livre d'or
CREATE DATABASE livredor;

-- 1.2 Je précise que je veux spécifiquement utiliser cette base de données
USE livredor;

-- 2. Création du tableau qui accueillera les messages du formulaire
-- J'utilise des VARCHAR pour les champs nom, email, aime et revenir car il s'agit de texte assez court dans tous les cas
-- J'utilise DATE spécifiquement pour le calendrier car il s'agit d'un type existant en SQL
-- J'utilise TEXT pour retours car il est possible pour les gens de faire des retours de différentes longueurs, je ne souhaite pas essayer de limiter les utilisateurs en fixant une limite maximum
CREATE TABLE livre (
    clef       INT AUTO_INCREMENT PRIMARY KEY, 
    nom        VARCHAR(50)  NOT NULL,
    email      VARCHAR(50) NOT NULL,
    calendrier DATE,
    aime       VARCHAR(50),                    
    retours    TEXT NOT NULL,
    revenir    VARCHAR(50)
);

-- 3. Utilisateur dédié pour le site
CREATE USER 'okami'@'localhost' IDENTIFIED BY 'MOT_DE_PASSE';
-- 3.2 Il ne peut que lire et ajouter les messages (il ne peut pas, par exemple, supprimer un tableau de ma base de données)
GRANT SELECT, INSERT ON livredor.* TO 'okami'@'localhost';

-- 4. Vérifications : la table existe-t-elle ? De quoi est-elle composée ? Quels droits a 'okami'@'localhost' ?
SHOW TABLES;
DESCRIBE livre;
SHOW GRANTS FOR 'okami'@'localhost';

-- 5. Changement du tableau car je me suis rendu compte que 50 caractères pour un email peut être un peu juste, notamment quand l'adresse n'est pas générique (exemple : les adresses universitaires assez longues)
ALTER TABLE livre MODIFY email VARCHAR(150) NOT NULL;

-- 5.2 J'ai fait la même chose pour "aime", une simple précaution
ALTER TABLE livre MODIFY aime VARCHAR(150) NOT NULL;

-- 6. Vérifier le contenu du tableau une fois le formulaire fonctionnel 
SELECT * FROM livre;

-- Ce qui suit est le SQL présent dans mon fichier forms.php
-- 7. Je mets dans mon tableau "livre" les variables qui ont été définies et complétées au sein de mon formulaire
-- Chaque ? correspond à la valeur de la colonne de "livre" correspondante. Par exemple, le premier ? correspond à "nom", le deuxième ? correspond à "email" et ainsi de suite
-- Il faut donc faire attention à l'ordre

INSERT INTO livre (nom, email, calendrier, aime, retours, revenir) VALUES (?, ?, ?, ?, ?, ?);

-- 8. Ici, nous allons chercher les informations mentionnées (nom, calendrier, aime, retours, revenir) dans le tableau livre, spécifiquement en ordre décroissant afin d'afficher les messages les plus récents en premier

query("SELECT nom, calendrier, aime, retours, revenir FROM livre ORDER BY clef DESC");