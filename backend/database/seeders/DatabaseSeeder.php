<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $firebase = app(FirebaseService::class);
        
        // Crear usuario administrador
        $adminData = [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        $admin = $firebase->createUser($adminData);
        $this->command->info('✅ Usuario administrador creado: admin@example.com / password');
        
        // Crear usuario normal de prueba
        $userData = [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        $user = $firebase->createUser($userData);
        $this->command->info('✅ Usuario normal creado: user@example.com / password');
        
        // Crear productos de prueba
        $products = [
            [
                'name' => 'Laptop HP Pavilion',
                'description' => 'Laptop potente con procesador Intel Core i7, 16GB RAM y 512GB SSD.',
                'price' => 899.99,
                'image_url' => 'https://via.placeholder.com/400x300?text=Laptop+HP',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Smartphone Samsung Galaxy',
                'description' => 'Smartphone con pantalla AMOLED de 6.5 pulgadas, cámara de 108MP.',
                'price' => 699.99,
                'image_url' => 'https://via.placeholder.com/400x300?text=Samsung',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Auriculares Sony WH-1000XM5',
                'description' => 'Auriculares inalámbricos con cancelación de ruido premium.',
                'price' => 349.99,
                'image_url' => 'https://via.placeholder.com/400x300?text=Sony',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        
        $productIds = [];
        foreach ($products as $productData) {
            $product = $firebase->createProduct($productData);
            $productIds[] = $product['id'];
            $this->command->info('✅ Producto creado: ' . $productData['name']);
        }
        
        // Crear favoritos de prueba
        if (count($productIds) >= 2) {
            $firebase->addFavorite($user['id'], $productIds[0]);
            $firebase->addFavorite($user['id'], $productIds[1]);
            $this->command->info('✅ Favoritos de prueba creados');
        }
        
        // Crear comentarios de prueba
        if (count($productIds) >= 1) {
            $firebase->createComment([
                'user_id' => $user['id'],
                'product_id' => $productIds[0],
                'content' => '¡Excelente producto! Lo recomiendo totalmente.',
            ]);
            $this->command->info('✅ Comentarios de prueba creados');
        }
        
        $this->command->info('');
        $this->command->info('==============================================');
        $this->command->info('🎉 Base de datos inicializada correctamente');
        $this->command->info('==============================================');
        $this->command->info('Credenciales:');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('User:  user@example.com / password');
    }
}
