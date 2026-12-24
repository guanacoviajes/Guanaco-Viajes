-- Guanaco Viajes · actualización 2026-12-02: página propia para cada viaje en grupo (por ejemplo /viajes-en-grupo/balcanes).
--
-- IMPORTANTE
--  · Importar UNA sola vez, en la base de datos de la web (phpMyAdmin → Importar, o por SSH).
--  · Antes, haz una copia de seguridad de la base de datos (ver docs/ACTUALIZACIONES.md).
--  · Es solo aditiva: añade campos opcionales a cada salida. No borra ni modifica ningún dato.
--  · El orden no importa: la web funciona con o sin este script (sin él, las tarjetas de las salidas siguen
--    llevando a «Pide tu presupuesto» y no existen las fichas).

ALTER TABLE departures
  ADD COLUMN slug          VARCHAR(80)  NULL AFTER titulo,
  ADD COLUMN foto_pos      VARCHAR(30)  NOT NULL DEFAULT '50% 50%' AFTER foto_alt,
  ADD COLUMN duracion      VARCHAR(60)  NOT NULL DEFAULT '' AFTER plazas_texto,
  ADD COLUMN ritmo         VARCHAR(60)  NOT NULL DEFAULT '' AFTER duracion,
  ADD COLUMN lugar_salida  VARCHAR(100) NOT NULL DEFAULT '' AFTER ritmo,
  ADD COLUMN plazas_estado VARCHAR(80)  NOT NULL DEFAULT '' AFTER lugar_salida,
  ADD COLUMN intro         TEXT NULL,
  ADD COLUMN lugares       TEXT NULL,
  ADD COLUMN incluye       TEXT NULL,
  ADD COLUMN no_incluye    TEXT NULL,
  ADD COLUMN condiciones   TEXT NULL,
  ADD COLUMN faqs          TEXT NULL,
  ADD COLUMN seo_title     VARCHAR(160) NULL,
  ADD COLUMN seo_desc      VARCHAR(255) NULL,
  ADD UNIQUE KEY uq_dep_slug (slug);
-- La dirección web (slug) de las salidas que ya existen se genera sola a partir de su título la primera vez que se visita la web
-- (por ejemplo «Balcanes en grupo» → /viajes-en-grupo/balcanes). Se puede cambiar en el panel.
