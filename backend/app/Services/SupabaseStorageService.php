<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class SupabaseStorageService
{
    protected $baseUrl;
    protected $bucket;
    protected $serviceKey;

    public function __construct()
    {
        $this->baseUrl = env('SUPABASE_URL');
        $this->bucket = env('SUPABASE_STORAGE_BUCKET', 'products');
        $this->serviceKey = env('SUPABASE_SERVICE_KEY');
    }

    /**
     * Subir archivo al storage de Supabase
     */
    public function uploadFile(UploadedFile $file, string $folder = 'products'): array
    {
        try {
            // Generar nombre único para el archivo
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) 
                      . '.' . $file->getClientOriginalExtension();
            
            $filePath = $folder . '/' . $fileName;

            // Obtener contenido del archivo
            $fileContent = file_get_contents($file->getRealPath());

            // Subir a Supabase Storage
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->serviceKey,
                'Content-Type' => $file->getMimeType(),
            ])->withBody($fileContent, $file->getMimeType())
              ->post("{$this->baseUrl}/storage/v1/object/{$this->bucket}/{$filePath}");

            if (!$response->successful()) {
                throw new \Exception('Error al subir archivo: ' . $response->body());
            }

            // Construir URL pública
            $publicUrl = $this->getPublicUrl($filePath);

            return [
                'success' => true,
                'path' => $filePath,
                'url' => $publicUrl,
                'name' => $fileName,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Eliminar archivo del storage
     */
    public function deleteFile(string $filePath): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->serviceKey,
            ])->delete("{$this->baseUrl}/storage/v1/object/{$this->bucket}/{$filePath}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al eliminar archivo de Supabase: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener URL pública del archivo
     */
    public function getPublicUrl(string $filePath): string
    {
        return "{$this->baseUrl}/storage/v1/object/public/{$this->bucket}/{$filePath}";
    }

    /**
     * Extraer path desde URL pública
     */
    public function extractPathFromUrl(string $url): ?string
    {
        $pattern = "/\/object\/public\/{$this->bucket}\/(.*)/";
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Listar archivos en una carpeta
     */
    public function listFiles(string $folder = ''): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->serviceKey,
            ])->post("{$this->baseUrl}/storage/v1/object/list/{$this->bucket}", [
                'prefix' => $folder,
                'limit' => 100,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error al listar archivos: ' . $e->getMessage());
            return [];
        }
    }
}
