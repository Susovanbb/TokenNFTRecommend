<?php
/**
 * Tests for TokenNFTRecommend
 */

use PHPUnit\Framework\TestCase;
use Tokennftrecommend\Tokennftrecommend;

class TokennftrecommendTest extends TestCase {
    private Tokennftrecommend $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftrecommend(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftrecommend::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
