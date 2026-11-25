\# Acuerdos de Integración con Otros Equipos

\*\*Responsable:\*\* Barrita Rodríguez Carlos Manuel  

\*\*Fecha límite de integración:\*\* 1 de diciembre de 2026



\## 1. Equipo de Inventarios (Fecha de pruebas: 28 de noviembre)

Al registrar una recepción en el plugin \*\*Order\*\*, se genera automáticamente el activo en el inventario de GLPI con los siguientes datos:

\* Tipo de activo (`Computadora`, `Monitor`, `Dispositivo de red` o `Periférico`)

\* Nombre / Etiqueta de inventario

\* Número de serie

\* Fabricante y Modelo

\* Proveedor asociado

\* Costo unitario sin IVA

\* Fecha real de recepción



\## 2. Equipo de Finanzas y Facturación (Fecha de pruebas: 29 de noviembre)

Finanzas administra los \*\*Presupuestos (Budgets)\*\* en GLPI y funge como aprobador de Nivel 2. Se entregan:

\* ID de la Orden de Compra

\* Proveedor

\* Subtotal, IVA (16%) y Total

\* Documento oficial de la orden exportado en formato `.odt`

\* Descuento automático del presupuesto únicamente al marcar la orden como \*\*Pagada\*\*



\## 3. Equipo de Tableros e Indicadores (Fecha de pruebas: 30 de noviembre)

Se exponen para consulta los siguientes indicadores del módulo:

\* Cantidad de solicitudes por estado

\* Órdenes de compra por estatus

\* Monto ejercido por presupuesto

\* Calificación numérica y estatus actual de cada proveedor (`Activo`, `En observación`, `Bloqueado`)

