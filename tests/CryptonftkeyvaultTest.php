<?php
/**
 * Tests for CryptoNFTKeyVault
 */

use PHPUnit\Framework\TestCase;
use Cryptonftkeyvault\Cryptonftkeyvault;

class CryptonftkeyvaultTest extends TestCase {
    private Cryptonftkeyvault $instance;

    protected function setUp(): void {
        $this->instance = new Cryptonftkeyvault(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptonftkeyvault::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
