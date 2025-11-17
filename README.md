# Microservicio de Gestión de Usuarios con Laravel Sanctum – Grupo 3

Proyecto desarrollado en **Laravel 12** como parte de la materia **Arquitectura de Software**.  
Este microservicio implementa un **sistema de autenticación basado en tokens** utilizando **Laravel Sanctum**, permitiendo registrar usuarios, iniciar sesión, validar tokens y acceder a rutas protegidas según el perfil del usuario (admin, editor o user).

---

## Objetivos del Proyecto

Implementar un sistema de autenticación de usuarios mediante **Laravel Sanctum**, permitiendo que los diferentes microservicios del sistema interactúen de manera segura:

- Registrar usuarios con perfil asignado.
- Iniciar sesión y generar un token personalizado.
- Validar el token en rutas protegidas.
- Cerrar sesión eliminando el token activo.
- Acceder a rutas según rol (admin, editor, user).

---

## Requerimientos Previos

Antes de ejecutar el proyecto tener instalado:

- PHP 8.2.12  
- Composer  
- Laravel 12  
- XAMPP 8.2.12 (MySQL)  
- Node.js  
- Postman (Pruebas del API)

---

## Configuración del API

Laravel 12 incluye Laravel Sanctum por defecto mediante el comando:  
- php artisan install:api  

Esto crea automáticamente las configuraciones necesarias para la autenticación por tokens y las rutas iniciales para el microservicio.

En la pregunta:
-  One new database migration has been published. Would you like to run all pending database migrations?
Responder: **yes**

Luego se creó el controlador y las solicitudes:
- php artisan make:controller Api/AuthController
- php artisan make:request RegisterRequest
- php artisan make:request LoginRequest

Tambien se creó el Middleware para validar los roles:
- php artisan make:middleware CheckRole

Igualmente se creó la migración para agregar las columnas adicionales:
- php artisan make:migration add_perfil_telefono_to_users_table --table=users

**Importante**
Solo ejecutar esos comandos si se crea un proyecto desde cero, si se clona desde el repsitorio de GitHub no es necesario ejecutarlos.

---

## Instalación del Proyecto

1. Clonar el repositorio desde GitHub:
    - git clone https://github.com/EderJAndrade/gestion-usuarios-microservicio-grupo3.git

2. Ingresar al directorio del proyecto:
    - cd gestion-usuarios-microservicio-grupo3

3. Instalar las dependencias de Laravel:
    - composer install

4. Copiar el archivo de entorno y configurarlo:
    - cp .env.example .env

5. Generar la clave de aplicación:
    - php artisan key:generate

---

## Configuración de la Base de Datos

1. Crear la base de datos en MySQL:
    - CREATE DATABASE IF NOT EXISTS gestion_usuarios_grupo3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    - CREATE USER IF NOT EXISTS 'usuarios_g3'@'localhost' IDENTIFIED BY 'G3Usuarios!';
    - GRANT ALL PRIVILEGES ON gestion_usuarios_grupo3.* TO 'usuarios_g3'@'localhost';
    - FLUSH PRIVILEGES;

2. En el archivo .env configurar la conexión:
    - DB_CONNECTION=mysql
    - DB_HOST=127.0.0.1
    - DB_PORT=3306
    - DB_DATABASE=gestion_usuarios_grupo3
    - DB_USERNAME=usuarios_g3
    - DB_PASSWORD=G3Usuarios!

---

## Migraciones

Ejecutar las migraciones con:
- php artisan migrate:fresh --seed  

Este comando limpia y vuelve a crear todas las tablas.

---

## Estructura del Proyecto

app/Http/Controllers/Api/
- AuthController.php

app/Http/Middleware/
- CheckRole.php

app/Http/Request/
- LoginRequest.php
- RegisterRequest.php

app/Models/
- User.php

bootstrap/
- app.php

database/factories/
- UserFactory.php

database/migrations/
- add_perfil_telefono_to_users_table.php

database/seeders/
- UserSeeder.php
- DatabaseSeeder.php

routes/
- api.php

---

## Endpoints Principales (API)

Iniciar el proyecto con el comando:
- php artisan serve

**En Postman**

**Crear un nuevo usuario**
- **POST** /api/register

*Headers*
- Accept: application/json

*Body - raw - JSON*

{
  "name": "Eder Andrade",
  "email": "ederandrade@grupo3.com",
  "password": "123456789",
  "password_confirmation": "123456789",
  "telefono": "0987654321",
  "perfil": "user"
}

Genera el Token.

**Iniciar Sesión**
- **POST** /api/login

*Body - raw - JSON*

{
  "email": "admin@grupo3.com",
  "password": "admin123"
}

Devuelve el token de autorización.

**Validar Token**
- **GET** /api/me

*Headers*
- Accept: application/json
- Authorization: Bearer COPIAR_TOKEN

**EJEMPLO**
- Authorization: Bearer 1|lbOAWBGwDqHKvE8rzI0vO8UgGKwvgCtt6WTzWzu5a651ea62

Devuelve el usuario registrado de acuerdo al token ingresado.

**Probar Ruta Protegida por Rol**
- **GET** /api/admin-area

*Headers*
- Accept: application/json
- Authorization: Bearer COPIAR_TOKEN

Si se ingresa el token de un administrador o editor saldra el mensaje "Bienvenido al área administrativa", y si se ingresa el token de un usuario saldra el mensaje "Acceso denegado. Perfil no autorizado".

**Cerrar Sesión**
- **POST** api/logout

*Headers*
- Authorization: Bearer COPIAR_TOKEN

Saldra el mensaje "Sesión cerrada (token revocado)" y en la base de datos se eliminara el registro del token. Si se vuelve a validar el token con **GET /api/me** saldra el mensaje "Unauthenticated".

---

## Autores

**Universidad de las Fuerzas Armadas ESPE** 

**Grupo 3 - Arquitectura de Software**  
- Aguilar Mijas Laura Estefanía  
- Andrade Alvarado Eder Jonathan  
- Bucay Pallango Carlos Avelino  
- Cisneros Cárdenas Freddy Gabriel  
- Pita Clemente Karina Annabel   

Docente: *Vilmer David Criollo Chanchicocha*  

**2025**