# Agenda

# 🛠 Requisitos del Sistema

## Stack PHP

- **Versión de PHP:** 5.3 hasta 7.2 (máximo).
  
> **Nota:** El proyecto **no es compatible** con PHP 7.3 o versiones superiores debido al uso de funciones y características que fueron deprecadas en esas versiones (por ejemplo, la función `each()`, `create_function()`, y ciertos comportamientos de manejo de errores que cambiaron). La migración a PHP 7.3+ requeriría una reingeniería del código base.

- **Extensión requerida:** `php-pgsql` o `php-pdo_pgsql`.  
  Asegúrate de tener habilitada la extensión PostgreSQL en tu archivo `php.ini`:
  ```ini
  extension=pgsql
  ; o
  extension=pdo_pgsql

## PostgreSQL
- **Versión mínima: 10** (aunque versiones superiores también funcionan, siempre que se tenga en cuenta la configuración de autenticación).

⚠️ Configuración Crítica de Seguridad
Si utilizas PostgreSQL 10 o superior, el servidor suele venir configurado con el método de cifrado SCRAM-SHA-256 por defecto. Esto puede generar problemas de conexión con versiones antiguas de PHP (7.2 e inferiores) debido a que las librerías cliente (libpq) incluidas en esos PHP no soportan SCRAM.

[!CAUTION]
Error de Autenticación (SCRAM vs Legacy PHP)
Las librerías nativas de PHP 7.2 e inferiores (específicamente libpq) a menudo no soportan el cifrado SCRAM. Si al intentar conectar recibes un error como:

SCRAM authentication requires libpq version 10 or above
Debes cambiar el método de cifrado en el servidor PostgreSQL a md5 (método legacy). Sigue estos pasos:

Edita el archivo pg_hba.conf
Busca las líneas que definen la autenticación para tus conexiones locales (por ejemplo, host all all 127.0.0.1/32 scram-sha-256) y cambia scram-sha-256 por md5.

Ejemplo:

 ```text
# Antes:
host    all             all             127.0.0.1/32            scram-sha-256
# Después:
host    all             all             127.0.0.1/32            md5
Edita el archivo postgresql.conf
Cambia el parámetro password_encryption a md5:
 ```

password_encryption = md5
Reinicia el servicio de PostgreSQL para aplicar los cambios.

Actualiza la contraseña del usuario para que se guarde con el hash MD5.
Conéctate a PostgreSQL (con un cliente que sí soporte SCRAM, como psql de una versión reciente) y ejecuta:

```sql
ALTER USER tu_usuario PASSWORD 'tu_contraseña';
(Esto forzará a que la contraseña se almacene usando el algoritmo configurado actualmente, que ya es md5).
```

sudo docker exec -it php_servidor a2enmod rewrite
sudo docker exec -it php_servidor service apache2 restart
sudo docker compose down && sudo docker compose up -d
