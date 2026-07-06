# Práctica: Hola Mundo web + MySQL con Docker Compose

Aplicación web **"Hola Mundo"** en **PHP** que se conecta a una base de datos
**MySQL 8.0**, todo orquestado con **Docker Compose**.

## Estructura del proyecto

```
├── src/                  # a) Código fuente de la app (index.php)
│   └── index.php         #    Hola Mundo + conexión a MySQL + contador de visitas
├── Dockerfile            #    Imagen del servidor de aplicación (PHP 8.2 + Apache + mysqli)
├── docker-compose.yml    # b) Servicios y parámetros para ejecutar la aplicación
└── README.md
```

## Servicios (docker-compose.yml)

| Servicio | Descripción | Puerto |
|----------|-------------|--------|
| `app` | c) Servidor de aplicación: PHP 8.2 + Apache | 8080 → 80 |
| `db`  | d) Base de datos MySQL 8.0 | 3306 |

La app lee la configuración de conexión (host, usuario, contraseña, base de datos)
desde variables de entorno definidas en `docker-compose.yml`. El servicio `app`
espera a que MySQL esté saludable (`healthcheck`) antes de arrancar.

## Cómo ejecutar

```bash
docker compose up -d --build
```

Abrir en el navegador: **http://localhost:8080**

La página muestra "¡Hola Mundo!", el estado de la conexión a MySQL, la versión
del servidor y un contador de visitas guardado en la tabla `visitas` de la base
de datos `holamundo_db`.

Para detener todo:

```bash
docker compose down
```

(Agregar `-v` para borrar también el volumen de datos de MySQL.)
