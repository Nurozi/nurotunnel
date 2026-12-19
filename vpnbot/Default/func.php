<?php
function readJsonFileIfExists($path, $default = [])
{
    if (!is_file($path)) {
        return $default;
    }

    $content = file_get_contents($path);
    if ($content === false || $content === '') {
        return $default;
    }

    $decoded = json_decode($content, true);
    return is_array($decoded) ? $decoded : $default;
}

/**
 * Confirm a VPNBot manual payment through the shared SQL wallet.
 * The payment status and wallet ledger entry are committed atomically.
 * The deterministic ledger key prevents duplicate credits on retries.
 */
function DirectPaymentbot($order_id, $image = 'images.jpg')
{
    global $pdo, $Confirm_pay, $from_id, $message_id, $datatextbot;

    if (!isset($pdo) || !$pdo instanceof PDO || !function_exists('addBalance')) {
        error_log('VPNBot payment credit refused: shared SQL wallet is unavailable');
        return false;
    }

    $orderId = (string) $order_id;
    if ($orderId === '' || strlen($orderId) > 80) {
        return false;
    }

    $ownsTransaction = !$pdo->inTransaction();
    try {
        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }

        $stmt = $pdo->prepare('SELECT * FROM payment_report WHERE id_order = ? LIMIT 1 FOR UPDATE');
        $stmt->execute([$orderId]);
        $Payment_report = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$Payment_report || !isset($Payment_report['id_user'], $Payment_report['price'])
            || !is_numeric($Payment_report['price']) || (int)$Payment_report['price'] <= 0) {
            throw new RuntimeException('VPNBot payment order is missing or has an invalid amount');
        }

        if (in_array((string)($Payment_report['payment_Status'] ?? ''), ['paid', 'reject'], true)) {
            if ($ownsTransaction) $pdo->rollBack();
            return false;
        }

        $userStmt = $pdo->prepare('SELECT * FROM user WHERE id = ? LIMIT 1 FOR UPDATE');
        $userStmt->execute([(string)$Payment_report['id_user']]);
        $Balance_id = $userStmt->fetch(PDO::FETCH_ASSOC);
        if (!$Balance_id) {
            throw new RuntimeException('VPNBot payment user was not found in the shared SQL user table');
        }

        $markPaid = $pdo->prepare("UPDATE payment_report SET payment_Status = 'paid'
            WHERE id_order = ? AND payment_Status NOT IN ('paid', 'reject')");
        $markPaid->execute([$orderId]);
        if ($markPaid->rowCount() !== 1) {
            if ($ownsTransaction) $pdo->rollBack();
            return false;
        }

        $credited = addBalance((string)$Payment_report['id_user'], (int)$Payment_report['price'], [
            'source' => 'vpnbot_manual_payment',
            'reference' => $orderId,
            'actor_id' => (string)$from_id,
            'description' => 'VPNBot manual payment approval',
            'event_key' => 'vpnbot:payment:' . substr(hash('sha256', $orderId), 0, 40),
        ]);
        if (!$credited) {
            throw new RuntimeException('VPNBot SQL wallet credit was refused');
        }

        if ($ownsTransaction) {
            $pdo->commit();
        }
        if (function_exists('clearSelectCache')) {
            clearSelectCache('payment_report');
            clearSelectCache('user');
        }

        update("user", "Processing_value", "0", "id", $Balance_id['id']);
        update("user", "Processing_value_one", "0", "id", $Balance_id['id']);
        update("user", "Processing_value_tow", "0", "id", $Balance_id['id']);
        update("user", "Processing_value_four", "0", "id", $Balance_id['id']);

        $format_price_cart = number_format((int)$Payment_report['price']);
        if (($Payment_report['Payment_Method'] ?? '') === "cart to cart"
            || ($Payment_report['Payment_Method'] ?? '') === "arze digital offline") {
            $textconfrom = "⭕️ یک پرداخت جدید انجام شده است
افزایش موجودی.
👤 شناسه کاربر: <code>{$Balance_id['id']}</code>
🛒 کد پیگیری پرداخت: {$orderId}
⚜️ نام کاربری: @{$Balance_id['username']}
💸 مبلغ پرداختی: {$format_price_cart} تومان
✍️ توضیحات : " . ($Payment_report['dec_not_confirmed'] ?? '');
            Editmessagetext($from_id, $message_id, $textconfrom, $Confirm_pay);
        }

        sendmessage($Payment_report['id_user'], "💎 کاربر گرامی مبلغ {$format_price_cart} تومان به کیف پول شما واریز گردید با تشکر از پرداخت شما.

🛒 کد پیگیری شما: {$orderId}", null, 'HTML');
        return true;
    } catch (Throwable $e) {
        if ($ownsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('VPNBot SQL wallet payment failed: ' . $e->getMessage());
        return false;
    }
}

function channel_check($id_channel){
    global $from_id;
        if (isTelegramChatIdEmpty($id_channel)) {
            return [];
        }
        $channel_link = array();
         $response = telegram('getChatMember',[
                'chat_id' => $id_channel,
                'user_id' => $from_id
                ]);
            if($response['ok']){
        if(!in_array($response['result']['status'], ['member', 'creator', 'administrator'])){
                $channel_link[] = $id_channel;
            }
        }
        
        if(count($channel_link) == 0){
            return [];
        }else{
            return $channel_link;
        }
}
