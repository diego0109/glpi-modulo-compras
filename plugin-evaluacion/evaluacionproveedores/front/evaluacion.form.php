<?php
include('../../../inc/includes.php');

Session::checkLoginUser();

if (isset($_POST['add_eval'])) {
   global $DB;

   $suppliers_id = (int)$_POST['suppliers_id'];
   $referencia   = trim($_POST['referencia_orden'] ?? '');
   $fecha        = (int)$_POST['puntaje_fecha'];
   $calidad      = (int)$_POST['puntaje_calidad'];
   $precio       = (int)$_POST['puntaje_precio'];
   $atencion     = (int)$_POST['puntaje_atencion'];
   $comentarios  = trim($_POST['comentarios'] ?? '');

   $resultado = PluginEvaluacionproveedoresEvaluacion::calcularResultado(
      $fecha,
      $calidad,
      $precio,
      $atencion
   );

   $DB->insert('glpi_plugin_evaluacionproveedores_evaluaciones', [
      'suppliers_id'       => $suppliers_id,
      'referencia_orden'   => $referencia,
      'puntaje_fecha'      => $fecha,
      'puntaje_calidad'    => $calidad,
      'puntaje_precio'     => $precio,
      'puntaje_atencion'   => $atencion,
      'calificacion_total' => $resultado['total'],
      'estatus_proveedor'  => $resultado['estatus'],
      'comentarios'        => $comentarios,
      'users_id'           => Session::getLoginUserID()
   ]);

   Session::addMessageAfterRedirect(
      "Evaluación guardada: {$resultado['total']} pts ({$resultado['estatus']}).",
      true,
      INFO
   );
}

Html::back();