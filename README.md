# 🛒 CheckIt · Listas de la compra compartidas

Aplicación web para organizar listas de la compra en grupo: categorías, productos que se marcan al comprarlos, comentarios y miembros con distintos permisos.

**Demo:** https://listas-compra.onrender.com

> Para probarla sin registrarte, entra con **demo@listas.test** / **demo1234**. La cuenta ya tiene una lista propia y otra compartida con un segundo usuario.

## Funcionalidades

- **Listas propias y compartidas:** el dashboard separa las listas que has creado de las que te han compartido.
- **Categorías y productos:** cada lista agrupa sus productos por categorías; los productos se marcan como comprados con un clic.
- **Miembros y roles:** invita a otros usuarios a una lista como propietario o editor; las políticas de Laravel controlan quién puede ver y modificar cada cosa.
- **Comentarios** en cada lista.
- **Autenticación** con email y contraseña (Laravel Breeze) y, opcionalmente, **inicio de sesión con Google** (Laravel Socialite).

## Tecnologías

Laravel 12 · PHP 8.2 · Blade · Tailwind CSS · Vite · MySQL / SQLite · Pest

## Ejecutar en local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed     # crea las tablas y los datos de demostración
npm run build
php artisan serve
```

Abre http://localhost:8000 y entra con la cuenta de demostración.

### Login con Google (opcional)

Crea unas credenciales OAuth en Google Cloud y rellena en `.env`:

```env
GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
GOOGLE_REDIRECT_URI="${APP_URL}/google/callback"
```

Si no están configuradas, el botón de Google no aparece y la app funciona solo con email y contraseña.

## Tests

```bash
php artisan test
```

## Despliegue

El repo incluye `Dockerfile` y `render.yaml`: en Render, **New → Blueprint** con este repositorio (plan gratuito). El contenedor usa SQLite y, al arrancar (`docker/start.sh`), ejecuta las migraciones y el seeder de demostración, así que los datos vuelven al estado inicial cada vez que el servicio se reinicia o se duerme por inactividad.

> En el plan gratuito, la primera carga tras un rato sin visitas puede tardar unos 30-50 segundos.

## Equipo

Proyecto desarrollado en equipo para el DevChallenge 2. Repositorio original: [JohanStragus/devchallenge2](https://github.com/JohanStragus/devchallenge2).

Esta copia la mantiene [Sergio Reyes](https://sergio15396.github.io/portfolio/) para la demo pública, con datos de demostración y configuración de despliegue.
