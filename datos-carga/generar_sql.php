<?php
$csvFile = '/tmp/catalogo_productos.csv';
$sqlFile = '/tmp/catalogo.sql';

if (!file_exists($csvFile)) {
   exit("No se encontro $csvFile\n");
}

$handle = fopen($csvFile, 'r');
$bom = fread($handle, 3);
if ($bom !== "\xEF\xBB\xBF") {
   rewind($handle);
}

$firstLine = fgets($handle);
$delimiter = (substr_count($firstLine, ';') >= substr_count($firstLine, ',')) ? ';' : ',';

$modelTableMap = [
   'Computer'         => 'glpi_computermodels',
   'Monitor'          => 'glpi_monitormodels',
   'Peripheral'       => 'glpi_peripheralmodels',
   'NetworkEquipment' => 'glpi_networkequipmentmodels',
];

function esc(string $val): string {
   return "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], trim($val)) . "'";
}

$sql = ["SET NAMES utf8mb4;"];
$count = 0;

while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
   if (count($row) < 7) continue;

   $nombreRef  = trim($row[0]);
   $itemType   = trim($row[1]);
   $fabricante = trim($row[2]);
   $modelo     = trim($row[3]);
   $proveedor  = trim($row[4]);
   $codProv    = trim($row[5]);
   $precio     = (float)str_replace(['$', ',', ' '], ['', '', ''], $row[6]);

   if ($nombreRef === '' || $proveedor === '' || !isset($modelTableMap[$itemType])) continue;

   $modTable = $modelTableMap[$itemType];
   $qMan  = esc($fabricante);
   $qMod  = esc($modelo);
   $qSup  = esc($proveedor);
   $qRef  = esc($nombreRef);
   $qType = esc($itemType);
   $qCod  = esc($codProv);

   $sql[] = "INSERT INTO glpi_manufacturers (name, date_creation, date_mod) SELECT $qMan, NOW(), NOW() WHERE NOT EXISTS (SELECT 1 FROM glpi_manufacturers WHERE name = $qMan);";
   $sql[] = "SET @man_id = (SELECT id FROM glpi_manufacturers WHERE name = $qMan LIMIT 1);";

   $sql[] = "INSERT INTO `$modTable` (name, date_creation, date_mod) SELECT $qMod, NOW(), NOW() WHERE NOT EXISTS (SELECT 1 FROM `$modTable` WHERE name = $qMod);";
   $sql[] = "SET @mod_id = (SELECT id FROM `$modTable` WHERE name = $qMod LIMIT 1);";

   $sql[] = "INSERT INTO glpi_suppliers (name, entities_id, is_recursive, date_creation, date_mod) SELECT $qSup, 0, 1, NOW(), NOW() WHERE NOT EXISTS (SELECT 1 FROM glpi_suppliers WHERE name = $qSup);";
   $sql[] = "SET @sup_id = (SELECT id FROM glpi_suppliers WHERE name = $qSup LIMIT 1);";

   $sql[] = "INSERT INTO glpi_plugin_order_references (entities_id, is_recursive, name, manufacturers_id, models_id, itemtype, is_active, is_deleted) SELECT 0, 1, $qRef, @man_id, @mod_id, $qType, 1, 0 WHERE NOT EXISTS (SELECT 1 FROM glpi_plugin_order_references WHERE name = $qRef AND itemtype = $qType);";
   $sql[] = "SET @ref_id = (SELECT id FROM glpi_plugin_order_references WHERE name = $qRef AND itemtype = $qType LIMIT 1);";

   $sql[] = "INSERT INTO glpi_plugin_order_references_suppliers (entities_id, is_recursive, plugin_order_references_id, suppliers_id, reference_code, price_taxfree) SELECT 0, 1, @ref_id, @sup_id, $qCod, $precio WHERE NOT EXISTS (SELECT 1 FROM glpi_plugin_order_references_suppliers WHERE plugin_order_references_id = @ref_id AND suppliers_id = @sup_id);";
   $sql[] = "UPDATE glpi_plugin_order_references_suppliers SET reference_code = $qCod, price_taxfree = $precio WHERE plugin_order_references_id = @ref_id AND suppliers_id = @sup_id;";
   $count++;
}

fclose($handle);
file_put_contents($sqlFile, implode("\n", $sql) . "\n");
echo "SQL generado correctamente para $count articulos en $sqlFile\n";

