# La Cuponera — Backend API

Backend RESTful para **La Cuponera**, una plataforma de cupones y descuentos estilo Groupon. Desarrollado con **Laravel 12**, autenticación por tokens con **Laravel Sanctum** y control de roles/permisos con **Spatie Laravel Permission**.

---

## Stack Tecnológico

| Capa | Tecnología |
|------|-----------|
| Framework | Laravel 12 |
| PHP | 8.2+ |
| Autenticación | Laravel Sanctum 4 (tokens) |
| Roles y Permisos | Spatie Laravel Permission 6 |
| Testing | PestPHP 4 |
| Base de datos | SQLite (local) / MySQL (producción) |
| Servidor local | Laravel Herd |

---

## Roles del Sistema

| Rol | Descripción |
|-----|-------------|
| `admin` | Acceso total. Gestiona categorías, empresas, ofertas y cupones |
| `empresa` | Gestiona sus propias ofertas y canjea cupones de sus clientes |
| `cliente` | Consulta ofertas públicas y compra cupones |

---

## Instalación

### Requisitos previos
- PHP 8.2+
- Composer
- Laravel Herd (o `php artisan serve`)

### Pasos

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio>
cd la_cuponer_backend-main

# 2. Instalar dependencias
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Crear base de datos SQLite
touch database/database.sqlite

# 5. Ejecutar migraciones y seeders
php artisan migrate --seed

# 6. Iniciar servidor
php artisan serve
# Con Herd: http://la_cuponer_backend-main.test
```

### Datos de prueba (seeders)

El seeder crea automáticamente:

| Usuario | Email | Contraseña | Rol |
|---------|-------|-----------|-----|
| Administrador | `admin@cuponera.com` | `password123` | admin |
| Cliente Demo | `cliente@cuponera.com` | `password123` | cliente |

Además genera: **5 categorías**, **15 empresas** y **60 ofertas aprobadas**.

Para crear un usuario empresa en local:

```bash
php artisan tinker
```
```php
$user = \App\Models\User::create([
    'name'     => 'Empresa Demo',
    'email'    => 'empresa@cuponera.com',
    'password' => bcrypt('password123'),
    'role'     => 'empresa'
]);
$user->assignRole('empresa');
\App\Models\Company::first()->update(['user_id' => $user->id]);
```

---

## Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php             # register, login, me, logout, changePassword
│   │   ├── OfferController.php            # Ofertas públicas
│   │   ├── PurchaseController.php         # Compra de cupones (cliente)
│   │   ├── CouponController.php           # Mis cupones (cliente)
│   │   └── Admin/
│   │       ├── AdminCategoryController.php
│   │       ├── AdminCompanyController.php
│   │       ├── AdminOfferController.php   # + aprobar/rechazar + empresa
│   │       ├── AdminClientController.php
│   │       └── AdminCouponController.php  # + canjear
│   ├── Requests/                          # Validaciones (RegisterRequest, etc.)
│   └── Resources/                         # Transformación JSON (UserResource, etc.)
├── Models/
│   ├── User.php       Company.php         Category.php
│   ├── Client.php     Offer.php           Purchase.php     Coupon.php
└── Policies/                              # Autorización por recurso
database/
├── migrations/        seeders/            factories/
tests/
├── Feature/           Unit/
```

---

## API Reference

**Base URL:** `http://la_cuponer_backend-main.test/api`

Todos los requests deben incluir:
```
Accept: application/json
```

Las rutas protegidas requieren:
```
Authorization: Bearer {token}
```

---

### 🔓 Rutas Públicas

| Método | Ruta | Descripción |
|--------|------|-------------|
| `POST` | `/register` | Registrar nuevo cliente |
| `POST` | `/login` | Iniciar sesión |
| `GET` | `/offers` | Listar ofertas aprobadas y vigentes |

**POST `/register`**
```json
{
    "first_name": "Juan",
    "last_name":  "Pérez",
    "email":      "juan@email.com",
    "password":   "password123",
    "phone":      "76001234",
    "address":    "San Salvador",
    "dui":        "123456789"
}
```

**POST `/login`** — Respuesta:
```json
{
    "user":  { "id": 1, "name": "Administrador", "role": "admin" },
    "token": "1|abc123...",
    "role":  "admin",
    "roles": ["admin"]
}
```

---

### 🔒 Rutas Autenticadas (cualquier rol)

| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/me` | Perfil + roles + permisos |
| `POST` | `/change-password` | Cambiar contraseña |
| `POST` | `/logout` | Revocar token actual |

---

### 👤 Cliente (`role:cliente`)

| Método | Ruta | Descripción |
|--------|------|-------------|
| `POST` | `/purchases` | Comprar cupón |
| `GET` | `/my-coupons` | Mis cupones |

**POST `/purchases`**
```json
{ "offer_id": 1, "quantity": 1 }
```

---

### 🏢 Empresa (`role:empresa`)

| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/empresa/offers` | Mis ofertas |
| `POST` | `/empresa/offers` | Crear oferta |
| `PUT` | `/empresa/offers/{id}` | Actualizar oferta |
| `GET` | `/empresa/coupons` | Cupones de mis ofertas |
| `POST` | `/empresa/coupons/redeem` | Canjear cupón |

**POST `/empresa/coupons/redeem`**
```json
{ "code": "EMP0011234567" }
```

---

### ⚙️ Admin (`role:admin`)

#### Categorías
| `GET` `/admin/categories` | `POST` `/admin/categories` | `PUT` `/admin/categories/{id}` | `DELETE` `/admin/categories/{id}` |

#### Empresas
| `GET` `/admin/companies` | `GET` `/admin/companies/{id}` | `POST` `/admin/companies` | `PUT` `/admin/companies/{id}` | `DELETE` `/admin/companies/{id}` |

#### Ofertas
| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/admin/offers` | Listar todas |
| `GET` | `/admin/offers/{id}` | Ver detalle |
| `POST` | `/admin/offers` | Crear |
| `PUT` | `/admin/offers/{id}` | Actualizar |
| `DELETE` | `/admin/offers/{id}` | Eliminar |
| `PATCH` | `/admin/offers/{id}/approve` | ✅ Aprobar |
| `PATCH` | `/admin/offers/{id}/reject` | ❌ Rechazar |

#### Clientes (solo lectura)
| `GET` `/admin/clients` | `GET` `/admin/clients/{id}` |

#### Cupones
| `GET` `/admin/coupons` | `POST` `/admin/coupons/redeem` |

---

## Flujo de Negocio

```
Empresa crea oferta  →  status: pending
         ↓
Admin aprueba        →  status: approved
         ↓
Cliente ve oferta en catálogo público
         ↓
Cliente compra cupón →  se genera código único (ej: EMP0011234567)
         ↓
Empresa/Admin canjean →  status: redeemed
```

---

## Testing

```bash
# Ejecutar todos los tests
php artisan test

# Con descripción detallada
php artisan test --testdox

# Test específico
php artisan test tests/Feature/AuthTest.php
```

Cobertura: autenticación, ofertas, compras, cupones, panel admin, policies y lógica de negocio.

---

## Seguridad

- **Sanctum tokens:** cada sesión genera un token único revocable con `POST /logout`
- **Middleware de roles:** `role:admin | role:empresa | role:cliente` protege cada grupo de rutas
- **Policies Laravel:** autorización a nivel de recurso (OfferPolicy, PurchasePolicy, etc.)
- **Gates personalizados:** `acceso-admin`, `gestionar-ofertas`, `aprobar-ofertas`, `canjear-cupon`, etc.
- **Form Requests:** validación estricta en todos los endpoints de escritura

---

## Despliegue

Backend en producción: `https://la-cuponer-backend-1.onrender.com`

Variables de entorno para producción:
```env
APP_ENV=production
APP_URL=https://tu-dominio.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=la_cuponera
DB_USERNAME=root
DB_PASSWORD=secret
SANCTUM_STATEFUL_DOMAINS=tu-frontend.com
```
