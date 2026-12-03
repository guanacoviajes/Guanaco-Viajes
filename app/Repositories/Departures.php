<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Core\Schema;
use App\Core\Text;

final class Departures
{
    /** ¿Existen ya los campos de la ficha de cada salida? (hace falta importar la actualización de la base de datos) */
    public static function hasDetail(): bool
    {
        return Schema::hasColumn('departures', 'slug');
    }

    /** Salidas publicadas que aún no han terminado. @return list<array> */
    public static function published(?int $countryId = null): array
    {
        self::ensureSlugs();
        $sql = 'SELECT d.*, c.nombre AS pais, c.slug AS pais_slug, c.continente AS pais_cont
                  FROM departures d LEFT JOIN countries c ON c.id = d.country_id
                 WHERE d.publicada = 1 AND (d.fecha_fin IS NULL OR d.fecha_fin >= CURDATE())';
        $args = [];
        if ($countryId !== null) {
            $sql .= ' AND d.country_id = ?';
            $args[] = $countryId;
        }
        return Database::all($sql . ' ORDER BY d.fecha_inicio IS NULL, d.fecha_inicio, d.orden, d.id', $args);
    }

    /** Una salida publicada (y no terminada) por su dirección web, o null. */
    public static function findBySlug(string $slug): ?array
    {
        if (!self::hasDetail() || preg_match('/^[a-z0-9-]{1,80}$/', $slug) !== 1) {
            return null;
        }
        self::ensureSlugs();
        return Database::one(
            'SELECT d.*, c.nombre AS pais, c.slug AS pais_slug, c.continente AS pais_cont
               FROM departures d LEFT JOIN countries c ON c.id = d.country_id
              WHERE d.slug = ? AND d.publicada = 1 AND (d.fecha_fin IS NULL OR d.fecha_fin >= CURDATE())',
            [$slug]
        );
    }

    /**
     * Las salidas creadas antes de existir las fichas no tienen dirección web: se genera aquí, una sola vez, a partir
     * del título («Balcanes en grupo» → «balcanes»). Nunca rompe la página si algo falla.
     */
    public static function ensureSlugs(): void
    {
        static $done = false;
        if ($done || !self::hasDetail()) {
            return;
        }
        $done = true;
        try {
            $pend = Database::all("SELECT id, titulo FROM departures WHERE slug IS NULL OR slug = ''");
            foreach ($pend as $r) {
                $base = Text::slug((string) preg_replace('/\s+en\s+grupo\s*$/iu', '', (string) $r['titulo']), 70);
                $base = $base !== '' ? $base : 'salida-' . $r['id'];
                $slug = $base;
                for ($i = 2; (int) Database::value('SELECT COUNT(*) FROM departures WHERE slug = ? AND id <> ?', [$slug, $r['id']]) > 0; $i++) {
                    $slug = $base . '-' . $i;
                }
                Database::run('UPDATE departures SET slug = ? WHERE id = ?', [$slug, $r['id']]);
            }
        } catch (\Throwable) {
            // sin permisos o sin la columna: las tarjetas siguen funcionando con el enlace antiguo
        }
    }
}
