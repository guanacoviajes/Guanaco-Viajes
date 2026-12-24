<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Texto enriquecido mínimo y SEGURO para contenido editable.
 * Todo se escapa primero; solo se permiten:
 *   ## Subtítulo · > Cita · - Lista · *énfasis* · **negrita** · [texto](https://enlace o /ruta)
 */
final class Text
{
    public static function render(string $src): string
    {
        $src = str_replace(["\r\n", "\r"], "\n", trim($src));
        if ($src === '') {
            return '';
        }
        $html = [];
        foreach (preg_split('/\n\s*\n/', $src) ?: [] as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }
            if (str_starts_with($block, '## ')) {
                $html[] = '<h2>' . self::inline(substr($block, 3)) . '</h2>';
            } elseif (str_starts_with($block, '> ')) {
                $html[] = '<blockquote>' . self::inline(trim(preg_replace('/^>\s?/m', '', $block))) . '</blockquote>';
            } elseif (preg_match('/^- /', $block)) {
                $items = array_map(
                    static fn(string $l): string => '<li>' . self::inline(preg_replace('/^-\s+/', '', trim($l))) . '</li>',
                    array_filter(explode("\n", $block), static fn($l) => trim($l) !== '')
                );
                $html[] = '<ul>' . implode('', $items) . '</ul>';
            } else {
                $html[] = '<p>' . nl2br(self::inline($block), false) . '</p>';
            }
        }
        return implode("\n", $html);
    }

    private static function inline(string $s): string
    {
        $s = e($s);
        $s = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $s) ?? $s;
        $s = preg_replace('/(?<![\*\w])\*(?!\s)(.+?)(?<!\s)\*(?!\*)/s', '<em>$1</em>', $s) ?? $s;
        $s = preg_replace_callback('/\[([^\]]+)\]\(((?:https?:\/\/|\/(?!\/)|mailto:)[^\s)]*)\)/', static function (array $m): string {
            $ext = str_starts_with($m[2], 'http');
            return '<a href="' . $m[2] . '"' . ($ext ? ' rel="noopener" target="_blank"' : '') . '>' . $m[1] . '</a>';
        }, $s) ?? $s;
        return $s;
    }

    /** Fecha larga en español: «12 de mayo de 2027». */
    public static function dateEs(?string $date): string
    {
        if (!$date) {
            return '';
        }
        $t = strtotime($date);
        if ($t === false) {
            return '';
        }
        $m = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        return (int) date('j', $t) . ' de ' . $m[(int) date('n', $t) - 1] . ' de ' . date('Y', $t);
    }

    /** Dirección web a partir de un texto: «Perú en grupo» → «peru-en-grupo» (solo a-z, 0-9 y guiones). */
    public static function slug(string $text, int $max = 80): string
    {
        $s = mb_strtolower(trim($text));
        $s = strtr($s, ['á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a', 'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e', 'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o', 'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u', 'ñ' => 'n', 'ç' => 'c']);
        $s = trim((string) preg_replace('/[^a-z0-9]+/', '-', $s), '-');
        return rtrim(substr($s, 0, $max), '-');
    }

    /** Líneas no vacías de un texto (para listas «una por línea»), con tope de líneas y de longitud. @return list<string> */
    public static function lines(?string $text, int $maxLines = 12, int $maxLen = 140): array
    {
        $out = [];
        foreach (preg_split('/\R/u', (string) $text) ?: [] as $l) {
            $l = trim((string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $l));
            if ($l !== '') {
                $out[] = mb_substr($l, 0, $maxLen);
            }
            if (count($out) >= $maxLines) {
                break;
            }
        }
        return $out;
    }

    /** Rango de fechas corto: «12 – 24 de mayo de 2027». */
    public static function rangeEs(?string $a, ?string $b): string
    {
        if (!$a) {
            return '';
        }
        if (!$b || $b === $a) {
            return self::dateEs($a);
        }
        $ta = strtotime($a);
        $tb = strtotime($b);
        if ($ta === false || $tb === false) {
            return self::dateEs($a);
        }
        if (date('Y-m', $ta) === date('Y-m', $tb)) {
            return (int) date('j', $ta) . ' – ' . self::dateEs($b);
        }
        return self::dateEs($a) . ' – ' . self::dateEs($b);
    }

    /**
     * Divide un texto en secciones: cada una empieza en una línea «## Título». Lo que haya antes del primer título
     * se queda con la primera sección.
     * @return list<string>
     */
    public static function sections(string $text): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim($text));
        if ($text === '') {
            return [];
        }
        $parts = preg_split('/\n(?=## )/', $text) ?: [$text];
        if (count($parts) > 1 && !str_starts_with($parts[0], '## ')) {
            $parts[1] = $parts[0] . "\n\n" . $parts[1];
            array_shift($parts);
        }
        return array_values(array_map('trim', $parts));
    }
}
