<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use rk\PhpSword\SwordModules;

/**
 * Ported from PySword tests/test_files.py with an additional KJV test.
 *
 * @group requires-bibles
 */
#[Group('requires-bibles')]
final class FilesTest extends TestCase
{
    private const TEST_RESOURCE_FOLDER = __DIR__ . '/resources';

    public function testLoadFinprZip(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/FinPR.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('FinPR');
        $output = $bible->get(books: ['john'], chapters: [3], verses: [16]);

        $this->assertArrayHasKey('FinPR', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            'Sillä niin on Jumala maailmaa rakastanut, että hän antoi ainokaisen Poikansa, '
            . 'ettei yksikään, joka häneen uskoo, hukkuisi, vaan hänellä olisi iankaikkinen elämä. ',
            $output,
        );
    }

    public function testLoadChipinyinZip(): void
    {
        if (!is_file(self::TEST_RESOURCE_FOLDER . '/chipinyin.zip')) {
            $this->markTestSkipped(
                'chipinyin.zip fixture unavailable: CrossWire/Xiphos FTP mirror is down and no HTTP mirror was found.',
            );
        }

        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/chipinyin.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('ChiPinyin');
        $output = $bible->get(books: ['john'], chapters: [3], verses: [16]);

        $this->assertArrayHasKey('ChiPinyin', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            ' Shén aì shìrén , shènzhì jiāng tāde dú shēng zǐ cìgĕi tāmen , jiào yīqiè xìn tāde , bú '
            . 'zhì mièwáng , fǎn dé yǒngshēng . ',
            $output,
        );
    }

    public function testLoadBsvZip(): void
    {
        if (!is_file(self::TEST_RESOURCE_FOLDER . '/bsv.zip')) {
            $this->markTestSkipped('bsv.zip fixture unavailable (FTP mirror down).');
        }

        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/bsv.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('BSV');
        $output = $bible->get(books: ['john'], chapters: [3], verses: [16]);

        $this->assertArrayHasKey('BSV', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            'For God so loved the world, that he gave his only begotten Son, that whoever believes in '
            . 'him should not perish, but have everlasting life.',
            $output,
        );
    }

    public function testLoadAsvZip(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/ASV.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('ASV');
        $output = $bible->get(books: ['gen'], chapters: [3], verses: [20]);

        $this->assertArrayHasKey('ASV', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            'And the man called his wife’s name Eve; because she was the mother of all living. ',
            $output,
        );
    }

    public function testLoadOshbZip(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/OSHB.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('OSHB');
        $output = $bible->get(books: ['gen'], chapters: [3], verses: [20]);

        $this->assertArrayHasKey('OSHB', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            'וַיִּקְרָ֧א הָֽאָדָ֛ם שֵׁ֥ם אִשְׁתּ֖וֹ חַוָּ֑ה כִּ֛י הִ֥וא הָֽיְתָ֖ה אֵ֥ם כָּל־חָֽי׃',
            trim($output),
        );
    }

    public function testLoadSparv1909Zip(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/SpaRV1909.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('SpaRV1909');
        $output = $bible->get(books: ['gen'], chapters: [3], verses: [20]);

        $this->assertArrayHasKey('SpaRV1909', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            'Y llamó el hombre el nombre de su mujer, Eva; por cuanto ella era madre de todos '
            . 'los vivientes.',
            $output,
        );

        $output = $bible->get(books: ['john'], chapters: [3], verses: [17]);
        $this->assertSame(
            'Porque no envió Dios á su Hijo al mundo para que condene al mundo, mas para '
            . 'que el mundo sea salvo por él.',
            $output,
        );
    }

    public function testLoadKjvZip(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/KJV.zip');
        $foundModules = $modules->parseModules();
        $bible = $modules->getBibleFromModule('KJV');
        $output = $bible->get(books: ['john'], chapters: [3], verses: [16]);

        $this->assertArrayHasKey('KJV', $foundModules);
        $this->assertCount(1, $foundModules);
        $this->assertSame(
            'For God so loved the world, that he gave his only begotten Son, that whosoever believeth in him should not perish, but have everlasting life.',
            $output,
        );
    }
}
