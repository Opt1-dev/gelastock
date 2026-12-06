# GelaStock

Gestión de inventario para heladerías mediante códigos QR.
Proyecto Intermodular · Desarrollo de Aplicaciones Web (DAW).

**Estado:** Incremento 1 (Sprint 1): autenticación con roles, gestión de sabores, ubicaciones, usuarios y lotes, cubetas con etiqueta QR, escaneo desde el móvil, stock en tiempo real y trazabilidad.

## Tecnologías

- PHP 8.2+ con Laravel 12
- MySQL 8 (SQLite opcional en desarrollo)
- HTML5 con plantillas Blade, CSS3 (Flexbox, Grid, media queries)
- JavaScript ES6+ (fetch, módulos IIFE)
- [html5-qrcode](https://github.com/mebjas/html5-qrcode): lectura de QR con la cámara
- [qrcodejs](https://github.com/davidshimjs/qrcodejs): generación de las etiquetas QR

## Instalación en local

Requisitos: PHP 8.2 o superior y Composer. La forma más sencilla es instalar
[Laravel Herd](https://herd.laravel.com) (Windows y macOS), que incluye ambos.

```bash
composer install
cp .env.example .env          # en Windows: copy .env.example .env
php artisan key:generate
```

### Base de datos

**Opción A: MySQL** (la del proyecto). Crea una base de datos `gelastock` y revisa
`DB_USERNAME` / `DB_PASSWORD` en `.env`.

**Opción B: SQLite** (rápida, sin instalar nada más). En `.env` cambia
`DB_CONNECTION=mysql` por `DB_CONNECTION=sqlite`, borra o comenta las demás líneas `DB_` y crea el
fichero vacío `database/database.sqlite`.

Después:

```bash
php artisan migrate --seed    # crea las tablas y los datos de prueba
php artisan serve             # http://localhost:8000
```

Para reiniciar los datos de prueba: `php artisan migrate:fresh --seed`.

## Usuarios de prueba

Contraseña de todos: `password`

| Rol | Correo | Ubicación |
| --- | --- | --- |
| Administrador | admin@gelastock.test | Todas |
| Dispositivo de almacén | almacen@gelastock.test | Almacén central |
| Jefe de turno | jefe.centro@gelastock.test | Tienda Centro |
| Empleado | empleado.centro@gelastock.test | Tienda Centro |
| Empleado | empleado.nervion@gelastock.test | Tienda Nervión |

## Cámara y HTTPS

Los navegadores solo permiten usar la cámara en `https://` o en `localhost`.
En el ordenador funciona con `php artisan serve`. Para probar desde el móvil hay que
servir la app con HTTPS (por ejemplo con `herd share` o un túnel); mientras tanto se
puede usar la búsqueda manual del código en la pantalla de escaneo.

## Ciclo de vida de una cubeta

```
pendiente --entrada--> stock (almacén) --envío--> stock (tienda)
stock (tienda) --vitrina--> vitrina --vacía--> vacía
stock / vitrina --merma--> merma
```

| Movimiento | Quién puede hacerlo |
| --- | --- |
| Entrada en almacén, envío a tienda, merma en almacén | Dispositivo de almacén, administrador |
| Paso a vitrina, cubeta vacía, merma en tienda | Empleado o jefe de turno de esa tienda, administrador |

## Estructura principal

```
app/
  Enums/                 Roles, tipos de ubicación, estados y tipos de movimiento
  Http/Controllers/      Login, panel de stock, escaneo, cubetas, lotes y administración
  Http/Middleware/       EnsureUserHasRole (control de acceso por rol)
  Models/                User, Location, Flavor, Batch, Tub, Movement
  Services/              TubMovementService (reglas de negocio de los movimientos)
database/migrations/     Esquema de la base de datos
database/seeders/        Datos de prueba ficticios
public/css, public/js    Estilos y JavaScript del cliente
resources/views/         Plantillas Blade
```
