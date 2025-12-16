<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Database;
use Kreait\Firebase\Storage as FirebaseStorage;

class FirebaseService
{
    protected $database;
    protected $storage;
    protected $factory;

    public function __construct()
    {
        $credentialsPath = storage_path(env('FIREBASE_CREDENTIALS'));
        
        $this->factory = (new Factory)
            ->withServiceAccount($credentialsPath);
        
        // Inicializar Database (Firestore o Realtime Database)
        if (env('FIREBASE_DATABASE_URL')) {
            $this->factory = $this->factory->withDatabaseUri(env('FIREBASE_DATABASE_URL'));
        }
        
        $this->database = $this->factory->createDatabase();
        $this->storage = $this->factory->createStorage();
    }

    /**
     * Obtener instancia de Database
     */
    public function database(): Database
    {
        return $this->database;
    }

    /**
     * Obtener instancia de Storage
     */
    public function storage()
    {
        return $this->storage;
    }

    /**
     * Subir imagen a Firebase Storage
     */
    public function uploadImage($file, $path = 'products')
    {
        $bucket = $this->storage->getBucket();
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $path . '/' . $fileName;

        $bucket->upload(
            fopen($file->getRealPath(), 'r'),
            [
                'name' => $filePath,
                'metadata' => [
                    'contentType' => $file->getMimeType()
                ]
            ]
        );

        // Obtener URL pública
        $object = $bucket->object($filePath);
        $expiresAt = new \DateTime('9999-12-31');
        $imageUrl = $object->signedUrl($expiresAt);

        return $imageUrl;
    }

    /**
     * Eliminar imagen de Firebase Storage
     */
    public function deleteImage($imageUrl)
    {
        try {
            // Extraer el path de la URL
            $path = $this->extractPathFromUrl($imageUrl);
            $bucket = $this->storage->getBucket();
            $object = $bucket->object($path);
            $object->delete();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Extraer path del archivo desde la URL
     */
    private function extractPathFromUrl($url)
    {
        // Implementar lógica para extraer el path
        // Esto depende del formato de URL de Firebase Storage
        $parts = parse_url($url);
        $path = isset($parts['path']) ? trim($parts['path'], '/') : '';
        return $path;
    }

    // ========================================
    // MÉTODOS PARA USUARIOS
    // ========================================

    public function createUser($data)
    {
        $reference = $this->database->getReference('users');
        $newUser = $reference->push($data);
        return [
            'id' => $newUser->getKey(),
            'data' => $data
        ];
    }

    public function getUser($id)
    {
        return $this->database->getReference('users/' . $id)->getValue();
    }

    public function getUserByEmail($email)
    {
        $users = $this->database->getReference('users')
            ->orderByChild('email')
            ->equalTo($email)
            ->getValue();
        
        if ($users) {
            foreach ($users as $key => $user) {
                return ['id' => $key, 'data' => $user];
            }
        }
        return null;
    }

    public function updateUser($id, $data)
    {
        $this->database->getReference('users/' . $id)->update($data);
        return $this->getUser($id);
    }

    // ========================================
    // MÉTODOS PARA PRODUCTOS
    // ========================================

    public function createProduct($data)
    {
        $reference = $this->database->getReference('products');
        $newProduct = $reference->push($data);
        return [
            'id' => $newProduct->getKey(),
            'data' => $data
        ];
    }

    public function getAllProducts()
    {
        $products = $this->database->getReference('products')->getValue();
        if (!$products) return [];
        
        $result = [];
        foreach ($products as $key => $product) {
            $result[] = array_merge(['id' => $key], $product);
        }
        return $result;
    }

    public function getProduct($id)
    {
        $product = $this->database->getReference('products/' . $id)->getValue();
        if ($product) {
            return array_merge(['id' => $id], $product);
        }
        return null;
    }

    public function updateProduct($id, $data)
    {
        $this->database->getReference('products/' . $id)->update($data);
        return $this->getProduct($id);
    }

    public function deleteProduct($id)
    {
        $this->database->getReference('products/' . $id)->remove();
        return true;
    }

    // ========================================
    // MÉTODOS PARA FAVORITOS
    // ========================================

    public function addFavorite($userId, $productId)
    {
        $favoriteData = [
            'user_id' => $userId,
            'product_id' => $productId,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $reference = $this->database->getReference('favorites');
        $newFavorite = $reference->push($favoriteData);
        
        return [
            'id' => $newFavorite->getKey(),
            'data' => $favoriteData
        ];
    }

    public function removeFavorite($userId, $productId)
    {
        $favorites = $this->database->getReference('favorites')
            ->orderByChild('user_id')
            ->equalTo($userId)
            ->getValue();
        
        if ($favorites) {
            foreach ($favorites as $key => $favorite) {
                if ($favorite['product_id'] == $productId) {
                    $this->database->getReference('favorites/' . $key)->remove();
                    return true;
                }
            }
        }
        return false;
    }

    public function getUserFavorites($userId)
    {
        $favorites = $this->database->getReference('favorites')
            ->orderByChild('user_id')
            ->equalTo($userId)
            ->getValue();
        
        if (!$favorites) return [];
        
        $result = [];
        foreach ($favorites as $key => $favorite) {
            $product = $this->getProduct($favorite['product_id']);
            if ($product) {
                $result[] = [
                    'id' => $key,
                    'product' => $product
                ];
            }
        }
        return $result;
    }

    public function isFavorite($userId, $productId)
    {
        $favorites = $this->database->getReference('favorites')
            ->orderByChild('user_id')
            ->equalTo($userId)
            ->getValue();
        
        if ($favorites) {
            foreach ($favorites as $favorite) {
                if ($favorite['product_id'] == $productId) {
                    return true;
                }
            }
        }
        return false;
    }

    // ========================================
    // MÉTODOS PARA COMENTARIOS
    // ========================================

    public function createComment($data)
    {
        $commentData = array_merge($data, [
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $reference = $this->database->getReference('comments');
        $newComment = $reference->push($commentData);
        
        return [
            'id' => $newComment->getKey(),
            'data' => $commentData
        ];
    }

    public function getProductComments($productId)
    {
        $comments = $this->database->getReference('comments')
            ->orderByChild('product_id')
            ->equalTo($productId)
            ->getValue();
        
        if (!$comments) return [];
        
        $result = [];
        foreach ($comments as $key => $comment) {
            $user = $this->getUser($comment['user_id']);
            $result[] = [
                'id' => $key,
                'content' => $comment['content'],
                'created_at' => $comment['created_at'],
                'user' => [
                    'id' => $comment['user_id'],
                    'name' => $user['name'] ?? 'Usuario'
                ]
            ];
        }
        
        // Ordenar por fecha descendente
        usort($result, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return $result;
    }
}
