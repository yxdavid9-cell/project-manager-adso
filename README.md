# ProjectManager ADSO

Sistema de Gestión de Proyectos Formativos (Laravel + Breeze Blade + MySQL).
Aprendiz: David Blandón Caro · Plan PM-LARAVEL-01-C · Norma 220501094 · RA EL02

## 1. Descripción
(Problema que resuelve y alcance: CRUD de proyectos, validaciones, autenticación. Sin roles ni Policies.)

## 2. Requisitos
- PHP 8.x con extensiones openssl, pdo_mysql, mbstring, fileinfo, zip
- Composer, Node.js + npm, Git, XAMPP (Apache + MySQL/MariaDB)
(Versiones reales usadas: [COMPLETAR CON SALIDA REAL DE TERMINAL])

## 3. Instalación
```
git clone <URL-del-repositorio>
cd project-manager-adso
composer install
npm install
copy .env.example .env        # PowerShell: Copy-Item .env.example .env
php artisan key:generate
```
Crear la BD `project_manager_adso` (utf8mb4_unicode_ci) y revisar `.env` (DB_*).
```
php artisan migrate --seed
npm run dev        # terminal 1
php artisan serve  # terminal 2
```
Abrir http://127.0.0.1:8000

## 4. Cuentas de prueba (solo laboratorio local)
usuario1@example.com, usuario2@example.com, usuario3@example.com · contraseña: laboratorio123

## 5. Comandos útiles
route:list, migrate:status, migrate:fresh --seed (DESTRUCTIVO: solo BD local), tinker, test

## 6. Estructura relevante
(Modelo, controlador, Form Request, vistas, rutas, seeders)

## 7. Pruebas
Resumen de la matriz P01–P40 y cómo ejecutar `php artisan test`.

## 8. Documentación
Enlace al informe técnico (PDF/DOCX), diagramas y matriz de pruebas.

## 9. Autoría y recursos externos
(Declara las guías del curso y las herramientas de apoyo utilizadas.)