# NutriTrack

NutriTrack es una aplicacion web SaaS academica construida con Laravel, MySQL y Blade para controlar consumo calorico, macronutrientes, perfiles nutricionales, reportes y recomendaciones por usuario.

## Requisitos

- PHP 8.2 o superior
- Composer
- MySQL o MariaDB
- XAMPP recomendado

## Instalacion

1. Clonar o abrir el proyecto.
2. Instalar dependencias:
   ```bash
   composer install
   ```
3. Configurar entorno:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Verificar `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nutitrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Importar `entregables/nutitrack.sql` en phpMyAdmin. El script crea la base de datos `nutitrack`, tablas, relaciones y datos de prueba.
6. Ejecutar:
   ```bash
   php artisan serve
   ```

## Usuario de prueba

- correo: `juan@gmail.com`
- contrasena: `123456`

Tambien existe `maria@gmail.com` con contrasena `123456`.

## Cuenta administrador ejecutivo

- correo: `admin@nutritrack.com`
- contrasena: `123456`

Esta cuenta entra solo al panel ejecutivo. No puede acceder a perfil nutricional, consumo, alimentos, comidas, reportes personales ni recomendaciones de usuario.

## Rutas principales

- `/` landing page
- `/login` inicio de sesion
- `/register` registro
- `/dashboard` panel privado
- `/admin/dashboard` panel ejecutivo del administrador
- `/usuarios` CRUD de usuarios
- `/categorias` CRUD de categorias
- `/alimentos` CRUD de alimentos
- `/perfil` perfil nutricional
- `/consumo` registro de consumo
- `/reportes` reportes nutricionales
- `/recomendaciones` recomendaciones automaticas
- `/about` informacion del proyecto

## Modulos

- Autenticacion personalizada contra tabla `usuario`.
- Middleware `CheckAuthNutriTrack` para proteger rutas internas.
- CRUD de usuarios, categorias, alimentos y consumo.
- Perfil nutricional con calculo de calorias recomendadas.
- Dashboard con totales reales del usuario logueado.
- Reportes diarios, semanales, por tipo de comida y top de alimentos.
- Recomendaciones segun perfil y consumo del dia.
- Panel ejecutivo para administrador con numeros globales del SaaS.

## Defensa rapida

1. Mostrar la landing y explicar el problema central.
2. Entrar con `admin@nutritrack.com` y `123456` para mostrar el panel ejecutivo solo con numeros.
3. Cerrar sesion y entrar con `juan@gmail.com` y `123456`.
4. Explicar que se usa la tabla `usuario`, no `users`.
5. Mostrar el dashboard con calculos reales.
6. Crear o editar un perfil nutricional y calcular calorias.
7. Registrar un consumo y mostrar el resumen nutricional.
8. Abrir reportes y recomendaciones.
9. Mostrar el diagrama entidad-relacion.

## Como subir a GitHub

1. Crear repositorio en GitHub.
2. Ejecutar:
   ```bash
   git init
   git add .
   git commit -m "Proyecto NutriTrack Laravel"
   git branch -M main
   git remote add origin URL_DEL_REPOSITORIO
   git push -u origin main
   ```

No subir credenciales reales. Mantener `.env.example` como guia.
