<?php
/**
 * Tests for edgeestate
 */

use PHPUnit\Framework\TestCase;
use Edgeestate\Edgeestate;

class EdgeestateTest extends TestCase {
    private Edgeestate $instance;

    protected function setUp(): void {
        $this->instance = new Edgeestate(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Edgeestate::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
