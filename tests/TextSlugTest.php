<?php
declare(strict_types=1);

use App\Core\Text;
use PHPUnit\Framework\TestCase;

final class TextSlugTest extends TestCase
{
    public function testSlugRemovesAccentsAndSymbols(): void
    {
        $this->assertSame('peru-en-grupo', Text::slug('Perú en grupo'));
        $this->assertSame('espana-portugal', Text::slug('  España & Portugal!! '));
        $this->assertSame('balcanes', Text::slug('Balcanes'));
        $this->assertSame('', Text::slug('¡¿?!'));
    }

    public function testSlugIsCappedWithoutTrailingDash(): void
    {
        $s = Text::slug(str_repeat('abc ', 40), 10);
        $this->assertLessThanOrEqual(10, strlen($s));
        $this->assertStringEndsNotWith('-', $s);
    }

    public function testLinesDropsEmptyOnesAndCapsCountAndLength(): void
    {
        $this->assertSame(['uno', 'dos'], Text::lines("uno\n\n  dos  \r\n"));
        $this->assertCount(3, Text::lines("a\nb\nc\nd\ne", 3));
        $this->assertSame(5, mb_strlen(Text::lines('abcdefghij', 5, 5)[0]));
        $this->assertSame([], Text::lines(null));
    }

    public function testNewListsOfDepartureCardsAreValidated(): void
    {
        [$ok, $err] = \App\Services\CountryContent::clean('lugares', [['nombre' => 'Tirana', 'descripcion' => '', 'foto' => '']]);
        $this->assertNull($err);
        $this->assertSame('Tirana', $ok[0]['nombre']);
        [, $err2] = \App\Services\CountryContent::clean('condiciones', [['etiqueta' => 'Reserva', 'texto' => '']]);
        $this->assertNotNull($err2, 'el texto de una condición es obligatorio');
        [, $err3] = \App\Services\CountryContent::clean('lugares', array_fill(0, 9, ['nombre' => 'X']));
        $this->assertNotNull($err3, 'máximo 8 lugares');
    }
}
