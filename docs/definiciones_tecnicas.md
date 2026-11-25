\# Definiciones Técnicas de Proveedores, Catálogo y Evaluación

\*\*Responsables:\*\* Martínez Alejandre Moisés Aarón, Cruz Olea José de Jesús y Romero Herrera Diego Emmanuel



\## 1. Campos obligatorios de Proveedores y Catálogo

\* \*\*Ficha de Proveedor (Gestión -> Proveedores):\*\* Razón social, Tipo de tercero, Teléfono, Correo electrónico, Dirección fiscal y Notas (RFC y cuenta CLABE).

\* \*\*Referencia de Catálogo (Order -> Referencias):\*\* Código interno (SKU), Nombre del producto, Tipo de activo en GLPI, Fabricante, Modelo, Proveedor asociado y Precio unitario sugerido.



\## 2. Criterios y fórmula de evaluación de proveedores

Escala de \*\*0 a 100 puntos\*\* calculada por periodo:

\* \*\*Cumplimiento en fecha (35%):\*\* automático desde \*Order\* comparando fecha estimada vs. fecha real de entrega (`0` días de atraso = `100` pts; `1–3` días = `75` pts; `4–7` días = `50` pts; más de `7` días = `20` pts).

\* \*\*Calidad del equipo recibido (30%):\*\* captura manual tras recepción (`100` sin fallas, `50` con incidencia menor, `0` con devolución).

\* \*\*Competitividad de precio (20%):\*\* comparación entre precio facturado y precio sugerido del catálogo.

\* \*\*Atención y soporte (15%):\*\* tiempo de respuesta en cotizaciones y garantías.



\*\*Estatus automático según calificación:\*\*

\* \*\*85 a 100 puntos:\*\* `Activo`

\* \*\*70 a 84 puntos:\*\* `En observación`

\* \*\*Menor a 70 puntos:\*\* `Bloqueado`



\## 3. Cobertura de los plugins instalados

\* \*\*Purchase Request:\*\* Cubre la petición del área, adjunto de cotización y flujo de aprobación de dos niveles.

\* \*\*Order:\*\* Cubre los estados (\*Borrador, Solicitud de aprobación, Validada, En progreso, Entregada, Pagada\*), vinculación con presupuestos, exportación de orden en `.odt` y recepción total/parcial con alta automática de activos en inventario.

\* \*\*Justificación de desarrollo propio:\*\* Ninguno de los dos plugins incluye evaluación ni calificación de proveedores, por lo que se desarrolla en el plugin `evaluacionproveedores`.

