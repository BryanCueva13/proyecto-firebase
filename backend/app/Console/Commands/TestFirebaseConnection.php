<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;

class TestFirebaseConnection extends Command
{
    protected $signature = 'firebase:test';
    protected $description = 'Probar conexión con Firebase Database';

    public function handle()
    {
        $this->info('🔥 Probando conexión con Firebase...');
        $this->newLine();

        try {
            $firebase = app(FirebaseService::class);
            
            // Test 1: Escribir en Firebase
            $this->info('📝 Test 1: Escribiendo datos de prueba...');
            $firebase->database()->getReference('test/connection')->set([
                'status' => 'connected',
                'timestamp' => date('Y-m-d H:i:s'),
                'message' => 'Conexión exitosa desde Laravel'
            ]);
            $this->info('✅ Datos escritos correctamente');
            $this->newLine();

            // Test 2: Leer de Firebase
            $this->info('📖 Test 2: Leyendo datos...');
            $data = $firebase->database()->getReference('test/connection')->getValue();
            
            if ($data) {
                $this->info('✅ Datos leídos correctamente:');
                $this->line('   Status: ' . $data['status']);
                $this->line('   Timestamp: ' . $data['timestamp']);
                $this->line('   Message: ' . $data['message']);
            } else {
                $this->error('❌ No se pudieron leer los datos');
                return 1;
            }
            $this->newLine();

            // Test 3: Verificar Storage
            $this->info('📦 Test 3: Verificando Firebase Storage...');
            try {
                $bucket = $firebase->storage()->getBucket();
                $this->info('✅ Storage conectado: ' . $bucket->name());
            } catch (\Exception $e) {
                $this->warn('⚠️  Storage: ' . $e->getMessage());
            }
            $this->newLine();

            // Resumen
            $this->info('═══════════════════════════════════════════');
            $this->info('🎉 ¡Conexión con Firebase exitosa!');
            $this->info('═══════════════════════════════════════════');
            $this->newLine();
            $this->info('Puedes verificar en Firebase Console:');
            $this->line('→ ' . env('FIREBASE_DATABASE_URL'));
            $this->newLine();

            return 0;

        } catch (\Exception $e) {
            $this->newLine();
            $this->error('═══════════════════════════════════════════');
            $this->error('❌ Error al conectar con Firebase');
            $this->error('═══════════════════════════════════════════');
            $this->newLine();
            $this->error('Mensaje: ' . $e->getMessage());
            $this->newLine();
            
            $this->warn('Verifica:');
            $this->line('1. Archivo de credenciales en: backend/storage/');
            $this->line('2. Variables en .env:');
            $this->line('   - FIREBASE_CREDENTIALS');
            $this->line('   - FIREBASE_DATABASE_URL');
            $this->line('3. Firebase Console → Realtime Database activa');
            $this->newLine();

            return 1;
        }
    }
}
