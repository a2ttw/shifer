<?php declare(strict_types=1);

namespace App\Tests;

use App\Library\Config\ConfigException;
use App\Library\Config\EncryptedValue;
use PHPUnit\Framework\TestCase;

final class EncryptedValueTest extends TestCase {
    protected function setUp(): void {
        putenv('CONFIG_CIPHER=' . str_repeat('ab', 32));
    }

    protected function tearDown(): void {
        putenv('CONFIG_CIPHER');
    }

    public function testEncryptAndDecrypt(): void {
        $encrypted = EncryptedValue::encrypt('app_dev_password');

        self::assertSame('app_dev_password', (new EncryptedValue($encrypted))->getDecryptedValue());
    }

    public function testInvalidValueThrows(): void {
        $this->expectException(ConfigException::class);

        (new EncryptedValue('not-a-valid-encrypted-value'))->getDecryptedValue();
    }
}
