# 🛒 CheckIt · Listas de la compra compartidas

Aplicación web para organizar listas de la compra en grupo: categorías, productos que se marcan al comprarlos, comentarios y miembros con distintos permisos.

**Demo:** próximamente en Laravel Cloud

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

## Despliegue en Laravel Cloud

1. **New application** → conecta este repositorio (rama `main`).
2. Añade una base de datos (MySQL o Postgres) al entorno; Laravel Cloud inyecta las variables `DB_*`.
3. **Build commands:** `composer install --no-dev --optimize-autoloader` y `npm ci && npm run build`.
4. **Deploy commands:** `php artisan migrate --force` y `php artisan db:seed --force` (el seeder es idempotente: solo crea los datos de demostración la primera vez).

## Equipo

Proyecto desarrollado en equipo para el DevChallenge 2. Repositorio original: [JohanStragus/devchallenge2](https://github.com/JohanStragus/devchallenge2).

Esta copia la mantiene [Sergio Reyes](https://sergio15396.github.io/portfolio/) para la demo pública, con datos de demostración y configuración de despliegue.
