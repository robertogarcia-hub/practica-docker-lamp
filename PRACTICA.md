# Práctica Docker Compose LAMP

**Alumno:** RGB
**Módulo:** Servicios en Red · 2.º SMR · IES San Bartolomé

## Descripción

Despliegue de un servidor LAMP (Apache, MySQL, PHP) con Docker Compose usando `sprintcube/docker-compose-lamp`.

## Estructura del proyecto

| Elemento | Función |
| :--- | :--- |
| `docker-compose.yml` | Define los servicios (`webserver`, `database`, `phpmyadmin`, `redis`), puertos, volúmenes y red. |
| `sample.env` | Plantilla de variables de entorno para crear `.env`. |
| `www/` | Carpeta de la página web (archivos PHP y HTML). |
| `bin/` | Scripts y Dockerfiles para construir las imágenes. |
| `config/` | Configuración de PHP, Apache y MySQL. |
| `data/` | Datos guardados de MySQL en el equipo. |
| `logs/` | Registros de errores y actividad. |
| `.gitignore` | Indica qué archivos no se suben a GitHub (como `.env`). |

## Despliegue y servicios

![Contenedores activos](capturas/docker.png)

| Servicio | Función | Puerto interno | Puerto externo |
| :--- | :--- | :--- | :--- |
| Apache/PHP | Servidor web y ejecución de código PHP | 80 (HTTP), 443 (HTTPS) | 8081 (HTTP), 443 (HTTPS) |
| MySQL | Base de datos para guardar la información | 3306 | 3306 |
| phpMyAdmin | Panel web para manejar MySQL desde el navegador | 80 (HTTP), 443 (HTTPS) | 8082 (HTTP), 8443 (HTTPS) |
| Redis | Guardado rápido en memoria y sesiones | 6379 | 6379 |

### Preguntas

1. **¿Qué diferencia hay entre imagen y contenedor?**
   La imagen es el molde o plantilla; el contenedor es ese molde ya encendido y funcionando.

2. **¿Qué diferencia hay entre puerto interno y puerto externo?**
   El puerto interno es el del contenedor por dentro; el puerto externo es el de tu Windows (`127.0.0.1`) para entrar desde el navegador.

3. **¿Por qué Apache funciona sin instalarlo directamente en Windows?**
   Porque corre dentro de un contenedor de Docker, aislado de Windows.