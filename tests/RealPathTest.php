<?php

use cstuder\TemporalShelf\TemporalShelf;
use PHPUnit\Framework\TestCase;

class RealPathTest extends TestCase
{
    public function testLocalPathsAreCanonical(): void
    {
        $directory = sys_get_temp_dir() . '/shelf-' . uniqid();
        mkdir($directory);
        $shelf = new TemporalShelf($directory . '/.', '', '');
        $expected = realpath($directory) . DIRECTORY_SEPARATOR . basename(__FILE__);

        try {
            $this->assertSame($expected, $shelf->shelveFile(__FILE__));
            $this->assertSame([$expected], $shelf->findAllShelvedFiles());
            $this->assertSame($expected, $shelf->findFreshestFile());
        } finally {
            if (is_file($expected)) {
                unlink($expected);
            }
            rmdir($directory);
        }
    }
}
