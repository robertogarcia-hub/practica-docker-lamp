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
   ## Comunicación entre contenedores

![Directorio de servicios](capturas/servicios.png)

1. **¿Por qué `database` y no `localhost`?**
   Porque en Docker cada contenedor tiene su propia red interna; `localhost` apuntaría al propio contenedor `webserver` y no a MySQL, mientras que `database` es el nombre del servicio en `docker-compose.yml` que Docker resuelve dentro de la red del proyecto.

2. **¿Qué contenedores se comunican?**
   El contenedor `webserver` (Apache/PHP) se comunica con el contenedor `database` (MySQL en el puerto 3306).

3. **¿Por qué usar variables de entorno para las credenciales?**
   Para no escribir contraseñas ni datos sensibles dentro del código PHP y gestionar la configuración de forma segura desde el entorno.

4. **¿Qué ocurre si MySQL deja de funcionar?**
   PHP no puede completar la conexión o la consulta a la base de datos y muestra error o no puede cargar los datos de la tabla `servicios`.

## Ciclo de vida y persistencia

1. **¿Qué diferencia hay entre `stop` y `down`?**
   `stop` detiene los contenedores existentes pero los conserva creados para arrancarlos rápido con `start`; `down` detiene y elimina los contenedores y la red del proyecto sin borrar los volúmenes si no se usa `-v`.

2. **¿Se conservan los archivos PHP y los registros MySQL?**
   Sí, los archivos de `www/` siguen en el equipo y los registros de MySQL se conservan al volver a levantar los servicios con `docker compose up -d`.

3. **¿Dónde se almacenan los datos?**
   Los archivos del proyecto están en el directorio de trabajo en Windows y los datos persistentes de MySQL se guardan en el almacenamiento/volúmenes configurados para la base de datos.

4. **¿Qué función cumple `volumes` en `docker-compose.yml`?**
   Conecta carpetas del equipo con rutas dentro del contenedor o gestiona almacenamiento persistente para que los datos y archivos no se pierdan al detener o recrear contenedores.

## Instrucciones de despliegue y evidencias

1. Clonar el repositorio, copiar `sample.env` a `.env` y configurar las variables y puertos locales (`127.0.0.1`).
2. Ejecutar `docker compose up -d` y comprobar los contenedores con `docker compose ps`[cite: 6].
3. Acceder a `http://localhost:8081/smr.php`, `http://localhost:8081/servicios.php` y `http://localhost:8082`.

![Página del servidor](capturas/servidor.png)
![Base de datos en phpMyAdmin](capturas/mysql.png)