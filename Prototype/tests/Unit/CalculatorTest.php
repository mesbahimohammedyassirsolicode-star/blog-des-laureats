<?php

namespace Tests\Unit;


use App\Support\Calculator;
use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase
{
    public function test_it_adds_two_numbers(): void
    {
        $calculator = new Calculator();

        self::assertSame(8.0, $calculator->add(3, 5));
    }
}
