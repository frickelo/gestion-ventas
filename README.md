# 🛒 Sistema de Gestión de Ventas (POS)

Sistema Full-Stack desarrollado para la gestión integral de un comercio minorista. Permite administrar inventario, categorías y procesar ventas con cálculo automático de vueltos.

## ✨ Características Principales
*   **Autenticación y Roles:** Sistema de login con dos roles (Administrador y Vendedor) usando Middlewares personalizados.
*   **Control de Inventario:** CRUD completo de productos y categorías con validación de stock.
*   **Punto de Venta (POS):** Carrito de compras dinámico (JavaScript) con cálculo en tiempo real, descuento automático de stock y manejo de transacciones en base de datos (`DB::transaction`).
*   **Historial de Ventas:** Registro de ventas filtrado por rol (el vendedor ve sus ventas, el admin ve todas).
*   **Dashboard:** Panel de control con métricas de ventas del día y top 5 productos más vendidos.

## 🛠️ Tecnologías Utilizadas
*   **Backend:** PHP 8.5 / Laravel 13
*   **Base de Datos:** MySQL
*   **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript (Vanilla)
*   **Herramientas:** Git, Composer, Vite

## ⚙️ Instalación Local
Si querés probar el proyecto en tu máquina:
1. Clonar el repositorio: `git clone https://github.com/TU_USUARIO/gestion-ventas.git`
2. Instalar dependencias: `composer install` y `npm install`
3. Copiar el archivo de entorno: `cp .env.example .env`
4. Generar la clave: `php artisan key:generate`
5. Configurar la base de datos en el `.env` y correr las migraciones: `php artisan migrate --seed`
6. Iniciar el servidor: `php artisan serve`

## 🔑 Credenciales de Prueba
*   **Admin:** admin@test.com / password
*   **Vendedor:** vendedor@test.com / password

## 📸 Capturas de Pantalla

| Dashboard | Punto de Venta (POS) |
| :---: | :---: |
| ![Dashboard](screenshots/dashboard.png) | ![POS](screenshots/pos.png) |

| Historial de Ventas | Ticket |
| :---: | :---: |
| ![Historial](screenshots/historial.png) | ![Ticket](screenshots/ticket.png) |