<?php
// tests/CalculadoraTest.php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../calculadora.php';

class CalculadoraTest extends TestCase {
    private $calc;

    protected function setUp(): void {
        $this->calc = new Calculadora();
    }

    public function testSumar() {
        $this->assertEquals(5, $this->calc->sumar(2, 3));
    }

    public function testRestar() {
        $this->assertEquals(1, $this->calc->restar(3, 2));
    }

    public function testMultiplicar() {
        $this->assertEquals(6, $this->calc->multiplicar(2, 3));
    }

    public function testDividir() {
        $this->assertEquals(2, $this->calc->dividir(6, 3));
    }

    public function testDividirPorCero() {
        $this->expectException(InvalidArgumentException::class);
        $this->calc->dividir(5, 0);
    }

    public function testFallo() {
        $this->assertEquals(10, $this->calc->sumar(2, 3));
    }
}
