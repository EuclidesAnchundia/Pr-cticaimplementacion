<?php
/**
 * Tests unitarios del modelo Categoria.
 *
 * Este archivo usa Faker para generar datos aleatorios y `RefreshDatabase`
 * para correr migraciones en una base de datos SQLite en memoria.
 */

use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Faker\Factory as Faker;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('puede crear una categoría con Faker', function () {
    $faker = Faker::create();

    $categoria = Categoria::create([
        'nombre' => $faker->unique()->words(2, true),
        'descripcion' => $faker->sentence(),
        'activa' => $faker->boolean(90),
    ]);

    expect($categoria->nombre)->toBeString()
        ->and($categoria->descripcion)->toBeString()
        // Comprobamos que el valor sea booleano, aun si la columna es tinyint(1)
        ->and(is_bool($categoria->activa))->toBeTrue();
});