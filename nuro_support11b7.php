<?php
// NURO 0.9.0-beta.11B.7 — safe exits from support/ticket conversation states.
// This router deliberately runs before 11B.2–11B.5 so navigation commands
// cannot be consumed as ticket text or ticket replies.
function ns117_is_support_state($step){
    return in_array((string)$step, [
        'nuro_ticket_priority', 'nuro_ticket_first', 'ns113_reply',
        'gettextticket', 'getextsupport', 'getextuserfors'
    ], true);
}
function ns117_reset_state($pdo,$id,&$user){
    $q=$pdo->prepare("UPDATE user SET step='home', Processing_value='0' WHERE id=?");
    $q->execute([(string)$id]);
    if(function_exists('clearSelectCache')) clearSelectCache('user');
    $user['step']='home';
    $user['Processing_value']='0';
}

function ns117_is_main_menu_action($text, $cb){
    global $keyboard;

    $markup = $keyboard ?? null;

    if (is_string($markup)) {
        $markup = json_decode($markup, true);
    }

    if (!is_array($markup)) return false;

    $text = trim((string)$text);
    $cb = trim((string)$cb);

    foreach (['inline_keyboard', 'keyboard'] as $type) {
        if (empty($markup[$type]) || !is_array($markup[$type])) continue;

        foreach ($markup[$type] as $row) {
            if (!is_array($row)) continue;

            foreach ($row as $button) {
                if (!is_array($button)) continue;

                $buttonText = trim((string)($button['text'] ?? ''));
                $buttonCb = trim((string)($button['callback_data'] ?? ''));

                if ($cb !== '' && $buttonCb !== '' && $cb === $buttonCb) {
                    return true;
                }

                if ($text !== '' && $buttonText !== '' && $text === $buttonText) {
                    return true;
                }

                if (
                    $text !== '' &&
                    $buttonText !== '' &&
                    function_exists('nuroPlainIcons') &&
                    nuroPlainIcons($text) === nuroPlainIcons($buttonText)
                ) {
                    return true;
                }
            }
        }
    }

    return false;
}

function ns117_escape($pdo,$id,$chat,&$user,&$text,&$cb){
    if($chat!=='private' || !ns117_is_support_state($user['step']??'')) return false;

    $text=(string)$text;
    $cb=(string)$cb;
    $start=($cb==='start') || (bool)preg_match('/^\/start(?:@\w+)?(?:\s+.*)?$/i',trim($text));
    $cancel=(bool)preg_match('/^\/cancel(?:@\w+)?$/i',trim($text));
    $back=($cb==='backuser');
    $support=($cb==='supportbtns'||$cb==='support'||$text==='/support');

    // Also recognize the localized reply-keyboard labels without hard-coding Persian.
    global $textbotlang;
    $supportLabel=(string)($textbotlang['textbot']['support']??'');
    $backLabel=(string)($textbotlang['users']['backbtn']??'');
    if($supportLabel!=='' && (trim($text)===$supportLabel || (function_exists('nuroPlainIcons') && nuroPlainIcons(trim($text))===nuroPlainIcons(trim($supportLabel))))) $support=true;
    if($backLabel!=='' && trim($text)===$backLabel) $back=true;

    // Allow every real main-menu button to escape support states.
    $mainMenuAction = ns117_is_main_menu_action($text, $cb);

    if(!$start && !$cancel && !$back && !$support && !$mainMenuAction) return false;

    ns117_reset_state($pdo,$id,$user);

    if($cancel){
        sendmessage($id,'ثبت یا پاسخ درخواست لغو شد؛ هیچ پیام جدیدی به تیکت اضافه نشد.',$GLOBALS['keyboard']??null,'HTML');
        return true;
    }

    // Let the existing, established main-menu/support handlers process navigation.
    // Normalize /start@bot so the legacy start branch recognizes it.
    if($start) $text='/start';
    return false;
}
