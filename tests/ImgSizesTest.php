<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ImgSizesTest extends TestCase
{
    public function testUntaggedSizesAreLeftAlone(): void
    {
        $this->assertSame('(max-width: 820px) 100vw, 33vw', img_sizes('(max-width: 820px) 100vw, 33vw', 1.5));
    }

    public function testFixedHeightBoxOnPhonesAsksForTheWidthTheCroppedPhotoNeeds(): void
    {
        // carrusel del móvil: 660 px de alto con una foto 3:2 → la foto mide ~990 px de ancho (menos un 13 % de tolerancia)
        $this->assertSame('(max-width: 820px) max(100vw, 862px), 100vw', img_sizes('(max-width: 820px) 100vw@h660, 100vw', 1.5));
    }

    public function testPortraitCardsCroppingALandscapePhotoGetAWiderEstimate(): void
    {
        $this->assertSame('(max-width: 820px) calc(68vw * 1.74), calc(290px * 1.74)', img_sizes('(max-width: 820px) 68vw@r0.75, 290px@r0.75', 1.5));
    }

    public function testNoExtraWidthWhenThePhotoIsNotCroppedMoreThanTheBox(): void
    {
        $this->assertSame('(max-width: 820px) 68vw, 290px', img_sizes('(max-width: 820px) 68vw@r0.75, 290px@r0.75', 0.7), 'una foto vertical en caja vertical no necesita más');
    }

    public function testTagsAreRemovedWhenTheImageSizeIsUnknown(): void
    {
        $this->assertSame('(max-width: 820px) 100vw, 100vw', img_sizes('(max-width: 820px) 100vw@h660, 100vw', 0.0));
    }
}
