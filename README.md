# Biblioteca

Aplicacion Laravel para consultar autores y libros registrados.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm

## Instalacion

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

## Uso

```bash
php artisan serve
npm run dev
```

Rutas principales:

- `/authors`: listado de autores y sus libros
- `/books`: listado de libros con su autor

## Pruebas

```bash
php artisan test
```
