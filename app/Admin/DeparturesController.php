<?php
declare(strict_types=1);

namespace App\Admin;

use App\Core\Request;
use App\Core\Schema;
use App\Repositories\Countries;
use App\Repositories\Departures;
use App\Core\Text;

final class DeparturesController extends CrudController
{
    protected function cfg(): array
    {
        Departures::ensureSlugs();
        return [
            'unique' => Departures::hasDetail() ? ['slug'] : [],
            'table' => 'departures', 'section' => 'salidas', 'path' => '/admin/salidas', 'singular' => 'salida', 'plural' => 'Viajes en grupo',
            'create' => 'Añadir una salida', 'delete' => true, 'order' => 'publicada DESC, fecha_inicio IS NULL, fecha_inicio, orden, id',
            'intro' => 'Las salidas publicadas sustituyen a los huecos «Próximamente» de la página de viajes en grupo (siempre se muestran al menos tres). Las que ya han terminado dejan de mostrarse solas.',
            'help' => 'Cada salida publicada tiene su <b>propia página</b> (por ejemplo <code>/viajes-en-grupo/balcanes</code>) con el viaje, los lugares, qué incluye, el precio y las condiciones. Todos los bloques de la ficha son opcionales: el que dejes vacío no se muestra. Escribe los datos cuando estén confirmados.'
                . (Departures::hasDetail() ? '' : '<br><b>Aviso:</b> faltan los campos de la ficha de cada viaje. Importa la actualización de la base de datos <code>2026-12-02-viajes-en-grupo.sql</code> (ver docs/ACTUALIZACIONES.md).'),
            'viewUrl' => static fn(array $r): string => !empty($r['slug']) ? '/viajes-en-grupo/' . $r['slug'] : '/viajes-en-grupo',
            'deleteConfirm' => '¿Eliminar esta salida? No se puede deshacer.',
            'deleteHint' => 'Para ocultarla sin borrarla, desmarca «Publicada».',
            'columns' => [
                ['Salida', static fn($r) => e($r['titulo'])],
                ['Fechas', static fn($r) => e(Text::rangeEs($r['fecha_inicio'], $r['fecha_fin']) ?: '—')],
                ['Desde', static fn($r) => e($r['precio_desde'] ?: '—')],
                ['Estado', static function ($r) {
                    if (!$r['publicada']) {
                        return '<span class="tag draft">Sin publicar</span>';
                    }
                    return ($r['fecha_fin'] && $r['fecha_fin'] < date('Y-m-d')) ? '<span class="tag warn">Terminada</span>' : '<span class="tag pub">Publicada</span>';
                }],
            ],
        ];
    }

    protected function defaults(): array
    {
        return ['plazas_texto' => 'Grupo de 10 a 12 personas'];
    }

    protected function fields(?array $row): array
    {
        $paises = ['' => 'Sin país concreto'];
        foreach (Countries::all() as $c) {
            $paises[(string) $c['id']] = $c['nombre'];
        }
        $d = Departures::hasDetail();
        $campos = [
            ['name' => 'titulo', 'label' => 'Título de la salida', 'required' => true, 'max' => 160, 'slugFrom' => $d],
        ];
        if ($d) {
            $campos[] = ['name' => 'slug', 'label' => 'Dirección web (slug)', 'type' => 'slug', 'required' => true, 'max' => 80,
                'help' => 'Aparece en la URL: /viajes-en-grupo/balcanes. Mejor corta. Cambiarla rompe los enlaces antiguos a esta salida.'];
        }
        array_push($campos,
            ['name' => 'country_id', 'label' => 'País', 'type' => 'select', 'options' => $paises, 'null' => null, 'help' => 'Si eliges un país, la salida también aparece en su ficha.'],
            ['name' => 'descripcion', 'label' => 'Descripción breve', 'type' => 'textarea', 'max' => 600, 'help' => 'Sale en la tarjeta de la página de viajes en grupo y bajo el título de la ficha.'],
            ['name' => 'fecha_inicio', 'label' => 'Primer día', 'type' => 'date'],
            ['name' => 'fecha_fin', 'label' => 'Último día', 'type' => 'date'],
            ['name' => 'plazas_texto', 'label' => 'Tamaño del grupo', 'max' => 80, 'help' => 'Por ejemplo: «Grupo de 10 a 12 personas».'],
            ['name' => 'precio_desde', 'label' => 'Precio «desde»', 'max' => 40, 'help' => 'Escríbelo con el símbolo, por ejemplo: «2.450 €». Se muestra como «Desde 2.450 €».'],
        );
        if ($d) {
            array_push($campos,
                ['name' => 'duracion', 'label' => 'Duración', 'max' => 60, 'help' => 'Por ejemplo: «10 días».'],
                ['name' => 'ritmo', 'label' => 'Ritmo (opcional)', 'max' => 60, 'help' => 'Por ejemplo: «Tranquilo».'],
                ['name' => 'lugar_salida', 'label' => 'Salida y regreso', 'max' => 100, 'help' => 'Por ejemplo: «Tirana».'],
                ['name' => 'plazas_estado', 'label' => 'Plazas libres (opcional)', 'max' => 80, 'help' => 'Por ejemplo: «Quedan 8». Lo actualizas tú a mano; si lo dejas vacío no se muestra.'],
            );
        }
        array_push($campos,
            ['name' => 'foto', 'label' => 'Foto', 'type' => 'image', 'help' => 'Sale en la tarjeta (vertical) y como cabecera de la ficha (horizontal). Sube la original, sin reducirla.'],
            ['name' => 'foto_alt', 'label' => 'Descripción de la foto', 'max' => 200],
        );
        if ($d) {
            array_push($campos,
                ['name' => 'foto_pos', 'label' => 'Encuadre de la foto en la cabecera', 'type' => 'pos'],
                ['name' => 'intro', 'label' => 'El viaje: presentación (opcional)', 'type' => 'textarea', 'max' => 1500, 'help' => 'Unas líneas que cuentan el espíritu del viaje. Para separar párrafos, deja una línea en blanco.'],
                ['name' => 'lugares', 'type' => 'blocks', 'list' => 'lugares', 'noun' => 'lugar', 'label' => 'Lo que vamos a ver (opcional, hasta 8)',
                    'help' => 'Cada lugar sale como una tarjeta con su foto, su nombre y una línea de descripción. Mejor fotos horizontales.'],
                ['name' => 'incluye', 'label' => 'Qué incluye (opcional)', 'type' => 'textarea', 'max' => 1500, 'help' => 'Una cosa por línea (hasta 12).'],
                ['name' => 'no_incluye', 'label' => 'Qué no incluye (opcional)', 'type' => 'textarea', 'max' => 1500, 'help' => 'Una cosa por línea (hasta 12).'],
                ['name' => 'condiciones', 'type' => 'blocks', 'list' => 'condiciones', 'noun' => 'condición', 'label' => 'Precio y condiciones (opcional, hasta 8)',
                    'help' => 'Cada fila lleva un título corto y su texto: por ejemplo Precio, Reserva, Cancelación, Documentación. Revísalo con las condiciones generales de contratación.'],
                ['name' => 'faqs', 'type' => 'blocks', 'list' => 'faqs', 'noun' => 'pregunta', 'label' => 'Preguntas frecuentes (opcional, hasta 6)',
                    'help' => 'Se muestran desplegables y se envían también a Google.'],
                ['name' => 'seo_title', 'label' => 'Título para buscadores (opcional)', 'max' => 160, 'help' => 'Si lo dejas vacío se usa «Título · Viaje en grupo · Guanaco Viajes».'],
                ['name' => 'seo_desc', 'label' => 'Descripción para buscadores (opcional)', 'type' => 'textarea', 'max' => 255, 'help' => 'Si lo dejas vacío se usa la descripción breve.'],
            );
        }
        array_push($campos,
            ['name' => 'publicada', 'label' => 'Publicada (visible en la web)', 'type' => 'check'],
            ['name' => 'orden', 'label' => 'Orden (si hay varias en la misma fecha)', 'type' => 'number', 'min' => 0, 'max' => 999, 'default' => 0],
        );
        return $campos;
    }

    protected function validate(array &$data, ?array $row): array
    {
        $e = [];
        if (!empty($data['fecha_inicio']) && !empty($data['fecha_fin']) && $data['fecha_fin'] < $data['fecha_inicio']) {
            $e['fecha_fin'] = 'El último día no puede ser anterior al primero.';
        }
        if (!empty($data['publicada']) && empty($data['fecha_inicio'])) {
            $e['fecha_inicio'] = 'Para publicar una salida indica al menos su primer día.';
        }
        $data['country_id'] = ($data['country_id'] ?? '') === '' ? null : (int) $data['country_id'];
        return $e;
    }
}
