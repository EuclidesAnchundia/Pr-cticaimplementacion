<?php
/**
 * Bootstrap de la aplicación para el entorno de pruebas.
 *
 * Este trait es utilizado por la clase base de tests para crear la aplicación
 * de Laravel bajo el entorno de testing. Aquí sólo invocamos el bootstrap
 * estándar (bootstrap/app.php) y dejamos que la configuración provenga de
 * `.env.testing` para mantener el comportamiento consistente y predecible.
 */
namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
	public function createApplication()
	{
		// Cargar y crear la instancia de la aplicación usando el flujo estándar
		// de Laravel 12 (Application::configure(...)->create()).
		$app = require __DIR__ . '/../bootstrap/app.php';

		// Completar el proceso de bootstrap del framework (carga de providers,
		// configuración, rutas, etc.).
		$app->make(Kernel::class)->bootstrap();

		return $app;
	}
}

