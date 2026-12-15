# ProjectManager ADSO

Sistema de Gestión de Proyectos Formativos (Laravel + Breeze Blade + MySQL).
Aprendiz: David Blandón Caro · Plan PM-LARAVEL-01-C · Norma 220501094 · RA EL02

## 1. Descripción
Aplicación web desarrollada en Laravel para gestionar proyectos formativos mediante operaciones CRUD completas, búsqueda por nombre o código con paginación persistente, validación del lado del servidor con `StoreUpdateProyectoRequest` y autenticación con Laravel Breeze (stack Blade) y middleware `auth`. No implementa roles, permisos ni Policies.

## 2. Requisitos
- PHP 8.2.12 (CLI) con extensiones `openssl`, `pdo_mysql`, `mbstring`, `fileinfo` y `zip`
- Laravel Framework 12.77.0 · Composer 2.10.3 · Node.js v24.15.0 · npm 11.12.1 · Git 2.55.0.windows.3
- XAMPP Control Panel v3.3.0 (Apache + MySQL/MariaDB)

## 3. Instalación
```powershell
git clone [https://github.com/yxdavid9-cell/project-manager-adso.git](https://github.com/yxdavid9-cell/project-manager-adso.git)
cd project-manager-adso
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate

Crea la base de datos project_manager_adso en MySQL/MariaDB con cotejamiento utf8mb4_unicode_ci, inicia Apache y MySQL desde XAMPP Control Panel y ajusta las variables DB_* en .env (sin subir credenciales sensibles).

PowerShell
php artisan migrate --seed
npm run dev        # Terminal 1 (servidor de assets de Vite)
php artisan serve  # Terminal 2 (servidor local de Laravel)
Abre http://127.0.0.1:8000 en el navegador.

4. Cuentas de prueba (solo laboratorio local)
Las cuentas ficticias sembradas por DatabaseSeeder usan el dominio example.com:

usuario1@example.com · contraseña: laboratorio123

usuario2@example.com · contraseña: laboratorio123

usuario3@example.com · contraseña: laboratorio123

5. Comandos útiles
php artisan route:list --path=proyectos -v: verifica las 7 rutas Resource y el middleware auth.

php artisan migrate:status: comprueba el estado de las migraciones y la conexión a MySQL.

php artisan migrate:fresh --seed: reconstruye toda la base de datos y ejecuta seeders (destructivo: usar solo en base de datos local de laboratorio).

php artisan tinker: permite inspeccionar conteos y unicidad de códigos/referencias en Proyecto.

php artisan test: ejecuta las pruebas disponibles del proyecto.

6. Estructura relevante
routes/web.php y routes/auth.php: redirección inicial, rutas Resource protegidas con auth y rutas de autenticación de Breeze.

app/Http/Controllers/ProyectoController.php: acciones CRUD, búsqueda con when() y paginación con paginate(10)->withQueryString().

app/Http/Requests/StoreUpdateProyectoRequest.php: reglas de validación, Rule::in(), Rule::unique()->ignore($id) y mensajes en español.

app/Models/Proyecto.php: tabla proyectos, constantes TIPOS y ESTADOS, y asignación masiva controlada con $fillable.

database/migrations/, database/factories/ProyectoFactory.php y database/seeders/: esquema relacional y generación de 60 registros ficticios + 3 usuarios de prueba.

resources/views/proyectos/: vistas index, create, edit, show y formulario parcial _form bajo layout Blade.

7. Pruebas
La propuesta técnica documenta la matriz de pruebas P01 a P40 y 8 diagnósticos técnicos (conexión a BD, Rule::unique con ignore($id), error 419 por CSRF, protección con middleware auth, Route Model Binding en show, $fillable, compilación de Vite y persistencia del filtro q al paginar). Para ejecutar pruebas automatizadas en local:

PowerShell
php artisan test
8. Documentación
La memoria técnica completa, diagramas de flujo, matriz de pruebas, diagnósticos, matriz de trazabilidad y conclusiones individuales se encuentran en el documento Propuesta Técnica — ProjectManager ADSO (EL02 / PM-LARAVEL-01-C).

9. Autoría y recursos externos
Autor: David Blandón Caro (Tecnología en Análisis y Desarrollo de Software – SENA).

Fuentes y guías: Documentación oficial de Laravel y guías de aprendizaje del programa de Programación con PHP y Laravel (SENA, 2026), con apoyo de herramientas de asistencia técnica y edición durante la redacción y depuración.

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