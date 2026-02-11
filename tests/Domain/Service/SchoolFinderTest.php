<?php

namespace App\Tests\Domain\Service;
use App\Domain\Model\School;
use App\Domain\Service\SchoolFinder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class SchoolFinderTest extends TestCase
{
    private SchoolFinder $finder;
    public function setUp(): void{
        $maxDistance = 2;
        $this->finder = new SchoolFinder($maxDistance);
    }

    #[Test]
    #[DataProvider('dataProvider')]
    public function exactMatch($schools): void
    {
        $result = $this->finder->findSchool('Liceum Ogólnokształcące im. Adama Mickiewicza', $schools);
        $this->assertNotNull($result);
        $this->assertEquals('Warszawa', $result->city);
    }

    #[Test]
    #[DataProvider('dataProvider')]
    public function synonymMatch($schools): void
    {
        $result = $this->finder->findSchool('Technikum', $schools);
        $this->assertNotNull($result);
        $this->assertEquals('Wrocław', $result->city);
    }

    #[Test]
    #[DataProvider('dataProvider')]
    public function mixedLetter($schools): void
    {
        $result = $this->finder->findSchool('LO Miciewica', $schools);
        $this->assertNotNull($result);
        $this->assertEquals('Liceum Ogólnokształcące im. Adama Mickiewicza', $result->officialName);
    }

    #[Test]
    #[DataProvider('dataProvider')]
    public function testNoMatch($schools): void
    {
        $result = $this->finder->findSchool('am wic', $schools);
        $this->assertNull($result);
    }

    public static function dataProvider(): array
    {
        return [
            [
                [
                new School('Liceum Ogólnokształcące im. Adama Mickiewicza', ['Mickiewicz', 'LO Mickiewicza'], 'Warszawa', 'liceum'),
                new School('Technikum Informatyczne', ['Technikum'], 'Wrocław', 'technikum')
                ]
            ]
        ];
    }
}