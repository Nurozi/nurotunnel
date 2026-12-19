#!/usr/bin/env php
<?php
declare(strict_types=1);
chdir('/srv/rivex');
require_once __DIR__ . '/../function.php';
global $pdo;
if (!isset($pdo) || !$pdo instanceof PDO) {
    fwrite(STDERR, "ERROR: database connection unavailable\\n");
    exit(2);
}
echo "NURO PAYMENT FULFILLMENT AUDIT\\n";
echo "READ ONLY: this command never retries or refunds payments.\\n\\n";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'nuro_payment_fulfillment'");
    if ($stmt->fetchColumn()) {
        $rows = $pdo->query("SELECT order_id, status, attempts, last_error, started_at
            FROM nuro_payment_fulfillment
            WHERE status IN ('queued', 'failed', 'processing', 'review')
            ORDER BY updated_at DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
        echo "TRACKED_FAILED_OR_PROCESSING=" . count($rows) . "\\n";
        foreach ($rows as $r) {
            echo "ORDER={$r['order_id']} STATUS={$r['status']} ATTEMPTS={$r['attempts']} STARTED={$r['started_at']}\\n";
            if (!empty($r['last_error'])) echo "ERROR=" . preg_replace('/\\s+/', ' ', (string)$r['last_error']) . "\\n";
        }
    } else {
        echo "TRACKING_TABLE_NOT_CREATED_YET (created on next payment fulfillment)\\n";
    }
    $pending = $pdo->query("SELECT pr.id_order, pr.id_user, pr.Payment_Method,
            CASE
              WHEN i.id_invoice IS NOT NULL THEN CONCAT('invoice:', COALESCE(i.Status, 'NULL'))
              WHEN s.id IS NOT NULL THEN CONCAT('service:', COALESCE(s.status, 'NULL'))
              ELSE 'no-linked-order'
            END AS linked_state
        FROM payment_report pr
        LEFT JOIN invoice i ON i.id_payment = pr.id_order
        LEFT JOIN service_other s ON s.id_payment = pr.id_order
        WHERE pr.payment_Status = 'paid'
          AND (
            (i.id_invoice IS NOT NULL AND LOWER(COALESCE(i.Status, '')) NOT IN ('active'))
            OR
            (s.id IS NOT NULL AND LOWER(COALESCE(s.status, '')) NOT IN ('paid', 'failed'))
          )
        ORDER BY pr.id_order DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
    echo "\\nPAID_ORDERS_WITH_NONFINAL_LINKED_ORDER=" . count($pending) . "\\n";
    foreach ($pending as $r) {
        echo "ORDER={$r['id_order']} USER={$r['id_user']} METHOD={$r['Payment_Method']} STATE={$r['linked_state']}\\n";
    }
    echo "\\nAUDIT_ONLY=YES\\n";
    echo "Check each order and wallet ledger before any manual replay.\\n";
} catch (Throwable $e) {
    fwrite(STDERR, "AUDIT_ERROR=" . $e->getMessage() . "\\n");
    exit(1);
}
