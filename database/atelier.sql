-- XAMPP / phpMyAdmin SQL
-- Base: atelier
-- Table: ateliers (id, nom, emailformateur, nbrparticipant, status)
--
-- Règles demandées:
-- - nom: obligatoire, string min 5 caractères
-- - emailformateur: obligatoire, format email valide
-- - nbrparticipant: entier positif, strictement > 15
-- - status: boolean, par défaut TRUE
--
-- Remarque: les CHECK ne sont pas toujours appliqués selon la version MySQL,
-- donc on ajoute des TRIGGERS pour garantir les validations.

CREATE DATABASE IF NOT EXISTS atelier
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE atelier;

CREATE TABLE IF NOT EXISTS ateliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(255) NOT NULL,
  emailformateur VARCHAR(255) NOT NULL,
  nbrparticipant INT NOT NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT chk_nom_len CHECK (CHAR_LENGTH(TRIM(nom)) >= 5),
  CONSTRAINT chk_nbrparticipant CHECK (nbrparticipant > 15),
  CONSTRAINT chk_email_format CHECK (emailformateur REGEXP '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$'),
  CONSTRAINT chk_status_bool CHECK (status IN (0, 1))
);

DROP TRIGGER IF EXISTS bi_ateliers_validate;
DROP TRIGGER IF EXISTS bu_ateliers_validate;

DELIMITER $$

CREATE TRIGGER bi_ateliers_validate
BEFORE INSERT ON ateliers
FOR EACH ROW
BEGIN
  IF NEW.nom IS NULL OR CHAR_LENGTH(TRIM(NEW.nom)) < 5 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nom: minimum 5 caractères (obligatoire)';
  END IF;

  IF NEW.emailformateur IS NULL OR TRIM(NEW.emailformateur) = '' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: obligatoire';
  END IF;

  IF NEW.emailformateur IS NOT NULL AND NEW.emailformateur NOT REGEXP '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: format invalide';
  END IF;

  IF NEW.nbrparticipant IS NULL OR NEW.nbrparticipant <= 15 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nbrparticipant: doit être > 15';
  END IF;

  IF NEW.status IS NULL THEN
    SET NEW.status = 1;
  END IF;

  IF NEW.status NOT IN (0, 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'status: doit être true/false';
  END IF;
END$$

CREATE TRIGGER bu_ateliers_validate
BEFORE UPDATE ON ateliers
FOR EACH ROW
BEGIN
  IF NEW.nom IS NULL OR CHAR_LENGTH(TRIM(NEW.nom)) < 5 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nom: minimum 5 caractères (obligatoire)';
  END IF;

  IF NEW.emailformateur IS NULL OR TRIM(NEW.emailformateur) = '' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: obligatoire';
  END IF;

  IF NEW.emailformateur IS NOT NULL AND NEW.emailformateur NOT REGEXP '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: format invalide';
  END IF;

  IF NEW.nbrparticipant IS NULL OR NEW.nbrparticipant <= 15 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nbrparticipant: doit être > 15';
  END IF;

  IF NEW.status IS NULL THEN
    SET NEW.status = 1;
  END IF;

  IF NEW.status NOT IN (0, 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'status: doit être true/false';
  END IF;
END$$

DELIMITER ;

-- Données de test (optionnel)
INSERT INTO ateliers (nom, emailformateur, nbrparticipant, status)
VALUES
  ('Atelier Angular', 'formateur@example.com', 20, 1),
  ('Atelier MySQL', 'mysql.trainer@example.com', 30, 1);

