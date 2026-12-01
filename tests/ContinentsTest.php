<?php
declare(strict_types=1);

use App\Core\Schema;
use App\Repositories\Continents;
use PHPUnit\Framework\TestCase;

final class ContinentsTest extends TestCase
{
    protected function setUp(): void
    {
        Schema::forget();
        Continents::forget();
    }

    public function testWithoutDatabaseFallsBackToSouthAmericaAndEurope(): void
    {
        $slugs = array_column(Continents::all(), 'slug');
        $this->assertSame(['sudamerica', 'europa'], $slugs);
        $this->assertSame('Sudamérica', Continents::label('sudamerica'));
        $this->assertTrue(Continents::isPublished('europa'));
        $this->assertFalse(Continents::isPublished('asia'));
    }

    public function testUnknownContinentShowsItsIdentifierInsteadOfFailing(): void
    {
        $this->assertSame('Asia pacifico', Continents::label('asia-pacifico'));
        $this->assertSame(PHP_INT_MAX, Continents::position('no-existe'));
    }

    public function testOrderSqlOnlyContainsSafeIdentifiers(): void
    {
        $sql = Continents::orderSql();
        $this->assertSame("FIELD(continente,'sudamerica','europa')", $sql);
        $this->assertSame("FIELD(c.continente,'sudamerica','europa')", Continents::orderSql('c.continente'));
    }
}
