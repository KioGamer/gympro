# GymPro SaaS — Sistema de Gestión de Gimnasios Multi-tenant

Sistema SaaS para gestión integral de gimnasios, diseñado para despliegue en hosting compartido (BanaHosting).

## Tecnologías
- **Backend:** PHP 8.2 (PDO, MVC personalizado)
- **Base de Datos:** MySQL 8.0+ / MariaDB 10.6+
- **Frontend:** Bootstrap 5.3, JavaScript Vanilla
- **Seguridad:** Prepared Statements, CSRF tokens, Bcrypt, Brute Force Protection

## Arquitectura Multi-tenant
```
SuperAdmin → Dueño de Empresa → Gerente de Sede → Ventas
```
- Todas las tablas contienen `empresa_id` y `sede_id`
- Clientes pertenecen a la empresa (itineran entre sedes)
- Inventario, entrenadores y cajas son locales por sede

## Módulos
| Módulo | Descripción |
|--------|-------------|
| **Instalador** | Creación automática de SuperAdmin al primer acceso |
| **Autenticación** | Login con protección brute force (3 intentos, bloqueo 15 min) |
| **Empresas** | CRUD de empresas con límite de sedes |
| **Sedes** | Gestión de sucursales con validación de pagos |
| **Usuarios** | Gestión con roles jerárquicos |
| **Clientes** | Registro con itinerancia entre sedes |
| **Membresías** | Planes configurables por empresa |
| **Combos/Ofertas** | Descuentos (%, monto fijo, 2x1) aplicables en POS |
| **Inventario** | Control de stock con alertas de mínimos |
| **POS** | Punto de venta con facturación y tickets |
| **Facturación CAI** | Configuración de rangos SAR Honduras |
| **Asistencias** | Check-in con soporte multi-sede |
| **Cajas** | Apertura/cierre con control de diferencias |
| **Reportes** | Dashboard financiero local y consolidado |

## Instalación

### 1. Subir archivos
Suba todo el contenido al directorio público de su hosting.

### 2. Configurar Base de Datos
Edite `config/database.php` con las credenciales de su MySQL:
```php
'host'     => 'localhost',
'database' => 'gympro_db',
'username' => 'su_usuario',
'password' => 'su_contraseña',
```

### 3. Importar Schema
```sql
mysql -u usuario -p gympro_db < database/schema.sql
```
O importe `database/schema.sql` desde phpMyAdmin.

### 4. Configurar .htaccess
Asegúrese de que `mod_rewrite` esté habilitado en Apache.

### 5. Primer Acceso
Visite su dominio. El sistema detectará que no hay SuperAdmin y mostrará el instalador.

## Estructura de Carpetas
```
gympro/
├── app/
│   ├── Controllers/     # Controladores MVC
│   ├── Core/            # Clases base (Database, Router, Auth, Session)
│   ├── Helpers/         # Funciones helper
│   ├── Models/          # Modelos de datos
│   └── Views/           # Plantillas PHP + Bootstrap
├── config/              # Configuración (protegido por .htaccess)
├── database/            # Schema SQL (protegido)
├── public/              # Document root (index.php, CSS, JS, uploads)
│   ├── css/
│   ├── js/
│   └── index.php        # Front Controller
└── routes/              # Definición de rutas
```

## Seguridad
- PDO con Prepared Statements (sin variables directas en queries)
- Protección CSRF en todos los formularios POST
- Bcrypt (cost 12) para hashing de contraseñas
- Bloqueo automático tras 3 intentos fallidos de login
- Carpetas `app/`, `config/`, `database/`, `routes/` protegidas con `.htaccess`
- Sanitización de output con `htmlspecialchars()`
- Sesiones seguras (httponly, samesite, strict mode)

## Facturación Honduras (CAI)
- Gestión de rangos de facturación SAR
- Autoincremento de número de factura
- Fecha límite de emisión
- Alternativa a "Recibo Simple" para negocios no constituidos

## Licencia
Propietario - GymPro SaaS
