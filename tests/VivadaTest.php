<?php
/**
 * Tests for ViVada
 */

use PHPUnit\Framework\TestCase;
use Vivada\Vivada;

class VivadaTest extends TestCase {
    private Vivada $instance;

    protected function setUp(): void {
        $this->instance = new Vivada(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Vivada::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
