<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Core\Schema;
use App\Services\CountryContent;

final class Countries
{
    /**
     * Destinos publicados agrupados por continente, en el orden del panel. Solo aparecen los continentes publicados
     * que tienen al menos un destino publicado.
     * @return array<string, list<array>>
     */
    public static function byContinent(): array
    {
        $out = [];
        foreach (Continents::published() as $c) {
            $out[(string) $c['slug']] = [];
        }
        foreach (self::all() as $r) {
            if (isset($out[$r['continente']])) {
                $out[$r['continente']][] = $r;
            }
        }
        return array_filter($out, static fn(array $list): bool => $list !== []);
    }

    /** @return list<array> destinos publicados de continentes publicados, ordenados por continente, orden y nombre */
    public static function all(): array
    {
        $rows = Database::all(
            'SELECT id, slug, nombre, continente, ' . (Schema::hasColumn('countries', 'viaje_largo') ? 'viaje_largo' : "(continente = 'sudamerica') AS viaje_largo")
            . ', resumen, foto, foto_pos, foto_alt FROM countries WHERE publicado = 1 ORDER BY orden, nombre'
        );
        $rows = array_values(array_filter($rows, static fn(array $r): bool => Continents::isPublished((string) $r['continente'])));
        usort($rows, static fn(array $a, array $b): int => Continents::position((string) $a['continente']) <=> Continents::position((string) $b['continente']));
        return $rows;
    }

    public static function find(string $slug): ?array
    {
        return Database::one(
            'SELECT * FROM countries WHERE slug = ? AND publicado = 1',
            [$slug]
        );
    }

    /**
     * Contenido ampliado de la ficha. Tolerante: si aún no existen las columnas (falta importar la actualización de la
     * base de datos) o están vacías, devuelve listas vacías y la sección simplemente no se muestra.
     * @return array{zonas:list<array<string,string>>, faqs:list<array<string,string>>}
     */
    public static function content(array $pais): array
    {
        return [
            'zonas' => CountryContent::decode('zonas', $pais['zonas'] ?? null),
            'faqs'  => CountryContent::decode('faqs', $pais['faqs'] ?? null),
        ];
    }

    /** @return list<array> otros países del mismo continente */
    public static function others(string $continente, int $exceptId): array
    {
        return Database::all(
            'SELECT slug, nombre, continente, foto, foto_pos, foto_alt
               FROM countries WHERE publicado = 1 AND continente = ? AND id <> ?
              ORDER BY orden, nombre',
            [$continente, $exceptId]
        );
    }

    /** @return list<array> fotos de la galería (0 a 6) */
    public static function gallery(int $countryId): array
    {
        return Database::all(
            'SELECT archivo, alt FROM country_photos WHERE country_id = ? ORDER BY orden, id LIMIT 6',
            [$countryId]
        );
    }

    public static function continentLabel(string $c): string
    {
        return Continents::label($c);
    }
}
