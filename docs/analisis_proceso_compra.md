# Análisis del proceso de compra

Este documento resume las decisiones de diseño tomadas para implementar el flujo de compra tanto para usuarios registrados como para invitados.

## Tablas y campos relevantes

| Tabla | Campos principales | Descripción |
|-------|--------------------|-------------|
| `categories` | `id`, `name`, `slug`, `image_path`, `headline`, `description`, `timestamps` | Catálogo de categorías visibles en la tienda. |
| `products` | `id`, `category_id`, `name`, `slug`, `sku`, `description`, `price`, `stock`, `timestamps` | Productos asociados a cada categoría. |
| `product_images` | `id`, `product_id`, `path`, `is_primary`, `timestamps` | Galería de imágenes por producto. |
| `customers` | `id`, `name`, `email`, `password`, `address`, `remember_token`, `timestamps` | Usuarios registrados creados durante el proceso de compra. |
| `admins` | `id`, `name`, `email`, `password`, `timestamps` | Credenciales fijas para acceder al panel de administración. |
| `orders` | `id`, `customer_id`, `guest_email`, `guest_address`, `shipping_address`, `total`, `status`, `metadata`, `timestamps` | Pedido confirmado. La columna `metadata` guarda el tipo de proceso (`registered` o `guest`). |
| `order_items` | `id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `total`, `timestamps` | Línea de pedido para cada producto incluido en la compra. |

## Lógica para usuarios registrados

1. El visitante selecciona la opción **“Quiero registrarme”** en `/checkout`.
2. El formulario `checkout.registered` solicita nombre, correo, contraseña opcional y dirección.
3. `CheckoutController::registeredStore` valida la información y crea (o actualiza) un registro en la tabla `customers`. Si no se indica contraseña se genera automáticamente con `Str::random(12)`.
4. El identificador del cliente se almacena en la sesión (`checkout.customer_id`) para relacionarlo con el pedido.
5. En el resumen (`checkout.summary`) se muestran los datos del cliente junto con los productos seleccionados.
6. Al confirmar (`checkout.confirm`) se genera la entrada en `orders` vinculada al `customer_id`, se calculan los totales y se crean los `order_items` correspondientes.
7. Tras el guardado, se vacían las variables de sesión del carrito y se muestra la pantalla de pedido completado.

## Lógica para usuarios invitados

1. El visitante elige **“Comprar como invitado”** en `/checkout`.
2. El formulario `checkout.guest` solicita email y dirección de envío.
3. `CheckoutController::guestStore` valida los datos y los guarda en la sesión (`checkout.guest`).
4. En el resumen se muestran los datos facilitados y los productos del carrito.
5. Al confirmar la compra se crea el registro en `orders` rellenando los campos `guest_email`, `guest_address` y `shipping_address`, pero dejando `customer_id` en `NULL`.
6. Se generan los `order_items`, se limpia la sesión y se redirige a la pantalla de confirmación.

## Gestión del carrito

- Se utiliza la sesión para almacenar un array indexado por `product_id` con cantidad, precio y ruta de imagen.
- Añadir un producto existente incrementa la cantidad y recalcula el total.
- La vista del carrito permite actualizar cantidades o eliminar líneas. Existe una acción para vaciar el carrito por completo.
- En todas las páginas hay enlaces al carrito y al proceso de compra desde la cabecera principal.

## Capturas de pantalla

La aplicación genera las vistas solicitadas en `resources/views`. Para documentar el flujo se proponen las siguientes capturas (no incluidas en el repositorio):

1. **Listado de categorías** (`/`) mostrando nombre, titular e imagen.
2. **Listado de productos por categoría** (`/categorias/{slug}`) con cards de producto.
3. **Detalle de producto** (`/productos/{slug}`) con galería y formulario “Añadir al carrito”.
4. **Carrito** (`/carrito`) con gestión de cantidades y totales.
5. **Selección del proceso** (`/checkout`).
6. **Formulario registrado** y **formulario invitado**.
7. **Resumen de compra** y **confirmación**.
8. **Panel admin** (`/admin/pedidos`) y detalle de pedido.

Estas capturas deben realizarse después de ejecutar las migraciones y seeders para disponer de los datos de ejemplo incluidos en el proyecto.
