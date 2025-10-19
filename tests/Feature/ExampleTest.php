<?php
/**
 * Tests de ejemplo para la capa HTTP.
 *
 * Se usa el atributo #[Test] en lugar de la metadata en docblocks para
 * compatibilidad con PHPUnit 10/11/12 y evitar warnings.
 */

namespace Tests\Feature;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ExampleTest extends TestCase
{
    #[Test]
    public function la_aplicacion_devuelve_respuesta_exitosa(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}