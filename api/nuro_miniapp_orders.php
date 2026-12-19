<?php

function nmpValidOrderId(mixed $id): bool
{
    return is_string($id) && preg_match('/^[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}$/D', $id) === 1;
}

function nmpFindOrder(PDO $pdo, string $userId, string $id): ?array
{
    $stmt = $pdo->prepare('SELECT request_id, state, invoice_id, service_username FROM nuro_miniapp_orders WHERE user_id = ? AND request_id = ?');
    $stmt->execute([$userId, $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function nmpOrderStatus(array $data): void
{
    global $pdo;
    $id = $data['purchase_id'] ?? null;
    if (!nmpValidOrderId($id)) {
        nmpFail('شناسهٔ سفارش معتبر نیست.', 400);
        return;
    }
    $order = nmpFindOrder($pdo, (string) $data['user_id'], $id);
    if ($order === null) {
        nmpFail('سفارش پیدا نشد.', 404);
        return;
    }
    nmpReply($order);
}

function nmpSetOrderState(PDO $pdo, string $userId, string $id, string $state, ?string $invoice = null, ?string $username = null): void
{
    $stmt = $pdo->prepare('UPDATE nuro_miniapp_orders SET state = ?, invoice_id = ?, service_username = ? WHERE user_id = ? AND request_id = ?');
    $stmt->execute([$state, $invoice, $username, $userId, $id]);
}

function nmpTrackedPurchase(array $data, string $method): void
{
    global $pdo;
    if ($method !== 'POST') {
        nmpFail('روش درخواست معتبر نیست.', 405);
        return;
    }
    $id = $data['purchase_id'] ?? null;
    if (!nmpValidOrderId($id)) {
        nmpFail('شناسهٔ سفارش معتبر نیست.', 400);
        return;
    }
    $userId = (string) $data['user_id'];
    // A previous PHP process may have stopped before reaching payment.
    $abandoned = $pdo->prepare("UPDATE nuro_miniapp_orders SET state = 'failed' WHERE user_id = ? AND state = 'checking'");
    $abandoned->execute([$userId]);
    $order = nmpFindOrder($pdo, $userId, $id);
    if ($order !== null) {
        nmpReply($order);
        return;
    }
    // The mini-app endpoint already holds the per-user purchase lock.
    $pending = $pdo->prepare("SELECT request_id, state, invoice_id, service_username FROM nuro_miniapp_orders WHERE user_id = ? AND state IN ('checking', 'processing') LIMIT 1");
    $pending->execute([$userId]);
    if ($previous = $pending->fetch(PDO::FETCH_ASSOC)) {
        nmpReply($previous);
        return;
    }
    $stmt = $pdo->prepare("INSERT INTO nuro_miniapp_orders (user_id, request_id, state) VALUES (?, ?, 'checking')");
    $stmt->execute([$userId, $id]);

    ob_start();
    try {
        mini_purchase($data, 'POST');
    } finally {
        $body = ob_get_clean();
        // Validation is complete before the purchase can move into processing.
        $stmt = $pdo->prepare("UPDATE nuro_miniapp_orders SET state = 'failed' WHERE user_id = ? AND request_id = ? AND state = 'checking'");
        $stmt->execute([$userId, $id]);
    }
    $order = nmpFindOrder($pdo, $userId, $id);
    if ($order['state'] !== 'failed') {
        http_response_code(200);
        nmpReply($order);
        return;
    }
    echo $body;
}
