<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Services\FirebaseService;
use App\Services\SupabaseStorageService;

class ProductController extends Controller
{
    protected $firebase;
    protected $storage;

    public function __construct(FirebaseService $firebase, SupabaseStorageService $storage)
    {
        $this->firebase = $firebase;
        $this->storage = $storage;
    }

    /**
     * Display a listing of products
     */
    public function index()
    {
        $products = $this->firebase->getAllProducts();
        
        return response()->json([
            'success' => true,
            'products' => $products
        ], 200);
    }

    /**
     * Display the specified product
     */
    public function show($id)
    {
        $product = $this->firebase->getProduct($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => $product
        ], 200);
    }

    /**
     * Store a newly created product (Admin only)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Subir imagen a Supabase Storage
        $uploadResult = $this->storage->uploadFile($request->file('image'), 'products');
        
        if (!$uploadResult['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir imagen: ' . $uploadResult['error']
            ], 500);
        }

        // Crear producto
        $productData = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => (float) $request->price,
            'stock' => (int) $request->stock,
            'category' => $request->category,
            'image_url' => $uploadResult['url'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $product = $this->firebase->createProduct($productData);

        return response()->json([
            'success' => true,
            'message' => 'Producto creado exitosamente',
            'product' => array_merge(['id' => $product['id']], $product['data'])
        ], 201);
    }

    /**
     * Update the specified product (Admin only)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'category' => 'sometimes|required|string',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $product = $this->firebase->getProduct($id);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ], 404);
        }

        $updateData = [];
        if ($request->has('name')) $updateData['name'] = $request->name;
        if ($request->has('description')) $updateData['description'] = $request->description;
        if ($request->has('price')) $updateData['price'] = (float) $request->price;
        if ($request->has('stock')) $updateData['stock'] = (int) $request->stock;
        if ($request->has('category')) $updateData['category'] = $request->category;

        // Si hay nueva imagen, subir y eliminar la anterior
        if ($request->hasFile('image')) {
            Log::info('Update: Nueva imagen detectada');
            
            // Eliminar imagen anterior de Supabase (solo si es de Supabase)
            if (isset($product['image_url']) && strpos($product['image_url'], 'supabase.co') !== false) {
                $oldPath = $this->storage->extractPathFromUrl($product['image_url']);
                if ($oldPath) {
                    Log::info('Update: Eliminando imagen antigua', ['path' => $oldPath]);
                    $this->storage->deleteFile($oldPath);
                }
            }
            
            // Subir nueva imagen
            $uploadResult = $this->storage->uploadFile($request->file('image'), 'products');
            Log::info('Update: Resultado de upload', $uploadResult);
            
            if ($uploadResult['success']) {
                $updateData['image_url'] = $uploadResult['url'];
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al subir imagen: ' . ($uploadResult['error'] ?? 'Unknown error')
                ], 500);
            }
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        $updatedProduct = $this->firebase->updateProduct($id, $updateData);

        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado exitosamente',
            'product' => $updatedProduct
        ], 200);
    }

    /**
     * Remove the specified product (Admin only)
     */
    public function destroy($id)
    {
        $product = $this->firebase->getProduct($id);
        
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ], 404);
        }

        // Eliminar imagen de Supabase Storage
        $imagePath = $this->storage->extractPathFromUrl($product['image_url']);
        if ($imagePath) {
            $this->storage->deleteFile($imagePath);
        }

        // Eliminar producto
        $this->firebase->deleteProduct($id);

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado exitosamente'
        ], 200);
    }
}
