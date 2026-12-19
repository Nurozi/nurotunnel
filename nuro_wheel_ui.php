<?php
// NURO 11C.1 — persistent single-message wheel UI helpers.
function nw7UiGet(PDO $pdo, string $uid): int {
    $q=$pdo->prepare('SELECT message_id FROM nuro_wheel_ui WHERE user_id=? LIMIT 1');
    $q->execute([$uid]); return max(0,(int)$q->fetchColumn());
}
function nw7UiSave(PDO $pdo, string $uid, string $chat, int $mid): void {
    if ($mid<=0) return;
    $q=$pdo->prepare('INSERT INTO nuro_wheel_ui(user_id,chat_id,message_id,updated_at) VALUES(?,?,?,CURRENT_TIMESTAMP) ON DUPLICATE KEY UPDATE chat_id=VALUES(chat_id),message_id=VALUES(message_id),updated_at=CURRENT_TIMESTAMP');
    $q->execute([$uid,$chat,$mid]);
}
function nw7UiRender(PDO $pdo, string $uid, string $chat, string $body, $markup, string $parseMode='HTML', int $preferredMid=0, bool $openFresh=false): int {
    $body = nuroUiDirectText((string)$body);
    $previousMid = $openFresh ? nw7UiGet($pdo, $uid) : 0;
    $mid = $openFresh ? 0 : ($preferredMid > 0 ? $preferredMid : nw7UiGet($pdo, $uid));
    if ($mid>0) {
        $edited=Editmessagetext($chat,$mid,$body,$markup,$parseMode);
        $why=strtolower((string)($edited['description']??''));
        if (!empty($edited['ok']) || str_contains($why,'message is not modified')) { nw7UiSave($pdo,$uid,$chat,$mid); return $mid; }
        // Do not clone a menu on connection errors, throttling or a repeated refresh.
        if (!str_contains($why,'message to edit not found') && !str_contains($why,"message can't be edited")
            && !str_contains($why,'message_id_invalid') && !str_contains($why,'no text in the message')) return 0;
    }
    $sent=sendmessage($chat,$body,$markup,$parseMode);
    $newMid=(int)($sent['result']['message_id'] ?? 0);
    if ($newMid > 0) {
        nw7UiSave($pdo, $uid, $chat, $newMid);
        if ($previousMid > 0 && $previousMid !== $newMid) {
            telegram('editMessageReplyMarkup', [
                'chat_id' => $chat, 'message_id' => $previousMid,
                'reply_markup' => '{"inline_keyboard":[]}',
            ]);
        }
    }
    return $newMid;
}

function nw8Version(PDO $pdo,$uid): string {
    $q=$pdo->prepare('SELECT COALESCE(MAX(id),0) FROM wheel_list WHERE id_user=?');
    $q->execute([$uid]);
    return (string)$q->fetchColumn();
}
function nw8Wait($last,int $hours,int $now): int {
    return $last===false ? 0 : max(0,(int)$last+3600*$hours-$now);
}
function nw8Close(PDO $pdo,$uid,$mid): void {
    $q=$pdo->prepare('DELETE FROM nuro_wheel_ui WHERE user_id=? AND message_id=?');
    $q->execute([$uid,$mid]);
}
