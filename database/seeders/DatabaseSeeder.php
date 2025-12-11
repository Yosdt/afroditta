<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@afroditta.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Crear usuario cliente de prueba
        User::create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@demo.com',
            'password' => Hash::make('password'),
            'role' => 'cliente',
            'phone' => '555-1234',
            'address' => 'Calle Principal 123',
            'city' => 'Ciudad Demo',
        ]);

        // Crear categorías
        $categorias = [
            [
                'name' => 'Maquillaje',
                'slug' => 'maquillaje',
                'description' => 'Productos de maquillaje profesional y de uso diario',
                'is_active' => true,
            ],
            [
                'name' => 'Cuidado del Cabello',
                'slug' => 'cuidado-del-cabello',
                'description' => 'Shampoos, acondicionadores, tratamientos capilares',
                'is_active' => true,
            ],
            [
                'name' => 'Cuidado de la Piel',
                'slug' => 'cuidado-de-la-piel',
                'description' => 'Cremas, serums, limpiadores y más',
                'is_active' => true,
            ],
            [
                'name' => 'Herramientas de Peluquería',
                'slug' => 'herramientas-peluqueria',
                'description' => 'Tijeras, secadores, planchas y más',
                'is_active' => true,
            ],
            [
                'name' => 'Uñas',
                'slug' => 'unas',
                'description' => 'Esmaltes, tratamientos y accesorios para uñas',
                'is_active' => true,
            ],
            [
                'name' => 'Fragancias',
                'slug' => 'fragancias',
                'description' => 'Perfumes y colonias',
                'is_active' => true,
            ],
        ];

        foreach ($categorias as $categoria) {
            Category::create($categoria);
        }

        // Crear productos de ejemplo
        $productos = [
            // Maquillaje
            ['category_id' => 1, 'name' => 'Base de Maquillaje Líquida', 'price' => 35.99, 'cost_price' => 18.00, 'stock' => 50, 'brand' => 'Maybelline', 'is_featured' => true],
            ['category_id' => 1, 'name' => 'Paleta de Sombras 12 Colores', 'price' => 28.50, 'cost_price' => 12.00, 'stock' => 30, 'brand' => 'NYX', 'is_featured' => true],
            ['category_id' => 1, 'name' => 'Labial Mate Larga Duración', 'price' => 15.99, 'cost_price' => 6.00, 'stock' => 100, 'brand' => 'MAC'],
            ['category_id' => 1, 'name' => 'Máscara de Pestañas Volumen', 'price' => 22.00, 'cost_price' => 9.00, 'stock' => 45, 'brand' => 'Loreal'],
            ['category_id' => 1, 'name' => 'Corrector de Ojeras', 'price' => 18.50, 'cost_price' => 7.50, 'stock' => 60, 'brand' => 'Maybelline'],
            ['category_id' => 1, 'name' => 'Polvo Compacto Matificante', 'price' => 24.99, 'cost_price' => 10.00, 'stock' => 40, 'brand' => 'MAC'],
            
            // Cuidado del Cabello
            ['category_id' => 2, 'name' => 'Shampoo Reparador 500ml', 'price' => 18.99, 'cost_price' => 8.00, 'stock' => 80, 'brand' => 'Pantene'],
            ['category_id' => 2, 'name' => 'Acondicionador Hidratante 500ml', 'price' => 17.99, 'cost_price' => 7.50, 'stock' => 75, 'brand' => 'Pantene'],
            ['category_id' => 2, 'name' => 'Tratamiento Capilar Keratina', 'price' => 45.00, 'cost_price' => 20.00, 'stock' => 25, 'brand' => 'Kerastase', 'is_featured' => true],
            ['category_id' => 2, 'name' => 'Aceite de Argán 100ml', 'price' => 32.00, 'cost_price' => 14.00, 'stock' => 35, 'brand' => 'Moroccanoil'],
            ['category_id' => 2, 'name' => 'Mascarilla Nutritiva 250ml', 'price' => 28.50, 'cost_price' => 12.00, 'stock' => 40, 'brand' => 'Loreal'],
            
            // Cuidado de la Piel
            ['category_id' => 3, 'name' => 'Crema Hidratante Facial 50ml', 'price' => 42.00, 'cost_price' => 18.00, 'stock' => 30, 'brand' => 'Neutrogena'],
            ['category_id' => 3, 'name' => 'Serum Vitamina C 30ml', 'price' => 55.00, 'cost_price' => 25.00, 'stock' => 20, 'brand' => 'La Roche-Posay', 'is_featured' => true],
            ['category_id' => 3, 'name' => 'Limpiador Facial Espuma 150ml', 'price' => 22.00, 'cost_price' => 9.00, 'stock' => 50, 'brand' => 'CeraVe'],
            ['category_id' => 3, 'name' => 'Protector Solar FPS 50', 'price' => 35.00, 'cost_price' => 15.00, 'stock' => 45, 'brand' => 'Eucerin'],
            ['category_id' => 3, 'name' => 'Crema Antiedad Noche 50ml', 'price' => 65.00, 'cost_price' => 30.00, 'stock' => 15, 'brand' => 'Olay'],
            
            // Herramientas de Peluquería
            ['category_id' => 4, 'name' => 'Secador Profesional 2200W', 'price' => 89.99, 'cost_price' => 45.00, 'stock' => 15, 'brand' => 'Babyliss', 'is_featured' => true],
            ['category_id' => 4, 'name' => 'Plancha de Cabello Cerámica', 'price' => 75.00, 'cost_price' => 35.00, 'stock' => 20, 'brand' => 'GHD'],
            ['category_id' => 4, 'name' => 'Tijeras Profesionales 6"', 'price' => 120.00, 'cost_price' => 60.00, 'stock' => 10, 'brand' => 'Jaguar'],
            ['category_id' => 4, 'name' => 'Rizador de Cabello 32mm', 'price' => 65.00, 'cost_price' => 30.00, 'stock' => 18, 'brand' => 'Remington'],
            ['category_id' => 4, 'name' => 'Cepillo Térmico Redondo', 'price' => 25.00, 'cost_price' => 10.00, 'stock' => 40, 'brand' => 'Termix'],
            ['category_id' => 4, 'name' => 'Kit de Peines Profesional', 'price' => 35.00, 'cost_price' => 15.00, 'stock' => 30, 'brand' => 'Wahl'],
            
            // Uñas
            ['category_id' => 5, 'name' => 'Esmalte Gel UV Rojo', 'price' => 12.99, 'cost_price' => 5.00, 'stock' => 60, 'brand' => 'OPI'],
            ['category_id' => 5, 'name' => 'Kit Manicure Completo', 'price' => 45.00, 'cost_price' => 20.00, 'stock' => 25, 'brand' => 'Sally Hansen'],
            ['category_id' => 5, 'name' => 'Lámpara UV/LED Uñas', 'price' => 55.00, 'cost_price' => 25.00, 'stock' => 12, 'brand' => 'SunUV'],
            ['category_id' => 5, 'name' => 'Aceite Cutículas 15ml', 'price' => 9.99, 'cost_price' => 3.50, 'stock' => 80, 'brand' => 'CND'],
            ['category_id' => 5, 'name' => 'Base y Top Coat Set', 'price' => 18.00, 'cost_price' => 7.00, 'stock' => 45, 'brand' => 'Essie'],
            
            // Fragancias
            ['category_id' => 6, 'name' => 'Perfume Floral 100ml', 'price' => 85.00, 'cost_price' => 40.00, 'stock' => 20, 'brand' => 'Calvin Klein'],
            ['category_id' => 6, 'name' => 'Colonia Fresca 200ml', 'price' => 45.00, 'cost_price' => 18.00, 'stock' => 35, 'brand' => 'Nivea'],
            ['category_id' => 6, 'name' => 'Perfume Oriental 50ml', 'price' => 120.00, 'cost_price' => 55.00, 'stock' => 10, 'brand' => 'Dior', 'is_featured' => true],
        ];

        foreach ($productos as $producto) {
            Product::create(array_merge($producto, [
                'slug' => \Illuminate\Support\Str::slug($producto['name']),
                'description' => 'Producto de alta calidad para el cuidado y belleza personal. Ideal para uso profesional y doméstico.',
                'is_active' => true,
                'min_stock' => 5,
            ]));
        }
    }
}
