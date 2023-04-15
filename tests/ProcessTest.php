<?php
// phpcs:ignoreFile

use App\Http\Controllers\CryptoController;

class ProcessTest extends TestCase
{
    /**
     * Test for a request with the correct parameter.
     *
     * @return void
     */
    public function testRequestWithCorrectParameter()
    {
        $input = 'information';
        $response = $this->call('GET', '/api/process/' . $input);

        $this->seeStatusCode(200);
        $this->seeJsonStructure(
            [
                'information',
                'execution_time',
                'results'
            ]
        );

        $data = json_decode($response->getContent(), true);
        $this->assertSame($input, $data['information']);
        $this->assertStringEndsWith(' ms', $data['execution_time']);
        $this->assertCount(strlen($input), $data['results']);

        $controller = new CryptoController();
        foreach ($data['results'] as $entry) {
            $this->assertCount(1, $entry);
            $number = array_key_first($entry);
            $this->assertGreaterThanOrEqual(70, $number);
            $this->assertLessThanOrEqual(100, $number);
            $this->assertSame($controller->fibonacci($number), $entry[$number]);
        }
    }

    /**
     * Test for a request with "0" as parameter (not treated as empty).
     *
     * @return void
     */
    public function testRequestWithZeroParameter()
    {
        $response = $this->call('GET', '/api/process/0');

        $this->seeStatusCode(200);
        $data = json_decode($response->getContent(), true);
        $this->assertSame('0', $data['information']);
        $this->assertCount(1, $data['results']);
    }

    /**
     * Test for a request with no parameter.
     *
     * @return void
     */
    public function testRequestWithNoParameter()
    {
        $response = $this->call('GET', '/api/process/');

        $this->seeStatusCode(404);
    }
}
