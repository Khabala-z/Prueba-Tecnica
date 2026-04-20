# Prueba Técnica - Gestión de Usuarios con Laravel & Filament

Este proyecto ha sido desarrollado como parte de mi evaluación técnica para la posición de **Desarrollador Backend Junior**. El objetivo principal es demostrar mis habilidades en el desarrollo con Laravel y la implementación de interfaces administrativas modernas con Filament.

## Stack Tecnológico
*   **Framework:** Laravel 11.x
*   **Administración:** Filament v3.x
*   **Lenguaje:** PHP 8.2+
*   **Base de Datos:** MySQL
*   **Estilos:** Tailwind CSS (integrado en Filament)

## Funcionalidades Implementadas
1.  **Dashboard Administrativo:** Interfaz moderna con KPIs y estadísticas de usuarios en tiempo real.
2.  **Gestión de Usuarios (CRUD):** 
    *   Listado con paginación optimizada (10 registros por página).
    *   Formularios de creación y edición con diseño centrado y limpio.
    *   Filtros de búsqueda y ordenación personalizados.
3.  **Seguridad y UX:**
    *   Login administrativo con funcionalidad de **ver contraseña**.
    *   Redirección automática al listado tras crear un usuario para mejorar el flujo de trabajo.
    *   Validaciones estrictas en formularios (nombres sin números/signos, límites de caracteres).

## Instrucciones de Instalación

Sigue estos pasos para levantar el proyecto en tu entorno local:

1.  **Clonar el repositorio:**
    ```bash
    git clone <url-de-tu-repositorio>
    cd Prueba-Tecnica
    ```

2.  **Instalar dependencias de PHP:**
    ```bash
    composer install
    ```

3.  **Configurar el entorno:**
    *   Crea tu archivo `.env` copiando el ejemplo: `cp .env.example .env`
    *   Genera la clave de la aplicación: `php artisan key:generate`
    *   Configura las credenciales de tu base de datos MySQL en el archivo `.env`.

4.  **Ejecutar Migraciones y Seeders:**
    Este comando creará la estructura de tablas y generará al usuario administrador automáticamente.
    ```bash
    php artisan migrate --seed
    ```

5.  **Correr el servidor local:**
    ```bash
    php artisan serve
    ```

## Credenciales de Acceso

Una vez instalado, ingresa a `http://127.0.0.1:8000/admin/login` con los datos generados por el Seeder:

*   **Usuario:** `admin@admin.com`
*   **Contraseña:** `password123`

## Evidencia Visual

A continuación se muestran las capturas de pantalla que demuestran la funcionalidad y el diseño del sistema:

*   **Pantalla de Login:** Acceso seguro con funcionalidad de visualización de contraseña íntegra.
    ![Login](./public/screenshots/login.png)

*   **Dashboard Administrativo:** Vista principal con KPIs y estadísticas de usuarios en tiempo real.
    ![Dashboard](./public/screenshots/dashboardd.png)

*   **Gestión de Usuarios (Listado):** Tabla de administración con paginación optimizada y alineación corregida.
    ![Usuarios](./public/screenshots/usuarios.png)

