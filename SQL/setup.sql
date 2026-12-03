-- Az adatbázis teljes szerkezete

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `legendsfodraszat`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `legendsfodraszat`;


-- 1. USERS – Regisztrált felhasználók

CREATE TABLE IF NOT EXISTS `users` (
  `id`              INT          NOT NULL AUTO_INCREMENT,
  `nev`             VARCHAR(100) NOT NULL,
  `email`           VARCHAR(150) NOT NULL,
  `telefon`         VARCHAR(20)  NULL DEFAULT NULL,
  `jelszo_hash`     VARCHAR(255) NOT NULL,
  `is_approved`     TINYINT(1)   NOT NULL DEFAULT 0,
  `is_admin`        TINYINT(1)   NOT NULL DEFAULT 0,
  `letrehozva`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utolso_belepes`  DATETIME     NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2. FOGLALASOK – Időpontfoglalások 

CREATE TABLE IF NOT EXISTS `foglalasok` (
  `id`             INT          NOT NULL AUTO_INCREMENT,
  `fodrasz_id`     INT          NOT NULL DEFAULT 1,
  `kezdo_ido`      DATETIME     NOT NULL,
  `befejezo_ido`   DATETIME     NOT NULL,
  `vendegnev`      VARCHAR(100) NOT NULL,
  `user_id`        INT          NULL DEFAULT NULL,
  `megjegyzes`     TEXT         NULL DEFAULT NULL,
  `emlekeztetett`  TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_fodrasz` (`fodrasz_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_kezdo` (`kezdo_ido`),
  CONSTRAINT `fk_foglalas_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3. PASSWORD_RESETS – Jelszó-visszaállító tokenek

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `email`       VARCHAR(150) NOT NULL,
  `token`       VARCHAR(64)  NOT NULL,
  `lejar`       DATETIME     NOT NULL,
  `felhasznalt` TINYINT(1)   NOT NULL DEFAULT 0,
  `letrehozva`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_token` (`token`),
  KEY `idx_email` (`email`),
  CONSTRAINT `fk_reset_user_email` FOREIGN KEY (`email`)
    REFERENCES `users` (`email`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. ARLISTA – Az admin panelen szerkeszthető árlista

CREATE TABLE IF NOT EXISTS `arlista` (
  `id`      INT          NOT NULL AUTO_INCREMENT,
  `nev`     VARCHAR(150) NOT NULL,
  `ar`      INT          NOT NULL,
  `sorrend` INT          NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Alapértelmezett tételek (csak akkor kerülnek be, ha az árlista még üres)
INSERT INTO `arlista` (`nev`, `ar`, `sorrend`)
SELECT * FROM (
  SELECT 'Férfi hajvágás – Rövid' AS nev, 5000 AS ar, 1 AS sorrend UNION ALL
  SELECT 'Férfi hajvágás – Közép', 5500, 2 UNION ALL
  SELECT 'Férfi hajvágás – Hosszú', 6000, 3 UNION ALL
  SELECT 'Női hajvágás – Rövid', 6000, 4 UNION ALL
  SELECT 'Női hajvágás – Közép', 6500, 5 UNION ALL
  SELECT 'Női hajvágás – Hosszú', 7000, 6 UNION ALL
  SELECT 'Modern hajvágás ollóval', 5500, 7 UNION ALL
  SELECT 'Szakáll vágás', 4500, 8 UNION ALL
  SELECT 'Borotválás', 4000, 9 UNION ALL
  SELECT 'Haj- és szakáll vágás', 8000, 10 UNION ALL
  SELECT 'Gyermek hajvágás', 3000, 11 UNION ALL
  SELECT 'Hajfestés', 9000, 12 UNION ALL
  SELECT 'Hajvasalás', 3000, 13 UNION ALL
  SELECT 'Göndörítés', 3500, 14 UNION ALL
  SELECT 'Hajmosás', 1000, 15
) AS alap
WHERE NOT EXISTS (SELECT 1 FROM `arlista`);

-- 5. SZABADSAG – Az admin által kijelölt szabadnapok

CREATE TABLE IF NOT EXISTS `szabadsag` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `datum`      DATE         NOT NULL,
  `megjegyzes` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_datum` (`datum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 6. LOGIN_KISERLET – Sikertelen bejelentkezések 

CREATE TABLE IF NOT EXISTS `login_kiserlet` (
  `id`        INT          NOT NULL AUTO_INCREMENT,
  `ip`        VARCHAR(45)  NOT NULL,
  `email`     VARCHAR(150) NULL DEFAULT NULL,
  `idopont`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip_ido` (`ip`, `idopont`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ADMIN FIÓK LÉTREHOZÁSA
-- Regisztrálj egy fiókot a weboldalon, majd állítsd adminná:
-- UPDATE users SET is_approved = 1, is_admin = 1 WHERE email = 'sajat@email.cim';
-- vagy a phpmyadmin oldalon válaszd a Módosítás-t és állítsd az is_approved és az is_admin értéket 1-re.
-- Ezután jelentkezz ki és be újra.

