# Café del Estrecho – Web de negocio con Laravel

Sitio web de una cafetería de especialidad (ficticia) en Algeciras, hecho con Laravel y Laravel Herd. Práctica de 2º ASIR.

## Páginas

| Ruta        | Nombre     | Método del controlador        | Vista                          |
|-------------|------------|-------------------------------|--------------------------------|
| `/`         | `inicio`   | `PaginaController@inicio`     | `paginas/inicio.blade.php`     |
| `/carta`    | `carta`    | `PaginaController@carta`      | `paginas/carta.blade.php`      |
| `/nosotros` | `nosotros` | `PaginaController@nosotros`   | `paginas/nosotros.blade.php`   |
| `/contacto` | `contacto` | `PaginaController@contacto`   | `paginas/contacto.blade.php`   |

## Estructura

```
app/Http/Controllers/PaginaController.php   # Controlador: pasa los datos a las vistas
routes/web.php                              # Rutas con nombre
resources/views/layouts/app.blade.php       # Layout común (head, header, footer)
resources/views/partials/header.blade.php   # Cabecera con menú (responsive)
resources/views/partials/footer.blade.php   # Pie de página
resources/views/paginas/*.blade.php         # Vistas de cada página
public/css/estilos.css                      # Hoja de estilos
public/img/                                 # Imágenes del proyecto (sin hotlinking)
```

## Puesta en marcha

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Con Laravel Herd se abre en `http://web-negocio.test`.

## Créditos

Fotografías de [Unsplash](https://unsplash.com) (licencia Unsplash), descargadas y guardadas en `public/img`.
