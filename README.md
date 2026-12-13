# spokr · Proyecto Ciclistas

Aplicación web de ciclismo del Equipo Hopper (2.º DAM Ceinmark), desarrollada con Yii 2, PHP y MariaDB. Incluye equipos, ciclistas, etapas, puertos, rankings y un simulador de fichajes. El alcance del proyecto está detallado en [la matriz de requisitos](docs/matriz-requisitos.md).

## Arranque con Docker

Desde la carpeta `Ciclistas_Hopper`:

```bash
docker compose run --rm php composer install --no-dev --prefer-dist --no-interaction
docker compose up -d
```

Abrir **http://127.0.0.1:8080/**. El primer arranque crea la base de datos e importa `data/ciclistas.sql` automáticamente. Los datos permanecen en el volumen `ciclistas-db` al detener los contenedores.

Para ver el estado o detener el proyecto:

```bash
docker compose ps
docker compose down
```

La aplicación escucha solo en el equipo local. Si el puerto 8080 está ocupado, cambia `127.0.0.1:8080:80` en `docker-compose.yml` por otro puerto libre.

## Desarrollo sin Docker

Se requiere PHP 8.2 o superior con `pdo_mysql`, Composer y MySQL o MariaDB. Importa `data/ciclistas.sql`, instala las dependencias con `composer install` y sirve `web/` como raíz del sitio. La conexión se configura con `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASSWORD`; sin estas variables se utiliza `localhost:3306`, base `ciclistas`, usuario `root` y contraseña vacía.

## Páginas principales

- `/`: inicio.
- `/ciclista/index`: buscador de ciclistas.
- `/ciclista/1`: ficha de un ciclista.
- `/ciclista/fichaje`: simulador de fichajes.
- `/etapa/index`: etapas.
- `/ranking`: clasificación de equipos.
- `/login`: acceso al panel de administración.
