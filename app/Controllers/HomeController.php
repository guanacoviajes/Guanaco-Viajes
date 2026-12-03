<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Repositories\Content;
use App\Repositories\Countries;
use App\Repositories\Settings;

final class HomeController
{
    public function index(Request $request): void
    {
        $slides = Content::slides();
        echo View::render('pages/home', [
            'slides'    => $slides,
            'tipos'     => Content::tripTypes(),
            'paises'    => Countries::byContinent(),
            'posts'     => Content::latestPosts(3),
        ], [
            'title'       => Settings::get('seo.home.title', 'Viajes a medida por Sudamérica y Europa · Guanaco Viajes'),
            'description' => Settings::get('seo.home.description'),
            // al compartir el enlace (WhatsApp, redes) el título es más corto y general que el de Google
            'og_title'    => Settings::get('seo.home.og_title', 'Viajes a medida y en grupo · Guanaco Viajes'),
            'overlay'     => count($slides) > 0,
            'og_image'    => $slides[0]['foto'] ?? '/assets/img/seed/foto-5.jpg',
        ]);
    }
}
