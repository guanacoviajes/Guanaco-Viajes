-- Guanaco Viajes · VOLVER ATRÁS de la actualización 2026-12-02 (fichas de los viajes en grupo).
--
-- Úsalo solo si necesitas deshacerla. Quita los campos que añadió a las salidas.
-- ATENCIÓN: se pierde lo que hayas escrito en esos campos (dirección web, duración, lugares, qué incluye, condiciones,
-- preguntas…). El título, las fechas, el precio, la foto y el resto de cada salida no se tocan.
-- Después hay que volver también a los archivos anteriores (ver docs/ACTUALIZACIONES.md).

ALTER TABLE departures
  DROP INDEX uq_dep_slug,
  DROP COLUMN seo_desc,
  DROP COLUMN seo_title,
  DROP COLUMN faqs,
  DROP COLUMN condiciones,
  DROP COLUMN no_incluye,
  DROP COLUMN incluye,
  DROP COLUMN lugares,
  DROP COLUMN intro,
  DROP COLUMN plazas_estado,
  DROP COLUMN lugar_salida,
  DROP COLUMN ritmo,
  DROP COLUMN duracion,
  DROP COLUMN foto_pos,
  DROP COLUMN slug;
