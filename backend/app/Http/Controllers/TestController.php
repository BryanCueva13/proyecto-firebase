<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\SupabaseStorageService;

class TestController extends Controller
{
    protected $storage;

    public function __construct(SupabaseStorageService $storage)
    {
        $this->storage = $storage;
    }

    public function testSupabase(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json([
                'error' => 'No image provided',
                'request_files' => $request->allFiles(),
            ]);
        }

        Log::info('Test upload started');
        $result = $this->storage->uploadFile($request->file('image'), 'test');
        Log::info('Test upload result', $result);

        return response()->json([
            'test_result' => $result,
            'file_info' => [
                'name' => $request->file('image')->getClientOriginalName(),
                'size' => $request->file('image')->getSize(),
                'mime' => $request->file('image')->getMimeType(),
            ],
            'env_config' => [
                'url' => env('SUPABASE_URL'),
                'bucket' => env('SUPABASE_STORAGE_BUCKET'),
                'has_key' => !empty(env('SUPABASE_SERVICE_KEY')),
            ],
        ]);
    }

    public function testConfig()
    {
        return response()->json([
            'supabase_url' => env('SUPABASE_URL'),
            'supabase_bucket' => env('SUPABASE_STORAGE_BUCKET'),
            'has_service_key' => !empty(env('SUPABASE_SERVICE_KEY')),
            'service_key_length' => strlen(env('SUPABASE_SERVICE_KEY') ?? ''),
        ]);
    }
}
