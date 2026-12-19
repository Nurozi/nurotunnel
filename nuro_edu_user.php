<?php
require_once __DIR__.'/nuro_edu_meta.php';
function neu_fa_text($s){return preg_replace_callback('/<[^>]*>|https?:\/\/[^\s<>]+|(?:(?!https?:\/\/|<).)+/us',function($m){$v=$m[0];if(str_starts_with($v,'<')||str_starts_with($v,'http'))return $v;return strtr($v,['NURO • Desktop'=>'نوروتونل | راهنمای اتصال رایانه','NURO TUNNEL'=>'نوروتونل','NURO • '=>'نوروتونل | ','Desktop'=>'رایانه','Hiddify'=>'هیدیفای','V2Box'=>'وی‌توباکس','Google Play'=>'فروشگاه گوگل','App Store'=>'فروشگاه اپل','Windows'=>'ویندوز','Android'=>'اندروید','macOS'=>'مک','Linux'=>'لینوکس','iOS'=>'آیفون','VPN'=>'وی‌پی‌ان','━━━━━━━━━━━━━━━━'=>'']);},$s)??$s;}
function neu_department_label(string $name): string {
    $labels = [
        'مشاوره خرید و تمدید' => 'خرید و تمدید', 'امور مالی و پرداخت' => 'مالی و پرداخت',
        'نمایندگی و همکاری' => 'همکاری', 'پیشنهاد و گزارش مشکل' => 'پیشنهاد و خطا',
    ];
    $label = nuroPlainIcons($name);
    return $labels[$label] ?? $label;
}

function neu_published_guide_body(array $item): string {
    $revisions = [
        9 => ['79bf72f2bf74d1ccd4b7b53eccd872b66056aa420c8f011abbebf6c6fc7a23b9', <<<'NURO_GUIDE'
۱. وی‌توباکس (V2Box) را از Google Play نصب کنید.
۲. لینک اشتراک را از «سرویس‌های من» کپی کنید.
۳. در V2Box اشتراک را از روی لینک یا حافظهٔ موقت اضافه کنید و فهرست سرورها را به‌روز کنید.
۴. یک سرور انتخاب کنید، اتصال را بزنید و مجوز VPN را تأیید کنید.

اگر وصل نشد، اعتبار و حجم اشتراک را بررسی کنید.
NURO_GUIDE
        ],
        10 => ['f37ca10ee633c34e5bf9063872b89772e8db1b79f0e91334dd360dcde62cc688', <<<'NURO_GUIDE'
۱. استرایسند (Streisand) را از App Store نصب کنید.
۲. لینک اشتراک را از «سرویس‌های من» کپی کنید.
۳. در Streisand یک اشتراک اضافه کنید و لینک را وارد کنید.
۴. یک سرور انتخاب کنید و مجوز VPN را تأیید کنید.

اگر برنامه در فروشگاه منطقهٔ حسابتان نمایش داده نمی‌شود، از پشتیبانی راهنمای برنامهٔ جایگزین بخواهید.
NURO_GUIDE
        ],
        11 => ['08d080efcc4f8670c734689e38c776276decb8949acb263e5c6d30754bc57b88', <<<'NURO_GUIDE'
۱. وی‌توری‌ان (v2rayN) را از صفحهٔ رسمی پروژه دریافت کنید و نسخهٔ سازگار با ویندوزتان را اجرا کنید.
۲. لینک اشتراک را از «سرویس‌های من» کپی کنید.
۳. لینک را در بخش اشتراک‌های v2rayN اضافه کنید و فهرست سرورها را به‌روز کنید.
۴. سرور را انتخاب کنید و «پراکسی سیستم» (System Proxy) را روشن کنید.

برای قطع اتصال، پراکسی سیستم را در v2rayN خاموش کنید.
NURO_GUIDE
        ],
        12 => ['a50fb8f628c874e2cc1e4d30dce923a396aede70583d930c11325aa12c8199ba', <<<'NURO_GUIDE'
۱. نسخهٔ هیدیفای (Hiddify) متناسب با پردازندهٔ مک‌تان را نصب کنید.
۲. لینک اشتراک را از «سرویس‌های من» کپی کنید.
۳. در Hiddify یک پروفایل از روی لینک اضافه کنید و فهرست سرورها را به‌روز کنید.
۴. اتصال را برقرار کنید و اگر macOS مجوز اتصال خواست، آن را تأیید کنید.
NURO_GUIDE
        ],
        13 => ['13860f375e29c0607079c8f71c623d7532412c46c22a4a8a0df991034a3a1a75', <<<'NURO_GUIDE'
اگر اتصال برقرار نمی‌شود، این موارد را به‌ترتیب بررسی کنید.

۱. اعتبار و حجم اشتراک را در «سرویس‌های من» ببینید.
۲. فهرست سرورها و نسخهٔ برنامه را به‌روز کنید.
۳. تاریخ و ساعت دستگاه را روی حالت خودکار بگذارید.
۴. VPNهای دیگر را قطع کنید و روی یک شبکهٔ دیگر امتحان کنید.

اگر مشکل ادامه داشت، نام برنامه، نوع دستگاه و تصویر خطا را برای پشتیبانی بفرستید. لینک خصوصی اشتراک را از تصویر خطا حذف کنید.
NURO_GUIDE
        ],
        14 => ['2751eeddd83ecef9ac76f7d0f2921150dcfce97b56343526cea42c18e96ac80a', <<<'NURO_GUIDE'
لینک اشتراک مثل رمز عبور است. آن را در گروه‌ها، کانال‌ها یا تصویر عمومی به اشتراک نگذارید.

برنامهٔ اتصال را از فروشگاه رسمی یا صفحهٔ رسمی پروژه دریافت کنید.

اگر لینک را ناخواسته منتشر کردید، برای بررسی امکان تغییر آن با پشتیبانی تماس بگیرید.
NURO_GUIDE
        ],
        15 => ['b615c7b691521c62d84c284861767f1628eb87a058614c052d7497c6cf147d5c', <<<'NURO_GUIDE'
۱. نام پلن و مبلغ پیش‌فاکتور را بررسی کنید.
۲. روش پرداخت را از داخل ربات انتخاب کنید.
۳. پس از پرداخت، وضعیت سفارش را در ربات بررسی کنید.

اگر مبلغ کم شد و سفارش ثبت نشد، شناسه و زمان تراکنش را از مسیر «پشتیبانی ← مالی و پرداخت» بفرستید. رمز کارت و رمز یک‌بارمصرف را ارسال نکنید.
NURO_GUIDE
        ],
        16 => ['56ba0a19998aa064c510064f4f7ed4712cf5e4284876d91e87e3acc7c7fb1fe8', <<<'NURO_GUIDE'
۱. در «سرویس‌های من»، اشتراک موردنظر را باز کنید.
۲. زمان اعتبار و حجم باقی‌مانده را بررسی کنید.
۳. اگر گزینهٔ تمدید یا خرید حجم نمایش داده می‌شود، مبلغ و شرایط را قبل از تأیید بخوانید.
۴. بعد از ثبت تمدید، اشتراک را در برنامهٔ اتصال به‌روز کنید.
NURO_GUIDE
        ],
        17 => ['87285624182fae931c7c4e081642d85315f3426ecc9aa42aec9a7c2597f7d51f', <<<'NURO_GUIDE'
۱. نسخهٔ هیدیفای (Hiddify) متناسب با توزیع و معماری لینوکس را دریافت کنید.
۲. لینک اشتراک را از «سرویس‌های من» کپی کنید.
۳. در Hiddify یک پروفایل از روی لینک بسازید و فهرست سرورها را به‌روز کنید.
۴. یک سرور انتخاب کنید و اتصال را برقرار کنید. اگر برنامه خطای مجوز شبکه نشان داد، راهنمای همان توزیع را بررسی کنید.
NURO_GUIDE
        ],
        18 => ['ac42cc41ed77f0e240abc29a6db468b1a1b88cedabf2b8db08c9e1cd4f3ead19', <<<'NURO_GUIDE'
۱. مدل روتر و نسخهٔ نرم‌افزارش را یادداشت کنید.
۲. از پشتیبانی بپرسید روتر با نوع اشتراک شما سازگار است یا خیر.
۳. پیش از هر تغییر، از تنظیمات روتر نسخهٔ پشتیبان بگیرید.
۴. طبق راهنمای همان مدل، اشتراک را وارد کنید و اتصال را آزمایش کنید.

اگر سازگاری روتر تأیید نشد، اشتراک را روی دستگاهی اجرا کنید که در مرکز آموزش راهنما دارد.
NURO_GUIDE
        ],
    ];
    $body = (string) ($item['Description_os'] ?? '');
    $revision = $revisions[(int)($item['id'] ?? 0)] ?? null;
    return $revision !== null && hash_equals($revision[0], hash('sha256', $body)) ? $revision[1] : $body;
}

function neu_guide_body(string $body, string $topic, string $url): array {
    $body = trim($body);
    $lines = preg_split('/\R/u', $body, 2);
    $plain = trim(html_entity_decode(strip_tags($lines[0] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if (isset($lines[1]) && preg_match('/^نوروتونل\s*[|｜]\s*(?:اتصال\s+)?(.+)$/uD', $plain, $m)
        && trim($m[1]) === $topic) {
        $body = ltrim($lines[1]);
    }
    $apps = [
        'v2rayNG' => ['ویتوری ان‌جی|ویتوری ان جی|وی‌توری ان‌جی', '~github\.com/2dust/v2rayNG(?:/|$)~i'],
        'v2rayN' => ['ویتوری ان|وی‌توری ان', '~github\.com/2dust/v2rayN(?:/|$)~i'],
        'Streisand' => ['استرایسند|استرایزند', '~apps\.apple\.com/[^?]*(?:streisand|id6450534064)~i'],
        'Hiddify' => ['هیدیفای', '~github\.com/hiddify/hiddify-app(?:/|$)~i'],
        'V2Box' => ['وی‌تو‌باکس|وی تو باکس|وی‌توباکس', '~[?&]id=dev\.hexasoftware\.v2box(?:&|$)~i'],
    ];
    $downloadApp = '';
    foreach ($apps as $app => [$aliases, $linkPattern]) {
        if (preg_match($linkPattern, $url)) $downloadApp = $app;
        $body = preg_replace_callback('/<[^>]*>|https?:\/\/[^\s<>]+|(?<![\p{L}\p{N}])(?:'.$aliases.')(?![\p{L}\p{N}]|[‌ ]+جی|\s*\()/ui',
            static fn($match) => str_starts_with($match[0], '<') || str_starts_with($match[0], 'http')
                ? $match[0] : $match[0].' ('.$app.')', $body) ?? $body;
    }
    if ($downloadApp !== '' && !preg_match('/'.preg_quote($downloadApp, '/').'/i', $body)) {
        $body = 'برنامهٔ اتصال: <b>'.$downloadApp."</b>\n\n".$body;
    }
    return [$body, $downloadApp];
}
function neu_button($text,$cb,$icon=null,$style=null){$b=['text'=>$text,'callback_data'=>$cb];if($icon)$b['icon_custom_emoji_id']=$icon;if($style)$b['style']=$style;return $b;}
function neu_close($id,$mid){if(!$mid)return;telegram('editMessageReplyMarkup',['chat_id'=>$id,'message_id'=>$mid,'reply_markup'=>'{"inline_keyboard":[]}']);deletemessage($id,$mid);}
function neu_visible_length(string $html): int {
    return nuroUiUtf16(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function neu_guide_link_text(string $body, string $url, string $app): string {
    $parts = preg_split('~(<(?:a|code|pre)\b[^>]*>.*?</(?:a|code|pre)>|<[^>]*>)~isu', $body, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($parts === false) return $body;
    foreach ($parts as $index => $text) {
        if ($index % 2 !== 0) continue;
        $parts[$index] = preg_replace_callback('~https://[^\s<>]+~u', static function ($match) use ($url, $app) {
            $link = rtrim($match[0], '.,;!،؛');
            if (html_entity_decode($link, ENT_QUOTES | ENT_HTML5, 'UTF-8') !== $url) return $match[0];
            return ($app !== '' ? 'دکمهٔ دانلود '.$app : 'دکمهٔ دانلود') . substr($match[0], strlen($link));
        }, $text) ?? $text;
    }
    return implode('', $parts);
}

function neu_render($id,$mid,$body,$rows,$media=null){
    $body = nuroUiDirectText((string)$body);
    $kb=json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    $args=['chat_id'=>$id,'text'=>$body,'parse_mode'=>'HTML','reply_markup'=>$kb,'link_preview_options'=>'{"is_disabled":true}'];
    $length = neu_visible_length($body);
    $type=$media['type_Media_os']??'';
    $attached=in_array($type,['photo','video','document'],true)&&!empty($media['Media_os']);
    if($attached){
        $payload=['chat_id'=>$id,$type=>$media['Media_os']];
        if($length<=1024){
            $r=telegram('send'.ucfirst($type),$payload+['caption'=>$body,'parse_mode'=>'HTML','reply_markup'=>$kb]);
            if(!empty($r['ok'])){neu_close($id,$mid);return;}
            if(($r['error_code']??0)===400) telegram('send'.ucfirst($type),$payload);
        }else telegram('send'.ucfirst($type),$payload);
    }
    if($length>4096){
        $r=sendmessage($id,$body,$kb,'HTML');
        if(!empty($r['ok']))neu_close($id,$mid);
        return;
    }
    if($mid){
        $r=telegram('editMessageText',$args+['message_id'=>$mid]);
        if(!empty($r['ok'])||str_contains($r['description']??'','message is not modified'))return true;
        if(($r['error_code']??0)!==400)return;
    }
    $r=telegram('sendMessage',$args);
    if(empty($r['ok']) && ($r['error_code']??0)===400 && str_contains(strtolower($r['description']??''),'parse')){
        $args['text']=htmlspecialchars(strip_tags($body),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
        $r=telegram('sendMessage',$args);
    }
    if(!empty($r['ok']))neu_close($id,$mid);
    return !empty($r['ok']);
}
function neu_footer(?string $parent = null): array
{
    $main = neu_button('🏠 منوی اصلی', 'neu_exit');
    return $parent === null ? [$main] : [neu_button('↩️ صفحه قبل', $parent), $main];
}

function neu_show($pdo, $id, $mid, $action, $setting)
{
    global $keyboard, $callback_query_id, $supportoption, $textbotlang, $list_departman, $helpapp, $user, $ntFromTariff;

    $supportPage = null;
    if (preg_match('/~p([0-9]{1,6})$/D', $action, $match)) {
        $supportPage = (int) $match[1];
        $action = substr($action, 0, -strlen($match[0]));
    }
    $fromSupport = str_ends_with($action, '~s');
    if ($fromSupport) {
        $action = substr($action, 0, -2);
    }
    $mainSupport = str_starts_with($action, 'nsp_');
    $supportPrefix = $mainSupport ? 'nsp_' : 'neu_';
    if ($mainSupport) {
        $action = 'neu_' . substr($action, 4);
    }
    if ($mid && !empty($callback_query_id)) {
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    }
    if (in_array($user['step'] ?? '', ['gettextticket', 'getextuserfors'], true)) {
        ns117_reset_state($pdo, $id, $user);
    }
    if ($action === 'neu_back' && $mid) {
        neu_close($id, $mid);
        return;
    }
    if ($action === 'neu_exit' || $action === 'neu_back') {
        step('home', $id);
        $result = sendmessage($id, '<b>نوروتونل | منوی اصلی</b>', $keyboard, 'HTML');
        if (!empty($result['ok'])) {
            neu_close($id, $mid);
        }
        return;
    }

    $suffix = $fromSupport ? '~s' : '';
    $educationEnabled = check_active_btn($setting['keyboardmain'], 'text_help');
    $supportEnabled = check_active_btn($setting['keyboardmain'], 'text_support');
    $educationParent = $fromSupport ? 'nsp_support' : (!empty($ntFromTariff) ? 'nt_return' : null);
    $supportSuffix = $mainSupport ? '' : $suffix . ($supportPage === null ? '' : '~p' . $supportPage);
    $supportParent = $mainSupport
        ? (!empty($ntFromTariff) ? 'nt_return' : null)
        : 'neu_page:' . ($supportPage ?? 0) . $suffix;
    $supportHome = $supportPrefix . 'support' . $supportSuffix;
    $departments = $supportPrefix . 'depts' . $supportSuffix;
    $heading = '<b>📘 راهنمای اتصال</b> ‹ ';
    $supportActions = ['neu_support', 'neu_faq', 'neu_depts'];
    $isDepartment = preg_match('/^neu_dept:([1-9][0-9]{0,9})$/D', $action, $dept);

    if (in_array($action, $supportActions, true) || $isDepartment) {
        if (!$supportEnabled) {
            neu_render($id, $mid, 'پشتیبانی در حال حاضر غیرفعال است.', [neu_footer($supportParent)]);
            return;
        }
        $title = $mainSupport ? '<b>🛟 پشتیبانی نوروتونل</b>' : $heading . 'پشتیبانی';
        if ($action === 'neu_faq') {
            neu_render($id, $mid, $textbotlang['textbot']['faqDesc'], [neu_footer($supportHome)]);
            return;
        }
        $direct = ($setting['statussupportpv'] ?? '') === 'onpvsupport';
        if (!$direct && $action !== 'neu_support') {
            if ($isDepartment && ($department = ns11_dept($pdo, $dept[1]))) {
                $departmentName = htmlspecialchars(neu_department_label($department['name_departman']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $body = $title . " ‹ " . $departmentName . "\n\nمتن، عکس یا ویدئو بفرستید. توضیح برای عکس و ویدئو اختیاری است.";
                if (neu_render($id, $mid, $body, [neu_footer($departments),[neu_button('❌ انصراف','neu_exit')]])) {
                    savedata('clear', 'iddeparteman', $dept[1]);
                    step('gettextticket', $id);
                }
                return;
            }
            $buttons = [];
            foreach (json_decode($list_departman, true)['inline_keyboard'] ?? [] as $row) {
                foreach ($row as $button) {
                    if (preg_match('/^departman_([1-9][0-9]{0,9})$/D', $button['callback_data'] ?? '', $match)) {
                        $buttons[] = neu_button(neu_department_label($button['text']), $supportPrefix . 'dept:' . $match[1] . $supportSuffix);
                    }
                }
            }
            $rows = array_chunk($buttons, 2);
            $prompt = $rows ? $textbotlang['users']['support']['selectDepartment'] : 'در حال حاضر بخشی برای ارسال پیام موجود نیست.';
            neu_render($id, $mid, $title . " ‹ ارسال پیام\n\n" . $prompt, [...$rows, neu_footer($supportHome)]);
            return;
        }
        $first = [neu_button('❓ سوالات متداول', $supportPrefix . 'faq' . $supportSuffix)];
        if (!$direct) {
            $first[] = neu_button('💬 ارسال پیام', $departments);
        } else {
            $url = json_decode($supportoption, true)['inline_keyboard'][0][1]['url'] ?? '';
            if ($url && !in_array(rtrim(strtolower($url), '/'), ['https://t.me', 'https://t.me/nurotel'], true)) {
                $first[] = ['text' => '💬 ارسال پیام', 'url' => $url];
            }
        }
        $second = [['text' => '💬 چت آنلاین', 'url' => 'https://t.me/Nurotel', 'style' => 'primary']];
        if ($educationEnabled && $mainSupport) {
            $second[] = neu_button('📚 مرکز آموزش', 'neu_home~s');
        }
        neu_render($id, $mid, $title . "\n\nابتدا سؤالات متداول را ببینید.\nبرای راهنمایی بیشتر با ما در تماس باشید.",
            [$first, $second, neu_footer($supportParent)]);
        return;
    }

    if (!$educationEnabled) {
        neu_render($id, $mid, 'راهنمای اتصال فعلاً غیرفعال است.', [neu_footer($educationParent)]);
        return;
    }
    if (preg_match('/^neu_apps(?::([0-9]{1,6}))?$/D', $action, $apps)) {
        $parent = 'neu_page:' . ($apps[1] ?? 0) . $suffix;
        if (($setting['linkappstatus'] ?? '') !== '1') {
            neu_render($id, $mid, $heading . "برنامه‌های اتصال\n\nفهرست دانلود فعلاً در دسترس نیست.", [neu_footer($parent)]);
            return;
        }
        $rows = [];
        foreach ($helpapp['inline_keyboard'] ?? [] as $row) {
            foreach ($row as $button) {
                if (!empty($button['url'])) {
                    $rows[] = [$button];
                }
            }
        }
        $prompt = $rows ? 'برای باز کردن صفحهٔ دانلود، نام برنامه را بزنید.' : 'هنوز لینک دانلودی ثبت نشده است.';
        neu_render($id, $mid, $heading . "برنامه‌های اتصال\n\n" . $prompt, [...$rows, neu_footer($parent)]);
        return;
    }
    if (preg_match('/^neu_(trouble|fix:[0-3])(?::([0-9]{1,6}))?$/D', $action, $trouble)) {
        $topics = ['وصل نمی‌شود', 'اینترنت قطع است', 'خطای افزودن لینک', 'سرعت پایین است'];
        $tips = [
            "۱. اعتبار و حجم اشتراک را در «سرویس‌های من» بررسی کنید.\n۲. فهرست سرورها را به‌روز کنید و یک سرور دیگر را امتحان کنید.",
            "۱. اتصال برنامه را قطع کنید و بررسی کنید اینترنت بدون آن کار می‌کند.\n۲. اتصال را دوباره برقرار کنید. اگر مشکل باقی ماند، با شبکهٔ دیگری امتحان کنید.",
            "۱. لینک اشتراک را دوباره از «سرویس‌های من» کپی کنید.\n۲. آن را در بخش اشتراک برنامه وارد کنید و فهرست سرورها را به‌روز کنید.",
            "۱. سرور دیگری را انتخاب کنید.\n۲. اگر سرعت بهتر نشد، همان سرور را با وای‌فای یا اینترنت همراه امتحان کنید.",
        ];
        $page = (int) ($trouble[2] ?? 0);
        $body = $heading . 'عیب‌یابی اتصال';
        $rows = [];
        if ($trouble[1] === 'trouble') {
            $body .= "\n\nمشکلی را که با آن روبه‌رو شده‌اید انتخاب کنید.";
            foreach ($topics as $i => $topic) {
                $rows[] = [neu_button($topic, 'neu_fix:' . $i . ':' . $page . $suffix)];
            }
            $parent = 'neu_page:' . $page . $suffix;
        } else {
            $i = (int) substr($trouble[1], -1);
            $body = $heading . $topics[$i] . "\n\n" . $tips[$i];
            $parent = 'neu_trouble:' . $page . $suffix;
        }
        neu_render($id, $mid, $body, [...$rows, neu_footer($parent)]);
        return;
    }
    if (preg_match('/^neu_view:([1-9][0-9]{0,9})(?::([0-9]{1,6}))?$/D', $action, $match)) {
        $parent = 'neu_page:' . ($match[2] ?? 0) . $suffix;
        $query = $pdo->prepare('SELECT * FROM help WHERE id=?');
        $query->execute([$match[1]]);
        $item = $query->fetch(PDO::FETCH_ASSOC);
        if (!$item || !empty(nefinal_meta($match[1])['hidden'])) {
            neu_render($id, $mid, 'این آموزش در دسترس نیست. از فهرست راهنماها موضوع دیگری انتخاب کنید.', [neu_footer($parent)]);
            return;
        }
        $body = neu_fa_text(trim(neu_published_guide_body($item)));
        $rows = [];
        $url = nefinal_links($item);
        $topic = neu_fa_text(trim((string)$item['name_os']));
        [$body, $app] = neu_guide_body($body, $topic, $url);
        if ($url) {
            $body = neu_guide_link_text($body, $url, $app);
            $rows[] = ['text' => $app !== '' ? '📥 دانلود '.$app : '📥 دریافت برنامه', 'url' => $url, 'style' => 'success'];
        }
        $title = htmlspecialchars($topic, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        neu_render($id, $mid, $heading . $title . "\n\n" . $body, [...($rows ? [$rows] : []), neu_footer($parent)], $item);
        return;
    }

    $page = preg_match('/^neu_page:([0-9]{1,6})$/D', $action, $match) ? (int) $match[1] : 0;
    $all = array_values(array_filter($pdo->query('SELECT id,name_os FROM help ORDER BY id')->fetchAll(PDO::FETCH_ASSOC), fn($item) => empty(nefinal_meta($item['id'])['hidden'])));
    $count = count($all);
    $page = min($page, max(0, (int) ceil($count / 10) - 1));
    $offset = $page * 10;
    $rows = [];
    $pair = [];
    $shortLabels = [
        'رفع مشکل اتصال' => 'مشکل اتصال',
        'امنیت اشتراک' => 'امنیت اشتراک',
        'راهنمای پرداخت' => 'پرداخت',
        'مدیریت و تمدید اشتراک' => 'مدیریت اشتراک',
        'مدیریت و تمدید' => 'تمدید اشتراک',
    ];
    foreach (array_slice($all, $offset, 10) as $item) {
        $label = neu_fa_text(trim((string)$item['name_os'])) ?: 'آموزش ' . $item['id'];
        $label = $shortLabels[nuroPlainIcons($label)] ?? $label;
        $button = neu_button($label, 'neu_view:' . $item['id'] . ':' . $page . $suffix);
        if (preg_match_all('/\X/u', nuroPlainIcons($label)) > 12) {
            if ($pair) {
                $rows[] = $pair;
                $pair = [];
            }
            $rows[] = [$button];
            continue;
        }
        $pair[] = $button;
        if (count($pair) === 2) {
            $rows[] = $pair;
            $pair = [];
        }
    }
    if ($pair) {
        $rows[] = $pair;
    }
    if ($offset + 10 < $count) {
        $rows[] = [neu_button('➡️ صفحه بعد', 'neu_page:' . ($page + 1) . $suffix)];
    }
    $tools = [neu_button('🩺 عیب‌یابی سریع', 'neu_trouble:' . $page . $suffix)];
    if (($setting['linkappstatus'] ?? '') === '1') {
        $tools[] = neu_button('📱 برنامه‌های اتصال', 'neu_apps:' . $page . $suffix);
    }
    if ($supportEnabled && !$fromSupport) {
        $tools[] = neu_button('🛟 پشتیبانی', 'neu_support~p' . $page);
    }
    foreach ($tools as $tool) {
        $rows[] = [$tool];
    }
    $previous = $page > 0 ? 'neu_page:' . ($page - 1) . $suffix : $educationParent;
    $rows[] = neu_footer($previous);
    $body = "<b>📘 راهنمای اتصال</b>\n\nدستگاه یا موضوعی را که می‌خواهید انتخاب کنید.";
    if (!$count) {
        $body = "<b>📘 راهنمای اتصال</b>\n\nهنوز راهنمایی منتشر نشده است.";
    }
    neu_render($id, $mid, $body, $rows);
}

function nsp_parent($pdo,$id,$track){
    $q=$pdo->prepare("SELECT * FROM support_message WHERE Tracking=? AND iduser=? AND status='Answered'");
    $q->execute([$track,$id]);
    return $q->fetch(PDO::FETCH_ASSOC);
}
function nsp_receive($pdo,$id,&$user,$msg,$reply,$setting){
    global $callback_query_id,$textbotlang;
    $back=[neu_footer('nsp_support')];
    $cancel=[neu_footer('nsp_support')];
    if($reply!==null && !empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
    if(!check_active_btn($setting['keyboardmain'],'text_support') || ($setting['statussupportpv']??'')==='onpvsupport'){
        neu_show($pdo,$id,0,'nsp_support',$setting);return;
    }
    $follow=$reply!==null || $user['step']==='getextuserfors';
    $value=(string)($user['Processing_value']??'');
    $dept=$follow?nsp_parent($pdo,$id,$reply??$value):ns11_dept($pdo,json_decode($value,true)['iddeparteman']??0);
    if(empty($dept['idsupport'])){
        if(in_array($user['step'],['gettextticket','getextuserfors'],true))ns117_reset_state($pdo,$id,$user);
        neu_render($id,0,'این بخش یا درخواست دیگر در دسترس نیست. از پشتیبانی دوباره شروع کنید.',$back);return;
    }
    if($reply!==null){
        $r=telegram('sendMessage',['chat_id'=>$id,'text'=>"پشتیبانی ‹ پاسخ به درخواست\n\nمتن، عکس یا ویدئو بفرستید.",'reply_markup'=>json_encode(['inline_keyboard'=>$cancel])]);
        if(!empty($r['ok']))$pdo->prepare("UPDATE user SET step='getextuserfors',Processing_value=? WHERE id=?")->execute([$reply,$id]);
        return;
    }
    $photos=$msg['photo']??[];
    $type=$photos?'photo':(isset($msg['video'])?'video':'');
    $file=$photos?end($photos)['file_id']??null:($msg['video']['file_id']??null);
    $text=trim($type?($msg['caption']??''):($msg['text']??''));
    if(isset($msg['media_group_id'])||($type?!$file:$text==='')||empty($msg['message_id'])){
        neu_render($id,0,'لطفاً یک پیام متنی، یک عکس یا یک ویدئو به‌تنهایی بفرستید.',$cancel);return;
    }
    $track=substr(hash('sha256',"nuro:$id:".$msg['message_id']),0,24);
    $body=($follow?"پاسخ به درخواست $value":"پیام جدید")." | ".$dept['name_departman']."\nکاربر $id";
    if(!empty($msg['from']['username']))$body.=' @'.$msg['from']['username'];
    $body.="\n\n".$text;
    if(preg_match_all('/./us',$body)>($type?1024:4096)){
        neu_render($id,0,'پیام طولانی است. متن را کوتاه‌تر کنید و دوباره بفرستید.',$cancel);return;
    }
    $kb=json_encode(['inline_keyboard'=>[[neu_button($textbotlang['users']['support']['answermessage']??'پاسخ','Responsesupport_'.$track)]]]);
    $args=['chat_id'=>$dept['idsupport'],'reply_markup'=>$kb];
    if($type)$args+=[$type=>$file,'caption'=>$body,'caption_entities'=>'[]'];
    else $args+=['text'=>$body,'entities'=>'[]'];
    try{
        $pdo->beginTransaction();
        $q=$pdo->prepare("UPDATE user SET step='home', Processing_value='0' WHERE id=? AND step=? AND Processing_value=?");
        $q->execute([$id,$user['step'],$value]);
        if(!$q->rowCount()){$pdo->rollBack();return;}
        $q=$pdo->prepare('SELECT 1 FROM support_message WHERE Tracking=?');
        $q->execute([$track]);
        if($q->fetchColumn()){$pdo->rollBack();return;}
        $stored=($type?($photos?'[عکس] ':'[ویدئو] '):'').$text;
        $q=$pdo->prepare("INSERT INTO support_message (Tracking,idsupport,iduser,name_departman,text,result,time,status) VALUES (?,?,?,?,?,'',?,'Pending')");
        if(!$q->execute([$track,$dept['idsupport'],$id,$dept['name_departman'],$stored,date('Y/m/d H:i:s')]))throw new RuntimeException();
        $pdo->commit();
    }catch(Throwable $e){
        if($pdo->inTransaction())$pdo->rollBack();
        neu_render($id,0,'ثبت پیام تأیید نشد. کمی بعد دوباره تلاش کنید.',$cancel);return;
    }
    $user['step']='home';$user['Processing_value']='0';
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    try{$r=telegram($type?'send'.ucfirst($type):'sendMessage',$args);}catch(Throwable $e){$r=[];}
    if(($r['ok']??false)!==true){
        neu_render($id,0,'درخواست ثبت شد، اما تحویل پیام به پشتیبان تأیید نشد. برای پیگیری از گفت‌وگوی آنلاین استفاده کنید.',[[['text'=>'💬 چت آنلاین','url'=>'https://t.me/Nurotel']],...$back]);return;
    }
    try{
        $pdo->prepare("UPDATE support_message SET status=? WHERE Tracking=? AND iduser=? AND status='Pending'")->execute([$follow?'Customerresponse':'Unseen',$track,$id]);
    }catch(Throwable $e){error_log('Nuro support status pending '.$track);}
    neu_render($id,0,'پیام شما به پشتیبانی ارسال شد. پاسخ را همین‌جا دریافت می‌کنید.',$back);
}
