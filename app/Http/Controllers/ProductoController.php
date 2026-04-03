<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Events\ProductoGuardado; 
use App\Jobs\GenerarReporteCsv; // <--- NUEVO: Importar el Job (Práctica 16) [cite: 31]

class ProductoController extends Controller
{
    /**
     * Muestra la lista de productos
     */
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un producto
     */
    public function create()
    {
        $categorias = Categoria::all(); 
        return view('productos.create', compact('categorias'));
    }

    /**
     * Guardar producto y disparar evento (Práctica 15)
     */
    public function store(Request $request)
    {
        $validado = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'required|string', 
        ]);

        $producto = Producto::create($validado);

        // DISPARAR EL EVENTO: Registra la creación en activity_logs 
        event(new ProductoGuardado($producto, 'creado', auth()->user()));

        return redirect()->route('productos.index')->with('success', 'Producto creado con éxito');
    }

    /**
     * Muestra el formulario para editar un producto
     */
    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Actualizar producto y disparar evento (Práctica 15)
     */
    public function update(Request $request, Producto $producto)
    {
        $validado = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'required|string', 
        ]);

        $producto->update($validado);

        // DISPARAR EL EVENTO: Registra la actualización 
        event(new ProductoGuardado($producto, 'actualizado', auth()->user()));

        return redirect()->route('productos.index')->with('success', 'Producto actualizado con éxito');
    }

    /**
     * --- NUEVO MÉTODO PRÁCTICA 16 ---
     * Despacha el Job para generar el reporte CSV en segundo plano [cite: 31]
     */
    public function exportarCsv(Request $request) 
    {
        // Capturar filtro si existe [cite: 31]
        $filtro = $request->input('search', '');

        // Encolar el Job en la cola 'reportes' [cite: 31]
        GenerarReporteCsv::dispatch(auth()->user(), $filtro)
            ->onQueue('reportes');

        // Retornar con mensaje de éxito sin bloquear al usuario [cite: 31]
        return back()->with('success', 'El reporte se está generando. Recibirás un correo en breve.');
    }
}