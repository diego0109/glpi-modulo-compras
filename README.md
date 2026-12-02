<div align="center">

# Sistema Integral de Gestión de Compras en GLPI 11

**Implementación empresarial End-to-End contenerizada en Docker**

![GLPI](https://img.shields.io/badge/GLPI-11.0-005596?style=for-the-badge&logo=linux&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Plugin](https://img.shields.io/badge/Plugin_Propio-v0.2.0-2EA44F?style=for-the-badge)

</div>

---

## Descripción General

Este proyecto implementa un **Módulo de Compras Corporativo** completo sobre **GLPI 11**, cubriendo desde la requisición interna hasta el alta automática en inventario y la evaluación postventa del proveedor mediante el complemento propio **`evaluacionproveedores` (v0.2.0)**.

## Flujo Operativo del Proceso (End-to-End)

```mermaid
flowchart LR
    A["1. Solicitud Interna<br/>(usr_solicitante)"] --> B{"2. Aprobación Jerárquica<br/>N1: usr_jefe1 | N2: usr_finanzas"}
    B -->|Rechazada| X["Fin del Proceso"]
    B -->|Validada| C["3. Orden de Compra + .odt<br/>(usr_comprador + Presupuesto)"]
    C --> D["4. Recepción en Almacén<br/>(usr_almacen + No. Serie)"]
    D --> E["Alta Automática en Activos"]
    D --> F["5. Pago y Evaluación<br/>(usr_finanzas / usr_comprador)"]
    F --> G["Calificación Ponderada<br/>Activo / Observación / Bloqueado"]
```

## Módulos Implementados (5 Etapas)

| # | Proceso Empresarial | Módulo / Herramienta | Funcionalidad Clave | Estado |
| :-: | :--- | :--- | :--- | :-: |
| **1** | **Solicitudes de Compra** | Plugin `purchaserequest` | Requisición interna con cotización PDF y aprobación por niveles. | Completo |
| **2** | **Órdenes de Compra** | Plugin `order` + `glpi_budgets` | Emisión oficial en `.odt`, compromiso presupuestal y control hasta *Pagado*. | Completo |
| **3** | **Gestión de Proveedores** | Directorio + `datainjection` | Alta masiva por CSV y catálogo automatizado de **24 artículos** con precio. | Completo |
| **4** | **Recepción de Materiales** | Recepción `order` -> `Assets` | Captura de entregas con número de serie y alta automática en inventario. | Completo |
| **5** | **Evaluación de Proveedores** | Plugin **`evaluacionproveedores` v0.2.0** | Pestaña nativa en proveedores con promedio ponderado (`0-100`) y estatus. | Completo |

## Matriz de Roles y Aprobación

| Usuario | Rol Operativo | Responsabilidad en el Flujo |
| :--- | :--- | :--- |
| `usr_solicitante` | **Solicitante** | Crea peticiones de compra y adjunta cotizaciones PDF. |
| `usr_jefe1` | **Aprobador Nivel 1** | Valida compras dentro del límite técnico (`<= $5k`, `<= $18k`, `<= $25k`). |
| `usr_finanzas` | **Aprobador Nivel 2** | Autoriza compras que superan el tope N1, registra pagos y audita presupuestos. |
| `usr_comprador` | **Comprador** | Genera la Orden de Compra (`.odt`) y evalúa al proveedor al cierre. |
| `usr_almacen` | **Almacén** | Registra la recepción física, números de serie e ingreso a Activos. |

## Presupuestos y Catálogo Precargado (2026)

| Presupuesto | Monto Asignado | Proveedor Especializado | Rubro |
| :--- | :---: | :--- | :--- |
| **Equipamiento Cómputo 2026** | `$450,000 MXN` | TechCore Distribuciones SA | Laptops, desktops y workstations (6 artículos) |
| **Infraestructura Redes 2026** | `$300,000 MXN` | Redes y Conectividad Global MX | Switches PoE, firewalls y APs (6 artículos) |
| **Monitores y Pantallas 2026** | `$150,000 MXN` | VisionPro Monitores y Pantallas | Monitores IPS, QHD y 4K (6 artículos) |
| **Periféricos y Accesorios 2026** | `$90,000 MXN` | Periféricos y Oficina Inteligente | Docking stations, UPS y periféricos (6 artículos) |

## Plugin Propio: `evaluacionproveedores` (v0.2.0)

Extiende la ficha `Supplier` de GLPI con la pestaña **Evaluación de Proveedor** y la tabla `glpi_plugin_evaluacionproveedores_evaluaciones`, evaluando **Fecha**, **Calidad**, **Precio** y **Atención** (`0` a `100` pts):

* **Activo (`>= 85.00 pts`):** Proveedor confiable habilitado para compras recurrentes.
* **En observación (`70.00 - 84.99 pts`):** Requiere seguimiento y cotizaciones comparativas.
* **Bloqueado (`< 70.00 pts`):** Restringido para nuevas órdenes de compra.

## Estructura del Repositorio

```text
glpi-modulo-compras/
├── plugin-evaluacion/
│   └── evaluacionproveedores/   # Código fuente del plugin v0.2.0 (setup, hook, inc, front)
├── datos-carga/
│   ├── proveedores.csv          # 4 proveedores para Data Injection
│   ├── presupuestos.csv         # 4 presupuestos departamentales 2026
│   ├── catalogo_productos.csv   # 24 artículos con modelo y precio unitario
│   └── generar_sql.php          # Generador SQL para vinculación automática
├── docker-compose.yml           # Orquestación de GLPI 11 + MariaDB 10.11
└── README.md                    # Documentación del proyecto
```

<details>
<summary><b>Guía Rápida de Despliegue en Docker</b></summary>

```bash
docker compose up -d
docker cp ./plugin-evaluacion/evaluacionproveedores glpi_app:/var/www/html/glpi/plugins/
docker exec glpi_app chown -R www-data:www-data /var/www/html/glpi/plugins/evaluacionproveedores
docker exec -u www-data glpi_app php /var/www/html/glpi/bin/console plugin:install evaluacionproveedores
docker exec -u www-data glpi_app php /var/www/html/glpi/bin/console plugin:activate evaluacionproveedores
docker exec -u www-data glpi_app php /var/www/html/glpi/bin/console cache:clear
```
</details>
