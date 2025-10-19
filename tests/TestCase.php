<?php
/**
 * Clase base de pruebas.
 *
 * No sobreconfigura el contenedor ni los providers; delega en CreatesApplication
 * y en `.env.testing` para asegurar un arranque consistente del framework.
 */

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
}
