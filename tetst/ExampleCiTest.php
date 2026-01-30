<?php
use PHPUnit\Framework\TestCase;

final class ExampleCiTest extends TestCase
{
    public function testCiLoads(): void
    {
        $CI = get_instance();
        $this->assertNotNull($CI);
    }
}
