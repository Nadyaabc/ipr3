<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/GeometryCalculator.php';

class GeometryCalculatorTest extends TestCase
{
    private GeometryCalculator $calc;

    protected function setUp(): void
    {
        $this->calc = new GeometryCalculator();
    }

    public function testCalculateCircleArea()
    {
        $area = $this->calc->calculateCircleArea(10);
        $this->assertEquals(pi() * 100, $area);
    }

    public function testCalculateCircleAreaWithZero()
    {
        $this->assertEquals(0, $this->calc->calculateCircleArea(0));
    }

    public function testCalculateCircleAreaNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calc->calculateCircleArea(-5);
    }

    public function testCalculateRectangleArea()
    {
        $area = $this->calc->calculateRectangleArea(5, 10);
        $this->assertEquals(50, $area);
    }

    public function testCalculateRectangleAreaZero()
    {
        $this->assertEquals(0, $this->calc->calculateRectangleArea(0, 10));
    }

    public function testCalculateRectangleAreaNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calc->calculateRectangleArea(5, -2);
    }
}
