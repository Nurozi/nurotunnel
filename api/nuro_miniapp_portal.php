<?php

function nmpReply(array $data): void
{
    echo json_encode(['status' => true, 'obj' => $data], JSON_INVALID_UTF8_SUBSTITUTE);
}

function nmpFail(string $message, int $status): void
{
    http_response_code($status);
    echo json_encode(['status' => false, 'msg' => $message]);
}

function nmpDashboard(array $user): void
{
    global $pdo, $usernamebot, $setting;
    $uid = $user['id'];
    $statuses = nuroReferralPaidStatuses();
    $count = $pdo->prepare("SELECT COUNT(*) total, COALESCE(SUM(Status IN ('active', 'sendedwarn')),0) active
        FROM invoice WHERE id_user=? AND Status IN ($statuses)");
    $count->execute([$uid]);
    $recent = $pdo->prepare("SELECT username, name_product AS name, Service_location AS location, Status AS status
        FROM invoice WHERE id_user=? AND Status IN ($statuses) ORDER BY time_sell DESC LIMIT 3");
    $recent->execute([$uid]);
    $bot = (string) ($usernamebot ?? '');
    $bot = preg_match('/^@?([A-Za-z0-9_]{5,32})$/D', $bot, $botName) ? $botName[1] : '';
    $expiry = (int) ($user['expire'] ?? 0);
    $activePartner = in_array($user['agent'], ['n','n2'], true) && $expiry > time();
    nmpReply([
        'balance' => (int) $user['Balance'],
        'username' => (string) $user['username'],
        'agent' => (string) $user['agent'],
        'partner_expiry' => $activePartner ? $expiry : null,
        'trial_available' => (int) $user['limit_usertest'] > 0 && check_active_btn($setting['keyboardmain'], 'text_usertest'),
        'invites_enabled' => check_active_btn($setting['keyboardmain'], 'text_affiliates'),
        'bot' => $bot,
        'invite_link' => $bot !== '' ? 'https://t.me/'.$bot.'?start='.$uid : null,
        'counts' => $count->fetch(PDO::FETCH_ASSOC),
        'recent' => $recent->fetchAll(PDO::FETCH_ASSOC),
    ]);
}

function nmpActivity(array $data, bool $referral): void
{
    global $pdo, $textbotlang;
    $uid = $data['user_id'];
    $where = 'user_id = ?';
    $parameters = [$uid];
    if ($referral) {
        $where .= " AND direction = 'credit' AND source IN ('affiliate_signup_gift','membership_referral_gift',
            'membership_join_gift','affiliate_commission_bot','affiliate_first_purchase','affiliate_purchase')";
    } elseif (in_array($data['q'], ['credit','debit'], true)) {
        $where .= ' AND direction = ?';
        $parameters[] = $data['q'];
    }
    $page = min(100000, (int) $data['page']);
    $offset = ($page - 1) * 15;
    $list = $pdo->prepare("SELECT direction,amount,balance_after,source,reference,created_at
        FROM nuro_wallet_ledger WHERE $where ORDER BY id DESC LIMIT 16 OFFSET $offset");
    $list->execute($parameters);
    $entries = $list->fetchAll(PDO::FETCH_ASSOC);
    $result = ['items' => array_slice($entries, 0, 15), 'more' => count($entries) > 15];
    if ($referral) {
        $sum = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM nuro_wallet_ledger WHERE $where");
        $sum->execute($parameters);
        $invites = $pdo->prepare('SELECT COUNT(*) FROM user WHERE affiliates = ?');
        $invites->execute([$uid]);
        $statuses = nuroReferralPaidStatuses();
        $orders = $pdo->prepare("SELECT COUNT(*) FROM invoice
            WHERE Status IN ($statuses) AND refral = ? AND name_product <> ? AND price_product > 0");
        $orders->execute([$uid, $textbotlang['common']['labels']['testServiceName']]);
        $result += ['rewards' => (int)$sum->fetchColumn(), 'invites' => (int)$invites->fetchColumn(),
            'purchases' => (int)$orders->fetchColumn()];
    }
    nmpReply($result);
}

function nmpBotMenu(array $data, array $user): void
{
    global $pdo, $setting, $textbotlang;
    $section = $data['section'] ?? '';
    $routes = [
        'fund' => ['👛 شارژ کیف پول', 'Add_Balance'],
        'trial' => ['⚡ سرویس آزمایشی', 'usertestbtn'],
        'partner' => ['🤝 پنل نمایندگی', in_array($user['agent'], ['n','n2'], true) ? 'na3_dash' : 'requestagent'],
        'partner_renew' => ['🔄 تمدید نمایندگی', 'na3_renew'],
        'upgrade' => ['💎 درخواست ارتقا', 'na3_upgrade'],
        'invite' => ['🧧 دعوت دوستان', 'affiliatesbtn'],
        'wheel' => ['🎡 گردونه شانس', 'wheel_luck'],
        'help' => ['📘 راهنمای اتصال', 'helpbtns'],
        'support' => ['💬 پشتیبانی', 'nsp_support'],
        'pricing' => ['📋 تعرفه‌ها', 'Tariff_list'],
        'renew' => ['🔄 انتخاب سرویس برای تمدید', 'extendbtn'],
    ];
    if (in_array($section, ['service_renew', 'service_extra', 'service_time'], true)) {
        $username = $data['username'] ?? null;
        if (!is_string($username) || $username === '' || strlen($username) > 150) {
            nmpFail('سرویس معتبر نیست.', 400);
            return;
        }
        $statuses = nuroReferralPaidStatuses();
        $query = $pdo->prepare("SELECT * FROM invoice WHERE id_user=? AND username=? AND Status IN ($statuses) LIMIT 1");
        $query->execute([$user['id'], $username]);
        $invoice = $query->fetch(PDO::FETCH_ASSOC);
        $id = (string) ($invoice['id_invoice'] ?? '');
        require_once __DIR__.'/../nuro_renew_v1.php';
        if (!preg_match('/^\w{1,48}$/D', $id) || !nrrEligible($invoice, $user['id'], $textbotlang)) {
            nmpFail('این سرویس برای تمدید یا خرید افزونه در دسترس نیست.', 404);
            return;
        }
        [$label, $callback] = match ($section) {
            'service_renew' => ['🔄 تمدید سرویس', 'extend_'.$id],
            'service_extra' => ['📦 خرید حجم اضافه', 'Extra_volume_'.$id],
            'service_time' => ['⏳ خرید زمان اضافه', 'Extra_time_'.$id],
        };
    } elseif (is_string($section) && isset($routes[$section])) {
        if (($section === 'upgrade' && $user['agent'] !== 'n')
            || ($section === 'trial' && !check_active_btn($setting['keyboardmain'], 'text_usertest'))
            || ($section === 'invite' && !check_active_btn($setting['keyboardmain'], 'text_affiliates'))) {
            nmpFail('این گزینه برای حساب شما در دسترس نیست.', 403);
            return;
        }
        [$label, $callback] = $routes[$section];
    } else {
        nmpFail('مسیر ربات معتبر نیست.', 400);
        return;
    }
    $markup = json_encode(['inline_keyboard' => [
        [['text' => $label, 'callback_data' => $callback]],
        [['text' => '🏠 منوی اصلی', 'callback_data' => 'backuser']],
    ]], JSON_THROW_ON_ERROR);
    $result = sendmessage($user['id'], 'برای ادامه، گزینهٔ زیر را انتخاب کنید.', $markup, 'HTML');
    if (empty($result['ok'])) {
        nmpFail('ارسال به ربات انجام نشد. دوباره تلاش کنید.', 502);
        return;
    }
    nmpReply(['sent' => true]);
}
