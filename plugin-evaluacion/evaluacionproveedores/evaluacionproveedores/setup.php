<?php
define('PLUGIN_EVALUACIONPROVEEDORES_VERSION', '0.2.0');

function plugin_init_evaluacionproveedores() {
   global $PLUGIN_HOOKS;
   $PLUGIN_HOOKS['csrf_compliant']['evaluacionproveedores'] = true;

   if (Plugin::isPluginActive('evaluacionproveedores')) {
      Plugin::registerClass('PluginEvaluacionproveedoresEvaluacion', [
         'addtabon' => ['Supplier']
      ]);
   }
}

function plugin_version_evaluacionproveedores() {
   return [
      'name'           => 'Evaluación de Proveedores',
      'version'        => PLUGIN_EVALUACIONPROVEEDORES_VERSION,
      'author'         => 'Equipo Compras GLPI',
      'license'        => 'GPLv2+',
      'homepage'       => '',
      'requirements'   => [
         'glpi' => [
            'min' => '10.0.0'
         ]
      ]
   ];
}

function plugin_evaluacionproveedores_check_prerequisites() {
   return true;
}

function plugin_evaluacionproveedores_check_config($verbose = false) {
   return true;
}
