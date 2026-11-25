\# Accesos y Configuración del Ambiente GLPI (Módulo de Compras)



\## 1. Datos de acceso al ambiente de pruebas

\* \*\*URL de acceso local:\*\* http://127.0.0.1:8088

\* \*\*Usuario Administrador:\*\* `glpi`

\* \*\*Contraseña Administrador:\*\* `usrDFglpi`

\* \*\*Base de datos (interno Docker):\*\* Host `mariadb` | BD `glpi` | Usuario `glpi`



\## 2. Arquitectura y dependencias

\* \*\*Despliegue:\*\* Docker Compose (`\~/glpi-docker/docker-compose.yml`)

\* \*\*Contenedores activos:\*\* `glpi\_app` (Apache + PHP) y `glpi\_db` (MariaDB 10.11)

\* \*\*Plugins instalados y activos (en orden de dependencia):\*\*

&#x20; 1. `Order` (`/var/www/html/glpi/plugins/order`) — requisito previo.

&#x20; 2. `Purchase Request` (`/var/www/html/glpi/plugins/purchaserequest`) — depende de Order.

&#x20; 3. `Evaluación de Proveedores` (`/var/www/html/glpi/plugins/evaluacionproveedores`) — desarrollo propio.



\## 3. Cómo restaurar el respaldo inicial en caso de fallo

Si durante las pruebas se daña la configuración, ejecuta desde `\~/glpi-modulo-compras`:



```powershell

docker cp ./respaldos/respaldo\_inicial.sql glpi\_db:/tmp/respaldo\_inicial.sql

docker exec glpi\_db sh -c 'mariadb -u root -p"$MYSQL\_ROOT\_PASSWORD" glpi < /tmp/respaldo\_inicial.sql'

docker exec glpi\_db rm /tmp/respaldo\_inicial.sql

```

