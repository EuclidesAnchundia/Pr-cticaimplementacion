<?php
/**
 * Providers globales registrados durante el bootstrap de la aplicación.
 *
 * Incluimos los proveedores de base de datos para garantizar que Eloquent
 * tenga configurado el connection resolver y el event dispatcher tanto en
 * ejecución normal como en el entorno de pruebas.
 */

return [
    App\Providers\AppServiceProvider::class,
    Illuminate\Database\DatabaseServiceProvider::class,
    Illuminate\Database\EloquentServiceProvider::class,
];
