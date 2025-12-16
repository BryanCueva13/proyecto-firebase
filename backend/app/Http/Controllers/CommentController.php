<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;

class CommentController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Get comments for a product
     */
    public function index($productId)
    {
        $comments = $this->firebase->getProductComments($productId);

        return response()->json([
            'success' => true,
            'comments' => $comments
        ], 200);
    }

    /**
     * Store a new comment
     */
    public function store(Request $request)
    {
        $userId = $this->getUserIdFromToken($request);
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $request->validate([
            'product_id' => 'required|string',
            'content' => 'required|string|max:200'
        ]);

        $commentData = [
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'content' => $request->content,
        ];

        $comment = $this->firebase->createComment($commentData);

        return response()->json([
            'success' => true,
            'message' => 'Comentario creado exitosamente',
            'comment' => $comment
        ], 201);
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
