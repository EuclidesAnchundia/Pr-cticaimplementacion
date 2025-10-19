<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //listar productos
    public function index()
    {
        //retornar todos los productos
        return Producto::query()
            ->with('categoria')
            ->orderBy('id', 'desc')
            ->paginate();

    }

    /**
     * Store a newly created resource in storage.
     */
    //guardar productos
    public function store(Request $request)
    {
        //validar los datos
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos',
            'sku' => 'required|string|max:100|unique:productos',
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
            'activo' => 'boolean',
        ]);
        //crear el producto
        $producto = Producto::create($data);
        return response()->json($producto, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    //mostrar un producto
    public function show(Producto $producto)
    {
        //retornar el producto
        return $producto->load('categoria');
    }

    /**
     * Update the specified resource in storage.
     */
    //actualizar un producto
    public function update(Request $request, Producto $producto)
    {
        //validar los datos
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos,nombre,' . $producto->id,
            'sku' => 'required|string|max:100|unique:productos,sku,' . $producto->id,
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
            'activo' => 'boolean',
            
        ]);
        //actualizar el producto
        $producto->update($data);
        return response()->json($producto, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    //eliminar un producto
    public function destroy(Producto $producto)
    {
        //eliminar el producto
        $producto->delete();
        //retornar respuesta vacía
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
