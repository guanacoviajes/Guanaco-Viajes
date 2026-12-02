<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Http;
use App\Core\Request;
use App\Core\Seo;
use App\Core\View;
use App\Repositories\Content;
use App\Repositories\Countries;
use App\Repositories\Departures;
use App\Repositories\Pages;
use App\Repositories\Settings;

final class PagesController
{
    private const LEGAL = ['aviso-legal', 'politica-de-privacidad', 'politica-de-cookies', 'condiciones-generales'];

    private static function tipo(string $slug): array
    {
        foreach (Content::tripTypes() as $t) {
            if ($t['slug'] === $slug) {
                return $t;
            }
        }
        Http::notFound();
    }

    public function medida(Request $r): void
    {
        $tipo = self::tipo('viajes-a-medida');
        echo View::render('pages/a-medida', ['tipo' => $tipo, 'paises' => Countries::byContinent()], [
            ...Seo::page('medida', 'Viajes personalizados a medida · Guanaco Viajes', 'Diseñamos viajes a medida por Sudamérica y Europa. Tú traes la idea, aunque sea solo una inquietud, y la convertimos en un viaje pensado para ti.'),
            'franja'      => false,
            'og_image'    => $tipo['foto'],
            'og_alt'      => $tipo['foto_alt'],
            'schema'      => [[
                '@type'       => 'Service',
                'name'        => 'Viajes a medida',
                'serviceType' => 'Diseño y organización de viajes a medida',
                'description' => Seo::clip((string) $tipo['descripcion'], 300),
                'provider'    => ['@id' => Seo::base() . '/#organizacion'],
                'areaServed'  => array_map(static fn(string $k): array => ['@type' => 'Place', 'name' => \App\Repositories\Continents::label($k)], array_keys(Countries::byContinent())),
                'url'         => Seo::base() . '/viajes-a-medida',
            ]],
        ]);
    }

    /** Ficha de un viaje en grupo: /viajes-en-grupo/balcanes */
    public function salida(Request $r, string $slug): void
    {
        $d = Departures::findBySlug($slug) ?? Http::notFound();
        $c = [
            'lugares'     => \App\Services\CountryContent::decode('lugares', $d['lugares'] ?? null),
            'incluye'     => \App\Core\Text::lines($d['incluye'] ?? null),
            'no_incluye'  => \App\Core\Text::lines($d['no_incluye'] ?? null),
            'condiciones' => \App\Services\CountryContent::decode('condiciones', $d['condiciones'] ?? null),
            'faqs'        => \App\Services\CountryContent::decode('faqs', $d['faqs'] ?? null),
        ];
        $url = Seo::base() . '/viajes-en-grupo/' . $d['slug'];
        $schema = [[
            '@type'       => 'TouristTrip',
            'name'        => $d['titulo'],
            'description' => Seo::clip((string) ($d['descripcion'] ?: $d['intro']), 300),
            'url'         => $url,
            'image'       => $d['foto'] !== '' ? Seo::abs((string) $d['foto']) : null,
            'touristType' => 'Viaje en grupo',
            'provider'    => ['@id' => Seo::base() . '/#organizacion'],
        ]];
        $schema[0] = array_filter($schema[0], static fn($v) => $v !== null);
        if ($c['faqs'] !== []) {
            $schema[] = Seo::faqPage($c['faqs']);
        }
        echo View::render('pages/salida', ['d' => $d, 'c' => $c], [
            'title'       => trim((string) $d['seo_title']) !== '' ? (string) $d['seo_title'] : $d['titulo'] . ' · Viaje en grupo · Guanaco Viajes',
            'description' => trim((string) $d['seo_desc']) !== '' ? (string) $d['seo_desc'] : Seo::clip((string) ($d['descripcion'] ?: ('Viaje en grupo: ' . $d['titulo'])), 155),
            'og_image'    => $d['foto'],
            'og_alt'      => $d['foto_alt'],
            'franja'      => false,
            'canonical'   => $url,
            'schema'      => $schema,
        ]);
    }

    public function grupo(Request $r): void
    {
        $tipo = self::tipo('viajes-en-grupo');
        $salidas = Departures::published();
        echo View::render('pages/grupo', [
            'tipo'    => $tipo,
            'salidas' => $salidas,
            'huecos'  => max(0, 3 - count($salidas)),
        ], [
            ...Seo::page('grupo', 'Viajes en grupo con personalidad · Guanaco Viajes', 'Salidas en grupo con propuestas diferentes, cuidadas y con personalidad, para compartir el camino con otras personas.'),
            'franja'      => false,
            'og_image'    => $tipo['foto'],
            'og_alt'      => $tipo['foto_alt'],
        ]);
    }

    public function quienes(Request $r): void
    {
        $p = Pages::find('quienes-somos') ?? Http::notFound();
        echo View::render('pages/quienes', ['pagina' => $p], [
            'title'       => $p['seo_title'] ?: 'Quiénes somos · Guanaco Viajes',
            'description' => $p['seo_desc'] ?: 'Guanaco Viajes nace de viajar por Sudamérica y encontrarse con guanacos en los Andes: libertad, curiosidad y viajes pensados para ti.',
            'franja'      => false,
        ]);
    }

    public function legal(Request $r, string $slug = ''): void
    {
        $slug = $slug !== '' ? $slug : ltrim($r->path(), '/');
        if (!in_array($slug, self::LEGAL, true)) {
            Http::notFound();
        }
        $p = Pages::find($slug) ?? Http::notFound();
        echo View::render('pages/legal', ['pagina' => $p], [
            'title'       => $p['titulo'] . ' · Guanaco Viajes',
            'description' => $p['seo_desc'] ?: ('Consulta el texto de ' . mb_strtolower($p['titulo']) . ' de Guanaco Viajes, marca comercial de Daniel Conti, agente de viajes colaborador de NADIDU SL.'),
            'franja'      => false,
        ]);
    }
}
