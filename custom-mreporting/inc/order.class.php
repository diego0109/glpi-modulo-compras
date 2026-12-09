<?php

class PluginMreportingOrder extends PluginMreportingBaseclass {

    public function reportHbarMensualMonto($config = []) {
        global $DB;

        $_SESSION['mreporting_selector'][__FUNCTION__] = ['dateinterval'];

        $date1 = date("Y-01-01");
        $date2 = date("Y-12-31");
        foreach ($_REQUEST as $k => $v) {
            if (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                if (str_starts_with($k, "date1")) {
                    $date1 = $DB->escape($v);
                } elseif (str_starts_with($k, "date2")) {
                    $date2 = $DB->escape($v);
                }
            }
        }

        $fallbackDate = $DB->fieldExists("glpi_plugin_order_orders", "date_mod")
            ? "DATE(o.date_mod)"
            : "CURDATE()";
        $dateExpr = $DB->fieldExists("glpi_plugin_order_orders", "order_date")
            ? "COALESCE(NULLIF(CAST(o.order_date AS CHAR), '0000-00-00'), $fallbackDate)"
            : $fallbackDate;

        $hasAti = $DB->fieldExists("glpi_plugin_order_orders_items", "price_ati");
        $hasTaxfree = $DB->fieldExists("glpi_plugin_order_orders_items", "price_taxfree");
        $priceExpr = ($hasAti && $hasTaxfree)
            ? "IF(COALESCE(i.price_ati, 0) > 0, i.price_ati, COALESCE(i.price_taxfree, 0))"
            : ($hasAti ? "COALESCE(i.price_ati, 0)" : ($hasTaxfree ? "COALESCE(i.price_taxfree, 0)" : "0"));

        $fkCol = $DB->fieldExists("glpi_plugin_order_orders_items", "plugin_order_orders_id")
            ? "plugin_order_orders_id"
            : "orders_id";

        $sql = "SELECT DATE_FORMAT($dateExpr, '%Y-%m') AS mes,
                       ROUND(COALESCE(SUM($priceExpr), 0), 2) AS total
                FROM glpi_plugin_order_orders o
                LEFT JOIN glpi_plugin_order_orders_items i
                       ON i.$fkCol = o.id
                WHERE o.is_deleted = 0
                  AND o.is_template = 0
                  AND $dateExpr BETWEEN '$date1' AND '$date2'
                GROUP BY mes
                ORDER BY mes ASC";

        $rows = [];
        if ($res = $DB->doQuery($sql)) {
            foreach ($res as $row) {
                $rows[$row["mes"]] = (float)$row["total"];
            }
        }

        return [
            "datas" => $rows,
            "unit"  => " MXN",
        ];
    }

    public function reportHbarMensualCantidad($config = []) {
        global $DB;

        $_SESSION['mreporting_selector'][__FUNCTION__] = ['dateinterval'];

        $date1 = date("Y-01-01");
        $date2 = date("Y-12-31");
        foreach ($_REQUEST as $k => $v) {
            if (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                if (str_starts_with($k, "date1")) {
                    $date1 = $DB->escape($v);
                } elseif (str_starts_with($k, "date2")) {
                    $date2 = $DB->escape($v);
                }
            }
        }

        $fallbackDate = $DB->fieldExists("glpi_plugin_order_orders", "date_mod")
            ? "DATE(o.date_mod)"
            : "CURDATE()";
        $dateExpr = $DB->fieldExists("glpi_plugin_order_orders", "order_date")
            ? "COALESCE(NULLIF(CAST(o.order_date AS CHAR), '0000-00-00'), $fallbackDate)"
            : $fallbackDate;

        $sql = "SELECT DATE_FORMAT($dateExpr, '%Y-%m') AS mes,
                       COUNT(DISTINCT o.id) AS total
                FROM glpi_plugin_order_orders o
                WHERE o.is_deleted = 0
                  AND o.is_template = 0
                  AND $dateExpr BETWEEN '$date1' AND '$date2'
                GROUP BY mes
                ORDER BY mes ASC";

        $rows = [];
        if ($res = $DB->doQuery($sql)) {
            foreach ($res as $row) {
                $rows[$row["mes"]] = (int)$row["total"];
            }
        }

        return [
            "datas" => $rows,
            "unit"  => " Órdenes",
        ];
    }

    public function reportHbarProductosVendidosSolicitante($config = []) {
        global $DB;

        $_SESSION['mreporting_selector'][__FUNCTION__] = ['dateinterval'];

        $date1 = date("Y-01-01");
        $date2 = date("Y-12-31");
        foreach ($_REQUEST as $k => $v) {
            if (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                if (str_starts_with($k, "date1")) {
                    $date1 = $DB->escape($v);
                } elseif (str_starts_with($k, "date2")) {
                    $date2 = $DB->escape($v);
                }
            }
        }

        $fallbackDate = $DB->fieldExists("glpi_plugin_order_orders", "date_mod")
            ? "DATE(o.date_mod)"
            : "CURDATE()";
        $dateExpr = $DB->fieldExists("glpi_plugin_order_orders", "order_date")
            ? "COALESCE(NULLIF(CAST(o.order_date AS CHAR), '0000-00-00'), $fallbackDate)"
            : $fallbackDate;

        $fkCol = $DB->fieldExists("glpi_plugin_order_orders_items", "plugin_order_orders_id")
            ? "plugin_order_orders_id"
            : "orders_id";

        $hasAti = $DB->fieldExists("glpi_plugin_order_orders_items", "price_ati");
        $hasTaxfree = $DB->fieldExists("glpi_plugin_order_orders_items", "price_taxfree");
        $unitPriceExpr = ($hasAti && $hasTaxfree)
            ? "IF(COALESCE(i.price_ati, 0) > 0, i.price_ati, COALESCE(i.price_taxfree, 0))"
            : ($hasAti ? "COALESCE(i.price_ati, 0)" : ($hasTaxfree ? "COALESCE(i.price_taxfree, 0)" : "0"));

        $hasRefTable = $DB->tableExists("glpi_plugin_order_references");
        $hasRefFk = $DB->fieldExists("glpi_plugin_order_orders_items", "plugin_order_references_id");

        $joinRef = "";
        $joinMan = "";
        $prodParts = [];
        $typeParts = [];
        $manExpr = "'S/M'";

        if ($hasRefTable && $hasRefFk) {
            $joinRef = "LEFT JOIN glpi_plugin_order_references r ON r.id = i.plugin_order_references_id";
            if ($DB->fieldExists("glpi_plugin_order_references", "name")) {
                $prodParts[] = "NULLIF(r.name, '')";
            }
            if ($DB->fieldExists("glpi_plugin_order_references", "itemtype")) {
                $typeParts[] = "NULLIF(r.itemtype, '')";
            }
            if ($DB->tableExists("glpi_manufacturers") && $DB->fieldExists("glpi_plugin_order_references", "manufacturers_id")) {
                $joinMan = "LEFT JOIN glpi_manufacturers m ON m.id = r.manufacturers_id";
                $manExpr = "COALESCE(NULLIF(m.name, ''), 'S/M')";
            }
        }

        if ($DB->fieldExists("glpi_plugin_order_orders_items", "name")) {
            $prodParts[] = "NULLIF(i.name, '')";
        }
        if ($DB->fieldExists("glpi_plugin_order_orders_items", "reference")) {
            $prodParts[] = "NULLIF(i.reference, '')";
        }
        if ($DB->fieldExists("glpi_plugin_order_orders_items", "itemtype")) {
            $typeParts[] = "NULLIF(i.itemtype, '')";
        }

        $prodParts[] = "'Producto sin nombre'";
        $typeParts[] = "'General'";
        $prodExpr = "COALESCE(" . implode(", ", $prodParts) . ")";
        $typeExpr = "COALESCE(" . implode(", ", $typeParts) . ")";

        $userCols = [];
        if ($DB->tableExists("glpi_plugin_purchaserequest_purchaserequests")
            && $DB->fieldExists("glpi_plugin_purchaserequest_purchaserequests", "plugin_order_orders_id")
            && $DB->fieldExists("glpi_plugin_purchaserequest_purchaserequests", "users_id")) {
            $userCols[] = "(SELECT NULLIF(pr.users_id, 0) FROM glpi_plugin_purchaserequest_purchaserequests pr WHERE pr.plugin_order_orders_id = o.id AND pr.is_deleted = 0 AND pr.users_id > 0 ORDER BY pr.id ASC LIMIT 1)";
        }
        foreach (["users_id", "users_id_delivery", "users_id_tech"] as $uCol) {
            if ($DB->fieldExists("glpi_plugin_order_orders", $uCol)) {
                $userCols[] = "NULLIF(o.$uCol, 0)";
            }
        }
        if (!empty($userCols)) {
            $userFkExpr = count($userCols) > 1 ? "COALESCE(" . implode(", ", $userCols) . ")" : $userCols[0];
            $joinUser = "LEFT JOIN glpi_users u ON u.id = $userFkExpr";
            $userExpr = "COALESCE(NULLIF(TRIM(CONCAT_WS(' ', NULLIF(u.firstname, ''), NULLIF(u.realname, ''))), ''), NULLIF(u.name, ''), 'Sin solicitante')";
        } else {
            $joinUser = "";
            $userExpr = "'Sin solicitante'";
        }

        $orderParts = [];
        if ($DB->fieldExists("glpi_plugin_order_orders", "num_order")) {
            $orderParts[] = "NULLIF(o.num_order, '')";
        }
        if ($DB->fieldExists("glpi_plugin_order_orders", "name")) {
            $orderParts[] = "NULLIF(o.name, '')";
        }
        $orderParts[] = "CONCAT('OC-', o.id)";
        $orderRefExpr = "COALESCE(" . implode(", ", $orderParts) . ")";

        $sql = "SELECT $prodExpr AS producto,
                       $manExpr AS marca,
                       $typeExpr AS tipo_item,
                       ROUND($unitPriceExpr, 2) AS precio_unit,
                       $userExpr AS solicitante,
                       $orderRefExpr AS orden_ref,
                       COUNT(i.id) AS cantidad,
                       ROUND(COALESCE(SUM($unitPriceExpr), 0), 2) AS total
                FROM glpi_plugin_order_orders o
                INNER JOIN glpi_plugin_order_orders_items i
                        ON i.$fkCol = o.id
                $joinRef
                $joinMan
                $joinUser
                WHERE o.is_deleted = 0
                  AND o.is_template = 0
                  AND $dateExpr BETWEEN '$date1' AND '$date2'
                GROUP BY producto, marca, tipo_item, precio_unit, solicitante, orden_ref
                ORDER BY total DESC, producto ASC";

        $rows = [];
        if ($res = $DB->doQuery($sql)) {
            foreach ($res as $row) {
                $pu = number_format((float)$row["precio_unit"], 2, ".", ",");
                $label = sprintf(
                    "%s (%s - %s)\nP.U.: $%s x%d | Ord: %s\nSolicitó: %s",
                    $row["producto"],
                    $row["marca"],
                    $row["tipo_item"],
                    $pu,
                    (int)$row["cantidad"],
                    $row["orden_ref"],
                    $row["solicitante"]
                );
                $rows[$label] = ($rows[$label] ?? 0.0) + (float)$row["total"];
            }
        }

        return [
            "datas" => $rows,
            "unit"  => " MXN",
        ];
    }
}
