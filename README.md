SK8 LIFE - Catálogo de Tienda de Skate

Este proyecto resuelve la fragmentación digital en la comunidad del skateboarding, centralizando la experiencia en una única aplicación web robusta y segura. La plataforma integra de forma orgánica un módulo informático de noticias gestionado mediante Joomla, junto con un comercio electrónico funcional para la adquisición de repuestos técnicos, indumentaria y accesorios.

##  Características Principales

* **Catálogo Dinámico:** Navegación optimizada por categorías de productos con persistencia de datos y un carrito de compras funcional.
* **Gestión de Roles:** Separación estricta entre clientes convencionales y usuarios administradores.
* **Módulo de Cliente:** Acceso al catálogo interactivo y simulación de transacciones mediante una pasarela de pagos.
* **Panel Administrativo:** Entorno blindado con operaciones CRUD para el control total del inventario de productos y la gestión ágil de usuarios.
* **Reportes PDF:** Generación automática de reportes ejecutivos para auditorías de stock utilizando la librería DomPDF.
* **Seguridad Avanzada:** Autenticación, registro y protección de rutas gestionados mediante Laravel Breeze y Middlewares nativos del framework.

##  Tecnologías y Herramientas

* **Backend:** PHP y el ecosistema del framework Laravel (Arquitectura MVC).
* **Frontend:** Tailwind CSS para un diseño estético, moderno y responsivo adaptado a la cultura urbana.
* **Base de Datos:** MySQL gestionado a través del entorno de servidor local XAMPP.

##  Instrucciones de Instalación Local

Para levantar este proyecto en tu máquina, sigue estos pasos:

1. **Clonar el repositorio:**
   ```bash
   https://github.com/MzhyMike/laravel-proyect.git
2. **Instalar dependencias de PHP:**
   ```bash
   composer install
3. **Instalar dependencias de Frontend (Vite/Tailwind):**
      ```bash
    npm install
    npm run dev
4. **Configurar el entorno:**
Copia el archivo .env.example, renómbralo a .env y configura las credenciales de la base de datos local.  Fragmento de código:
    ```bash
    DB_CONNECTION=mysql 
    DB_HOST=127.0.0.1 
    DB_PORT=3307 
    DB_DATABASE=sk8_life 
    DB_USERNAME=root 
    DB_PASSWORD= 

5. **Generar la Key de la aplicación:Bash**
    ```bash
    php artisan key:generate

6. **Migrar la base de datos:**
    ```bash
   php artisan migrate
7. **Levantar el servidor local:**
    ```bash
   php artisan serve
