-- Le schéma de la médiathèque (MySQL ou MariaDB).
-- Les statuts 'disponible' et 'emprunté' sont exactement les valeurs de l'enum PHP Statut.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS mediatheque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mediatheque;

DROP TABLE IF EXISTS emprunts;
DROP TABLE IF EXISTS membres;
DROP TABLE IF EXISTS documents;

CREATE TABLE documents (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reference       VARCHAR(20) NOT NULL,
    type            ENUM('livre', 'livre_numerique', 'dvd', 'magazine') NOT NULL,
    titre           VARCHAR(255) NOT NULL,
    createur        VARCHAR(255) NULL,
    isbn            VARCHAR(20) NULL,
    duree_minutes   SMALLINT UNSIGNED NULL,
    numero          INT UNSIGNED NULL,
    statut          ENUM('disponible', 'emprunte') NOT NULL DEFAULT 'disponible',
    cree_le         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_documents_reference (reference)
) ENGINE = InnoDB;


CREATE TABLE membres (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    numero_carte    VARCHAR(20) NOT NULL,
    nom             VARCHAR(120) NOT NULL,
    email           VARCHAR(190) NOT NULL,
    cree_le         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_membres_carte (numero_carte),
    UNIQUE KEY uq_membres_email (email)
) ENGINE = InnoDB;


CREATE TABLE emprunts (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    document_id     INT UNSIGNED NOT NULL,
    membre_id       INT UNSIGNED NOT NULL,
    emprunte_le     DATE NOT NULL,
    retour_prevu_le DATE NOT NULL,
    rendu_le        DATE NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_emprunts_document
        FOREIGN KEY (document_id) REFERENCES documents (id),
    CONSTRAINT fk_emprunts_membre
        FOREIGN KEY (membre_id) REFERENCES membres (id)
) ENGINE = InnoDB;