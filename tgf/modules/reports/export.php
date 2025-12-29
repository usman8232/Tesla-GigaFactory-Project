<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
requireAnyRole(['admin', 'manager']);

$type = isset($_GET['type']) ? cleanInput((string)$_GET['type']) : '';
$start = isset($_GET['start']) ? cleanInput((string)$_GET['start']) : date('Y-m-d', strtotime('-30 days'));
$end = isset($_GET['end']) ? cleanInput((string)$_GET['end']) : date('Y-m-d');

function outputCsv(string $filename, array $header, array $rows): void {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $out = fopen('php://output', 'w');
    fputcsv($out, $header);
    foreach ($rows as $r) {
        fputcsv($out, $r);
    }
    fclose($out);
    exit();
}

try {
    if ($type === 'orders') {
        $stmt = $conn->prepare("SELECT po.order_number, p.name AS product, po.quantity_ordered, po.status, po.priority, po.due_date, po.created_at
                              FROM production_orders po
                              JOIN products p ON p.id = po.product_id
                              WHERE po.created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
                              ORDER BY po.id DESC");
        $stmt->execute([$start, $end]);
        $rows = [];
        foreach ($stmt->fetchAll() as $r) {
            $rows[] = [$r['order_number'], $r['product'], $r['quantity_ordered'], $r['status'], $r['priority'], $r['due_date'], $r['created_at']];
        }
        outputCsv('orders_' . $start . '_to_' . $end . '.csv', ['order_number','product','quantity','status','priority','due_date','created_at'], $rows);
    }

    if ($type === 'low_stock') {
        $stmt = $conn->query("SELECT item_code, name, category, current_stock, minimum_stock, supplier FROM inventory WHERE current_stock <= minimum_stock ORDER BY (minimum_stock-current_stock) DESC");
        $rows = [];
        foreach ($stmt->fetchAll() as $r) {
            $rows[] = [$r['item_code'], $r['name'], $r['category'], $r['current_stock'], $r['minimum_stock'], $r['supplier']];
        }
        outputCsv('low_stock.csv', ['item_code','name','category','current_stock','minimum_stock','supplier'], $rows);
    }

    if ($type === 'quality') {
        $stmt = $conn->prepare("SELECT po.order_number, qc.check_date, qc.status, qc.defects_found, qc.notes
                              FROM quality_checks qc
                              JOIN production_orders po ON po.id = qc.production_order_id
                              WHERE qc.check_date BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
                              ORDER BY qc.id DESC");
        $stmt->execute([$start, $end]);
        $rows = [];
        foreach ($stmt->fetchAll() as $r) {
            $rows[] = [$r['order_number'], $r['check_date'], $r['status'], $r['defects_found'], $r['notes']];
        }
        outputCsv('quality_' . $start . '_to_' . $end . '.csv', ['order_number','check_date','status','defects_found','notes'], $rows);
    }

    http_response_code(400);
    echo 'Invalid export type.';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Export failed.';
}
