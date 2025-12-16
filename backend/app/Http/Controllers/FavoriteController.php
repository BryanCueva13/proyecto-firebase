<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;

class FavoriteController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Get user favorites
     */
    public function index(Request $request)
    {
        $userId = $this->getUserIdFromToken($request);
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $favorites = $this->firebase->getUserFavorites($userId);

        return response()->json([
            'success' => true,
            'favorites' => $favorites
        ], 200);
    }

    /**
     * Add product to favorites
     */
    public function store(Request $request)
    {
        $userId = $this->getUserIdFromToken($request);
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $request->validate([
            'product_id' => 'required|string'
        ]);

        // Verificar si ya es favorito
        if ($this->firebase->isFavorite($userId, $request->product_id)) {
            return response()->json([
                'success' => false,
                'message' => 'El producto ya está en favoritos'
            ], 422);
        }

        $favorite = $this->firebase->addFavorite($userId, $request->product_id);

        return response()->json([
            'success' => true,
            'message' => 'Producto agregado a favoritos',
            'favorite' => $favorite
        ], 201);
    }

    /**
     * Remove product from favorites
     */
    public function destroy(Request $request, $productId)
    {
        $userId = $this->getUserIdFromToken($request);
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $removed = $this->firebase->removeFavorite($userId, $productId);

        if (!$removed) {
            return response()->json([
                'success' => false,
                'message' => 'Favorito no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado de favoritos'
        ], 200);
    }

    /**
     * Helper: Get user ID from token
     */
    private function getUserIdFromToken(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) return null;
        
        $decoded = base64_decode($token);
        $parts = explode(':', $decoded);
        return $parts[0] ?? null;
    }
}
