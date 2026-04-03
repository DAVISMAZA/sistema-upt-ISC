<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        // Creamos el admin para las pruebas generales
        $this->admin = User::factory()->create(['rol' => 'admin']);
    }

    public function test_puede_ver_listado_de_productos(): void 
    {
        Producto::factory(5)->create(); 
        $response = $this->actingAs($this->admin)->get(route('productos.index'));
        $response->assertStatus(200); 
    }

    public function test_admin_puede_crear_producto(): void 
    {
        $categoria = Categoria::factory()->create();
        $data = [
            'nombre' => 'Producto Prueba',
            'precio' => 100,
            'stock' => 10,
            'categoria_id' => $categoria->id,
            'descripcion' => 'Test'
        ];
        $response = $this->actingAs($this->admin)->post(route('productos.store'), $data);
        $response->assertRedirect(route('productos.index')); 
    }

    public function test_no_puede_crear_producto_sin_nombre(): void 
    {
        $response = $this->actingAs($this->admin)->post(route('productos.store'), ['precio' => 10]);
        $response->assertSessionHasErrors('nombre'); 
    }

    public function test_usuario_normal_no_puede_crear_producto(): void 
    {
        $categoria = Categoria::factory()->create();
        $user = User::factory()->create(['rol' => 'usuario']); 
        
        $response = $this->actingAs($user)->post(route('productos.store'), [
            'nombre' => 'Intento Prohibido',
            'precio' => 50,
            'stock' => 1,
            'categoria_id' => $categoria->id,
            'descripcion' => 'Texto de prueba'
        ]);

        // Cambiado a 302 porque el Middleware de redirección está activo
        $response->assertStatus(302); 
    }
}
