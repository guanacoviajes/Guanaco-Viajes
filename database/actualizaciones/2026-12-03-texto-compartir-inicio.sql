-- Guanaco Viajes · actualización 2026-12-03 (OPCIONAL): título y descripción de la página de inicio.
--
--  · Título (Google y vista previa): «Viajes a medida por Sudamérica y Europa · Guanaco Viajes» → «Viajes a medida y en grupo · Guanaco Viajes»
--  · Descripción: «… por Sudamérica y Europa. …» → «… por Sudamérica, Europa, Asia y África. …»
-- SOLO si todavía tienen el texto original de la instalación. Si ya lo habías cambiado a mano en el panel, no lo toca.
--
--  · Se puede importar más de una vez sin problema.
--  · Es lo mismo que hacer el cambio a mano en el panel: Textos y ajustes → SEO → «Inicio · título (Google)» e «Inicio · descripción».
--  · Para deshacerlo, vuelve a escribir el texto anterior en esos mismos campos del panel.
UPDATE settings
   SET valor = 'Diseñamos viajes a medida y en grupo por Sudamérica, Europa, Asia y África. Cuéntanos tu idea y la convertimos en un viaje pensado para ti.'
 WHERE clave = 'seo.home.description'
   AND valor = 'Diseñamos viajes a medida y en grupo por Sudamérica y Europa. Cuéntanos tu idea y la convertimos en un viaje pensado para ti.';

UPDATE settings
   SET valor = 'Viajes a medida y en grupo · Guanaco Viajes'
 WHERE clave = 'seo.home.title'
   AND valor = 'Viajes a medida por Sudamérica y Europa · Guanaco Viajes';
