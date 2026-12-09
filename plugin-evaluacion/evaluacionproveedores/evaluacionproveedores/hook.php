<?php

function plugin_evaluacionproveedores_install() {
   global $DB;

   $table = 'glpi_plugin_evaluacionproveedores_evaluaciones';
   if (!$DB->tableExists($table)) {
      $query = "CREATE TABLE `$table` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `suppliers_id` int unsigned NOT NULL DEFAULT 0,
         `referencia_orden` varchar(100) DEFAULT NULL,
         `puntaje_fecha` int NOT NULL DEFAULT 0,
         `puntaje_calidad` int NOT NULL DEFAULT 0,
         `puntaje_precio` int NOT NULL DEFAULT 0,
         `puntaje_atencion` int NOT NULL DEFAULT 0,
         `calificacion_total` decimal(5,2) NOT NULL DEFAULT 0.00,
         `estatus_proveedor` varchar(50) NOT NULL DEFAULT 'Activo',
         `comentarios` text DEFAULT NULL,
         `users_id` int unsigned NOT NULL DEFAULT 0,
         `date_eval` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`id`),
         KEY `suppliers_id` (`suppliers_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      if (!$DB->doQuery($query)) {
         die($DB->error());
      }
   }
   return true;
}

function plugin_evaluacionproveedores_uninstall() {
   global $DB;

   $table = 'glpi_plugin_evaluacionproveedores_evaluaciones';
   if ($DB->tableExists($table)) {
      if (!$DB->doQuery("DROP TABLE `$table`")) {
         die($DB->error());
      }
   }
   return true;
}
