<?php

use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Faker\Factory as Faker;

uses(RefreshDatabase::class);

test('puede crear una categoría con Faker y factory', function () {
    $faker = Faker::create();

    $categoria = Categoria::factory()->create([
        'nombre' => $faker->unique()->words(2, true),
        'descripcion' => $faker->sentence(),
        'activa' => $faker->boolean(90),
    ]);

    expect($categoria->nombre)->toBeString()
        ->and($categoria->descripcion)->toBeString()
        ->and($categoria->activa)->toBeBool();
});