<?php

use App\Entities\Calculatrice;
use PHPUnit\Framework\TestCase;

class CalculatrifceTest extends TestCase
{
    public function testAdd()
    {
        $calculatrice = new Calculatrice();
        $result = $calculatrice->add(2, 3);
        $this->assertEquals(5, $result);
    }
}