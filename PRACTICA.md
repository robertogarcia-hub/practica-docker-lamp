# Práctica Docker Compose LAMP

**Alumno:** RGB
**Módulo:** Servicios en Red · 2.º SMR · IES San Bartolomé

## Descripción

Despliegue de un servidor LAMP (Apache, MySQL, PHP) con Docker Compose, usando el proyecto sprintcube/docker-compose-lamp.

## Estructura del proyecto

| Elemento | Función |
|---|---|
| `docker-compose.yml` | Define los servicios (webserver, database, phpmyadmin, redis), sus puertos, volúmenes y red. |
| `sample.env` | Plantilla de variables de entorno. Se copia a `.env` y se personaliza. |
| `www/` | Carpeta con los archivos web (PHP/HTML). Se monta en el servidor Apache. |
| `bin/` | Dockerfiles para construir las imágenes del servidor web según la versión de PHP. |
| `config/` | Configuración de PHP, Apache/vhosts, SSL e inicialización de MySQL. |
| `data/` | Datos persistentes de MySQL en el equipo anfitrión. |
| `logs/` | Registros de Apache y MySQL. |
| `.gitignore` | Indica a Git qué no subir (`.env`, datos y logs). |
