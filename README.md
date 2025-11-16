# Tarea 4: Instalación y Uso de Composer en PHP

Esta tarea demuestra la instalación de Composer y su uso en la gestión de dependencias, autoloading y estructuración del código en PHP.

## Paso 1: Instalación de Composer

Composer se instaló utilizando el instalador oficial desde la web de Composer. Debido a problemas con la extensión OpenSSL en PHP, se utilizó la opción `--disable-tls` para permitir la instalación sin HTTPS.

Comando utilizado:
```bash
php installer.php --install-dir=. --filename=composer.phar --disable-tls
```

Verificación de la instalación y la version:
```bash
php composer.phar --version
```
Resultado:
```
Xdebug: [Step Debug] Time-out connecting to debugging client, waited: 200 ms. Tried: localhost:9003 (through xdebug.client_host/xdebug.client_port).
Composer version 2.9.1 2025-11-13 16:10:38
PHP version 8.4.13 (C:\php-8.4.13\php.exe)
Run the "diagnose" command to get more detailed diagnostics output.
```

## Paso 2: Inicialización del Proyecto con Composer

Se inicializó un nuevo proyecto PHP con Composer.

Comando:
```bash
php composer.phar init --no-interaction --name="tarea4/composer-demo" --description="Demo de Composer" --author="Usuario <ivanonofre@example.com>" --type="project"
```

Esto creó el archivo `composer.json` con la configuración básica del proyecto.

## Paso 3: Configuración de Autoloading

Se configuró el autoloading PSR-4 en `composer.json` para mapear el namespace `App` al directorio `src/`.

Actualización de `composer.json`:
```json
{
    "name": "tarea4/composer-demo",
    "description": "Demo de Composer",
    "type": "project",
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    },
    "authors": [
        {
            "name": "Usuario",
            "email": "ivanonofre@example.com"
        }
    ],
    "require": {}
}
```

## Paso 4: Creación de la Estructura de Directorios y Controladores

Se creó la estructura de directorios:
- `src/Controllers/` para los controladores.

Se crearon controladores básicos sin namespaces inicialmente.

## Paso 5: Refactorización de Controladores con Namespaces

Se refactorizaron los controladores para usar namespaces y aprovechar el autoloading de Composer.

- `src/Controllers/UserController.php`: Controlador para usuarios.
- `src/Controllers/ProductController.php`: Controlador para productos.

Cada controlador tiene métodos básicos como `index`, `show`, `create`, entre otros.

## Paso 6: Agregación de Dependencias

Se agregó una dependencia de ejemplo: `guzzlehttp/guzzle` para demostración de gestión de dependencias.

Comando:
```bash
php composer.phar require guzzlehttp/guzzle
```

Esto ha actualizado `composer.json` y creó `composer.lock` y el directorio `vendor/`.

## Paso 7: Instalación de Dependencias

Luego se ejecutó `composer install` para instalar las dependencias definidas.

Comando:
```bash
php composer.phar install
```

## Paso 8: Demostración del Autoloading

Luego se creó un script de prueba `test_autoload.php` que demuestra el funcionamiento del autoloading cargando las clases de los controladores sin necesidad de `require` manual.

Ejecución:
```bash
php test_autoload.php
```

Resultado de la ejecución:
```
PS C:\Users\USUARIO\Documents\POSTGRADO\Modulo III\practicas\Tarea4> php test_autoload.php
Xdebug: [Step Debug] Time-out connecting to debugging client, waited: 200 ms. Tried: localhost:9003 (through xdebug.client_host/xdebug.client_port).
 Demostración de Autoloading con Composer

UserController:
Lista de usuarios
Mostrar usuario con ID: 1
Crear nuevo usuario

ProductController:
Lista de productos
Mostrar producto con ID: 1
Crear nuevo producto

Autoloading funcionando correctamente.. Las clases se cargaron automáticamente sin requirimintoo manual.
```

Esto confirma que el autoloading PSR-4 está funcionando correctamente, permitiendo instanciar las clases `App\Controllers\UserController` y `App\Controllers\ProductController` sin necesidad de incluir archivos manualmente.

## Conclusión

En esta tarea se ha realizado lo siguiente:
- Instalación de Composer en el entorno Windows con PHP.
- Inicialización de un proyecto PHP con Composer.
- Configuración de autoloading PSR-4.
- Estructuración del codigo usando namespaces.
- Gestión de dependencias con Composer.
- Refactorización de controladores para usar autoloading.

Composer facilita enormemente la gestión de dependencias y la organización del código en proyectos PHP.
