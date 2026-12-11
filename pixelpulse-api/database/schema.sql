-- Schema bazei de date PixelPulse (MySQL / MariaDB)
-- Creează doar tabelele care lipsesc.

CREATE DATABASE IF NOT EXISTS pixelpulse
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE pixelpulse;


CREATE TABLE IF NOT EXISTS categorii (
  id   TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(20)      NOT NULL,
  nume VARCHAR(50)      NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorii_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS autori (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nume VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_autori_nume (nume)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stiri (
  id             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  titlu          VARCHAR(200)     NOT NULL,
  rezumat        TEXT             NOT NULL,
  categorie_id   TINYINT UNSIGNED NOT NULL,
  autor_id       INT UNSIGNED     NOT NULL,
  data_publicare DATE             NOT NULL,
  minute_citire  TINYINT UNSIGNED NOT NULL DEFAULT 3,
  vizualizari    INT UNSIGNED     NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_stiri_data (data_publicare),
  KEY idx_stiri_vizualizari (vizualizari),
  CONSTRAINT fk_stiri_categorie FOREIGN KEY (categorie_id) REFERENCES categorii (id),
  CONSTRAINT fk_stiri_autor     FOREIGN KEY (autor_id)     REFERENCES autori (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS abonati (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email    VARCHAR(150) NOT NULL,
  creat_la TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_abonati_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
