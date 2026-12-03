<?php
declare(strict_types=1);

namespace App\Admin;

use App\Core\Database;
use App\Core\Http;
use App\Core\Request;
use App\Repositories\Continents;

/** Continentes de la web (Sudamérica, Europa, Asia, África…): se editan igual que los destinos. */
final class ContinentsController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'table' => 'continents', 'section' => 'destinos', 'path' => '/admin/continentes', 'singular' => 'continente', 'plural' => 'Continentes',
            'create' => 'Añadir un continente', 'delete' => true, 'order' => 'orden, nombre', 'unique' => ['slug'],
            'intro' => 'Los continentes que agrupan los destinos en el menú, en la página de destinos y en el formulario de presupuesto. Un continente no se ve en la web hasta que tiene al menos un destino publicado. Los destinos se crean en la sección Destinos.',
            'links' => [['/admin/destinos', 'Ver destinos']],
            'help' => 'Cada continente tiene su propia página, por ejemplo <code>/destinos/asia</code>. Después de crearlo, añade sus países en <a href="/admin/destinos">Destinos → Añadir un destino</a> y elige este continente.',
            'deleteConfirm' => '¿Eliminar este continente? Solo se puede si no tiene destinos. No se puede deshacer.',
            'deleteHint' => 'Si solo quieres ocultarlo temporalmente, desmarca «Publicado» en lugar de eliminarlo.',
            'viewUrl' => static fn(array $r): string => '/destinos/' . $r['slug'],
            'columns' => [
                ['Continente', static fn($r) => e($r['nombre'])],
                ['Destinos', static fn($r) => Continents::countriesIn((string) $r['slug'])],
                ['Orden', static fn($r) => (int) $r['orden']],
                ['Estado', static fn($r) => $r['publicado'] ? '<span class="tag pub">Publicado</span>' : '<span class="tag draft">Oculto</span>'],
            ],
        ];
    }

    protected function defaults(): array
    {
        $max = 0;
        foreach (Continents::all() as $c) {
            $max = max($max, (int) $c['orden']);
        }
        return ['publicado' => '1', 'orden' => (string) ($max + 1)];
    }

    protected function fields(?array $row): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre', 'required' => true, 'max' => 80, 'slugFrom' => true, 'help' => 'Tal como se verá en la web, por ejemplo: «Asia» o «África».'],
            ['name' => 'slug', 'label' => 'Dirección web (slug)', 'type' => 'slug', 'required' => true, 'max' => 60,
                'help' => 'Aparece en la URL: /destinos/asia. Si la cambias, los destinos de este continente se actualizan solos, pero los enlaces antiguos dejan de funcionar.'],
            ['name' => 'orden', 'label' => 'Orden', 'type' => 'number', 'min' => 0, 'max' => 999, 'help' => 'Los números más bajos salen primero en el menú, el pie y las pestañas.'],
            ['name' => 'seo_title', 'label' => 'Título para buscadores (opcional)', 'max' => 160, 'help' => 'Si lo dejas vacío se usa «Viajes a medida a Nombre · Guanaco Viajes».'],
            ['name' => 'seo_desc', 'label' => 'Descripción para buscadores (opcional)', 'type' => 'textarea', 'max' => 255, 'help' => 'Si lo dejas vacío se usa una descripción genérica.'],
            ['name' => 'publicado', 'label' => 'Publicado (visible en la web cuando tenga destinos)', 'type' => 'check'],
        ];
    }

    /** Si aún no se importó la actualización de la base de datos, se explica en lugar de dar error. */
    public function index(Request $r): void
    {
        if (!$this->ready()) {
            $this->flash('error', 'Para gestionar continentes falta importar la actualización de la base de datos «2026-12-01-continentes.sql» (ver docs/ACTUALIZACIONES.md). Mientras tanto la web usa Sudamérica y Europa.');
            $this->redirect('/admin/destinos');
        }
        parent::index($r);
    }

    public function create(Request $r): void
    {
        $this->ready() || $this->index($r);
        parent::create($r);
    }

    protected function afterSave(int $id, array $data, ?array $row, Request $r): void
    {
        // Si se cambia la dirección web, sus destinos la siguen para no quedarse huérfanos.
        if ($row && isset($data['slug']) && $row['slug'] !== $data['slug']) {
            Database::run('UPDATE countries SET continente = ? WHERE continente = ?', [$data['slug'], $row['slug']]);
        }
        Continents::forget();
    }

    public function destroy(Request $r, string $id): void
    {
        $row = $this->find($id) ?? Http::notFound();
        $this->csrf($r, '/admin/continentes');
        $n = Continents::countriesIn((string) $row['slug']);
        if ($n > 0) {
            $this->flash('error', "No se puede eliminar «{$row['nombre']}»: tiene $n destino" . ($n === 1 ? '' : 's') . '. Muévelos a otro continente o elimínalos primero. Si solo quieres ocultarlo, desmarca «Publicado».');
            $this->redirect('/admin/continentes/' . $row['id']);
        }
        parent::destroy($r, $id);
    }

    private function ready(): bool
    {
        return Continents::hasTable();
    }
}
