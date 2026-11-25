\# Roles Operativos y Equivalencia con Perfiles de GLPI

\*\*Responsable:\*\* Fidel Ruiz Diego



| Rol operativo | Perfil en GLPI | Permisos en Purchase Request | Permisos en Order y GLPI |

| :--- | :--- | :--- | :--- |

| \*\*Solicitante (Área)\*\* | `Compras\_Solicitante` | Crear solicitud, adjuntar cotización PDF y consultar sus solicitudes. | Sin acceso a crear ni modificar órdenes. |

| \*\*Aprobador Nivel 1\*\* | `Compras\_Aprobador\_N1` | Ver solicitudes de su área, aprobar o rechazar en Nivel 1. | Solo lectura de órdenes generadas. |

| \*\*Finanzas (Nivel 2)\*\* | `Compras\_Finanzas\_N2` | Ver solicitudes escaladas por monto, aprobar o rechazar en Nivel 2. | Gestionar \*\*Presupuestos\*\*, marcar órdenes como \*\*Pagada\*\*. |

| \*\*Comprador\*\* | `Compras\_Comprador` | Leer solicitudes aprobadas y convertirlas en orden de compra. | Crear/editar órdenes, usar catálogo, exportar `.odt`, cambiar a \*Validada / En progreso / Cancelada\*. |

| \*\*Almacenista\*\* | `Compras\_Almacenista` | Sin acceso. | Ver órdenes \*En progreso\*, registrar \*\*recepción total o parcial\*\* y verificar alta en Inventario. |

| \*\*Administrador\*\* | `Super-Admin` (nativo) | Control total. | Control total de configuración, usuarios, catálogos y plugins. |

