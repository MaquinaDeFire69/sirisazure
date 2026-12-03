<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Azure App Service (Linux)

El video usa Azure App Service con MySQL. Este proyecto usa PostgreSQL; configura Azure Database for PostgreSQL y PHP 8.3 en App Service Linux.

1. En App Service, establece el comando de inicio:
   `cp /home/site/wwwroot/default /etc/nginx/sites-available/default && service nginx reload`
   El archivo `default` incluido configura Nginx para servir Laravel desde `public/`.
2. En **Configuration > Environment variables**, agrega:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<tu-app>.azurewebsites.net`
   - `APP_KEY`: genera el valor con `php artisan key:generate --show`; no lo guardes en el repositorio.
   - `LOG_CHANNEL=stderr`
   - `DB_CONNECTION=pgsql`, `AZURE_POSTGRESQL_HOST=sirisdb.postgres.database.azure.com`, `AZURE_POSTGRESQL_PORT=5432`, `AZURE_POSTGRESQL_DBNAME=sancionados3db`, `AZURE_POSTGRESQL_USERNAME=<usuario>`, `AZURE_POSTGRESQL_PASSWORD=<secreto>`, `AZURE_POSTGRESQL_SSLMODE=require` (confirma el host y la base en tu archivo PBIDS). La configuración conserva `DB_*` como alternativa local.
   - `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` para una instancia sin tablas de sesión/cache/cola. Si habilitas varias instancias o colas, configura almacenamiento compartido y sus tablas/worker.
   - Configura también los valores `APP_SIRIS_*` y `APP_API3SLI_*` que requiera tu instalación. Guarda contraseñas y claves únicamente como variables de App Service o referencias de Key Vault.
3. Configura la red del servidor PostgreSQL para permitir la conexión desde App Service, preferentemente mediante VNet/private endpoint. No habilites acceso desde cualquier IP.
4. Para GitHub Actions, crea en Microsoft Entra ID una identidad con credencial federada para el repositorio y la rama `sirisdevJARA`; asígnale el rol `Website Contributor` en la Web App. En GitHub agrega los secretos `AZURE_CLIENT_ID`, `AZURE_TENANT_ID` y `AZURE_SUBSCRIPTION_ID`, además de la variable `AZURE_WEBAPP_NAME`. El workflow de `.github/workflows/azure-app-service.yml` compila Composer/Vite y publica el paquete; no ejecuta migraciones ni despliega credenciales.
5. El workflow se activa con cambios en la rama `sirisdevJARA` o manualmente. Cambia esa rama en el YAML si tu rama de despliegue es otra. Revisa y aplica las migraciones a la base existente de forma controlada; no las ejecutes automáticamente en producción.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
