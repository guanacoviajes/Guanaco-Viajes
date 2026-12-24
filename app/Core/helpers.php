<?php
declare(strict_types=1);

use App\Core\Config;

/** Escapa texto para HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL interna absoluta desde la raíz del sitio. */
function url(string $path = '/'): string
{
    return '/' . ltrim($path, '/');
}

/** Ruta de un recurso estático con versión (cambia al editar el archivo). */
function asset(string $path): string
{
    $path = '/' . ltrim($path, '/');
    $file = PUBLIC_PATH . $path;
    $v = is_file($file) ? (string) filemtime($file) : '0';
    return $path . '?v=' . $v;
}

/**
 * Atributo «sizes» que tiene en cuenta el RECORTE de la foto. Cuando una foto apaisada se recorta con object-fit:cover
 * en una caja más estrecha (por ejemplo el carrusel en el móvil, que es alto y estrecho), la foto se estira hasta cubrir
 * la ALTURA de la caja y es mucho más ancha que la pantalla: si se descargara la versión «de ancho de pantalla» se vería
 * ampliada y pixelada. Cada tramo de $sizes puede llevar una etiqueta tras la anchura:
 *   «74vw@r0.75»  → la caja tiene proporción ancho/alto 0.75 (p. ej. tarjeta vertical 3:4)
 *   «100vw@h660»  → la caja mide 660 px de alto (y al menos 100vw de ancho)
 * Se acepta hasta un ~13 % de ampliación (imperceptible) para no descargar versiones más grandes de lo necesario.
 */
function img_sizes(string $sizes, float $aspect): string
{
    $tol = 0.87;
    $out = [];
    foreach (explode(',', $sizes) as $part) {
        $part = trim($part);
        if ($aspect > 0 && preg_match('/^(.*?)\s*(\d+(?:\.\d+)?)(vw|px)@([rh])(\d+(?:\.\d+)?)$/', $part, $m)) {
            [, $cond, $num, $unit, $kind, $v] = $m;
            if ($kind === 'r') {
                $k = max(1.0, $aspect / (float) $v) * $tol;
                $size = $k > 1.02 ? 'calc(' . $num . $unit . ' * ' . round($k, 2) . ')' : $num . $unit;
            } else {
                $size = 'max(' . $num . $unit . ', ' . (int) ceil((float) $v * $aspect * $tol) . 'px)';
            }
            $out[] = trim($cond . ' ' . $size);
        } else {
            $out[] = preg_replace('/@[rh]\d+(?:\.\d+)?$/', '', $part) ?? $part;
        }
    }
    return implode(', ', $out);
}

/**
 * Etiqueta <img> con anchura y altura reales (evita saltos de diseño).
 * $attrs: class, pos (object-position), eager (bool), low (bool: fotos que aún no se ven, se descargan después de las importantes), sizes (ver img_sizes()).
 */
function img(string $src, string $alt = '', array $attrs = []): string
{
    static $dims = [];
    $file = PUBLIC_PATH . '/' . ltrim($src, '/');
    if (!isset($dims[$src])) {
        $info = is_file($file) ? @getimagesize($file) : false;
        $dims[$src] = $info ? [$info[0], $info[1]] : [null, null];
    }
    [$w, $h] = $dims[$src];
    $eager = !empty($attrs['eager']);
    $out = '<img src="' . e('/' . ltrim($src, '/')) . '" alt="' . e($alt) . '"';
    if ($w && $h) {
        $out .= ' width="' . $w . '" height="' . $h . '"';
    }
    if (!empty($attrs['class'])) {
        $out .= ' class="' . e($attrs['class']) . '"';
    }
    if (!empty($attrs['pos'])) {
        $out .= ' style="object-position:' . e($attrs['pos']) . '"';
    }
    // Se ofrecen todas las versiones que existan (800, 1400 y la principal) con su ANCHO REAL: así cada pantalla
    // (según su tamaño y su densidad de píxeles) descarga la más pequeña que se vea nítida.
    $rel = ltrim($src, '/');
    $sizes = isset($attrs['sizes']) ? img_sizes((string) $attrs['sizes'], ($w && $h) ? $w / $h : 0.0) : null;
    if ($w && preg_match('/\.jpg$/', $rel) && (str_starts_with($rel, 'uploads/') || str_starts_with($rel, 'assets/img/seed/'))) {
        $set = [];
        foreach ([800, 1400, 2000] as $v) {
            $vf = preg_replace('/\.jpg$/', '-' . $v . '.jpg', $rel);
            if (!isset($dims[$vf])) {
                $vi = is_file(PUBLIC_PATH . '/' . $vf) ? @getimagesize(PUBLIC_PATH . '/' . $vf) : false;
                $dims[$vf] = $vi ? [$vi[0], $vi[1]] : [null, null];
            }
            if ($dims[$vf][0] !== null && $dims[$vf][0] < $w) {
                $set[$dims[$vf][0]] = '/' . $vf;
            }
        }
        if ($set) {
            $set[$w] = '/' . $rel;
            ksort($set);
            $parts = [];
            foreach ($set as $width => $url) {
                $parts[] = e($url) . ' ' . $width . 'w';
            }
            $out .= ' srcset="' . implode(', ', $parts) . '" sizes="' . e($sizes ?? '(max-width: 820px) 100vw, 60vw') . '"';
        }
    } elseif ($sizes !== null) {
        $out .= ' sizes="' . e($sizes) . '"';
    }
    $out .= $eager ? ' fetchpriority="high" decoding="async"' : (!empty($attrs['low']) ? ' loading="lazy" fetchpriority="low" decoding="async"' : ' loading="lazy" decoding="async"');
    return $out . '>';
}

/** Valor de configuración. */
function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}
