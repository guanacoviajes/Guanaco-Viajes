# Textos legales: provisionales hasta tener la agencia propia

Los cuatro textos legales (`aviso-legal`, `politica-de-privacidad`, `politica-de-cookies` y `condiciones-generales`) son una **base provisional**.
Figura como titular y responsable del tratamiento **Daniel Conti** (nombre comercial Guanaco Viajes) con el correo `hola@guanacoviajes.es`.
Se han quitado todos los datos de la anterior agencia colaboradora y las secciones de su plataforma de agentes.

**Estos textos no los ha revisado un abogado.** Deben revisarse antes de promocionar la web.

## Datos que faltan (cuando existan, se añaden en un solo cambio)

- Número de registro de agencia de viajes (Turismo de la Comunidad de Madrid).
- Razón social y CIF/NIF de la agencia, y domicilio.
- Teléfono de contacto legal, si se quiere incluir.
- Texto de consentimiento de los formularios (ahora: «Responsable del tratamiento: Daniel Conti (Guanaco Viajes)») y la línea del pie de página (*Textos y ajustes → Pie → Línea sobre la agencia*).
- Si se añade analítica o publicidad, ampliar la política de cookies (hoy solo describe cookies técnicas).

## Dónde se cambia cada cosa

| Qué | Dónde |
|---|---|
| Los cuatro textos legales | Panel → *Páginas y legales* |
| Línea del pie de página | Panel → *Textos y ajustes → Pie → Línea sobre la agencia* |
| Consentimiento de los formularios | `app/Services/FormOptions.php` (y los textos de `contacto.php` y `presupuesto.php`) |
| Responsable en los correos de acuse | `app/Services/RequestMail.php` |

Cuando todo esté revisado, marca la casilla «revisado» en *Páginas y legales*.
