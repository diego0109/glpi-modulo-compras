<?php

class PluginEvaluacionproveedoresEvaluacion extends CommonDBTM {

   static function getTypeName($nb = 0) {
      return 'Evaluación de Proveedor';
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
      if ($item->getType() === 'Supplier') {
         return self::createTabEntry('Evaluación de Proveedor');
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
      if ($item->getType() === 'Supplier') {
         self::showForSupplier($item);
         return true;
      }
      return false;
   }

   static function calcularResultado($fecha, $calidad, $precio, $atencion) {
      $total = round(
         ($fecha * 0.35) +
         ($calidad * 0.30) +
         ($precio * 0.20) +
         ($atencion * 0.15),
         2
      );

      if ($total >= 85) {
         $estatus = 'Activo';
      } elseif ($total >= 70) {
         $estatus = 'En observación';
      } else {
         $estatus = 'Bloqueado';
      }

      return [
         'total'   => $total,
         'estatus' => $estatus
      ];
   }

   static function showForSupplier(Supplier $supplier) {
      global $DB;

      $suppliers_id = (int)$supplier->getID();
      $table = 'glpi_plugin_evaluacionproveedores_evaluaciones';
      $action = Plugin::getWebDir('evaluacionproveedores') . '/front/evaluacion.form.php';

      $iterator = $DB->request([
         'FROM'  => $table,
         'WHERE' => ['suppliers_id' => $suppliers_id],
         'ORDER' => 'date_eval DESC'
      ]);

      $historial = [];
      $suma = 0;
      foreach ($iterator as $row) {
         $historial[] = $row;
         $suma += (float)$row['calificacion_total'];
      }

      $conteo = count($historial);
      $promedio = $conteo > 0 ? round($suma / $conteo, 2) : null;
      $estatusActual = 'Sin evaluaciones';
      $badgeColor = 'secondary';

      if ($promedio !== null) {
         if ($promedio >= 85) {
            $estatusActual = 'Activo';
            $badgeColor = 'success';
         } elseif ($promedio >= 70) {
            $estatusActual = 'En observación';
            $badgeColor = 'warning';
         } else {
            $estatusActual = 'Bloqueado';
            $badgeColor = 'danger';
         }
      }

      echo "<div class='card mb-4 p-3'>";
      echo "<h4>Resumen de Desempeño del Proveedor</h4>";
      echo "<p><strong>Calificación promedio:</strong> " . ($promedio !== null ? "$promedio / 100 pts" : "N/A") . " &nbsp;|&nbsp; ";
      echo "<strong>Estatus actual:</strong> <span class='badge bg-$badgeColor'>$estatusActual</span></p>";
      echo "</div>";

      echo "<form method='post' action='$action'>";
      echo "<input type='hidden' name='suppliers_id' value='$suppliers_id'>";
      echo "<table class='tab_cadre_fixe'>";
      echo "<tr><th colspan='2'>Registrar Nueva Evaluación de Proveedor</th></tr>";

      echo "<tr class='tab_bg_1'><td>Orden de compra / Referencia</td>";
      echo "<td><input type='text' name='referencia_orden' placeholder='Ej. Pedido Prueba TI-001' class='form-control' required></td></tr>";

      echo "<tr class='tab_bg_1'><td>1. Cumplimiento en fecha de entrega (35%)</td><td><select name='puntaje_fecha' class='form-select'>";
      echo "<option value='100'>100 pts - A tiempo (0 días de atraso)</option>";
      echo "<option value='75'>75 pts - Atraso leve (1 a 3 días)</option>";
      echo "<option value='50'>50 pts - Atraso moderado (4 a 7 días)</option>";
      echo "<option value='20'>20 pts - Atraso crítico (más de 7 días)</option>";
      echo "</select></td></tr>";

      echo "<tr class='tab_bg_1'><td>2. Calidad del equipo recibido (30%)</td><td><select name='puntaje_calidad' class='form-select'>";
      echo "<option value='100'>100 pts - Sin fallas ni defectos</option>";
      echo "<option value='50'>50 pts - Con incidencia menor</option>";
      echo "<option value='0'>0 pts - Equipo defectuoso / Devolución</option>";
      echo "</select></td></tr>";

      echo "<tr class='tab_bg_1'><td>3. Competitividad de precio vs. catálogo (20%)</td><td><select name='puntaje_precio' class='form-select'>";
      echo "<option value='100'>100 pts - Igual o menor al precio sugerido</option>";
      echo "<option value='75'>75 pts - Hasta 5% arriba del catálogo</option>";
      echo "<option value='50'>50 pts - Entre 5% y 10% arriba</option>";
      echo "<option value='20'>20 pts - Más de 10% arriba</option>";
      echo "</select></td></tr>";

      echo "<tr class='tab_bg_1'><td>4. Atención y soporte postventa (15%)</td><td><select name='puntaje_atencion' class='form-select'>";
      echo "<option value='100'>100 pts - Respuesta inmediata y completa</option>";
      echo "<option value='75'>75 pts - Respuesta aceptable</option>";
      echo "<option value='50'>50 pts - Respuesta lenta</option>";
      echo "<option value='20'>20 pts - Sin soporte / Sin respuesta</option>";
      echo "</select></td></tr>";

      echo "<tr class='tab_bg_1'><td>Observaciones</td>";
      echo "<td><textarea name='comentarios' rows='2' class='form-control'></textarea></td></tr>";

      echo "<tr class='tab_bg_2'><td colspan='2' class='center'>";
      echo "<input type='submit' name='add_eval' value='Guardar Evaluación' class='btn btn-primary'>";
      echo "</td></tr>";
      echo "</table>";
      Html::closeForm();

      echo "<br><table class='tab_cadre_fixehov'>";
      echo "<tr><th colspan='8'>Historial de Evaluaciones</th></tr>";
      echo "<tr><th>Fecha</th><th>Orden</th><th>Fecha (35%)</th><th>Calidad (30%)</th><th>Precio (20%)</th><th>Atención (15%)</th><th>Total</th><th>Estatus</th></tr>";

      if ($conteo === 0) {
         echo "<tr class='tab_bg_1'><td colspan='8' class='center'>Aún no hay evaluaciones registradas para este proveedor.</td></tr>";
      } else {
         foreach ($historial as $ev) {
            echo "<tr class='tab_bg_1'>";
            echo "<td>" . Html::convDateTime($ev['date_eval']) . "</td>";
            echo "<td>" . htmlspecialchars($ev['referencia_orden']) . "</td>";
            echo "<td>{$ev['puntaje_fecha']}</td>";
            echo "<td>{$ev['puntaje_calidad']}</td>";
            echo "<td>{$ev['puntaje_precio']}</td>";
            echo "<td>{$ev['puntaje_atencion']}</td>";
            echo "<td><strong>{$ev['calificacion_total']}</strong></td>";
            echo "<td><strong>{$ev['estatus_proveedor']}</strong></td>";
            echo "</tr>";
         }
      }
      echo "</table>";
   }
}