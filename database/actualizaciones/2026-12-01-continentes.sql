-- Guanaco Viajes · actualización 2026-12-01: continentes editables desde el panel (Asia y África incluidos)
-- y casilla «viaje largo» en cada destino.
--
-- IMPORTANTE
--  · Importar UNA sola vez, en la base de datos de la web (phpMyAdmin → Importar, o por SSH).
--  · Antes, haz una copia de seguridad de la base de datos (ver docs/ACTUALIZACIONES.md).
--  · Es aditiva: no borra ni modifica ningún texto, foto ni destino. Solo cambia «continente» de una lista cerrada
--    (Sudamérica/Europa) a un texto libre, crea la tabla de continentes y añade una casilla a cada destino.
--  · El orden no importa: la web funciona con o sin este script (sin él, solo se ven Sudamérica y Europa).
--  · Si algo falla, 2026-12-01-continentes-VOLVER-ATRAS.sql lo deshace.

-- 1 · El continente de cada destino deja de ser una lista cerrada (los valores actuales se conservan)
ALTER TABLE countries MODIFY continente VARCHAR(60) NOT NULL;

-- 2 · Casilla «viaje largo» de cada destino (el formulario no ofrece «fin de semana largo» si hay alguno marcado)
ALTER TABLE countries ADD COLUMN viaje_largo TINYINT(1) NOT NULL DEFAULT 0 AFTER continente;
UPDATE countries SET viaje_largo = 1 WHERE continente = 'sudamerica';

-- 3 · Tabla de continentes
CREATE TABLE IF NOT EXISTS continents (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  slug        VARCHAR(60)   NOT NULL,
  nombre      VARCHAR(80)   NOT NULL,
  orden       SMALLINT      NOT NULL DEFAULT 0,
  seo_title   VARCHAR(160)  NULL,
  seo_desc    VARCHAR(255)  NULL,
  publicado   TINYINT(1)    NOT NULL DEFAULT 1,
  created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_continents_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4 · Los continentes actuales y los dos nuevos (un continente sin destinos publicados no se ve en la web)
INSERT IGNORE INTO continents (slug, nombre, orden) VALUES
('sudamerica', 'Sudamérica', 1),
('europa',     'Europa',     2),
('asia',       'Asia',       3),
('africa',     'África',     4);
