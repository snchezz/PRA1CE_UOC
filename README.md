# Laravel Store

Implementación de una tienda online en Laravel con categorías dinámicas, detalle de producto, carrito de compra, proceso de checkout para usuarios registrados e invitados y panel de administración para revisar pedidos.

## Requisitos previos

- PHP 8.2+
- Composer
- Extensiones: `pdo_sqlite`, `openssl`, `mbstring`

## Puesta en marcha

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

El proyecto utiliza SQLite por defecto. Se crea un archivo `database/database.sqlite` vacío dentro del repositorio.

## Credenciales de ejemplo

- **Administrador**: `admin@tienda.com` / `secret123`
- **Clientes**: Se generan durante el checkout registrado. Si no se indica contraseña se crea automáticamente y se guarda en la base de datos.

## Funcionalidades principales

- Listado dinámico de categorías con imágenes y titulares.
- Página de categoría mostrando los productos asociados.
- Detalle de producto con galería de imágenes y botón para añadir al carrito.
- Gestión de carrito en sesión: actualización de cantidades, eliminación y vaciado completo.
- Proceso de compra para usuarios registrados e invitados con resumen previo y confirmación.
- Registro de pedidos y líneas de pedido en la base de datos.
- Panel de administración protegido para revisar los pedidos realizados.

Consulta `docs/analisis_proceso_compra.md` para más detalles sobre el modelado y la lógica de negocio del checkout.
