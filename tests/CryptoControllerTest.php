<?php
// phpcs:ignoreFile

use App\Http\Controllers\CryptoController;

class CryptoControllerTest extends TestCase
{
    /**
     * Test Fibonacci base cases return exact string values.
     *
     * @return void
     */
    public function testFibonacciBaseCases()
    {
        $controller = new CryptoController();

        $this->assertSame('0', $controller->fibonacci(0));
        $this->assertSame('1', $controller->fibonacci(1));
    }

    /**
     * Test Fibonacci returns accurate arbitrary-precision results.
     *
     * @return void
     */
    public function testFibonacciKnownValues()
    {
        $controller = new CryptoController();

        $this->assertSame('1', $controller->fibonacci(2));
        $this->assertSame('55', $controller->fibonacci(10));
        $this->assertSame('12586269025', $controller->fibonacci(50));
        $this->assertSame('190392490709135', $controller->fibonacci(70));
        $this->assertSame('218922995834555169026', $controller->fibonacci(99));
        $this->assertSame('354224848179261915075', $controller->fibonacci(100));
    }

    /**
     * Test Fibonacci rejects negative integers.
     *
     * @return void
     */
    public function testFibonacciNegativeInputThrowsException()
    {
        $controller = new CryptoController();

        $this->expectException(InvalidArgumentException::class);
        $controller->fibonacci(-1);
    }

    /**
     * Test process() returns 400 when given an empty string directly.
     *
     * @return void
     */
    public function testProcessWithEmptyStringReturns400()
    {
        $controller = new CryptoController();
        $response = $controller->process('');

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame(['error' => 'A parameter is required'], $response->getData(true));
    }
}
