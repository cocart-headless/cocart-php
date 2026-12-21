<?php

declare(strict_types=1);

namespace CoCart\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * autoload.php, for those not using Composer. Runs in its own PHP process, since
 * Composer's autoloader is already registered in this one.
 */
class AutoloadTest extends TestCase
{
    public function testTheSdkLoadsWithoutComposer(): void
    {
        $code = 'require ' . var_export(dirname(__DIR__, 2) . '/autoload.php', true) . ';'
            . ' echo get_class((new CoCart("https://example.com"))->account());';

        // An array command runs without a shell, so nothing needs quoting. stderr goes to a file so
        // neither pipe can fill up and block the other.
        $errors = tmpfile();
        $process = proc_open([PHP_BINARY, '-r', $code], [['pipe', 'r'], ['pipe', 'w'], $errors], $pipes);
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $status = proc_close($process);
        rewind($errors);

        $this->assertSame(0, $status, $output . stream_get_contents($errors));
        $this->assertStringContainsString('CoCart\\Endpoints\\Account', $output);
    }
}
