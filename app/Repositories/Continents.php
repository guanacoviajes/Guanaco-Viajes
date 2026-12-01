<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Core\Schema;

/**
 * Continentes editables desde el panel. Tolerante: si aún no se ha importado la actualización de la base de datos
 * (tabla «continents»), se comporta como antes, con solo Sudamérica y Europa.
 */
final class Continents
{
    /** @var list<array<string,mixed>> */
    private const FALLBACK = [
        ['id' => 0, 'slug' => 'sudamerica', 'nombre' => 'Sudamérica', 'orden' => 1, 'seo_title' => null, 'seo_desc' => null, 'publicado' => 1],
        ['id' => 0, 'slug' => 'europa',     'nombre' => 'Europa',     'orden' => 2, 'seo_title' => null, 'seo_desc' => null, 'publicado' => 1],
    ];

    /** @var list<array<string,mixed>>|null */
    private static ?array $cache = null;

    public static function hasTable(): bool
    {
        return Schema::hasTable('continents');
    }

    /** Todos (también los ocultos), en su orden. @return list<array<string,mixed>> */
    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = self::FALLBACK;
            if (self::hasTable()) {
                try {
                    self::$cache = Database::all('SELECT * FROM continents ORDER BY orden, nombre');
                } catch (\Throwable) {
                    self::$cache = self::FALLBACK;
                }
            }
        }
        return self::$cache;
    }

    /** Solo los publicados. @return list<array<string,mixed>> */
    public static function published(): array
    {
        return array_values(array_filter(self::all(), static fn(array $c): bool => (int) $c['publicado'] === 1));
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }
        return null;
    }

    public static function isPublished(string $slug): bool
    {
        $c = self::find($slug);
        return $c !== null && (int) $c['publicado'] === 1;
    }

    /** Nombre para mostrar; si el continente ya no existe, se muestra tal cual el identificador. */
    public static function label(string $slug): string
    {
        $c = self::find($slug);
        return $c !== null ? (string) $c['nombre'] : ucfirst(str_replace('-', ' ', $slug));
    }

    /** Posición para ordenar (los desconocidos, al final). */
    public static function position(string $slug): int
    {
        foreach (self::all() as $i => $c) {
            if ($c['slug'] === $slug) {
                return $i;
            }
        }
        return PHP_INT_MAX;
    }

    /** Trozo de SQL para ordenar por continente según el orden del panel (los identificadores son solo a-z, 0-9 y guion). */
    public static function orderSql(string $column = 'continente'): string
    {
        $slugs = [];
        foreach (self::all() as $c) {
            if (preg_match('/^[a-z0-9-]{1,60}$/', (string) $c['slug']) === 1) {
                $slugs[] = "'" . $c['slug'] . "'";
            }
        }
        return $slugs === [] ? '1' : 'FIELD(' . $column . ',' . implode(',', $slugs) . ')';
    }

    /** Cuántos destinos (publicados o no) usan este continente. */
    public static function countriesIn(string $slug): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM countries WHERE continente = ?', [$slug]);
    }

    /** Solo para pruebas y tras guardar en el panel. */
    public static function forget(): void
    {
        self::$cache = null;
    }
}
