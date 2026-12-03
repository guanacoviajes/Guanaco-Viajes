-- Guanaco Viajes · actualización 2026-12-03 (OPCIONAL): descripción de la página de inicio con los cuatro continentes.
--
-- Cambia el texto que sale bajo el título al compartir el enlace en WhatsApp y en Google, de
--   «… por Sudamérica y Europa. …»  a  «… por Sudamérica, Europa, Asia y África. …»
-- SOLO si todavía tiene el texto original de la instalación. Si ya lo habías cambiado a mano en el panel, no lo toca.
--
--  · Se puede importar más de una vez sin problema.
--  · Es lo mismo que hacer el cambio a mano en el panel: Textos y ajustes → SEO → «Inicio · descripción».
--  · Para deshacerlo, vuelve a escribir el texto anterior en ese mismo campo del panel.
UPDATE settings
   SET valor = 'Diseñamos viajes a medida y en grupo por Sudamérica, Europa, Asia y África. Cuéntanos tu idea y la convertimos en un viaje pensado para ti.'
 WHERE clave = 'seo.home.description'
   AND valor = 'Diseñamos viajes a medida y en grupo por Sudamérica y Europa. Cuéntanos tu idea y la convertimos en un viaje pensado para ti.';
