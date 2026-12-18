<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace Tests;

use App\Models\Country;
use PHPUnit\Framework\Attributes\DataProvider;

class HelpersTest extends TestCase
{
    public static function dataForClassWithModifiers(): array
    {
        return [
            'no modifiers' =>
                ['cl', [], 'cl'],
            'string (one)' =>
                ['cl', ['hello'], 'cl cl--hello'],
            'string (two)' =>
                ['cl', ['hello', 'world'], 'cl cl--hello cl--world'],
            'array (empty)' =>
                ['cl', [[]], 'cl'],
            'array (one) with two strings' =>
                ['cl', [['hello', 'world']], 'cl cl--hello cl--world'],
            'array (one) with one string and two nulls' =>
                ['cl', [[null, 'hello', null]], 'cl cl--hello'],
            'array (two) with mixed strings and null' =>
                ['cl', [['hello', null, 'world'], ['foo', null]], 'cl cl--hello cl--world cl--foo'],
            'hash (one) with two true strings' =>
                ['cl', [['hello' => true, 'world' => true]], 'cl cl--hello cl--world'],
            'hash (one) with one true string and one false string' =>
                ['cl', [['hello' => true, 'world' => false]], 'cl cl--hello'],
            'hash (two) with mixed strings each' =>
                ['cl', [['hello' => true, 'world' => false], ['foo' => false, 'bar' => true]], 'cl cl--hello cl--bar'],
            'mixed' =>
                ['cl', ['hello', ['world' => true, 'foo' => false], ['bar', null]], 'cl cl--hello cl--world cl--bar'],
        ];
    }

    public static function dataForGetLengthSeconds(): array
    {
        return [
            ['23s', ['value' => 23.0, 'min_scale' => 1]],
            ['9m', ['value' => 9.0 * 60, 'min_scale' => 60]],
            ['0.25h', ['value' => 15.0 * 60, 'min_scale' => 3600]],
            ['1h20s', ['value' => (60 * 60) + 20.0, 'min_scale' => 1]],
            ['6h5m', ['value' => (60 * 60 * 6) + (5.0 * 60), 'min_scale' => 60]],
            ['6', ['value' => 6.0, 'min_scale' => 1]],
            ['1:2:3', ['value' => (60 * 60) + (2 * 60) + 3.0, 'min_scale' => 1]],
            ['1h2m3.5s', ['value' => (60 * 60) + (2 * 60) + 3.5, 'min_scale' => 1]],
            ['600ms', ['value' => 600 * 0.001, 'min_scale' => 0.001]],
        ];
    }

    public static function dataForGetStringSplit(): array
    {
        return [
            ["hello\nworld\n!", ['hello', 'world', '!']],
            ["hello\rworld\n!", ['hello', 'world', '!']],
            ["hello\r\nworld\r!", ['hello', 'world', '!']],
            [" hello \r\n world \n ! ", ['hello', 'world', '!']],
            ['hello world', ['hello world']],
            ["\nhello world\n\n\r", ['hello world']],
        ];
    }

    public static function dataForProxyMedia(): array
    {
        return [
            ['mailto:image@example.com', ''],
            ['ftp://example.com/image.jpg', ''],
            [
                'http://example.com/image.jpg',
                'https://camo/eb799856b6ad637e5f84b7f1999b9816fe9c7ccc/687474703a2f2f6578616d706c652e636f6d2f696d6167652e6a7067',
            ],
            [
                'https://example.com/image.jpg',
                'https://camo/706d8608466b1b7457980f53a2d52f83cb92f53e/68747470733a2f2f6578616d706c652e636f6d2f696d6167652e6a7067',
            ],
            ['image.jpg', 'https://my.app.com/image.jpg'],
            ['https://files.app.com/image.jpg', 'https://files.app.com/image.jpg'],
            ['https://app.com/image.jpg', 'https://app.com/image.jpg'],
            [
                'https://aapp.com/image.jpg',
                'https://camo/afea5ec77f14d866d8647b8740345c86dbf08393/68747470733a2f2f616170702e636f6d2f696d6167652e6a7067',
            ],
            [
                'https://file.aapp.com/image.jpg',
                'https://camo/b91fe451cc9d5270f616f505d060ebd695f35512/68747470733a2f2f66696c652e616170702e636f6d2f696d6167652e6a7067',
            ],
            ['https://camo/image', 'https://camo/image'],
        ];
    }

    #[DataProvider('dataForGetStringSplit')]
    public function testGetStringSplit(string $input, array $expected): void
    {
        $this->assertSame($expected, get_string_split($input));
    }

    #[DataProvider('dataForClassWithModifiers')]
    public function testClassWithModifiers($class, $modifiers, $expected): void
    {
        $this->assertSame($expected, class_with_modifiers($class, ...$modifiers));
    }

    public function testIsSqlUniqueException(): void
    {
        $baseParams = [
            'rankedscore' => 0,
            'playcount' => 0,
            'usercount' => 0,
        ];

        (new Country([
            ...$baseParams,
            'acronym' => 'AA',
            'name' => '1',
        ]))->saveOrExplode();

        try {
            (new Country([
                ...$baseParams,
                'acronym' => 'AA',
                'name' => '2',
            ]))->saveOrExplode();
        } catch (\Throwable $e) {
            $exception = $e;
        }

        $this->assertTrue(is_sql_unique_exception($exception));
    }

    #[DataProvider('dataForGetLengthSeconds')]
    public function testGetLengthSeconds(string $input, array $expected): void
    {
        $this->assertSame($expected, get_length_seconds($input));
    }

    #[DataProvider('dataForProxyMedia')]
    public function testProxyMedia(string $input, string $expected): void
    {
        config_set('app.url', 'https://my.app.com');
        config_set('osu.camo.ignore_hosts', ['app.com', '*.app.com']);
        config_set('osu.camo.key', '1');
        config_set('osu.camo.prefix', 'https://camo/');
        $this->assertSame($expected, proxy_media($input));
    }
}
