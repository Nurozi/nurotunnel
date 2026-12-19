<?php
require_once 'config.php';
require_once __DIR__.'/nuro_premium_ui.php';
function isTelegramChatIdEmpty($chat_id): bool
{
    if ($chat_id === null || $chat_id === false) {
        return true;
    }
    if (is_array($chat_id) || is_object($chat_id)) {
        return true;
    }
    $chat_id = trim((string) $chat_id);
    if ($chat_id === '') {
        return true;
    }
    return is_numeric($chat_id) && (int) $chat_id === 0;
}
function walkKeyboardButtons($replyMarkup, callable $handler)
{
    $isJson = is_string($replyMarkup);
    $markup = $isJson ? json_decode($replyMarkup, true) : $replyMarkup;
    if (!is_array($markup)) {
        return $replyMarkup;
    }
    $changed = false;
    foreach (['keyboard', 'inline_keyboard'] as $markupKey) {
        if (!isset($markup[$markupKey]) || !is_array($markup[$markupKey])) {
            continue;
        }
        foreach ($markup[$markupKey] as $rowKey => $row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($row as $btnKey => $button) {
                if (!is_array($button) || !isset($button['text']) || !is_string($button['text'])) {
                    continue;
                }
                $updated = $handler($button, $markupKey);
                if ($updated !== $button) {
                    $markup[$markupKey][$rowKey][$btnKey] = $updated;
                    $changed = true;
                }
            }
        }
    }
    if (!$changed) {
        return $replyMarkup;
    }
    if (!$isJson) {
        return $markup;
    }
    $encoded = json_encode($markup, JSON_UNESCAPED_UNICODE);
    return $encoded === false ? $replyMarkup : $encoded;
}
function nuroEmojiPattern(): string {
    return '/(?:[\\x{1F1E6}-\\x{1F1FF}]{2}|[0-9#*]\\x{FE0F}?\\x{20E3}|\\p{Extended_Pictographic}(?:\\x{FE0F}|\\x{FE0E}|[\\x{1F3FB}-\\x{1F3FF}])*(?:\\x{200D}\\p{Extended_Pictographic}(?:\\x{FE0F}|[\\x{1F3FB}-\\x{1F3FF}])*)*)/u';
}
function nuroPlainIcons(string $text): string {
    return nuroUiPlain($text);
}
function nuroReplyMap(): array {
    global $textbotlang;
    $map = []; $ambiguous = [];
    if (!is_array($textbotlang ?? null)) return [];
    array_walk_recursive($textbotlang, function($v) use (&$map, &$ambiguous) {
        if (!is_string($v) || strlen($v)>180 || str_contains($v,"\n")) return;
        $plain = nuroPlainIcons(strip_tags($v));
        if ($plain === '') return;
        if (isset($map[$plain]) && $map[$plain] !== $v) $ambiguous[$plain]=true;
        $map[$plain]=$v;
    });
    return array_diff_key($map,$ambiguous);
}
function nuroRestoreReply(string $v): string {
    $map=nuroReplyMap(); return $map[$v] ?? $v;
}
function nuroButtonIcon(string $callback, string $label): ?string
{
    $routes = [
        '/^nt_buy$|^buy$/' => '🛒',
        '/^prodcutservices?(?:om)?_|^categorynames_|^extcategorynames_/' => '📦',
        '/^product(?:month|time)_/' => '📅',
        '/^confirmandgetservice(?:Discount)?$|^(?:zarinpal|aqayepardakht|cart_to_offline|variza)$/' => '💳',
        '/^aptdc$|^Discount$|^nw7d_grant/' => '🎁',
        '/^productsoldout$/' => '⏳',
        '/^customsellvolume$|^Extra_volume_/' => '📊',
        '/^Extra_time_/' => '⏱️',
        '/^extend_|^extends_/' => '🔄',
        '/^wallet_history$/' => '🧾',
        '/^account$|^Add_Balance$/' => '💰',
        '/^nt_return$|^tariff/' => '📊',
        '/^backuser$|^start$/' => '🏠',
        '/^nt_help$|^helpbtns?$|^neu_home$/' => '📚',
        '/^nt_support$|^supportbtns$|^nsp_/' => '🎧',
        '/^wheel_luck$|^nw6_spin/' => '🎡',
        '/^nw6_prizes$/' => '🏆',
        '/^nw6_history$/' => '📜',
        '/^nw6_more$/' => '🎟️',
        '/^nw6_rules$/' => '📘',
        '/^subscriptionurl_|^config_/' => '🔗',
        '/^setlang:/' => '🌐',
    ];
    if (str_starts_with($callback, 'location_') || str_starts_with($callback, 'locationtest_')) {
        return match ($label) {
            'فرانسه', 'France' => '🇫🇷',
            'هلند', 'Netherlands' => '🇳🇱',
            'ایران', 'Iran' => '🇮🇷',
            'آلمان', 'Germany' => '🇩🇪',
            default => '📍',
        };
    }
    foreach ($routes as $pattern => $icon) {
        if (preg_match($pattern, $callback)) {
            return $icon;
        }
    }

    $labels = [
        '/^(?:بازگشت|قبلی)\b/u' => '↩️',
        '/^(?:بعدی)\b/u' => '➡️',
        '/حذف|لغو|بستن|مسدود/u' => '❌',
        '/تأیید|تایید|ثبت نهایی|موفق/u' => '✅',
        '/تخفیف|هدیه|جایزه/u' => '🎁',
        '/پرداخت|درگاه|فاکتور/u' => '💳',
        '/کیف پول|موجودی|شارژ/u' => '💰',
        '/تراکنش|رسید|گزارش/u' => '🧾',
        '/تعرفه|آمار|حجم/u' => '📊',
        '/تمدید|به[‌ ]روزرسانی/u' => '🔄',
        '/گردونه|شانس/u' => '🎡',
        '/خرید|فروشگاه/u' => '🛒',
        '/پشتیبانی|تیکت|گفت[‌ ]وگو/u' => '🎧',
        '/آموزش|راهنما/u' => '📚',
        '/دانلود/u' => '📥',
        '/جستجو|جست‌وجو/u' => '🔎',
        '/سرویس|اشتراک|پلن/u' => '📦',
        '/مدیریت|تنظیمات/u' => '⚙️',
        '/زبان/u' => '🌐',
    ];
    foreach ($labels as $pattern => $icon) {
        if (preg_match($pattern, $label)) {
            return $icon;
        }
    }
    return null;
}

function nuroStyleMarkup($markup)
{
    return nuroUiMarkup($markup);
}

function nuroCompactMarkup($markup) {
    if (!is_string($markup)) return $markup;
    $m = json_decode($markup, true);
    if (!is_array($m) || !isset($m['inline_keyboard'])) return $markup;
    $rows = []; $pending = null; $family = null;
    foreach ($m['inline_keyboard'] as $row) {
        $b = count($row) === 1 ? $row[0] : null;
        $kind = is_array($b) && preg_match('/^(helpos_|helpctg_|departman_)/', $b['callback_data'] ?? '', $match) && preg_match('/^.{1,24}$/us', $b['text'] ?? '') ? $match[1] : null;
        if ($pending !== null && $kind !== null && $family === $kind) {
            $rows[] = [$pending, $b]; $pending = null; continue;
        }
        if ($pending !== null) { $rows[] = [$pending]; $pending = null; }
        if ($kind !== null) { $pending = $b; $family = $kind; } else { $rows[] = $row; }
    }
    if ($pending !== null) $rows[] = [$pending];
    $m['inline_keyboard'] = $rows;
    return json_encode($m, JSON_UNESCAPED_UNICODE);
}
function nuroNavigation(array $d): array {
    global $textbotlang;
    $fa = ($textbotlang['language']['btnFa'] ?? '') !== '' && str_contains($textbotlang['users']['extend']['emptyServiceforExtend'] ?? '', 'تمدید');
    $rawMarkup = $d['reply_markup'] ?? null;
    $m = is_array($rawMarkup)
        ? $rawMarkup
        : (is_string($rawMarkup) ? json_decode($rawMarkup, true) : null);
    if (($d['text'] ?? null) === ($textbotlang['users']['extend']['emptyServiceforExtend'] ?? false)) {
        $m=['inline_keyboard'=>[[['text'=>$textbotlang['textbot']['sell'],'callback_data'=>'buy']], [['text'=>$textbotlang['textbot']['help'],'callback_data'=>'helpbtns'],['text'=>$textbotlang['textbot']['support'],'callback_data'=>'supportbtns']], [['text'=>$textbotlang['users']['backbtn'],'callback_data'=>'backuser']]]];
    }
    if (!is_array($m) || !isset($m['inline_keyboard'])) return $d;
    $help=false; $support=false; $rows=[];
    foreach($m['inline_keyboard'] as $row){$r=[];foreach($row as $btn){$cb=$btn['callback_data']??''; if($cb==='ّchange_language')$btn['callback_data']='nuro_language_menu'; if(preg_match('/^(helpos_|helpctg_|helpbtns$)/',$cb))$help=true; if($cb==='fqQuestions')$support=true; $r[]=$btn;} if($r)$rows[]=$r;}
    if($support){
        $rows=array_values(array_filter($rows,fn($r)=>!(count($r)===1 && ($r[0]['url']??'')==='https://t.me/Nurotel')));
        $online=['text'=>$fa?'گفت‌وگوی آنلاین':'Online support','url'=>'https://t.me/Nurotel'];
        array_splice($rows,max(0,count($rows)-1),0,[[$online]]);
    }
    $m['inline_keyboard']=$rows; $d['reply_markup']=json_encode($m,JSON_UNESCAPED_UNICODE);return $d;
}
function nuroGuidePayload(array $d): array {
    if (!isset($d['text'], $d['reply_markup']) || !is_string($d['text']) || !is_string($d['reply_markup'])) return $d;
    $m = json_decode($d['reply_markup'], true);
    if (!is_array($m) || !isset($m['inline_keyboard'])) return $d;
    $guide = false;
    foreach ($m['inline_keyboard'] as $row) foreach ($row as $b) if (($b['callback_data'] ?? '') === 'helpbtns') $guide = true;
    if (!$guide || !preg_match('/^<b>[^<]*NURO • /u', $d['text'])) return $d;
    $d['text'] = strtr($d['text'], ['NURO • Desktop'=>'نوروتونل | راهنمای اتصال رایانه','NURO • '=>'نوروتونل | ','Hiddify'=>'هیدیفای','V2Box'=>'وی‌توباکس']);
    $d['text'] = preg_replace('/━{4,}/u', '', $d['text']);
    $d['text'] = preg_replace('/\n(?=[۱۲۳۴۵۶۷۸۹]\.)/u', "\n\n", $d['text']);
    $urls = ['https://github.com/2dust/v2rayNG/releases','https://github.com/2dust/v2rayN/releases','https://github.com/hiddify/hiddify-app/releases'];
    foreach ($urls as $url) if (str_contains($d['text'], $url)) {
        $d['text'] = str_replace($url, 'دکمه دانلود', $d['text']);
        array_unshift($m['inline_keyboard'], [['text'=>'دانلود برنامه','url'=>$url,'style'=>'success']]);
    }
    $d['reply_markup'] = json_encode($m, JSON_UNESCAPED_UNICODE);
    $d['link_preview_options'] = json_encode(['is_disabled'=>true]);
    return $d;
}
function nuroUnicodePayload(array $payload): array
{
    return nuroUiPayload($payload,'sendmessage');
}

function nuroPurchaseScreen($chatId, $messageId, $text, $markup)
{
    if ($messageId) {
        $result = Editmessagetext($chatId, $messageId, $text, $markup);
        if (!empty($result['ok']) || ($result['error_code'] ?? 0) != 400) {
            return $result;
        }
        $description = strtolower($result['description'] ?? '');
        if (!str_contains($description, 'message to edit not found')
            && !str_contains($description, "message can't be edited")
            && !str_contains($description, 'there is no text in the message to edit')) {
            return $result;
        }
    }
    return sendmessage($chatId, $text, $markup, 'HTML');
}
function ntOrigin($cb,$message){
    if(in_array($cb,['nt_buy','nt_help','nt_support'],true))return true;
    if(!preg_match('/^(?:neu_(?!exit$)|nsp_|location_|categorynames_|productmonth_|producttime_|prodcutservices?_|buyback|backproduct$|customsellvolume$|productsoldout$|aptdc(?::|$)|confirmandgetservice)/D',$cb))return false;
    foreach($message['reply_markup']['inline_keyboard']??[] as $row)
        foreach($row as $b)if(($b['callback_data']??'')==='nt_return')return true;
    return false;
}
function ntMenu($lang){
    $fa=($GLOBALS['user']['lang']??'fa')==='fa';
    $t=$lang['textbot'];
    return json_encode(['inline_keyboard'=>[
        [['text'=>$t['tariffBuy'],'callback_data'=>$fa?'nt_buy':'buy']],
        [['text'=>$fa?'📖 آموزش':$t['tariffHelp'],'callback_data'=>$fa?'nt_help':'helpbtns'],
         ['text'=>$t['tariffSupport'],'callback_data'=>$fa?'nt_support':'supportbtns']],
        [['text'=>$fa?'🏠 منوی اصلی':$lang['users']['backbtn'],'callback_data'=>'backuser']]
    ]],JSON_UNESCAPED_UNICODE);
}
function ntFooter($raw){
    $m=is_string($raw)?json_decode($raw,true):$raw;
    if(isset($m['keyboard'])){
        foreach($m['keyboard'] as $row)foreach($row as $b)if(isset($b['request_contact']))return $raw;
        if(count($m['keyboard'])!==1||count($m['keyboard'][0])!==1)return $raw;
        $m=[];
    }
    foreach ($m['inline_keyboard'] ?? [] as $row) {
        foreach ($row as $button) {
            if (($button['callback_data'] ?? '') === 'nt_return') {
                return $raw;
            }
        }
    }
    foreach ($m['inline_keyboard'] ?? [] as $index => $row) {
        if (nuroPinnedNavigationRow($row) && ($row[0]['text'] ?? '') === '↩️ صفحه قبل') {
            array_splice($m['inline_keyboard'], $index, 0, [[
                ['text' => '📊 تعرفه‌ها', 'callback_data' => 'nt_return'],
            ]]);
            return json_encode($m, JSON_UNESCAPED_UNICODE);
        }
    }
    $rows = [];
    $parent = 'nt_return';
    foreach ($m['inline_keyboard'] ?? [] as $row) {
        $keep = [];
        foreach($row as $b){
            $cb=$b['callback_data']??'';
            if($cb==='nt_return')return $raw;
            $label = nuroPlainIcons(strip_tags($b['text'] ?? ''));
            if (in_array($cb, ['buyback', 'buybacktow', 'backproduct'], true)
                || (str_starts_with($cb, 'productmonth_') && preg_match('/^(بازگشت|قبلی)/u', $label))) {
                $parent = $cb;
                continue;
            }
            if (!in_array($cb, ['neu_exit', 'backuser'], true)) {
                $keep[] = $b;
            }
        }
        if($keep)$rows[]=$keep;
    }
    if ($parent !== 'nt_return') {
        $rows[] = [['text' => '📊 تعرفه‌ها', 'callback_data' => 'nt_return']];
    }
    $rows[] = [
        ['text' => '↩️ صفحه قبل', 'callback_data' => $parent],
        ['text' => '🏠 منوی اصلی', 'callback_data' => 'backuser'],
    ];
    return json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE);
}
function ntPairs($rows){
    $out=[];$pending='';
    foreach($rows as $row){
        $key='';
        if(count($row)===1){
            $b=$row[0];$cb=$b['callback_data']??'';
            if(!isset($b['style']) && preg_match_all('/\X/u',$b['text'])<=10 &&
                preg_match('/^(neu_page:|neu_view:|neu_fix:|neu_dept:|nsp_dept:|location_|categorynames_|productmonth_|producttime_|product_|helpos_|departman_|helpctg_|setlang:|nw6_(?:history|gift|help|prize)$|subscriptionurl_|config_|Extra_volume_|Extra_time_|extend_|extends_|wallet_history$|Discount$|Add_Balance$|nuro_language_menu$|backorder$|searchservice$|neu_home$|neu_support$|neu_apps$|neu_trouble$|helpbtns$|supportbtns$)/',$cb,$match)){
                $key=match($match[1]){
                    'subscriptionurl_','config_'=>'links',
                    'extend_','extends_','Extra_volume_','Extra_time_'=>'service',
                    'wallet_history','Discount','Add_Balance','nuro_language_menu'=>'wallet',
                    'backorder','searchservice'=>'orders',
                    'neu_page:','neu_home','neu_support','neu_apps','neu_trouble','helpbtns','supportbtns'=>'help',
                    default=>str_starts_with($cb,'nw6_')?'wheel':$match[1]
                };
            }
        }
        if($key!=='' && $key===$pending){$out[count($out)-1][]=$b;$pending='';}
        else{$out[]=$row;$pending=$key;}
    }
    return $out;
}
function nuroPinnedNavigationRow(array $row): bool
{
    if (count($row) !== 2) {
        return false;
    }
    $left = $row[0]['text'] ?? '';
    $right = $row[1]['text'] ?? '';
    $first = (string) ($row[0]['callback_data'] ?? '');
    $second = (string) ($row[1]['callback_data'] ?? '');
    return (str_starts_with($first, 'wallet_amount:') && str_starts_with($second, 'wallet_amount:'))
        || (str_starts_with($first, 'locationtest_') && str_starts_with($second, 'locationtest_'))
        || (str_starts_with($first, 'location_') && str_starts_with($second, 'location_'))
        || ($left === '↩️ صفحه قبل' && $right === '🏠 منوی اصلی')
        || ($left === '❓ سوالات متداول' && $right === '💬 ارسال پیام')
        || ($left === '💬 چت آنلاین' && $right === '📚 مرکز آموزش')
        || (!empty($row[0]['copy_text']['text']) && $right === '📤 ارسال لینک');
}

function nuroMobileLayout($raw,$chat){
    global $from_id,$Chat_type;
    if(($Chat_type??'')!=='private'||!$chat||(string)$chat!==(string)($from_id??'')||!is_string($raw))return $raw;
    $m=json_decode($raw,true);
    if(empty($m['inline_keyboard'])||!is_array($m['inline_keyboard']))return $raw;
    foreach(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) as $frame){
        if(preg_match('/^(?:admin|nuro_admin|nuro_support11).*\.php$/i',basename($frame['file']??'')))return $raw;
    }
    $rows=[];
    foreach($m['inline_keyboard'] as $row){
        if(!is_array($row)||!$row)return $raw;
        if (nuroPinnedNavigationRow($row)) {
            $rows[] = $row;
            continue;
        }
        $pair=[];
        foreach($row as $b){
            if(!is_string($b['text']??null))return $raw;
            $cb=$b['callback_data']??'';
            if(preg_match('/^(?:admin|Responsesupport_|ns11|manage_admin)/i',$cb))return $raw;
            $name=$b['text'];
            static $labels=[
                'ارسال پیام به پشتیبانی'=>'ارسال پیام','پیام به پشتیبانی'=>'ارسال پیام',
                'پرسش‌های متداول'=>'سوالات','پرسش های متداول'=>'سوالات',
                'سؤالات متداول'=>'سوالات','سوالات متداول'=>'سوالات',
                'دریافت هدیه عضویت'=>'دریافت هدیه','هدیه عضویت'=>'دریافت هدیه',
                'اشتراک گذاری لینک'=>'ارسال لینک','اشتراک‌گذاری لینک'=>'ارسال لینک',
                'بازگشت به مرکز آموزش'=>'مرکز آموزش','بازگشت به منوی اصلی'=>'منوی اصلی',
                'بازگشت به منو اصلی'=>'منوی اصلی','بازگشت به پشتیبانی'=>'پشتیبانی',
                'بازگشت به عیب‌یابی'=>'عیب‌یابی','عیب‌یابی سریع'=>'عیب‌یابی',
                'گفت‌وگوی آنلاین'=>'چت آنلاین','گفتگوی آنلاین'=>'چت آنلاین',
                'گفت و گوی آنلاین'=>'چت آنلاین','برنامه‌های اتصال'=>'برنامه‌ها',
                'بازگشت به حساب کاربری'=>'حساب من','بازگشت به منوی قبل'=>'بازگشت',
                'بازگشت به کیف پول'=>'کیف پول','بازگشت به سرویس‌های من'=>'سرویس‌ها',
                'بازگشت به لیست سرویس‌ها'=>'سرویس‌ها','بازگشت به گردونه شانس'=>'گردونه',
                'تمدید پلن فعلی'=>'تمدید همین پلن','بروزرسانی اطلاعات'=>'به‌روزرسانی',
                'به روز رسانی اطلاعات'=>'به‌روزرسانی','اطلاعات کانفیگ'=>'جزئیات کانفیگ',
                'دریافت همه کانفیگ ها'=>'همه کانفیگ‌ها','ارسال گزارش اختلال'=>'گزارش اختلال',
                'درخواست حذف سرویس را دارم'=>'درخواست حذف سرویس',
                'تایید و دریافت حجم اضافه'=>'تأیید حجم اضافه',
                'تایید و دریافت زمان اضافه'=>'تأیید زمان اضافه',
                'کپی مبلغ به تومان'=>'کپی مبلغ (تومان)','کپی مبلغ به ریال'=>'کپی مبلغ (ریال)',
                'ارسال هش تراکنش یا تصویر واریزی'=>'ارسال هش یا رسید',
                'انتقال باقی‌مانده به ماه بعد'=>'انتقال به ماه بعد',
                'تاریخچه برندگان'=>'برندگان قبلی','پاسخ به پیام'=>'پاسخ',
                'مشاهده تاریخچه تراکنش‌ها'=>'تراکنش‌ها','تاریخچه تراکنش‌ها'=>'تراکنش‌ها',
                'مشاهده سرویس‌های من'=>'سرویس‌ها','مشاهده تعرفه‌ها'=>'تعرفه‌ها'
            ];
            $key=nuroUiPlain($name);
            $name=$labels[$key]??$name;
            if(in_array($cb,['helpbtns','nt_help'],true) && $name==='راهنمای اتصال')$name='آموزش';
            if($cb==='wallet_history' && $name==='تاریخچه کیف پول')$name='تراکنش‌ها';
            if($cb==='backorder' && $name==='سرویس‌های من')$name='سرویس‌ها';
            if($cb==='neu_apps' && $name==='برنامه‌های اتصال')$name='برنامه‌ها';
            if($cb==='neu_trouble' && $name==='رفع مشکل اتصال')$name='عیب‌یابی';
            if($cb==='get_gift_start' && $name==='دریافت هدیه')$name='هدیه عضویت';
            if($cb==='neu_fix:0')$name='عدم اتصال';
            if($cb==='neu_fix:1')$name='بی‌اینترنت';
            if($cb==='neu_fix:2')$name='خطای ثبت';
            if($cb==='neu_fix:3')$name='کندی سرعت';
            $b['text']=$name;
            // Keep meaningful labels intact, including prices and selected plan names.
            $measured = nuroPlainIcons($name);
            $units=preg_match_all('/[^\s\x{200c}\x{200d}\p{M}]/u',$measured)
                +preg_match_all('/[WM@%\p{Han}]/u',$name)
                + (isset($b['url']) && $name!=='ارسال لینک'?1:0);
            $wide=$units>12 || preg_match_all('/\X/u',$measured)>12 || isset($b['pay']) || isset($b['callback_game'])
                || in_array($name,['چت آنلاین','دانلود برنامه'],true);
            if($wide){
                if($pair)$rows[]=$pair;
                $pair=[];$rows[]=[$b];
            }else{
                $pair[]=$b;
                if(count($pair)===2){$rows[]=$pair;$pair=[];}
            }
        }
        if($pair)$rows[]=$pair;
    }
    $m['inline_keyboard']=ntPairs($rows);
    return json_encode($m,JSON_UNESCAPED_UNICODE)?:$raw;
}
function nuroDistinctInlineIcons($markup)
{
    return nuroUiMarkup($markup);
}

function telegram($method, $datas = [], $token = null)
{
    global $APIKEY;

    $token = $token === null ? $APIKEY : $token;
    $url = "https://api.telegram.org/bot" . $token . "/" . $method;

    foreach (['chat_id', 'from_chat_id'] as $chatIdKey) {
        if (array_key_exists($chatIdKey, $datas) && isTelegramChatIdEmpty($datas[$chatIdKey])) {
            return [
                'ok' => false,
                'error_code' => 400,
                'description' => 'Bad Request: chat_id is empty'
            ];
        }
    }

    if (isset($datas['message_thread_id']) && intval($datas['message_thread_id']) <= 0) {
        unset($datas['message_thread_id']);
    }

    if ($token === $APIKEY) $datas = nuroNavigation(nuroGuidePayload($datas));
    if (in_array($method, ['sendMessage','editMessageText'], true) && !isset($datas['link_preview_options'])) $datas['link_preview_options'] = json_encode(['is_disabled'=>true]);
    if($token===$APIKEY && !empty($GLOBALS['ntFromTariff']) &&
       (string)($datas['chat_id']??'')===(string)($GLOBALS['from_id']??0) &&
       in_array(strtolower($method),['sendmessage','editmessagetext','sendphoto','sendvideo','senddocument'],true)){
        $datas['reply_markup']=ntFooter($datas['reply_markup']??null);
    }
    if ($token === $APIKEY && isset($datas['reply_markup'])) $datas['reply_markup'] = nuroCompactMarkup($datas['reply_markup']);
    if ($token === $APIKEY && isset($datas['reply_markup'])) {
        $markup = $datas['reply_markup'];
        $datas['reply_markup'] = nuroMobileLayout($markup, $datas['chat_id'] ?? null);
        if (is_string($markup) && $datas['reply_markup'] !== $markup && str_contains($markup, 'get_gift_start')) {
            foreach (['text', 'caption'] as $field) {
                if (isset($datas[$field])) {
                    $datas[$field] = str_replace('دریافت هدیه عضویت</b>', 'هدیه عضویت</b>', $datas[$field]);
                }
            }
        }
    }

    // Translate only catalogued, fixed bot UI lines. Dynamic/user content and callbacks remain untouched.
    if ($token === $APIKEY && in_array(strtolower((string)$method), ['sendmessage', 'editmessagetext'], true)) {
        foreach (['text', 'caption'] as $field) {
            if (isset($datas[$field]) && is_string($datas[$field])) {
                $datas[$field] = nuroUiDirectText($datas[$field]);
            }
        }
    }

    $originalPayload = $datas;
    $replyMap = null;
    $datas = nuroUiPayload($originalPayload, (string)$method, true, $replyMap);
    $decodedResponse = nuroUiTelegramRequest($url,$datas);
    // Retry only an explicit Telegram rejection (not on timeouts or unknown results).
    // If the bot is not entitled to Premium, send clean text without ordinary keyboard icons.
    if (nuroUiRetryable($decodedResponse)) {
        $replyMap = null;
        $safePayload = nuroUiPayload($originalPayload,(string)$method,false,$replyMap);
        if ($safePayload !== $datas)
            $decodedResponse = nuroUiTelegramRequest($url,$safePayload);
    }
    if (!empty($decodedResponse['ok']) && $replyMap !== null)
        nuroUiRememberReply($originalPayload['chat_id']??null,(string)$token,$replyMap);

    if (isset($decodedResponse['ok']) && !$decodedResponse['ok']) {
        $errorCode = $decodedResponse['error_code'] ?? 0;
        $description = $decodedResponse['description'] ?? '';
        $silent = $errorCode === 403
            || ($errorCode === 400 && (
                str_contains($description, 'message is not modified')
                || str_contains($description, "message can't be deleted")
                || str_contains($description, 'message to delete not found')
                || str_contains($description, 'chat not found')
            ));
        if (!$silent) {
            error_log(json_encode($decodedResponse));
        }
    }

    return $decodedResponse;
}
function nuroUiTelegramRequest(string $url,array $datas): array
{
    $ch = curl_init($url);
    if ($ch === false) {
        error_log('Unable to initialise cURL for Telegram request.');
        return [
            'ok' => false,
            'description' => 'Unable to initialise cURL for Telegram request.'
        ];
    }

    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);

    $rawResponse = curl_exec($ch);
    if ($rawResponse === false) {
        $curlError = curl_error($ch);

        if ($curlError !== '') {
            error_log('Telegram request failed: ' . $curlError);
        curl_close($ch);
        }

        return [
            'ok' => false,
            'description' => $curlError !== '' ? $curlError : 'Telegram request failed.'
        ];
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $decodedResponse = json_decode($rawResponse, true);
    if (!is_array($decodedResponse)) {
        $logSnippet = substr($rawResponse, 0, 200);
        error_log(sprintf('Invalid response from Telegram API (HTTP %d): %s', $httpCode, $logSnippet));

        return [
            'ok' => false,
            'error_code' => $httpCode,
            'description' => 'Invalid response received from Telegram.'
        ];
    }

    return $decodedResponse;
}
function splitTelegramText($text, $limit = 4096)
{
    $utf16Length = fn($value) => strlen(mb_convert_encoding($value, 'UTF-16LE', 'UTF-8')) / 2;
    $text = (string) $text;
    if ($utf16Length($text) <= $limit) {
        return [$text];
    }
    $chunks = [];
    $current = '';
    foreach (explode("\n", $text) as $line) {
        while ($utf16Length($line) > $limit) {
            if ($current !== '') {
                $chunks[] = $current;
                $current = '';
            }
            $part = mb_substr($line, 0, $limit);
            while ($utf16Length($part) > $limit) {
                $part = mb_substr($part, 0, -1);
            }
            $chunks[] = $part;
            $line = mb_substr($line, mb_strlen($part));
        }
        $candidate = $current === '' ? $line : $current . "\n" . $line;
        if ($utf16Length($candidate) > $limit) {
            $chunks[] = $current;
            $current = $line;
        } else {
            $current = $candidate;
        }
    }
    if ($current !== '') {
        $chunks[] = $current;
    }
    return $chunks;
}
function sendmessage($chat_id,$text,$keyboard,$parse_mode,$bot_token = null){
    if (isTelegramChatIdEmpty($chat_id)) {
        return ['ok' => false];
    }
    $chunks = splitTelegramText($text);
    $result = ['ok' => false];
    foreach ($chunks as $index => $chunk) {
        $result = telegram('sendmessage', [
            'chat_id' => $chat_id,
            'text' => $chunk,
            'reply_markup' => $index == count($chunks) - 1 ? $keyboard : null,
            'parse_mode' => $parse_mode,
        ], $bot_token);
    }
    return $result;
}
function sendDocument($chat_id, $documentPath, $caption) {
        return telegram('sendDocument',[
        'chat_id' => $chat_id,
        'document' => new CURLFile($documentPath),
        'caption' => $caption,
        ]);
}

function forwardMessage($chat_id,$message_id,$chat_id_user){
    return telegram('forwardMessage',[
        'from_chat_id'=> $chat_id,
        'message_id'=> $message_id,
        'chat_id'=> $chat_id_user,
    ]);
}
function sendphoto($chat_id,$photoid,$caption){
    telegram('sendphoto',[
        'chat_id' => $chat_id,
        'photo'=> $photoid,
        'caption'=> $caption,
    ]);
}
function sendvideo($chat_id,$videoid,$caption){
    telegram('sendvideo',[
        'chat_id' => $chat_id,
        'video'=> $videoid,
        'caption'=> $caption,
    ]);
}
function Editmessagetext($chat_id, $message_id, $text, $keyboard,$parse_mode = 'HTML'){
    return telegram('editmessagetext', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => $text,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,

    ]);
}
 function deletemessage($chat_id, $message_id){
  telegram('deletemessage', [
'chat_id' => $chat_id, 
'message_id' => $message_id,
]);
 }
function getFileddire($photoid){
  return telegram('getFile', [
'file_id' => $photoid, 
]);
 }
function pinmessage($from_id,$message_id){
  return telegram('pinChatMessage', [
'chat_id' => $from_id, 
'message_id' => $message_id, 
]);
 }
 function unpinmessage($from_id){
  return telegram('unpinAllChatMessages', [
'chat_id' => $from_id, 
]);
 }
  function answerInlineQuery($inline_query_id,$results){
  return telegram('answerInlineQuery', [
      "inline_query_id" => $inline_query_id,
        "results" => json_encode($results)
]);
 }
function convertPersianNumbersToEnglish($string) {
    $persian_numbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english_numbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    return str_replace($persian_numbers, $english_numbers, $string);
}

function isDuplicateUpdate($updateId)
{
    if (!is_numeric($updateId) || $updateId <= 0) {
        return false;
    }

    $cacheDir = __DIR__ . '/storage/cache';
    if (!is_dir($cacheDir) && !mkdir($cacheDir, 0775, true) && !is_dir($cacheDir)) {
        return false;
    }

    $cacheFile = $cacheDir . '/recent_updates.json';
    $handle = fopen($cacheFile, 'c+');
    if ($handle === false) {
        return false;
    }

    try {
        if (!flock($handle, LOCK_EX)) {
            fclose($handle);
            return false;
        }

        rewind($handle);
        $contents = stream_get_contents($handle);
        $recentUpdates = $contents ? json_decode($contents, true) : [];
        if (!is_array($recentUpdates)) {
            $recentUpdates = [];
        }

        $now = time();
        $timeToLive = 120; // seconds

        // Drop expired entries
        foreach ($recentUpdates as $id => $timestamp) {
            if (!is_numeric($timestamp) || ($now - (int)$timestamp) > $timeToLive) {
                unset($recentUpdates[$id]);
            }
        }

        if (array_key_exists($updateId, $recentUpdates)) {
            flock($handle, LOCK_UN);
            fclose($handle);
            return true;
        }

        $recentUpdates[$updateId] = $now;

        // keep size reasonable
        if (count($recentUpdates) > 200) {
            asort($recentUpdates);
            $recentUpdates = array_slice($recentUpdates, -200, null, true);
        }

        $encoded = json_encode($recentUpdates);
        if ($encoded !== false) {
            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, $encoded);
        }

        flock($handle, LOCK_UN);
        fclose($handle);
    } catch (Throwable $e) {
        try {
            flock($handle, LOCK_UN);
        } catch (Throwable $ignored) {
        }
        fclose($handle);
        return false;
    }

    return false;
}
// #-----------------------------#
$update = json_decode(file_get_contents("php://input"), true);
$update_id = $update['update_id'] ?? 0;
if (isDuplicateUpdate($update_id)) {
    http_response_code(200);
    exit;
}
$from_id = $update['message']['from']['id'] ?? $update['callback_query']['from']['id'] ?? $update["inline_query"]['from']['id'] ?? 0;
$is_bot = $update['message']['from']['is_bot'] ?? false;
$chat_member = $update['chat_member'] ?? null;
$Chat_type = $update["message"]["chat"]["type"] ?? $update['callback_query']['message']['chat']['type'] ?? '';
$text = $update["message"]["text"]  ?? '';
$entities = $update['message']['entities'] ?? null;
if ($text !== '' && is_array($entities)) {
    $customEmojis = [];
    foreach ($entities as $entity) {
        if (($entity['type'] ?? null) === 'custom_emoji' && isset($entity['custom_emoji_id'])) {
            $customEmojis[] = $entity;
        }
    }

    if ($customEmojis) {
        usort($customEmojis, fn($a, $b) => $a['offset'] <=> $b['offset']);

        $utf16 = mb_convert_encoding($text, 'UTF-16LE', 'UTF-8');
        $utf16Length = strlen($utf16);
        $tagOpen = mb_convert_encoding('<tg-emoji emoji-id="', 'UTF-16LE', 'UTF-8');
        $tagOpenEnd = mb_convert_encoding('">', 'UTF-16LE', 'UTF-8');
        $tagClose = mb_convert_encoding('</tg-emoji>', 'UTF-16LE', 'UTF-8');

        $result = '';
        $cursor = 0;
        foreach ($customEmojis as $entity) {
            $start = ((int) $entity['offset']) * 2;
            $length = ((int) $entity['length']) * 2;
            if ($start < $cursor || $length <= 0 || $start + $length > $utf16Length) {
                continue;
            }

            $emojiId = mb_convert_encoding(
                htmlspecialchars((string) $entity['custom_emoji_id'], ENT_QUOTES, 'UTF-8'),
                'UTF-16LE',
                'UTF-8'
            );

            $result .= substr($utf16, $cursor, $start - $cursor)
                . $tagOpen . $emojiId . $tagOpenEnd
                . substr($utf16, $start, $length)
                . $tagClose;
            $cursor = $start + $length;
        }

        if ($cursor > 0) {
            $text = mb_convert_encoding($result . substr($utf16, $cursor), 'UTF-8', 'UTF-16LE');
        }
    }
}
if(isset($update['pre_checkout_query'])){
    $Chat_type = "private";
    $from_id = $update['pre_checkout_query']['from']['id'];
}
$text =convertPersianNumbersToEnglish($text);
$text_inline = $update["callback_query"]["message"]['text'] ?? '';
$message_id = $update["message"]["message_id"] ?? $update["callback_query"]["message"]["message_id"] ?? 0;
$photo = $update["message"]["photo"] ?? 0;
$document = $update["message"]["document"] ?? 0;
$fileid = $update["message"]["document"]["file_id"] ?? 0;
$photoid = $photo ? end($photo)["file_id"] : '';
$caption = $update["message"]["caption"] ?? '';
$video = $update["message"]["video"] ?? 0;
$videoid = $video ? $video["file_id"] : 0;
$datain = $update["callback_query"]["data"] ?? '';
$first_name = $update['message']['from']['first_name']  ?? $update["callback_query"]["from"]["first_name"] ?? $update["inline_query"]['from']['first_name'] ?? '';
$username = $update['message']['from']['username'] ?? $update['callback_query']['from']['username'] ?? $update["callback_query"]["from"]["username"] ?? 'NOT_USERNAME';
$user_phone =$update["message"]["contact"]["phone_number"] ?? 0;
$contact_id = $update["message"]["contact"]["user_id"] ?? 0;
$callback_query_id = $update["callback_query"]["id"] ?? 0;
$inline_query_id = $update["inline_query"]["id"] ?? 0;
$query = $update["inline_query"]["query"] ?? 0;