<?php
chdir(__DIR__);
ini_set('error_log', 'error_log');
date_default_timezone_set('Asia/Tehran');
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../botapi.php';
require_once __DIR__ . '/../function.php';
require_once __DIR__.'/../nuro_agent3b.php';

// The database session releases this lock when the cron process ends.
if ((int)(na3_one("SELECT GET_LOCK('nuro_partner_expiry_cron',0) AS ok")['ok'] ?? 0) !== 1) exit;
$now = time();
$cutoff = $now + NX_REMINDER_WINDOW;
$stmt = $pdo->prepare("SELECT id, lang, agent, expire, username FROM user
    WHERE agent IN ('n','n2') AND (expire IS NULL OR CAST(expire AS UNSIGNED)<=?)");
$stmt->execute([$cutoff]);
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $member) {
    $id = $member['id'];
    $expiry = (int) $member['expire'];
    try {
        if ($expiry === 0 || $expiry <= $now) {
            $fresh = nxSyncMembership($member);
            if ($expiry > 0 && $fresh['agent'] === 'f') {
                $lang = languagechange(null, (string)($member['lang'] ?? 'fa'));
                $body = $lang['users']['agent']['expiredNotice'] ?? 'اعتبار نمایندگی پایان یافت.';
                sendmessage($id,$body,na3_markup([[na3_btn('🔄 فعال‌سازی دوباره','na3_renew')]]),'HTML');
                $channel = config_get('setting','Channel_Report');
                if ($channel) {
                    telegram('sendMessage',[
                        'chat_id'=>$channel, 'message_thread_id'=>config_get('topic','otherreport'),
                        'text'=>sprintf($lang['Admin']['reportgroup']['agentExpiredGroupChanged'],$id,na3_h($member['username'])),
                        'parse_mode'=>'HTML',
                    ]);
                }
            }
            continue;
        }
        $key = $expiry.':2';
        $prior = na3_one("SELECT value FROM config WHERE scope='nuro_partner_reminder' AND name=?",[(string)$id]);
        if (in_array($prior['value'] ?? null, [$key, $expiry.':3', $expiry.':1'], true)) continue;

        // A renewal during this cron run can invalidate the reminder.
        $fresh = na3_one("SELECT agent, expire FROM user WHERE id=?",[$id]);
        if (!$fresh || $fresh['agent'] !== $member['agent'] || (int)$fresh['expire'] !== $expiry
            || !nxInExpiryWindow($expiry, time(), NX_REMINDER_WINDOW)) continue;
        [$body, $button] = match ($member['lang'] ?? 'fa') {
            'en' => ['⏰ 48 hours or less until your partner membership expires.', '🔄 Renew for 30 days'],
            'ru' => ['⏰ До окончания партнёрской подписки осталось не больше 48 часов.', '🔄 Продлить на 30 дней'],
            'zh' => ['⏰ 代理会员将在48小时内到期。', '🔄 续费30天'],
            default => ['⏰ حداکثر ۴۸ ساعت تا پایان اعتبار نمایندگی باقی مانده.', '🔄 تمدید ۳۰روزه'],
        };
        $res = sendmessage($id, $body, na3_markup([[na3_btn($button, 'na3_renew')]]), 'HTML');
        if (!empty($res['ok']) || (int)($res['error_code'] ?? 0) === 403) {
            na3_query("INSERT INTO config (scope,name,value) VALUES ('nuro_partner_reminder',?,?)
                ON DUPLICATE KEY UPDATE value=VALUES(value)",[(string)$id,$key]);
        }
    } catch (Throwable $e) {
        error_log('Partner membership cron: '.get_class($e));
    }
}
