<?php
chdir(__DIR__);
date_default_timezone_set('Asia/Tehran');
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../botapi.php';
require_once __DIR__ . '/../panels.php';
require_once __DIR__ . '/../function.php';

$ManagePanel = new ManagePanel();
$textbotlang = languagechange();
$stmt = $pdo->prepare("SELECT * FROM invoice WHERE status != 'disabled' AND name_product = :mp1 ORDER BY RAND() LIMIT 15");
$stmt->execute([':mp1' => $textbotlang['common']['labels']['testServiceName']]);
$disable = $pdo->prepare("UPDATE invoice SET Status='disabled'
    WHERE id_invoice=? AND Service_location=? AND username=? AND Status!='disabled'");
while ($invoice = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $location = $invoice['Service_location'];
    $username = $invoice['username'];
    $service = $ManagePanel->DataUser($location, $username);
    if (!in_array($service['status'] ?? null, ['expired', 'limited'], true)) {
        continue;
    }
    $removal = $ManagePanel->RemoveUser($location, $username);
    if (strtolower((string)($removal['status'] ?? '')) !== 'successful') {
        error_log('mirza cron: test service panel removal failed');
        continue;
    }
    $disable->execute([$invoice['id_invoice'], $location, $username]);
    if ($disable->rowCount() !== 1) continue;

    clearSelectCache('invoice');
    $user = select('user', '*', 'id', $invoice['id_user'], 'select');
    if ((int)($user['status_cron'] ?? 0) === 0) continue;
    $keyboard = json_encode(['inline_keyboard' => [[
        ['text' => $textbotlang['keyboard']['buyService'], 'callback_data' => 'buy'],
    ]]]);
    $message = str_replace('{username}', htmlspecialchars($username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), $textbotlang['textbot']['testExpired']);
    sendmessage($invoice['id_user'], $message, $keyboard, 'HTML');
}
