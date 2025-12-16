# Backend - Mini Catálogo API

API REST desarrollada en Laravel para el proyecto Mini Catálogo con autenticación, gestión de productos, favoritos y comentarios.

## 📋 Requisitos

- PHP >= 8.1
- Composer
- MySQL 5.7+ o MariaDB
- Extensiones PHP requeridas:
  - OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath

## 🚀 Instalación

### 1. Instalar dependencias

```bash
composer install
```

### 2. Configurar variables de entorno

```bash
cp .env.example .env
```

### 3. Configurar base de datos

```sql
CREATE DATABASE mini_catalogo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Actualizar en `.env`:
```env
DB_CONNECTION=mysql
DB_DATABASE=mini_catalogo
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

### 4. Configurar Firebase Storage

1. Obtener credenciales de Firebase Console
2. Guardar como `storage/firebase-credentials.json`
3. Configurar en `.env`:

```env
FIREBASE_CREDENTIALS=storage/firebase-credentials.json
FIREBASE_STORAGE_BUCKET=your-project.appspot.com
```

### 5. Ejecutar migraciones

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 6. Iniciar servidor

```bash
php artisan serve
```

API disponible en: `http://localhost:8000`

## 📦 Paquetes Instalados

- **laravel/sanctum**: Autenticación API
- **kreait/laravel-firebase**: SDK de Firebase
- **guzzlehttp/guzzle**: Cliente HTTP

## 🔌 Endpoints

### Autenticación
- `POST /api/auth/register` - Registrar usuario
- `POST /api/auth/login` - Iniciar sesión
- `POST /api/auth/logout` - Cerrar sesión (auth)
- `GET /api/auth/user` - Usuario actual (auth)

### Productos
- `GET /api/products` - Listar productos
- `GET /api/products/{id}` - Ver detalle
- `POST /api/products` - Crear (admin)
- `PUT /api/products/{id}` - Actualizar (admin)
- `DELETE /api/products/{id}` - Eliminar (admin)

### Favoritos
- `GET /api/favorites` - Listar favoritos (auth)
- `POST /api/favorites` - Agregar (auth)
- `DELETE /api/favorites/{product_id}` - Quitar (auth)

### Comentarios
- `GET /api/comments/{product_id}` - Listar comentarios
- `POST /api/comments` - Crear comentario (auth)

### API Externa
- `GET /api/external` - Datos de API externa

## 🔐 Autenticación

Usar Laravel Sanctum con tokens Bearer:

```bash
curl -H "Authorization: Bearer {token}" http://localhost:8000/api/auth/user
```

## 📝 Comandos Útiles

```bash
# Limpiar cache
php artisan cache:clear
php artisan config:clear

# Ver rutas
php artisan route:list

# Crear modelo con migración
php artisan make:model ModelName -m

# Tests
php artisan test
```

## 🔒 Seguridad

**NO commitear:**
- `.env`
- `storage/firebase-credentials.json`

## 📁 Estructura

```
backend/
├── app/
│   ├── Http/Controllers/   # Controladores
│   ├── Models/             # Modelos
│   └── Services/           # Servicios (Firebase, API)
├── config/                 # Configuración
├── database/
│   ├── migrations/         # Migraciones
│   └── seeders/            # Seeders
├── routes/api.php          # Rutas API
└── storage/                # Almacenamiento
```

---

**Estado:** Fase 2 completada ✅  
**Próximo paso:** Fase 3 - Base de Datos
