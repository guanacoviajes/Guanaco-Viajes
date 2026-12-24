-- Guanaco Viajes · VOLVER ATRÁS de la actualización 2026-12-01 (continentes editables).
--
-- Úsalo solo si necesitas deshacerla. Quita la tabla de continentes y la casilla «viaje largo».
-- NO devuelve «continente» a la lista cerrada de antes: el código anterior funciona igual con texto libre, y volver
-- a la lista cerrada fallaría si ya existen destinos de Asia o África.
-- ATENCIÓN: los destinos de continentes nuevos (Asia, África…) seguirán en la base de datos pero la versión anterior
-- de la web solo muestra Sudamérica y Europa; no se verán hasta que vuelvas a los archivos nuevos.
-- Después hay que volver también a los archivos anteriores (ver docs/ACTUALIZACIONES.md).

DROP TABLE IF EXISTS continents;
ALTER TABLE countries DROP COLUMN viaje_largo;
