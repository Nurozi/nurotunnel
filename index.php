<?php
function n13Trial($inv,$lang){
    if(!is_array($inv))return false;
    foreach(nrrNames($lang) as $test)if(strcasecmp(trim((string)($inv['name_product']??'')),$test)===0)return true;
    return false;
}
function n13Card($body,$kb){
    $rows=[];
    foreach(json_decode($kb,true)['inline_keyboard']??[] as $row){
        $keep=[];
        foreach($row as $b)if(preg_match('/^(updateproduct_|subscriptionurl_|config_)/',$b['callback_data']??''))$keep[]=$b;
        if($keep)$rows[]=$keep;
    }
    $rows[]=[['text'=>n5('💎 خرید اشتراک','💎 Buy subscription','💎 Купить подписку','💎 购买订阅'),'callback_data'=>'r14_trial','style'=>'success']];
    $rows[]=[nvB('prev','backorder'),nvB('home','backuser')];
    $warn=n5('🔒 اشتراک آزمایشی · تمدید و تغییر لینک غیرفعال است.','🔒 Trial · Renewal and link changes are unavailable.','🔒 Пробная подписка · Продление и смена ссылки недоступны.','🔒 试用订阅不支持续费或更改链接。');
    return ['<b>'.$warn.'</b>'.($body!==''?"\n\n".$body:''),json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE)];
}


// V4: private payment navigation. Only this user's locked update can advance the menu.
function n11Tickets($pdo,$id){
    $q=$pdo->prepare('SELECT Tracking,name_departman,status FROM support_message WHERE iduser=? ORDER BY time DESC, Tracking DESC LIMIT 10');
    $q->execute([$id]);
    $rows=$q->fetchAll(PDO::FETCH_ASSOC);
    $lines=['<b>'.n5('📨 ۱۰ درخواست اخیر','📨 Last 10 requests','📨 Последние 10 обращений','📨 最近10条请求').'</b>'];
    if(!$rows)$lines[]=n5('هنوز درخواستی ثبت نکرده‌اید.','No requests yet.','Обращений пока нет.','暂无请求。');
    foreach($rows as $row){
        $status=match(strtolower((string)$row['status'])){
            'answered'=>n5('✅ پاسخ داده شد','✅ Answered','✅ Есть ответ','✅ 已回复'),
            'unseen','customerresponse'=>n5('⏳ در انتظار پاسخ','⏳ Awaiting reply','⏳ Ожидает ответа','⏳ 等待回复'),
            'pending'=>n5('🕓 تحویل تأیید نشده','🕓 Delivery unconfirmed','🕓 Доставка не подтверждена','🕓 尚未确认送达'),
            default=>n5('📌 ثبت شده','📌 Registered','📌 Зарегистрировано','📌 已登记')
        };
        $lines[]='<code>'.htmlspecialchars((string)$row['Tracking'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'</code> · '.htmlspecialchars(mb_substr((string)$row['name_departman'],0,36),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8')."\n".$status;
    }
    return implode("\n\n",$lines);
}
function n10Digits($value){
    return strtr(trim((string)$value),array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')));
}
function n10Fund($back,$short=false,$manual=false){
    global $from_id,$message_id,$user,$setting,$textbotlang,$request_contact;
    if($setting['get_number']==='onAuthenticationphone' && $user['number']==='none'){
        sendmessage($from_id,$textbotlang['users']['number']['confirming'],$request_contact,'HTML');
        step('get_number',$from_id);return;
    }
    [$lo,$hi]=nuroWalletTopupLimits($user,$setting);
    if($lo>$hi){sendmessage($from_id,$textbotlang['users']['sectionDisabled'],null,'HTML');return;}
    $unit=n5(' تومان',' toman',' томан',' 托曼');
    $buttons=[];
    foreach([50000,100000,200000,500000] as $v)if($v>=$lo && $v<=$hi)
        $buttons[]=['text'=>n7Num(number_format($v)).$unit,'callback_data'=>'wallet_amount:'.$v];
    $rows=$manual?[]:array_chunk($buttons,2);
    if(!$manual)$rows[]=[['text'=>n5('✍️ وارد کردن مبلغ دلخواه','✍️ Enter another amount','✍️ Другая сумма','✍️ 自定义金额'),'callback_data'=>'n10_custom:'.$back]];
    $rows[]=[nvB('prev',$manual?($back==='account'?'nv_account_fund':'Add_Balance'):$back),nvB('home','backuser')];
    $rows[]=[nvB('cancel','backuser')];
    $body='<b>'.nvText('fund')."</b>\n\n";
    if($short)$body.=n5('موجودی کافی نیست.','Insufficient balance.','Недостаточно средств.','余额不足。')."\n";
    $body.=($manual||!$buttons?n5('مبلغ را به تومان بنویسید.','Enter an amount in toman.','Введите сумму в томанах.','请输入金额（托曼）。'):n5('مبلغ را انتخاب کنید یا بنویسید.','Choose or enter an amount.','Выберите или введите сумму.','请选择或输入金额。'));
    $body.="\n".n7Num(number_format($lo)).' – '.n7Num(number_format($hi)).$unit;
    $res=Editmessagetext($from_id,$message_id,$body,nvRows($rows),'HTML');
    $mid=$message_id;
    if(empty($res['ok'])&&!str_contains($res['description']??'','message is not modified')){
        $res=sendmessage($from_id,$body,nvRows($rows),'HTML');
        $mid=$res['result']['message_id']??0;
        if(!$mid)return;
    }
    foreach(['Processing_value_one','Processing_value_tow','Processing_value_four'] as $field)update('user',$field,'0','id',$from_id);
    update('user','Processing_value',(string)$mid,'id',$from_id);
    step('getprice',$from_id);
}
function nvText($key){
    $labels=[
        'prev'=>['↩️ صفحه قبل','↩️ Previous','↩️ Назад','↩️ 返回'],
        'card'=>['↩️ اطلاعات کارت','↩️ Card details','↩️ Реквизиты карты','↩️ 银行卡信息'],
        'method'=>['🔄 تغییر روش پرداخت','🔄 Change payment method','🔄 Изменить способ оплаты','🔄 更改付款方式'],
        'amount'=>['✏️ تغییر مبلغ','✏️ Change amount','✏️ Изменить сумму','✏️ 更改金额'],
        'home'=>['🏠 منوی اصلی','🏠 Home','🏠 Главное меню','🏠 主页'],
        'cancel'=>['❌ انصراف','❌ Cancel','❌ Отмена','❌ 取消'],
        'yes'=>['✅ بله، خروج','✅ Yes, exit','✅ Да, выйти','✅ 确认退出'],
        'no'=>['↩️ ادامه پرداخت','↩️ Continue payment','↩️ Продолжить оплату','↩️ 继续付款'],
        'ask'=>['از پرداخت خارج می‌شوید؟ اگر واریز کرده‌اید، ادامه را بزنید و رسید بفرستید. خروج وجه را برنمی‌گرداند.','Exit payment? If you transferred money, continue and submit the receipt. Exiting does not refund a payment.','Выйти из оплаты? Если деньги переведены, продолжите и отправьте чек. Выход не возвращает деньги.','退出付款？如已转账，请继续并提交凭证。退出不会退款。'],
        'warn'=>['اگر واریز کرده‌اید دوباره پرداخت نکنید.','If already paid, do not pay again.','Если вы уже оплатили, не платите повторно.','如已付款，请勿重复支付。'],
        'old'=>['این مرحله فعال نیست. وضعیت پرداخت را در کیف پول بررسی کنید.','Inactive step. Check payment status in Wallet.','Шаг неактивен. Проверьте платёж в кошельке.','此步骤已失效，请在钱包查看付款状态。'],
        'history'=>['🧾 تاریخچه کیف پول','🧾 Transactions','🧾 История операций','🧾 交易记录'],
        'fund'=>['➕ شارژ کیف پول','➕ Add funds','➕ Пополнить','➕ 充值'],
        'account'=>['👤 حساب کاربری','👤 Account','👤 Профиль','👤 账户'],
        'balance'=>['موجودی قابل استفاده','Available balance','Доступный баланс','可用余额'],
        'debt'=>['بدهی','Outstanding balance','Задолженность','欠款'],
        'due'=>['کسری تمدید','Renewal balance due','К доплате за продление','续费差额'],
    ];
    return $labels[$key][['fa'=>0,'en'=>1,'ru'=>2,'zh'=>3][nuroUiLanguage()]];
}
function nvB($key,$cb){return ['text'=>nvText($key),'callback_data'=>$cb];}
function nvRows($rows){return json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE);}
function nvExit($back){return [nvB('prev',$back),nvB('cancel','backuser'),nvB('home','backuser')];}
function nvState($write=null){
    global $from_id,$APIKEY;
    $base=nuroUiReplyFile($from_id,(string)$APIKEY);
    if(!$base)return false;
    $file=$base.'.nav4';
    if($write===null){
        $v=json_decode((string)@file_get_contents($file),true);
        return is_array($v)&&($v['until']??0)>time()?$v:[];
    }
    if(!$write){@unlink($file);return true;}
    $tmp=tempnam(dirname($file),'nav');
    if(!$tmp)return false;
    if(file_put_contents($tmp,json_encode($write,JSON_THROW_ON_ERROR)) && rename($tmp,$file))return true;
    @unlink($tmp);return false;
}
function nvMethods($kind,$resume=[]){
    global $step_payment,$user;
    $id=bin2hex(random_bytes(8));
    $s=['key'=>$id,'kind'=>$kind,'until'=>time()+3600,'order'=>'','options'=>[]];
    if($kind==='buy')$s['panel']=$resume['panel']??(json_decode((string)$user['Processing_value'],true)['name_panel']??'');
    if($kind==='renew')$s['invoice']=$resume['invoice']??($GLOBALS['id_invoice']??'');
    $rows=[];
    foreach(json_decode($step_payment,true)['inline_keyboard'] as $row){
        if(($row[0]['callback_data']??'')==='colselist')continue;
        foreach($row as &$b){
            if(!isset($b['callback_data'])||$b['callback_data']==='paymentnotverify')continue;
            $s['options'][]=$b['callback_data'];
            $b['callback_data']="v4:$id:".$b['callback_data'];
        }
        unset($b);
        $rows[]=$row;
    }
    $rows[]=[nvB('prev',"v4:$id:prev"),nvB('cancel',"v4:$id:ask")];
    $rows[]=[nvB('home',"v4:$id:home")];
    if(!nvState($s))return nvRows([[nvB('home','backuser')]]);
    return nvRows($rows);
}
function nvPayment($markup,$order,$method){
    global $user;
    $s=nvState();
    if(!$s)return $markup;
    $s['key']=bin2hex(random_bytes(8));
    $s['order']=$order;
    $s['method']=$method;
    $s['step']=$user['step'];
    $s['ref']=$user['Processing_value_one']??'';
    $s['amount']=$user['Processing_value'];
    $s['until']=time()+3600;
    $id=$s['key'];
    $rows=json_decode($markup,true)['inline_keyboard'];
    $rows[]=[nvB('method',"v4:$id:methods")];
    if($s['kind']==='wallet')$rows[]=[nvB('amount',"v4:$id:amount")];
    $rows[]=[nvB('prev',"v4:$id:methods"),nvB('cancel',"v4:$id:ask")];
    $rows[]=[nvB('home',"v4:$id:home")];
    if(!nvState($s))return $markup;
    return nvRows($rows);
}
function nvReceiptRows($id){
    return nvRows([[nvB('card',"v4:$id:card")],[nvB('cancel',"v4:$id:ask"),nvB('home',"v4:$id:home")]]);
}
function nvAlert(){
    global $callback_query_id;
    telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id,'text'=>nvText('old'),'show_alert'=>true]);
    return true;
}
function nvOpen($r,$uid){
    return is_array($r)&&(string)$r['id_user']===(string)$uid&&strtolower($r['payment_Status'])==='unpaid';
}
function nvStarGate($order,$action){
    global $pdo;
    $raw=$order['dec_not_confirmed'];
    $meta=json_decode($raw,true);
    if(empty($meta['nav4']))return $action==='checkout';
    if(isset($meta['closed'])||isset($meta['checkout']))return false;
    $meta[$action]=time();
    $q=$pdo->prepare("UPDATE payment_report SET dec_not_confirmed=? WHERE id_order=? AND id_user=? AND payment_Status='Unpaid' AND dec_not_confirmed=?");
    $q->execute([json_encode($meta),$order['id_order'],$order['id_user'],$raw]);
    return $q->rowCount()===1;
}
function nvHolder($name){
    $plain=preg_replace('/[\s\x{200c}]+/u','',str_replace('ي','ی',$name));
    return htmlspecialchars($name,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').
        (nuroUiLanguage()!=='fa' && $plain==='علیرضانوروزی'?' (Alireza Nurozi)':'');
}
function nvRoute(){
    global $datain,$user,$from_id,$message_id,$callback_query_id,$textbotlang,$step_payment,$Chat_type;
    if(!preg_match('/^v4:([a-f0-9]{16}):([a-z0-9_]+)$/D',(string)$datain,$m))return false;
    $s=nvState();
    if($Chat_type!=='private'||!$s||$s['key']!==$m[1])return nvAlert();
    $id=$m[1];$action=$m[2];$order=$s['order'];
    $expected=match($s['kind']){'buy'=>'get_step_payment_buy','renew'=>'get_step_payment_service',default=>'get_step_payment'};
    $receipt=$user['step']==='cart_to_cart_user' && $order!=='' && $user['Processing_value']===$order;
    if(!$order && $user['step']!==$expected)return nvAlert();
    if($order && !$receipt && (!in_array($user['step'],[$expected,'home'],true)||
        (string)$user['Processing_value']!==(string)$s['amount'] ||
        (string)($user['Processing_value_one']??'')!==(string)$s['ref']))return nvAlert();
    if(!$order && in_array($action,$s['options'],true)){
        $active=false;
        foreach(json_decode($step_payment,true)['inline_keyboard'] as $row)
            foreach($row as $b)if(($b['callback_data']??'')===$action)$active=true;
        if(!$active)return nvAlert();
        $datain=$action;
        return false;
    }
    if($action==='ask'){
        $reply=sendmessage($from_id,nvText('ask'),nvRows([[nvB('yes',"v4:$id:yes"),nvB('no',"v4:$id:no")]]),'HTML');
        $s['confirm']=$reply['result']['message_id']??0;
        nvState($s);
        if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
        return true;
    }
    if(in_array($action,['yes','no'],true)){
        if(empty($s['confirm'])||(int)$s['confirm']!==(int)$message_id)return nvAlert();
        unset($s['confirm']);nvState($s);
        if($action==='no'){
            deletemessage($from_id,$message_id);
            if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
            return true;
        }
    }
    if($order){
        $r=select('payment_report','*','id_order',$order);
        if(!nvOpen($r,$from_id)||(float)$r['price']!==(float)$s['amount'])return nvAlert();
        if($action==='card' && $receipt){
            update('user','Processing_value',$s['amount'],'id',$from_id);
            step('home',$from_id);
            unset($s['confirm']);nvState($s);
            deletemessage($from_id,$message_id);
            if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
            return true;
        }
        if(!in_array($action,['methods','amount','yes','home'],true))return nvAlert();
        if($action==='amount'&&$s['kind']!=='wallet')return nvAlert();
        if($action==='methods' && in_array($s['kind'],['buy','renew'],true)){
            $buy=$s['kind']==='buy';
            $linked=paymentOrder($order)[$buy?'invoice':'service'];
            if(!$linked || (string)$linked['id_user']!==(string)$from_id ||
                (string)$linked[$buy?'id_invoice':'id']!==(string)$s['ref'] ||
                strtolower($linked[$buy?'Status':'status'])!=='unpaid' ||
                (float)$linked['payable_amount']!==(float)$s['amount'])return nvAlert();
        }
        if($r['Payment_Method']==='Star Telegram' && !nvStarGate($r,'closed'))return nvAlert();
        if(!empty($r['message_id']))telegram('editMessageReplyMarkup',['chat_id'=>$from_id,'message_id'=>$r['message_id'],'reply_markup'=>nvRows([])]);
        if($action==='methods'){
            update('user','Processing_value',$s['amount'],'id',$from_id);
            step($expected,$from_id);
            $body=n5Payment($s['amount'])."\n".nvText('warn');
            sendmessage($from_id,$body,nvMethods($s['kind'],$s),'HTML');
            if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
            return true;
        }
    }
    if(!in_array($action,['yes','home','prev','amount'],true))return nvAlert();
    nvState([]);
    $datain='backuser';
    if($action==='prev'||$action==='amount'){
        $datain=match($s['kind']){'wallet'=>'Add_Balance','buy'=>'buy','renew'=>'extendbtn',default=>'wallet_home'};
        if($s['kind']==='buy' && !empty($s['panel'])){
            update('user','Processing_value',json_encode(['name_panel'=>$s['panel']]),'id',$from_id);
            $user['Processing_value']=json_encode(['name_panel'=>$s['panel']]);
            $datain='backproduct';
        }
        if($s['kind']==='renew' && preg_match('/^[a-zA-Z0-9_-]{1,40}$/D',(string)$s['invoice']))$datain='nrplans_'.$s['invoice'];
    }elseif($action==='yes' && $s['kind']==='wallet')$datain='wallet_home';
    $user['step']='home';step('home',$from_id);
    if($datain!=='wallet_home')if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
    return false;
}
// End V4
function nvExternal($markup){
    $rows=json_decode($markup,true)['inline_keyboard']??null;
    if(!is_array($rows))return $markup;
    $rows[]=[nvB('prev','wallet_home'),nvB('home','backuser')];
    return nvRows($rows);
}
function nvQuote($markup){
    $rows=json_decode($markup,true)['inline_keyboard'];
    $rows[count($rows)-1]=nvExit('backproduct');
    return nvRows($rows);
}

date_default_timezone_set('Asia/Tehran');
ini_set('default_charset', 'UTF-8');
ini_set('error_log', 'error_log');
ini_set('memory_limit', '512M');
require_once 'config.php';
require_once 'botapi.php';
require_once 'jdf.php';
require_once 'function.php';
mirzaEnsureInstallerRemoved();
require_once 'keyboard.php';
require_once __DIR__.'/nuro_wheel_ui.php';
require_once 'vendor/autoload.php';
require_once 'panels.php';
$textbotlang = languagechange();
if(isset($textbotlang['textbot']['faqDesc']))
    $textbotlang['textbot']['faqDesc']=str_replace('IP ثابت و اتصال دائمی','آی‌پی ثابت و اتصال دائمی',$textbotlang['textbot']['faqDesc']);
// NURO renewal v1
require_once __DIR__.'/nuro_renew_v1.php';
$text = restoreCustomEmojiLabel($text);

#-----------telegram_ip_ranges------------#
if (!checktelegramip())
    die("Unauthorized access");
#-----------end telegram_ip_ranges------------#
$webhookSecret = ensureWebhookSecret();
if (!$webhookSecret['created'] && $webhookSecret['secret'] !== '' && !webhookSecretMatches($webhookSecret['secret']))
    die("Unauthorized access");
if ($is_bot)
    return;
$admin_ids = select("admin", "id_admin", null, null, "FETCH_COLUMN");
if (!is_array($admin_ids)) {
    $admin_ids = [];
}
if (version_compare(PHP_VERSION, MIN_PHP_VERSION, '<')) {
    if ($callback_query_id)
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    if (intval($from_id) != 0 && $Chat_type == "private")
        sendmessage($from_id, sprintf($textbotlang['phpVersion'][in_array($from_id, $admin_ids) ? 'admin' : 'user'], PHP_VERSION, MIN_PHP_VERSION), null, 'html');
    return;
}
if (isset($update['chat_member'])) {
    $status = $update['chat_member']['new_chat_member']['status'];
    $from_id = $update['chat_member']['new_chat_member']['user']['id'];
    $user = select("user", "id", $from_id);
    $keyboard_channel_left = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['rejoin'], 'url' => "https://t.me/{$update['chat_member']['chat']['username']}"],
            ],
        ]
    ]);
    if (in_array($status, ['left', 'kicked', 'restricted'])) {
        sendmessage($from_id, $textbotlang['users']['channel']['left_channel'], $keyboard_channel_left, 'html');
        return;
    }
}
if (!in_array($Chat_type, ["private", "supergroup"]))
    return;
if (isset($chat_member))
    return;
$first_name = sanitizeUserName($first_name);
$setting = config_all('setting');
$ManagePanel = new ManagePanel();
$keyboard_check = json_decode($setting['keyboardmain'], true);
if (is_array($keyboard_check) && preg_match('/[\x{600}-\x{6FF}\x{FB50}-\x{FDFF}]/u', $keyboard_check['keyboard'][0][0]['text'])) {
    $keyboardmain = '{"keyboard":[[{"text":"text_sell"},{"text":"text_extend"}],[{"text":"text_usertest"},{"text":"text_wheel_luck"}],[{"text":"text_Purchased_services"},{"text":"accountwallet"}],[{"text":"text_affiliates"},{"text":"text_Tariff_list"}],[{"text":"text_support"},{"text":"text_help"}],[{"text":"text_agentpanel"},{"text":"text_requestagent"}]]}';
    config_set('setting', "keyboardmain", $keyboardmain);
}

if (intval($from_id) == 0)
    return;
$lockWait = isset($update['pre_checkout_query']) || isset($update['message']['successful_payment']) ? 10 : 0;
$userLock = $pdo->prepare("SELECT GET_LOCK(?, $lockWait)");
$userLock->execute(["mirza_user_" . $from_id]);
if ((int) $userLock->fetchColumn() !== 1) {
    if ($callback_query_id) {
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    }
    return;
}
clearSelectCache('user'); // Refresh state after acquiring the per-user lock.
if (isset($update['pre_checkout_query'])) {
    $checkout = $update['pre_checkout_query'];
    $order = select('payment_report', '*', 'id_order', $checkout['invoice_payload'] ?? '', 'select');
    $valid = nuroStarsPaymentMatches($order, $checkout, (string) ($checkout['from']['id'] ?? ''))
        && strtolower((string) ($order['payment_Status'] ?? '')) === 'unpaid' && nvStarGate($order,'checkout');
    $response = ['pre_checkout_query_id' => $checkout['id'], 'ok' => $valid];
    if (!$valid) {
        $response['error_message'] = 'Invoice expired or amount changed. Please create a new invoice.';
    }
    telegram('answerPreCheckoutQuery', $response);
    return;
}
if (isset($update['message']['successful_payment'])) {
    $starPayment = $update['message']['successful_payment'];
    $id_order = (string) ($starPayment['invoice_payload'] ?? '');
    $Payment_report = select('payment_report', '*', 'id_order', $id_order, 'select');
    $sender = (string) ($update['message']['from']['id'] ?? '');
    if (!nuroStarsPaymentMatches($Payment_report, $starPayment, $sender)) {
        error_log('NURO Stars: confirmed payment requires amount or owner review for order ' . $id_order);
        return;
    }
    if (!claimPaymentPaid($id_order, 'unpaid')) {
        return;
    }
    if (DirectPayment($id_order) === false) {
        return;
    }
    $pricecashback = config_get('pay', 'chashbackstar');
    $Balance_id = select('user', '*', 'id', $Payment_report['id_user'], 'select');
    $result = nuroWalletPercentAmount($Payment_report['price'], $pricecashback);
    if ($result > 0) {
        addBalance($Balance_id['id'], $result, [
            'source' => 'deposit_cashback',
            'reference' => $id_order,
            'actor_id' => 'system',
            'description' => 'Cashback for confirmed deposit',
            'event_key' => 'deposit-cashback:' . $id_order,
        ]);
        $text_report = sprintf($textbotlang['users']['Discount']['gift-deposit'], $result);
        sendmessage($Balance_id['id'], $text_report, null, 'HTML');
    }
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => config_get('topic', "paymentreport"),
            'text' => sprintf($textbotlang['Admin']['reportgroup']['newPaymentStar'], $Balance_id['username'], $Balance_id['id'], $Payment_report['price'], $update['message']['successful_payment']['total_amount']),
            'parse_mode' => "HTML"
        ]);
    }
    return;
}
#-------------Variable----------#
$otherreport = config_get('topic', "otherreport");
if ($setting['statusnewuser'] == "onnewuser" && !rowExists("user", "id", $from_id)) {
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['Admin']['manageUser']['manageUserBtn'], 'callback_data' => 'manageuser_' . $from_id],
            ],
        ]
    ]);
    $newuser = sprintf($textbotlang['Admin']['reportgroup']['newUser'], $first_name, $username, "<a href = \"tg://user?id=$from_id\">$from_id</a>");
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherreport,
            'text' => $newuser,
            'reply_markup' => $Response,
            'parse_mode' => "HTML"
        ]);
    }
}
$date = time();
if ($from_id != 0) {
    if ($setting['verifystart'] != "onverify") {
        $valueverify = 1;
    } else {
        $valueverify = 0;
    }
    $randomString = bin2hex(random_bytes(6));
    $stmt = $pdo->prepare("INSERT IGNORE INTO user (id , step,limit_usertest,User_Status,number,Balance,pagenumber,username,agent,message_count,last_message_time,affiliates,affiliatescount,cardpayment,number_username,namecustom,register,verify,codeInvitation,pricediscount,maxbuyagent,joinchannel,score,status_cron) VALUES (:from_id, 'none',:limit_usertest_all,'Active','none','0','1',:username,'f','0','0','0','0',:showcard,'100','none',:date,:verifycode,:codeInvitation,'0','0','0','0','1')");
    $stmt->bindParam(':from_id', $from_id);
    $stmt->bindParam(':limit_usertest_all', $setting['limit_usertest_all']);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':showcard', $setting['showcard']);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':verifycode', $valueverify);
    $stmt->bindParam(':codeInvitation', $randomString);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $nuroNewUser=true;
        clearSelectCache('user');
    }
}
$user = select("user", "*", "id", $from_id, "select");
if (is_array($user) && in_array($user['agent'] ?? '', ['n','n2'], true)) {
    require_once __DIR__.'/nuro_agent3b.php';
    $user = nxSyncMembership($user);
}

$n6Heading='<b>'.n5('پلن اشتراک را انتخاب کنید','Choose a plan','Выберите тариф','请选择套餐')."</b>\n\n".
    n5('📊 حجم   ·   📅 مدت   ·   💰 قیمت','📊 Data   ·   📅 Duration   ·   💰 Price','📊 Трафик   ·   📅 Срок   ·   💰 Цена','📊 流量   ·   📅 有效期   ·   💰 价格');
$textbotlang['users']['sell']['serviceSelect']=$textbotlang['users']['sell']['serviceSelectFirst']=$n6Heading;
if ($user == false) {
    $user = array();
    $user = array(
        'step' => '',
        'Processing_value' => '',
        'User_Status' => '',
        'agent' => '',
        'username' => '',
        'limit_usertest' => '',
        'message_count' => '',
        'affiliates' => '',
        'last_message_time' => '',
        'cardpayment' => '',
        'roll_Status' => '',
        'number_username' => '',
        'number' => '',
        'register' => '',
        'codeInvitation' => '',
        'pricediscount' => '',
        'joinchannel' => '',
        'score' => "",
        'limitchangeloc' => ''
    );
}
// Detect commands before reply labels and conversation handlers.
$languageMenu = $Chat_type === 'private' && (
    nuroLanguageCommand((string)($update['message']['text'] ?? ''), (string)($usernamebot ?? ''))
    || in_array($datain, ['nuro_language_menu','ّchange_language','change_language'], true)
);
$languageChoice = $Chat_type === 'private' && preg_match('/^setlang:(fa|en|ru|zh)$/D', (string)$datain, $nuroLang);
$languageRequest = $languageMenu || $languageChoice;
// Restore the exact canonical value for the last Reply Keyboard at any conversation step.
$text = nuroUiRestoreReply($text, $from_id, (string)$APIKEY);
if (in_array($user['step'] ?? '', ['home','none'],true) && is_string($text)) $text=nuroRestoreReply(nuroUiLegacyMainReply($text));
// NURO support 11A: after webhook authentication, payment handling and per-user lock.
require_once __DIR__.'/nuro_support11.php';
if (!$languageRequest && ns11_route($pdo,$from_id,$Chat_type,$message_id??0,$datain??'',$text??'',$user,$admin_ids,$textbotlang,$keyboardadmin??null,$callback_query_id??null)) return;
require_once __DIR__.'/nuro_support11b7.php';
if (!$languageRequest && ns117_escape($pdo,$from_id,$Chat_type,$user,$text,$datain)) return;
// NURO: New ticket modules temporarily disabled; legacy support restored.

$channels_id = select("channels", "link", null, null, "FETCH_COLUMN");
$statusnote = false;
foreach (config_all('topic') as $report => $idreport) {
    if ($report == "reportnight")
        $reportnight = $idreport;
    if ($report == 'reporttest')
        $reporttest = $idreport;
    if ($report == 'errorreport')
        $errorreport = $idreport;
    if ($report == 'porsantreport')
        $porsantreport = $idreport;
    if ($report == 'backupfile')
        $reportbackup = $idreport;
    if ($report == 'buyreport')
        $buyreport = $idreport;
    if ($report == 'otherservice')
        $otherservice = $idreport;
    if ($report == 'paymentreport')
        $paymentreports = $idreport;

}
if ($setting['statusnamecustom'] == 'onnamecustom')
    $statusnote = true;
if ($setting['statusnoteforf'] == "0" && $user['agent'] == "f")
    $statusnote = false;
if ($user['username'] == "none" || $user['username'] == null || $user['username'] != $username) {
    update("user", "username", $username, "id", $from_id);
}
$lang_array = ['fa', 'en', 'ru', 'zh'];
if (!in_array($user['lang'], $lang_array)) {
    update("user", "lang", 'fa', "id", $from_id);
    $user['lang'] = 'fa';
}
if ($user['register'] == "none") {
    update("user", "register", time(), "id", $from_id);
}
if (!in_array($user['agent'], ["n", "n2", "f"]))
    update("user", "agent", "f", "id", $from_id);
#-----------User_Status------------#
if ($user['User_Status'] == "block" && !in_array($from_id, $admin_ids)) {
    $textblock = sprintf($textbotlang['users']['block']['descriptions'], $user['description_blocking']);
    sendmessage($from_id, $textblock, null, 'html');
    return;
}
$sessionTimeoutMin = max(0, intval($setting['session_timeout_min'] ?? 0));
$lastActive = intval($user['last_message_time']);
if (
    !$languageRequest && $sessionTimeoutMin > 0
    && $lastActive > 0
    && !in_array($user['step'], ['none', 'home', '', null, 'cart_to_cart_user', 'getresidcurrency', 'get_step_payment', 'get_step_payment_service', 'get_step_payment_buy', 'gettextticket', 'getextsupport', 'getmessageAsuser'], true)
    && !in_array($from_id, $admin_ids)
    && (time() - $lastActive) > $sessionTimeoutMin * 60
    && !in_array($text, ['/start', 'start'], true)
    && $datain != 'start'
    && strpos((string) $text, '/start ') === false
) {
    update("user", "Processing_value", "0", "id", $from_id);
    update("user", "Processing_value_one", "0", "id", $from_id);
    update("user", "Processing_value_tow", "0", "id", $from_id);
    update("user", "Processing_value_four", "0", "id", $from_id);
    step('home', $from_id);
    $pdo->prepare("UPDATE user SET last_message_time = ?, message_count = '1' WHERE id = ?")->execute([time(), $from_id]);
    clearSelectCache('user');
    sendmessage($from_id, $textbotlang['users']['sessionExpired'], $keyboard, 'html');
    return;
}
#---------anti spam--------------#
$timebot = time();
$TimeLastMessage = $timebot - intval($user['last_message_time']);
if (floor($TimeLastMessage / 60) >= 1) {
    $stmt = $pdo->prepare("UPDATE user SET last_message_time = ?, message_count = '1' WHERE id = ?");
    $stmt->execute([$timebot, $from_id]);
    clearSelectCache('user');
} else {
    if (!in_array($from_id, $admin_ids)) {
        $addmessage = intval($user['message_count']) + 1;
        update("user", "message_count", $addmessage, "id", $from_id);
        if (intval($addmessage) >= 35) {
            $User_Status = "block";
            $textblok = sprintf($textbotlang['users']['spam']['spamedReport'], $from_id);
            $Response = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['Admin']['manageUser']['manageUserBtn'], 'callback_data' => 'manageuser_' . $from_id],
                    ],
                ]
            ]);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $otherservice,
                    'text' => $textblok,
                    'parse_mode' => "HTML",
                    'reply_markup' => $Response
                ]);
            }
            update("user", "User_Status", $User_Status, "id", $from_id);
            update("user", "description_blocking", $textbotlang['users']['spam']['spamed'], "id", $from_id);
            sendmessage($from_id, $textbotlang['users']['spam']['spamedMessage'], null, 'html');
            return;
        }
    }
}


if ($Chat_type === 'private' && $user['step'] !== 'gettextSystemMessage'
    && preg_match('~^/start(?:@[A-Za-z0-9_]+)?\s+(\S+)\s*$~D', (string) $text, $referralStart)) {
    $affiliatesid = $referralStart[1];
    if (!in_array($affiliatesid, ['start', "usertest", "/start", "buy", "help"])) {
        if (!check_active_btn($setting['keyboardmain'], "text_affiliates")) {
            sendmessage($from_id, $textbotlang['users']['affiliates']['offaffiliates'], $keyboard, 'HTML');
            return;
        }
        $referrer = nuroFindReferrer($pdo, $affiliatesid);
        if ($referrer !== null) {
            $affiliatesid = (string) $referrer['id'];
            if ($affiliatesid === (string) $from_id) {
                sendmessage($from_id, $textbotlang['users']['affiliates']['invalidaffiliates'], null, 'HTML');
                return;
            }
            if (!nuroRegisterReferral($pdo, (string) $from_id, $affiliatesid, $textbotlang['common']['labels']['testServiceName'])) {
                sendmessage($from_id, $textbotlang['users']['affiliates']['affiliateedago'], null, 'HTML');
                return;
            }
            isValidInvitationCode($setting, $from_id, $user['verify']);
            $affiliateSettings = select('affiliates', '*', null, null, 'select');
            $referrerName = htmlspecialchars((string) $referrer['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $inviteeName = htmlspecialchars((string) $username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $welcome = ($affiliateSettings['Discount'] ?? '') === 'onDiscountaffiliates' && (int) $affiliateSettings['price_Discount'] > 0
                ? sprintf($textbotlang['users']['affiliates']['welcomeInvited'], $referrerName)
                : $textbotlang['users']['text_start'];
            sendmessage($from_id, $welcome, $keyboard, 'HTML');
            $joined = ($user['lang'] ?? 'fa') === 'fa'
                ? "👥 کاربر @$inviteeName با لینک شما وارد ربات شد."
                : sprintf($textbotlang['users']['affiliates']['newReferralJoined'], $inviteeName);
            sendmessage($affiliatesid, $joined, null, 'HTML');
        } else {
            sendmessage($from_id, $textbotlang['users']['text_start'], $keyboard, 'html');
            update("user", "Processing_value", "0", "id", $from_id);
            update("user", "Processing_value_one", "0", "id", $from_id);
            update("user", "Processing_value_tow", "0", "id", $from_id);
            update("user", "Processing_value_four", "0", "id", $from_id);
            step('home', $from_id);
        }
        return;
    } else {
        $text = $affiliatesid;
    }
}
if (intval($user['verify']) == 0 && !in_array($from_id, $admin_ids) && $setting['verifystart'] == "onverify") {
    $textverify = sprintf($textbotlang['users']['account']['notVerifiedNotice'], $setting['id_support']);
    sendmessage($from_id, $textverify, null, 'html');
    return;
}
;

#-----------roll------------#
if ($setting['roll_Status'] == "rolleon" && $user['roll_Status'] == 0 && (!nuroUiSameLabel($text, $textbotlang['keyboard']['acceptRulesButton']) and $datain != "acceptrule") && !in_array($from_id, $admin_ids)) {
    sendmessage($from_id, $textbotlang['textbot']['rules'], $confrimrolls, 'html');
    return;
}
if (nuroUiSameLabel($text, $textbotlang['keyboard']['acceptRules']) or $datain == "acceptrule") {
    deletemessage($from_id, $message_id);
    sendmessage($from_id, $textbotlang['users']['Rules'], $keyboard, 'html');
    $confrim = true;
    update("user", "roll_Status", $confrim, "id", $from_id);
    return;
}

#-----------Bot_Status------------#
if ($setting['Bot_Status'] == "botstatusoff" && !in_array($from_id, $admin_ids)) {
    sendmessage($from_id, $textbotlang['textbot']['botOff'], null, 'html');
    return;
}
#-----------/start------------#
if ($user['joinchannel'] != "active") {
    if (count($channels_id) != 0) {
        $channels = channel($channels_id);
        if ($datain == "confirmchannel") {
            if (count($channels) == 0) {
                if (preg_match('/^affiliates_([0-9]+)$/D', (string) $user['Processing_value_four'], $pending)
                    && check_active_btn($setting['keyboardmain'], 'text_affiliates')) {
                    nuroRegisterReferral($pdo, (string) $from_id, $pending[1], $textbotlang['common']['labels']['testServiceName']);
                    update('user', 'Processing_value_four', 'none', 'id', $from_id);
                }
                deletemessage($from_id, $message_id);
                sendmessage($from_id, $textbotlang['users']['text_start'], $keyboard, 'html');
                telegram('answerCallbackQuery', [
                    'callback_query_id' => $callback_query_id,
                    'text' => $textbotlang['users']['channel']['confirmed'],
                    'show_alert' => false,
                    'cache_time' => 5,
                ]);
                return;
            }
            $keyboardchannel = [
                'inline_keyboard' => [],
            ];
            foreach ($channels as $channel) {
                $channelremark = select("channels", "*", 'link', $channel, "select");
                if ($channelremark['remark'] == null)
                    continue;
                if ($channelremark['linkjoin'] == null)
                    continue;
                $keyboardchannel['inline_keyboard'][] = [
                    [
                        'text' => "{$channelremark['remark']}",
                        'url' => $channelremark['linkjoin']
                    ],
                ];
            }
            $keyboardchannel['inline_keyboard'][] = [['text' => $textbotlang['users']['channel']['confirmjoin'], 'callback_data' => "confirmchannel"]];
            $keyboardchannel = json_encode($keyboardchannel);
            Editmessagetext($from_id, $message_id, $textbotlang['textbot']['channel'], $keyboardchannel);
            telegram('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text' => $textbotlang['users']['channel']['notconfirmed'],
                'show_alert' => true,
                'cache_time' => 5,
            ]);
            return;
        }
        if (count($channels) != 0 && !in_array($from_id, $admin_ids)) {
            $keyboardchannel = [
                'inline_keyboard' => [],
            ];
            foreach ($channels as $channel) {
                $channelremark = select("channels", "*", 'link', $channel, "select");
                if ($channelremark['remark'] == null)
                    continue;
                if ($channelremark['linkjoin'] == null)
                    continue;
                $keyboardchannel['inline_keyboard'][] = [
                    [
                        'text' => "{$channelremark['remark']}",
                        'url' => $channelremark['linkjoin']
                    ],
                ];
            }
            $keyboardchannel['inline_keyboard'][] = [['text' => $textbotlang['users']['channel']['confirmjoin'], 'callback_data' => "confirmchannel"]];
            $keyboardchannel = json_encode($keyboardchannel);
            sendmessage($from_id, $textbotlang['textbot']['channel'], $keyboardchannel, 'html');
            return;
        }
    }
}
if ($Chat_type==='private') {
    if (in_array($datain,['cart_to_offline','startelegrams','aqayepardakht','zarinpal','variza','plisio','nowpayment','iranpay1','iranpay2','iranpay3','iranpay4','digitaltron'],true)) {
        nvAlert();return;
    }
    if (trim((string)$text)==='/cancel' && $datain===''){
        $currentNav=nvState();
        if($currentNav && in_array($user['step'],['get_step_payment','get_step_payment_buy','get_step_payment_service','cart_to_cart_user','home'],true)){
            $datain='v4:'.$currentNav['key'].':ask';
        }else{
            step('home',$from_id);
            sendmessage($from_id,$textbotlang['users']['back'],$keyboard,'HTML');
            return;
        }
    }
    if(preg_match('/^n10_custom:(account|wallet_home)$/D',(string)$datain,$n10)){
        if($user['step']!=='getprice'||(int)$user['Processing_value']!==(int)$message_id){nvAlert();return;}
        telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
        n10Fund($n10[1],false,true);return;
    }
    if($datain==='na3_dash')nvState([]);
    if(in_array($datain,['Add_Balance','nv_account_fund','kharidanbuh'],true) && in_array($user['step']??'',['getprice','getcountconfig'],true))$user['step']='home';
    if (nvRoute())return;
    if($datain==='nv_hist' || str_starts_with((string)$datain,'nv_hist:')){
        $datain='wallet_history'.substr($datain,7);$nvHistAccount=true;
    }
    if (in_array($datain,['backuser','wallet_home','Add_Balance','account','nv_account_fund'],true)||$languageMenu||in_array($text,['/start','/wallet'],true)) nvState([]);
    if ($datain==='nv_account_fund'){$datain='Add_Balance';$fromAccount=true;}
    if ($datain==='nv_support_back' && $user['step']==='gettextticket') {
        step('home',$from_id);$user['step']='home';$datain='support';
    }
}
if ($languageMenu) {
    step('nuro_language',$from_id);
    $lm=json_encode(['inline_keyboard'=>[[['text'=>'🇮🇷 فارسی','callback_data'=>'setlang:fa'],['text'=>'🇬🇧 English','callback_data'=>'setlang:en']],[['text'=>'🇷🇺 Русский','callback_data'=>'setlang:ru'],['text'=>'🇨🇳 中文','callback_data'=>'setlang:zh']]]]);
    if ($datain === 'nuro_language_menu' || $datain === 'ّchange_language') Editmessagetext($from_id,$message_id,'<b>زبان خود را انتخاب کنید | Choose your language</b>',$lm);
    else sendmessage($from_id,'<b>زبان خود را انتخاب کنید | Choose your language</b>',$lm,'HTML');
    return;
}
if ($languageChoice) {
    if (($user['step'] ?? '') !== 'nuro_language') {
        telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id,'text'=>'/language']);
        return;
    }
    $saveLanguage = $pdo->prepare("UPDATE user SET lang = ?, step = 'home' WHERE id = ? AND step = 'nuro_language'");
    $saveLanguage->execute([$nuroLang[1], $from_id]);
    if ($saveLanguage->rowCount() !== 1) {
        telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id,'text'=>'/language']);
        return;
    }
    clearSelectCache('user');
    $user['lang'] = $users['lang'] = $nuroLang[1];
    $user['step'] = $users['step'] = 'home';
    telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
    $textbotlang=languagechange();
    $keyboard=n5MainKeyboard($textbotlang,$setting,$user,$admin_idss);
    $home=sendmessage($from_id,$textbotlang['users']['back'],$keyboard,'HTML');
    if(!empty($home['ok']))deletemessage($from_id,$message_id);
    else Editmessagetext($from_id,$message_id,$textbotlang['users']['back'],json_encode(['inline_keyboard'=>[[['text'=>$textbotlang['users']['backbtn'],'callback_data'=>'backuser']]]]));
    return;
}
if($Chat_type==='private' && ($user['lang']??'fa')==='fa'){
    if($datain==='nt_return'){
        if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
        if(in_array($user['step']??'',['gettextticket','getextuserfors','statusnamecustom','get_number','gettimecustomvol','getvolumecustomusername','getvolumecustomuser','endstepusers','endstepuser','payment'],true)){
            ns117_reset_state($pdo,$from_id,$user);
        }
        require_once __DIR__.'/nuro_edu_user.php';
        neu_render($from_id,$message_id,$textbotlang['textbot']['tariffListDesc'],json_decode(ntMenu($textbotlang),true)['inline_keyboard']);
        return;
    }
    if ($datain === 'nt_buy' && !empty($callback_query_id)) {
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    }
    $ntFromTariff=ntOrigin((string)$datain,$update['callback_query']['message']??[]);
    if($ntFromTariff){
        $datain=['nt_buy'=>'buy','nt_help'=>'helpbtns','nt_support'=>'supportbtns'][$datain]??$datain;
    }
}
if(in_array($datain,['n11_track','n11_refresh'],true) && $Chat_type==='private'){
    telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
    if(!check_active_btn($setting['keyboardmain'],'text_support'))return;
    require_once __DIR__.'/nuro_edu_user.php';
    $rows=[[['text'=>n5('🔄 به‌روزرسانی','🔄 Refresh','🔄 Обновить','🔄 刷新'),'callback_data'=>'n11_refresh']],[nvB('prev','supportbtns'),nvB('home','backuser')]];
    neu_render($from_id,$message_id,n11Tickets($pdo,$from_id),$rows);
    return;
}
if ($datain === 'wallet_home' || ($datain === '' && ($text === '/wallet'
    || ($text !== '' && nuroPlainIcons($text) === nuroPlainIcons($textbotlang['textbot']['accountWallet'] ?? ''))
    || (($user['lang'] ?? 'fa') === 'fa' && nuroPlainIcons($text) === 'کیف پول من')))) {
    $fa = ($user['lang'] ?? 'fa') === 'fa';
    $balance = $user['Balance'] ?? 0;
    $label = match ($user['lang'] ?? 'fa') { 'en'=>'👛 NuroTunnel Wallet','ru'=>'👛 Кошелёк NuroTunnel','zh'=>'👛 NuroTunnel 钱包',default=>'👛 کیف پول نوروتونل' };
    $balanceLabel=nvText((int)$balance<0?'debt':'balance');
    $body = "<b>$label</b>\n\n$balanceLabel\n<b>" . number_format(abs((int) $balance)) . ($fa ? ' تومان' : ' toman') . '</b>';
    try {
        $pending = $pdo->prepare("SELECT p.id_order, f.status FROM nuro_payment_fulfillment f
            JOIN payment_report p ON BINARY p.id_order = BINARY f.order_id WHERE p.id_user = ? AND p.payment_Status = 'paid'
              AND f.status IN ('queued','processing','failed','review') ORDER BY f.updated_at DESC LIMIT 3");
        $pending->execute([$from_id]);
        foreach ($pending->fetchAll(PDO::FETCH_ASSOC) as $payment) {
            $reference = htmlspecialchars((string) $payment['id_order'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $status = in_array($payment['status'], ['queued', 'processing'], true)
                ? ($fa ? 'در حال پردازش' : 'Processing') : ($fa ? 'در انتظار بررسی' : 'Needs review');
            $body .= "\n\n⏳ $status · <code>$reference</code>";
        }
    } catch (Throwable $e) {
        if ((string) $e->getCode() !== '42S02') {
            error_log('Nuro wallet status lookup: ' . $e->getCode());
        }
    }
    if ($datain === 'wallet_home' && !empty($callback_query_id)) {
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    }
    if (in_array($user['step'] ?? '', ['getprice', 'get_step_payment','cart_to_cart_user','getresidcurrency','get_step_payment_service','get_step_payment_buy','get_code_user'], true)) {
        step('home', $from_id);
    }
    $rows = [
        [
            ['text' => nvText('fund'), 'callback_data' => 'Add_Balance', 'style' => 'success'],
            ['text' => nvText('history'), 'callback_data' => 'wallet_history'],
        ],
        [
            ['text' => nvText('account'), 'callback_data' => 'account'],
            ['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser'],
        ],
    ];
    require_once __DIR__ . '/nuro_edu_user.php';
    require_once __DIR__.'/nuro_agent3b.php';
    if((nxOpen($from_id)['state']??'')==='due')array_unshift($rows,[na3_btn(n5('🧾 فاکتور نمایندگی','🧾 Partner invoice','🧾 Счёт партнёра','🧾 代理账单'),'na3_track')]);
    neu_render($from_id, $datain === 'wallet_home' ? $message_id : 0, $body, $rows);
    return;
}
$r14Origin=$datain??'';
if($Chat_type==='private' && in_array($r14Origin,['r14_buy','r14_list','r14_return','r14_trial'],true)){
    $datain=match($r14Origin){'r14_buy','r14_trial'=>'buy','r14_list'=>'backorder',default=>'extendbtn'};
    if($r14Origin==='r14_return' && ($user['step']??'')==='statusnamecustom'){step('home',$from_id);$user['step']='home';}
    if($datain==='buy'){
        $r14Footer=nuroCommerceFooter($r14Origin==='r14_trial'?'backorder':'r14_return',$textbotlang);
        $r14Shop=json_decode($list_marzban_panel_user,true);
        array_pop($r14Shop['inline_keyboard']);
        $r14Shop['inline_keyboard'][]=$r14Footer;
        $list_marzban_panel_user=json_encode($r14Shop);
    }
}
require_once __DIR__.'/nuro_agent3b.php';
if (na3_route($from_id,$message_id,$datain,$text,$user,$setting,$username,$admin_ids,$Chat_type)) return;
// Keep wheel navigation local to its current private-chat message.
if ($datain==='nw6_close') {
    $current=nw7UiGet($pdo,(string)$from_id);
    $active=$current>0 && $current===(int)$message_id;
    telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id,'text'=>$active?'':'این منو قدیمی است.']);
    if(!$active)return;
    nw8Close($pdo,$from_id,$message_id);
    $datain='backuser';
}
if ($text == "/start" || $datain == "start" || $text == "start") {
    if (!empty($nuroNewUser) || in_array($user['step'], ['none','nuro_language'], true)) {
        step('nuro_language',$from_id);
        sendmessage($from_id,'<b>زبان خود را انتخاب کنید | Choose your language</b>',json_encode(['inline_keyboard'=>[[['text'=>'🇮🇷 فارسی','callback_data'=>'setlang:fa'],['text'=>'🇬🇧 English','callback_data'=>'setlang:en']],[['text'=>'🇷🇺 Русский','callback_data'=>'setlang:ru'],['text'=>'🇨🇳 中文','callback_data'=>'setlang:zh']]]]),'html'); return;
    }

    sendmessage($from_id, $textbotlang['users']['text_start'], $keyboard, "html");
    update("user", "Processing_value", "0", "id", $from_id);
    update("user", "Processing_value_one", "0", "id", $from_id);
    update("user", "Processing_value_tow", "0", "id", $from_id);
    update("user", "Processing_value_four", "0", "id", $from_id);
    step('home', $from_id);
    return;
} elseif ($text == "version") {
    sendmessage($from_id, file_get_contents('version'), null, 'html');
} elseif (nuroUiSameLabel($text, $textbotlang['users']['backbtn']) || in_array(trim((string)$text), ["بازگشت به منوی اصلی", "🏠 بازگشت به منوی اصلی", "بازگشت به منوی اصلی 🏠"], true) || $datain == "backuser") {
    if ($datain == "backuser")
        deletemessage($from_id, $message_id);
    $message_id = sendmessage($from_id, $textbotlang['users']['back'], $keyboard, 'html');
    step('home', $from_id);
    update("user", "Processing_value", "0", "id", $from_id);
    update("user", "Processing_value_one", "0", "id", $from_id);
    update("user", "Processing_value_tow", "0", "id", $from_id);
    update("user", "Processing_value_four", "0", "id", $from_id);
    return;
} elseif ($user['step'] == 'get_number') {
    if (empty($user_phone)) {
        sendmessage($from_id, $textbotlang['users']['number']['false'], $request_contact, 'html');
        return;
    }
    if ($contact_id != $from_id) {
        sendmessage($from_id, $textbotlang['users']['number']['warning'], $request_contact, 'html');
        return;
    }
    if ($setting['iran_number'] == "onAuthenticationiran" && !preg_match("/989[0-9]{9}$/", $user_phone)) {
        sendmessage($from_id, $textbotlang['users']['number']['erroriran'], $request_contact, 'html');
        return;
    }
    sendmessage($from_id, $textbotlang['users']['number']['active'], json_encode(['inline_keyboard' => [], 'remove_keyboard' => true]), 'html');
    sendmessage($from_id, $textbotlang['users']['text_start'], $keyboard, 'html');
    update("user", "number", $user_phone, "id", $from_id);
    step('home', $from_id);
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['purchasedServices']) || $text === '/services'
    || in_array($datain, ['backorder', 'next_page', 'previous_page'], true)
    || preg_match('/^services_page:([1-9][0-9]{0,5})$/D', (string) $datain, $servicesPage)) {
    $fa = ($user['lang'] ?? 'fa') === 'fa';
    $where = "id_user = ? AND Status IN ('active','end_of_time','end_of_volume','sendedwarn','send_on_hold')";
    $countQuery = $pdo->prepare("SELECT COUNT(*) FROM invoice WHERE $where");
    $countQuery->execute([$from_id]);
    $count = (int) $countQuery->fetchColumn();
    $perPage = 20;
    $lastPage = max(1, (int) ceil($count / $perPage));
    $page = match ($datain) {
        'next_page' => (int) $user['pagenumber'] + 1,
        'previous_page' => (int) $user['pagenumber'] - 1,
        default => (int) ($servicesPage[1] ?? 1),
    };
    $page = max(1, min($page, $lastPage));
    $rows = [];
    if ($count > 0) {
        $offset = ($page - 1) * $perPage;
        $query = $pdo->prepare("SELECT id_invoice, username, note, Service_location, name_product FROM invoice WHERE $where
            ORDER BY time_sell DESC, id_invoice DESC LIMIT $perPage OFFSET $offset");
        $query->execute([$from_id]);
        while ($item = $query->fetch(PDO::FETCH_ASSOC)) {
            $label = n5Flag($item['Service_location']).' '.(n13Trial($item,$textbotlang)?n5('⚡ تست','⚡ Trial','⚡ Пробная','⚡ 试用').' ┃ ':'').$item['username'];
            if (($setting['statusnamecustom'] ?? '') === 'onnamecustom' && trim((string) $item['note']) !== '') {
                $label .= ' | ' . $item['note'];
            }
            $rows[] = [['text' => $label, 'callback_data' => 'product_' . $item['id_invoice']]];
        }
    }

    $hasServices = $rows !== [];
    $body = $hasServices ? $textbotlang['users']['sell']['service_sell'] : $textbotlang['users']['sell']['service_not_available'];
    if ($hasServices) {
        $rows[] = [['text' => $textbotlang['users']['search']['title'], 'callback_data' => 'searchservice']];
        if ($page < $lastPage) {
            $rows[] = [['text' => $fa ? '➡️ صفحه بعد' : $textbotlang['users']['page']['next'], 'callback_data' => 'services_page:' . ($page + 1)]];
        }
    } elseif (check_active_btn($setting['keyboardmain'], 'text_sell')) {
        $rows[] = [['text' => $textbotlang['textbot']['sell'], 'callback_data' => 'buy', 'style' => 'success']];
    }
    if (($setting['NotUser'] ?? '') === 'onnotuser') {
        $rows[] = [['text' => $textbotlang['users']['page']['notusernameme'], 'callback_data' => 'notusernameme']];
    }
    $footer = [['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['keyboard']['backToMainMenu'], 'callback_data' => 'backuser']];
    if($r14Origin==='r14_list')$footer=nuroCommerceFooter('r14_return',$textbotlang);
    if ($hasServices && $page > 1) {
        array_unshift($footer, ['text' => $fa ? '↩️ صفحه قبل' : $textbotlang['users']['page']['previous'], 'callback_data' => 'services_page:' . ($page - 1)]);
    }
    $rows[] = $footer;
    $markup = json_encode(['inline_keyboard' => $rows], JSON_UNESCAPED_UNICODE);
    if (in_array($user['step'] ?? '', ['getusernameinfo', 'getuseragnetservice'], true)) {
        step('home', $from_id);
    }
    update('user', 'pagenumber', $page, 'id', $from_id);
    if (!empty($datain)) {
        Editmessagetext($from_id, $message_id, $body, $markup);
    } else {
        sendmessage($from_id, $body, $markup, 'HTML');
    }
} elseif ($datain == "notusernameme") {
    $fa = ($user['lang'] ?? 'fa') === 'fa';
    $returnToServices = json_encode(['inline_keyboard' => [[
        ['text' => $fa ? '↩️ صفحه قبل' : $textbotlang['users']['page']['previous'], 'callback_data' => 'backorder'],
        ['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser'],
    ]]], JSON_UNESCAPED_UNICODE);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['sendUsername'], $returnToServices);
    step('getusernameinfo', $from_id);
} elseif ($user['step'] == "getusernameinfo") {
    if (empty($text))
        return;
    $usernameconfig = $text;
    update("user", "Processing_value", $usernameconfig, "id", $from_id);
    sendmessage($from_id, n8Shop(), $list_marzban_panel_user, 'html');
    step('getdata', $from_id);
} elseif (preg_match('/locationnotuser_(.*)/', $datain, $dataget)) {
    $marzban_list_get = select("marzban_panel", "*", "code_panel", $dataget[1]);
    update("user", "Processing_value_four", $marzban_list_get['code_panel'], "id", $from_id);
    $DataUserOut = $ManagePanel->DataUser($marzban_list_get['name_panel'], $user['Processing_value']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        if ($DataUserOut['msg'] == "User not found") {
            sendmessage($from_id, $textbotlang['users']['status']['notUsernameGet'], $keyboard, 'html');
            step('home', $from_id);
            return;
        }
        sendmessage($from_id, $textbotlang['users']['status']['error'], $keyboard, 'html');
        step('home', $from_id);
        return;
    }
    savedata("clear", "username", $DataUserOut['username']);
    savedata("save", "code_panel", $marzban_list_get['code_panel']);
    #-------------[ status ]----------------#
    $status = $DataUserOut['status'];
    $status_var = [
        'active' => $textbotlang['users']['status']['active'],
        'limited' => $textbotlang['users']['status']['limited'],
        'disabled' => $textbotlang['users']['status']['disabled'],
        'deactivev' => $textbotlang['users']['status']['disabled'],
        'expired' => $textbotlang['users']['status']['expired'],
        'on_hold' => $textbotlang['users']['status']['on_hold'],
        'Unknown' => $textbotlang['users']['status']['unknown']
    ][$status];
    #--------------[ expire ]---------------#
    $expirationDate = $DataUserOut['expire'] ? jdate('Y/m/d', $DataUserOut['expire']) : $textbotlang['users']['status']['unlimited'];
    #-------------[ data_limit ]----------------#
    $LastTraffic = $DataUserOut['data_limit'] ? formatBytes($DataUserOut['data_limit']) : $textbotlang['users']['status']['unlimited'];
    #---------------[ RemainingVolume ]--------------#
    $output = $DataUserOut['data_limit'] - $DataUserOut['used_traffic'];
    $RemainingVolume = $DataUserOut['data_limit'] ? formatBytes($output) : $textbotlang['common']['labels']['unlimitedShort'];
    #---------------[ used_traffic ]--------------#
    $usedTrafficGb = $DataUserOut['used_traffic'] ? formatBytes($DataUserOut['used_traffic']) : $textbotlang['users']['status']['notConsumed'];
    #--------------[ day ]---------------#
    $timeDiff = $DataUserOut['expire'] - time();
    $day = $DataUserOut['expire'] ? floor($timeDiff / 86400) . $textbotlang['users']['status']['day'] : $textbotlang['users']['status']['unlimited'];
    #-----------------------------#


    $keyboardinfo = [
        'inline_keyboard' => [
            [
                ['text' => $DataUserOut['username'], 'callback_data' => "username"],
                ['text' => $textbotlang['users']['status']['username'], 'callback_data' => 'username'],
            ],
            [
                ['text' => $status_var, 'callback_data' => 'status_var'],
                ['text' => $textbotlang['users']['status']['stateus'], 'callback_data' => 'status_var'],
            ],
            [
                ['text' => $expirationDate, 'callback_data' => 'expirationDate'],
                ['text' => $textbotlang['users']['status']['expirationDate'], 'callback_data' => 'expirationDate'],
            ],
            [],
            [
                ['text' => $day, 'callback_data' => $textbotlang['common']['units']['dayShort']],
                ['text' => $textbotlang['users']['status']['daysleft'], 'callback_data' => 'day'],
            ],
            [
                ['text' => $LastTraffic, 'callback_data' => 'LastTraffic'],
                ['text' => $textbotlang['users']['status']['lastTraffic'], 'callback_data' => 'LastTraffic'],
            ],
            [
                ['text' => $usedTrafficGb, 'callback_data' => 'expirationDate'],
                ['text' => $textbotlang['users']['status']['usedTrafficGb'], 'callback_data' => 'expirationDate'],
            ],
            [
                ['text' => $RemainingVolume, 'callback_data' => 'RemainingVolume'],
                ['text' => $textbotlang['users']['status']['remainingVolume'], 'callback_data' => 'RemainingVolume'],
            ]
        ]
    ];
    $marzbanstatusextra = config_get('shop', "statusextra");
    if ($marzbanstatusextra == "onextra") {
        $keyboardinfo['inline_keyboard'][] = [
            ['text' => $textbotlang['users']['extend']['title'], 'callback_data' => 'extends_' . $DataUserOut['username'] . "_" . $dataget[1]],
            ['text' => $textbotlang['users']['extraVolume']['sellextra'], 'callback_data' => 'Extra_volumes'],
        ];
    } else {
        $keyboardinfo['inline_keyboard'][] = [['text' => $textbotlang['users']['extend']['title'], 'callback_data' => 'extends_' . $DataUserOut['username'] . "_" . $dataget[1]]];
    }
    $keyboardinfo = json_encode($keyboardinfo);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['info'], $keyboardinfo);
    sendmessage($from_id, $textbotlang['users']['selectoption'], $keyboard, 'html');
    step('home', $from_id);
} elseif (preg_match('/^product_(\w+)/', $datain, $dataget) || preg_match('/updateproduct_(\w+)/', $datain, $dataget) || $user['step'] == "getuseragnetservice" || $datain == "productcheckdata") {
    if ($user['step'] == "getuseragnetservice") {
        $username = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        $sql = "SELECT * FROM invoice WHERE (username LIKE CONCAT('%', :username, '%') OR note  LIKE CONCAT('%', :notes, '%') OR Volume LIKE CONCAT('%',:Volume, '%') OR Service_time LIKE CONCAT('%',:Service_time, '%')) AND id_user = :id_user AND (status = 'active' OR status = 'end_of_time'  OR status = 'end_of_volume' OR status = 'sendedwarn' OR Status = 'send_on_hold')";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':Service_time', $username, PDO::PARAM_STR);
        $stmt->bindParam(':Volume', $username, PDO::PARAM_STR);
        $stmt->bindParam(':notes', $username, PDO::PARAM_STR);
        $stmt->bindParam(':id_user', $from_id);
        $stmt->execute();
    } elseif ($datain == "productcheckdata") {
        $username = $user['Processing_value'];
        $sql = "SELECT * FROM invoice WHERE username = :username AND id_user = :id_user";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':id_user', $from_id);
        $stmt->execute();
    } elseif ($datain[0] == "u") {
        $username = $dataget[1];
        $sql = "SELECT * FROM invoice WHERE id_invoice = :username AND id_user = :id_user";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':id_user', $from_id);
        $stmt->execute();
        telegram('answerCallbackQuery', array(
            'callback_query_id' => $callback_query_id,
            'text' => $textbotlang['keyboard']['infoRefreshed'],
            'show_alert' => false,
            'cache_time' => 5,
        ));
    } else {
        $username = $dataget[1];
        $sql = "SELECT * FROM invoice WHERE id_invoice = :username AND id_user = :id_user";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':id_user', $from_id);
        $stmt->execute();
    }
    if ($user['step'] == "getuseragnetservice" && $stmt->rowCount() > 1) {
        $countservice = $stmt->rowCount();
        $pages = 1;
        update("user", "pagenumber", $pages, "id", $from_id);
        $page = 1;
        $items_per_page = 20;
        $start_index = ($page - 1) * $items_per_page;
        $keyboardlists = [
            'inline_keyboard' => [],
        ];
        if ($setting['statusnamecustom'] == 'onnamecustom') {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data = "";
                if ($row != null)
                    $data = " | {$row['note']}";
                $keyboardlists['inline_keyboard'][] = [
                    [
                        'text' => "✨" . $row['username'] . $data . "✨",
                        'callback_data' => "product_" . $row['id_invoice']
                    ],
                ];
            }
        } else {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $keyboardlists['inline_keyboard'][] = [
                    [
                        'text' => "✨" . $row['username'] . "✨",
                        'callback_data' => "product_" . $row['id_invoice']
                    ],
                ];
            }
        }
        $backuser = [
            [
                'text' => $textbotlang['keyboard']['backToMainMenu'],
                'callback_data' => 'backuser'
            ]
        ];
        if ($setting['NotUser'] == "onnotuser") {
            $keyboardlists['inline_keyboard'][] = [['text' => $textbotlang['users']['page']['notusernameme'], 'callback_data' => 'notusernameme']];
        }
        $keyboardlists['inline_keyboard'][] = $backuser;
        $keyboard_json = json_encode($keyboardlists);
        sendmessage($from_id, strtr($textbotlang['users']['status']['servicesFound'], ['{countservice}' => $countservice]), $keyboard_json, 'html');
        step("home", $from_id);
        return;
    }
    $nameloc = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$nameloc) {
        sendmessage($from_id, $textbotlang['users']['status']['infoUnavailable'], $keyboard, 'html');
        step('home', $from_id);
        return;
    }
    $username = $nameloc['id_invoice'];
    if (!in_array($nameloc['Status'], ['active', 'end_of_time', 'end_of_volume', 'sendedwarn', 'send_on_hold'])) {
        sendmessage($from_id, $textbotlang['users']['status']['infoUnavailable'], $keyboard, 'html');
        step('home', $from_id);
        return;
    }
    $marzban = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if ($marzban['name_panel'] != null) {
        update("user", "Processing_value_four", $marzban['name_panel'], "id", $from_id);
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if (isset($DataUserOut['msg']) && $DataUserOut['msg'] == "User not found") {
        $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
        if (isset($DataUserOut['msg']) && $DataUserOut['msg'] == "User not found") {
            update("invoice", "Status", "disabledn", "id_invoice", $nameloc['id_invoice']);
            sendmessage($from_id, $textbotlang['users']['status']['userNotFound'], $keyboard, 'html');
            step('home', $from_id);
            return;
        }
    }
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['panelNotConnected'], $keyboard, 'html');
        step('home', $from_id);
        return;
    }
    if ($DataUserOut['online_at'] == "online") {
        $lastonline = $textbotlang['common']['connection']['onlineAlt'];
    } elseif ($DataUserOut['online_at'] == "offline") {
        $lastonline = $textbotlang['common']['connection']['offlineAlt'];
    } else {
        if (isset($DataUserOut['online_at']) && $DataUserOut['online_at'] !== null) {
            $dateTime = new DateTime($DataUserOut['online_at'], new DateTimeZone('UTC'));
            $dateTime->setTimezone(new DateTimeZone('Asia/Tehran'));
            $lastonline = jdate('Y/m/d H:i:s', $dateTime->getTimestamp());
        } else {
            $lastonline = $textbotlang['common']['connection']['notConnectedAlt'];
        }
    }
    #-------------status----------------#
    $status = $DataUserOut['status'] ?? 'Unknown';
    $status_var = [
        'active' => $textbotlang['users']['status']['active'],
        'limited' => $textbotlang['users']['status']['limited'],
        'disabled' => $textbotlang['users']['status']['disabled'],
        'expired' => $textbotlang['users']['status']['expired'],
        'on_hold' => $textbotlang['users']['status']['on_hold'],
        'Unknown' => $textbotlang['users']['status']['unknown'],
        'deactivev' => $textbotlang['users']['status']['disabled'],
    ][$status] ?? $textbotlang['users']['status']['unknown'];
    #--------------[ expire ]---------------#
    $expirationDate = $DataUserOut['expire'] ? jdate('Y/m/d', $DataUserOut['expire']) : $textbotlang['users']['status']['unlimited'];
    #-------------[ data_limit ]----------------#
    $LastTraffic = $DataUserOut['data_limit'] ? formatBytes($DataUserOut['data_limit']) : $textbotlang['users']['status']['unlimited'];
    #---------------[ RemainingVolume ]--------------#
    $output = $DataUserOut['data_limit'] - $DataUserOut['used_traffic'];
    $RemainingVolume = $DataUserOut['data_limit'] ? formatBytes($output) : $textbotlang['common']['labels']['unlimitedShort'];
    #---------------[ used_traffic ]--------------#
    $usedTrafficGb = $DataUserOut['used_traffic'] ? formatBytes($DataUserOut['used_traffic']) : $textbotlang['users']['status']['notConsumed'];
    #--------------[ day ]---------------#
    $timeDiff = $DataUserOut['expire'] - time();
    if ($timeDiff < 0) {
        $day = 0;
    } else {
        $day = "";
        $timemonth = floor($timeDiff / 2592000);
        if ($timemonth > 0) {
            $day .= $timemonth . $textbotlang['users']['status']['month'];
            $timeDiffday = $timeDiff - (2592000 * $timemonth);
        } else {
            $timeDiffday = $timeDiff;
        }
        $timereminday = floor($timeDiffday / 86400);
        if ($timereminday > 0) {
            $day .= $timereminday . $textbotlang['users']['status']['day'];
        }
        $timehoures = intval(($timeDiffday - ($timereminday * 86400)) / 3600);
        if ($timehoures > 0) {
            $day .= $timehoures . $textbotlang['users']['status']['hour'];
        }
        $timehoursall = $timeDiffday - ($timereminday * 86400);
        $timehoursall = $timehoursall - ($timehoures * 3600);
        $timeminuts = intval($timehoursall / 60);
        if ($timeminuts > 0) {
            $day .= $timeminuts . $textbotlang['users']['status']['min'];
        }
        $day .= $textbotlang['common']['labels']['remainingSuffix'];
    }
    #--------------[ subsupdate ]---------------#
    if ($DataUserOut['sub_updated_at'] !== null) {
        $sub_updated = $DataUserOut['sub_updated_at'];
        $dateTime = new DateTime($sub_updated, new DateTimeZone('UTC'));
        $dateTime->setTimezone(new DateTimeZone('Asia/Tehran'));
        $lastupdate = jdate('Y/m/d H:i:s', $dateTime->getTimestamp());
    }
    #--------------[ Percent ]---------------#
    if ($DataUserOut['data_limit'] != null && $DataUserOut['used_traffic'] != null) {
        $Percent = ($DataUserOut['data_limit'] - $DataUserOut['used_traffic']) * 100 / $DataUserOut['data_limit'];
    } else {
        $Percent = "100";
    }
    if ($Percent < 0)
        $Percent = -($Percent);
    $Percent = round($Percent, 2);
    $keyboardsetting = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backlist'], 'callback_data' => 'backorder'],
            ]
        ]
    ]);
    if ($marzban['type'] == "ibsng" || $marzban['type'] == "mikrotik") {
        $userpassword = strtr($textbotlang['users']['status']['servicePassword'], ['{subscription_url}' => $DataUserOut['subscription_url']]);
    } else {
        $userpassword = "";
    }
    if ($marzban['type'] == "Manualsale") {
        $userinfo = select("manualsell", "*", "username", $nameloc['username'], "select");
        $textinfo = sprintf($textbotlang['users']['status']['infoBasic'], $status_var, $DataUserOut['username'], $nameloc['id_invoice'], $userinfo['contentrecord']);
        if ($user['step'] == "getuseragnetservice") {
            sendmessage($from_id, $textinfo, $keyboardsetting, 'html');
        } elseif ($datain == "productcheckdata") {
            deletemessage($from_id, $message_id);
            sendmessage($from_id, $textinfo, $keyboardsetting, 'html');
        } else {
            Editmessagetext($from_id, $message_id, $textinfo, $keyboardsetting);
        }
        return;
    }
    $nameconfig = "";
    if ($nameloc['note'] != null) {
        $nameconfig = strtr($textbotlang['users']['status']['configNote'], ['{note}' => $nameloc['note']]);
    }
    $stmt = $pdo->prepare("SELECT value FROM service_other WHERE username = :username AND type = 'extend_user' AND status = 'paid' ORDER BY time DESC");
    $stmt->execute([
        ':username' => $nameloc['username'],
    ]);
    if ($stmt->rowCount() != 0) {
        $service_other = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!($service_other == false || !(is_string($service_other['value']) && is_array(json_decode($service_other['value'], true))))) {
            $service_other = json_decode($service_other['value'], true);
            $codeproduct = select("product", "*", "code_product", $service_other['code_product'], "select");
            if ($codeproduct != false) {
                $nameloc['name_product'] = $codeproduct['name_product'];
                $nameloc['Volume'] = $codeproduct['Volume_constraint'];
                $nameloc['Service_time'] = $codeproduct['Service_time'];
            }
        }
    }
    #-----------------------------#
    $statustimeextra = config_get('shop', "statustimeextra");
    $marzbanstatusextra = config_get('shop', "statusextra");
    $statusdisorder = config_get('shop', "statusdisorder");
    $statuschangeservice = config_get('shop', "statuschangeservice");
    $statusshowconfig = config_get('shop', "configshow");
    $statusremoveserveice = config_get('shop', "backserviecstatus");
    if (!in_array($status, ["active", "on_hold", "disabled", "Unknown"])) {
        $textinfo = sprintf($textbotlang['users']['status']['infoDetailed'], $status_var, $DataUserOut['username'], $nameloc['Service_location'], $nameloc['name_product'], $lastonline, $LastTraffic, $usedTrafficGb, $RemainingVolume, $Percent, $expirationDate, $day, $nameconfig);

        $keyboardsetting = [
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['extend']['title'], 'callback_data' => 'extend_' . $username],
                    ['text' => $textbotlang['users']['extraVolume']['sellextra'], 'callback_data' => 'Extra_volume_' . $username],
                ],
                [
                    ['text' => $textbotlang['keyboard']['deleteService'], 'callback_data' => 'removeauto-' . $username],
                    ['text' => $textbotlang['users']['extraTime']['title'], 'callback_data' => 'Extra_time_' . $username],
                ],
                [
                    ['text' => $textbotlang['users']['status']['backlist'], 'callback_data' => 'backorder'],
                ]
            ]
        ];
        if ($marzban['type'] == "ibsng" || $marzban['type'] == "mikrotik") {
            unset($keyboardsetting['inline_keyboard'][1][1]);
            unset($keyboardsetting['inline_keyboard'][0]);
        }
        if ($statustimeextra == "offtimeextraa")
            unset($keyboardsetting['inline_keyboard'][1][1]);
        if ($marzbanstatusextra == "offextra")
            unset($keyboardsetting['inline_keyboard'][0][1]);
        $keyboardsetting['inline_keyboard'] = array_values($keyboardsetting['inline_keyboard']);
        $keyboardsetting = json_encode($keyboardsetting);
    } else {
        $marzbancount = select("marzban_panel", "*", "status", "active", "count");
        if ($DataUserOut['status'] == "active") {
            $namestatus = $textbotlang['users']['status']['btnTurnOff'];
        } else {
            $namestatus = $textbotlang['users']['status']['btnTurnOn'];
        }
        $keyboarddate = array(
            'updateinfo' => array(
                'text' => $textbotlang['keyboard']['refreshInfo'],
                'callback_data' => "updateproduct_"
            ),
            'linksub' => array(
                'text' => $textbotlang['users']['status']['linksub'],
                'callback_data' => "subscriptionurl_"
            ),
            'config' => array(
                'text' => $textbotlang['users']['status']['config'],
                'callback_data' => "config_"
            ),
            'extend' => array(
                'text' => $textbotlang['users']['extend']['title'],
                'callback_data' => "extend_"
            ),
            'changelink' => array(
                'text' => $textbotlang['users']['changeLink']['btnTitle'],
                'callback_data' => "changelink_"
            ),
            'removeservice' => array(
                'text' => $textbotlang['users']['status']['removeservice'],
                'callback_data' => "removeserviceuser_"
            ),
            'changenameconfig' => array(
                'text' => $textbotlang['users']['status']['btnEditNote'],
                'callback_data' => "changenote_"
            ),
            'Extra_volume' => array(
                'text' => $textbotlang['users']['extraVolume']['sellextra'],
                'callback_data' => "Extra_volume_"
            ),
            'Extra_time' => array(
                'text' => $textbotlang['users']['extraTime']['title'],
                'callback_data' => "Extra_time_"
            ),
            'changestatus' => array(
                'text' => $namestatus,
                'callback_data' => "changestatus_"
            ),
            'transfor' => array(
                'text' => $textbotlang['users']['transfer']['title'],
                'callback_data' => "transfer_"
            ),
            'change-location' => array(
                'text' => $textbotlang['users']['changeLocation']['title'],
                'callback_data' => "changeloc_"
            ),
            'ekhtelal' => array(
                'text' => $textbotlang['keyboard']['sendDisruptionReport'],
                'callback_data' => "disorder-"
            )
        );
        if ($nameloc['name_product'] == $textbotlang['common']['labels']['testService1']) {
            unset($keyboarddate['transfor']);
            unset($keyboarddate['Extra_time']);
            unset($keyboarddate['removeservice']);
        }
        if ($marzban['type'] == "ibsng" || $marzban['type'] == "mikrotik") {
            unset($keyboarddate['linksub']);
            unset($keyboarddate['config']);
            unset($keyboarddate['extend']);
            unset($keyboarddate['changestatus']);
            unset($keyboarddate['change-location']);
            unset($keyboarddate['changelink']);
            unset($keyboarddate['Extra_volume']);
            unset($keyboarddate['Extra_time']);
        }
        if ($marzban['type'] == "WGDashboard") {
            unset($keyboarddate['config']);
            unset($keyboarddate['changestatus']);
            unset($keyboarddate['change-location']);
            unset($keyboarddate['changelink']);
        }
        if ($marzban['status_extend'] == "off_extend") {
            unset($keyboarddate['Extra_time']);
            unset($keyboarddate['Extra_volume']);
            unset($keyboarddate['extend']);
        }
        if ($statusremoveserveice == "off")
            unset($keyboarddate['removeservice']);
        if ($statusshowconfig == "offconfig")
            unset($keyboarddate['config']);
        if ($marzban['type'] == "hiddify") {
            unset($keyboarddate['changelink']);
            unset($keyboarddate['changestatus']);
            unset($keyboarddate['config']);
        }
        if ($statusdisorder == "offdisorder")
            unset($keyboarddate['ekhtelal']);
        if ($nameloc['Service_time'] == "0")
            unset($keyboarddate['Extra_time']);
        if ($nameloc['Volume'] == "0") {
            unset($keyboarddate['Extra_volume']);
            unset($keyboarddate['Extra_time']);
        }
        if ($statuschangeservice == "offstatus")
            unset($keyboarddate['changestatus']);
        if ($setting['statusnamecustom'] == 'offnamecustom')
            unset($keyboarddate['changenameconfig']);
        if ($marzbancount == 1)
            unset($keyboarddate['change-location']);
        if ($marzban['changeloc'] == "offchangeloc")
            unset($keyboarddate['change-location']);
        if ($statustimeextra == "offtimeextraa")
            unset($keyboarddate['Extra_time']);
        if ($marzbanstatusextra == "offextra")
            unset($keyboarddate['Extra_volume']);
        $tempArray = [];
        $keyboardsetting = ['inline_keyboard' => []];
        foreach ($keyboarddate as $keyboardtext) {
            $tempArray[] = ['text' => $keyboardtext['text'], 'callback_data' => $keyboardtext['callback_data'] . $username];
            if (count($tempArray) == 2 or $keyboardtext['text'] == $textbotlang['users']['status']['btnRefresh']) {
                $keyboardsetting['inline_keyboard'][] = $tempArray;
                $tempArray = [];
            }
        }
        if (count($tempArray) > 0) {
            $keyboardsetting['inline_keyboard'][] = $tempArray;
        }
        $keyboardsetting['inline_keyboard'][] = [['text' => $textbotlang['users']['status']['backlist'], 'callback_data' => 'backorder']];
        $keyboardsetting = json_encode($keyboardsetting);
        if ($DataUserOut['sub_updated_at'] !== null) {
            $textconnect = sprintf($textbotlang['users']['status']['connectionInfo'], $lastonline, $lastupdate, $DataUserOut['sub_last_user_agent']);
        } elseif ($marzban['type'] == "WGDashboard") {
            $textconnect = "";
        } else {
            $textconnect = strtr($textbotlang['users']['status']['lastOnline'], ['{lastonline}' => $lastonline]);
        }
        $textinfo = sprintf($textbotlang['users']['status']['infoFull'], $status_var, $DataUserOut['username'], $userpassword, $nameconfig, $nameloc['Service_location'], $nameloc['name_product'], $LastTraffic, $usedTrafficGb, $RemainingVolume, $Percent, $expirationDate, $day, $textconnect);
    }
        if(n13Trial($nameloc,$textbotlang))$textinfo=preg_replace('/\R+(?:🔐|💡)[^\r\n]*\s*$/u','',$textinfo);
    if(n13Trial($nameloc,$textbotlang))[$textinfo,$keyboardsetting]=n13Card($textinfo,$keyboardsetting);
    if ($user['step'] == "getuseragnetservice") {
        sendmessage($from_id, $textinfo, $keyboardsetting, 'html');
    } elseif ($datain == "productcheckdata") {
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textinfo, $keyboardsetting, 'html');
    } else {
        Editmessagetext($from_id, $message_id, $textinfo, $keyboardsetting);
    }
    step('home', $from_id);
    return;
} elseif (preg_match('/subscriptionurl_(\w+)/', $datain, $dataget) || strpos($text, "/sub ") !== false) {
    if (!empty($text) && $text[0] == "/") {
        $id_invoice = explode(' ', $text)[1];
        $nameloc = select("invoice", "*", "username", $id_invoice, "select");
        if (!$nameloc || $nameloc['id_user'] != $from_id) {
            $nameloc = false;
        }
    } else {
        $id_invoice = $dataget[1];
        $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
        if ($nameloc && $nameloc['id_user'] != $from_id) {
            $nameloc = false;
        }
    }
    if ($nameloc == false)
        return;
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $subscriptionurl = $DataUserOut['subscription_url'];
    if ($marzban_list_get['type'] == "WGDashboard") {
        $textsub = $textbotlang['users']['status']['subscriptionFile'];
        $bakinfos = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "productcheckdata"],
                ]
            ]
        ]);
        update("user", "Processing_value", $nameloc['username'], "id", $from_id);
        $subscriptionurl = $DataUserOut['subscription_url'];
        $urlimage = qrTempPath("{$marzban_list_get['inboundid']}_{$nameloc['username']}.conf");
        file_put_contents($urlimage, $subscriptionurl);
        telegram('senddocument', [
            'chat_id' => $from_id,
            'document' => new CURLFile($urlimage),
            'reply_markup' => $bakinfos,
            'caption' => $textsub,
            'parse_mode' => "HTML",
        ]);
        unlink($urlimage);
    } else {
        $textsub = "
{$textbotlang['users']['status']['linksub']}
           
<code>$subscriptionurl</code>";
        $bakinfos = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "productcheckdata"],
                ]
            ]
        ]);
        update("user", "Processing_value", $nameloc['username'], "id", $from_id);
        $subscriptionurl = $DataUserOut['subscription_url'];
        $randomString = bin2hex(random_bytes(3));
        $urlimage = qrTempPath("$from_id$randomString.png");
        $qrCode = createqrcode($subscriptionurl);
        if ($qrCode === null || @file_put_contents($urlimage, $qrCode->getString()) === false) {
            sendmessage($from_id, $textsub, $bakinfos, 'HTML');
            return;
        }
        addBackgroundImage($urlimage, $qrCode, 'images.jpg');
        telegram('sendphoto', [
            'chat_id' => $from_id,
            'photo' => new CURLFile($urlimage),
            'reply_markup' => $bakinfos,
            'caption' => $textsub,
            'parse_mode' => "HTML",
        ]);
        @unlink($urlimage);
    }
} elseif (preg_match('/removeauto-(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!$nameloc || $nameloc['id_user'] != $from_id) {
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $ManagePanel->RemoveUser($nameloc['Service_location'], $nameloc['username']);
    update('invoice', 'status', 'removebyuser', 'id_invoice', $id_invoice);
    $tetremove = sprintf($textbotlang['Admin']['reportgroup']['userDeletedService'], $nameloc['username']);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherreport,
            'text' => $tetremove,
            'parse_mode' => "HTML"
        ]);
    }
    sendmessage($from_id, $textbotlang['users']['status']['deletedSuccess'], null, 'html');
} elseif (preg_match('/config_(\w+)/', $datain, $dataget) || strpos($text, "/link ") !== false) {
    if (!empty($text) && $text[0] == "/") {
        $id_invoice = explode(' ', $text)[1];
        $nameloc = select("invoice", "*", "username", $id_invoice, "select");
        if (!$nameloc || $nameloc['id_user'] != $from_id) {
            $nameloc = false;
        }
    } else {
        $id_invoice = $dataget[1];
        $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
        if ($nameloc && $nameloc['id_user'] != $from_id && !in_array($from_id, $admin_ids)) {
            $nameloc = false;
        }
    }
    if ($nameloc == false) {
        sendmessage($from_id, $textbotlang['users']['status']['userNotFound'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    if (!is_array($DataUserOut['links'])) {
        sendmessage($from_id, $textbotlang['users']['status']['configReadError'], null, 'html');
        return;
    }
    sendWireguardFiles($from_id, $DataUserOut['wireguard'] ?? [], $nameloc['username']);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['selectConfig'], keyboard_config($DataUserOut['links'], $nameloc['id_invoice']));
} elseif (preg_match('/configget_(.*)_(.*)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if ($nameloc && $nameloc['id_user'] != $from_id && !in_array($from_id, $admin_ids)) {
        $nameloc = false;
    }
    if ($nameloc == false) {
        sendmessage($from_id, $textbotlang['users']['status']['userNotFound'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "productcheckdata"],
            ]
        ]
    ]);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $config = "";
    if ($dataget[2] == "1520") {
        for ($i = 0; $i < count($DataUserOut['links']); ++$i) {
            $randomString = bin2hex(random_bytes(3));
            $urlimage = qrTempPath("$from_id$randomString.png");
            $qrCode = createqrcode($DataUserOut['links'][$i]);
            if ($qrCode === null || @file_put_contents($urlimage, $qrCode->getString()) === false) {
                sendmessage($from_id, "<code>{$DataUserOut['links'][$i]}</code>", null, 'HTML');
                continue;
            }
            addBackgroundImage($urlimage, $qrCode, 'images.jpg');
            telegram('sendphoto', [
                'chat_id' => $from_id,
                'photo' => new CURLFile($urlimage),
                'caption' => "<code>{$DataUserOut['links'][$i]}</code>",
                'parse_mode' => "HTML",
            ]);
            @unlink($urlimage);
        }
        return;
    }
    $randomString = bin2hex(random_bytes(3));
    $urlimage = qrTempPath("$from_id$randomString.png");
    $qrCode = createqrcode($DataUserOut['links'][$dataget[2]]);
    if ($qrCode === null || @file_put_contents($urlimage, $qrCode->getString()) === false) {
        sendmessage($from_id, "<code>{$DataUserOut['links'][$dataget[2]]}</code>", null, 'HTML');
        return;
    }
    addBackgroundImage($urlimage, $qrCode, 'images.jpg');
    telegram('sendphoto', [
        'chat_id' => $from_id,
        'photo' => new CURLFile($urlimage),
        'caption' => "<code>{$DataUserOut['links'][$dataget[2]]}</code>",
        'parse_mode' => "HTML",
    ]);
    @unlink($urlimage);
} elseif (preg_match('/changestatus_(\w+)/', $datain, $dataget)) {
    $statuschangeservice = config_get('shop', "statuschangeservice");
    if ($statuschangeservice == "offstatus") {
        sendmessage($from_id, $textbotlang['users']['featureUnavailable'], null, 'html');
        return;
    }
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!$nameloc || $nameloc['id_user'] != $from_id) {
        return;
    }
    if ($nameloc['Status'] == "disablebyadmin") {
        sendmessage($from_id, $textbotlang['users']['featureUnavailable'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "on_hold") {
        sendmessage($from_id, $textbotlang['users']['status']['notConnectedCannotChangeStatus'], null, 'html');
        return;
    }
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    if ($DataUserOut['status'] == "active") {
        $confirmdisableaccount = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['status']['btnConfirmDisableAlt'], 'callback_data' => "confirmaccountdisable_" . $id_invoice],
                ],
                [
                    ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
                ]
            ]
        ]);
        Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['confirmDisableConfig'], $confirmdisableaccount);
    } else {
        $confirmdisableaccount = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['status']['btnConfirmEnableAlt'], 'callback_data' => "confirmaccountdisable_" . $id_invoice],
                ],
                [
                    ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
                ]
            ]
        ]);
        Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['confirmEnableConfig'], $confirmdisableaccount);
    }
} elseif (preg_match('/confirmaccountdisable_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!$nameloc || $nameloc['id_user'] != $from_id) {
        return;
    }
    if (config_get('shop', "statuschangeservice") == "offstatus" || $nameloc['Status'] == "disablebyadmin") {
        sendmessage($from_id, $textbotlang['users']['featureUnavailable'], null, 'html');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    $dataoutput = $ManagePanel->Change_status($nameloc['username'], $nameloc['Service_location']);
    if ($dataoutput['status'] == "Unsuccessful") {
        Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['notchanged'], $bakinfos);
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "active") {
        Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['activedconfig'], $bakinfos);
    } else {
        Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['disabledconfig'], $bakinfos);
    }
} elseif (preg_match('/^(?:extend|nrplans)_(\w+)$/D', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    step('home', $from_id);
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if(n13Trial($nameloc,$textbotlang)&&invoiceBelongsToUser($nameloc,$from_id)){[$msg,$kb]=n13Card('', '{}');sendmessage($from_id,$msg,$kb,'HTML');return;}
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id, $textbotlang['users']['extend']['error'], null, 'HTML');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if (!$marzban_list_get || $marzban_list_get['status_extend'] == "off_extend") {
        sendmessage($from_id, $textbotlang['users']['extend']['notSupportedPanel'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    if ($DataUserOut['status'] == "on_hold") {
        sendmessage($from_id, $textbotlang['users']['extend']['connectFirst'], null, 'html');
        return;
    }
    $nrrDetail = nrrDetails($nameloc,$DataUserOut,$textbotlang);
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']] ?? null;
    $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
    $mainvolume = $mainvolume[$user['agent']] ?? null;
    $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
    $maxvolume = $maxvolume[$user['agent']] ?? null;
    $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :service_location OR Location = '/all') AND agent = :agent AND one_buy_status = '0'");
    $stmt->execute([
        ':service_location' => $marzban_list_get['name_panel'],
        ':agent' => $user['agent'],
    ]);
    $visiblePlans = array_values(array_filter($stmt->fetchAll(PDO::FETCH_ASSOC),
        fn($plan) => nuroPurchasePlanVisible($plan, $nameloc['Service_location']) && strlen($plan['code_product']) <= 44));
    $product = count($visiblePlans);
    savedata("clear", "id_invoice", $nameloc['id_invoice']);
    if ($product === 0) {
        if (!is_numeric($custompricevalue) || $mainvolume === null || $maxvolume === null
            || (int) $maxvolume <= 0 || (int) $maxvolume < (int) $mainvolume) {
            Editmessagetext($from_id, $message_id, $nrrDetail . $textbotlang['users']['extend']['planNotAvailable'],
                nrrMarkup([nuroCommerceFooter('extendbtn', $textbotlang)]));
            return;
        }
        $textcustom = sprintf($textbotlang['users']['sell']['customVolumePrompt'], $custompricevalue, $mainvolume, $maxvolume);
        sendmessage($from_id, $nrrDetail.$textcustom, nrrMarkup([nuroCommerceFooter('extendbtn',$textbotlang)]), 'HTML');
        deletemessage($from_id, $message_id);
        step('gettimecustomvolomforextend', $from_id);
        return;
    }
    if ($nameloc['name_product'] == $textbotlang['users']['customSellVolume']['btnVolume'] || $nameloc['name_product'] == $textbotlang['users']['customSellVolume']['btnService']) {
        $textcustom = sprintf($textbotlang['users']['sell']['customVolumePrompt2'], $custompricevalue, $mainvolume, $maxvolume);
        sendmessage($from_id, $nrrDetail.$textcustom, nrrMarkup([nuroCommerceFooter('extendbtn',$textbotlang)]), 'HTML');
        deletemessage($from_id, $message_id);
        step('gettimecustomvolomforextend', $from_id);
        return;
    }
    if (str_starts_with($datain,'extend_')) {
        $last=nrQuery("SELECT value FROM service_other WHERE username=? AND id_user=? AND type='extend_user' AND status='paid' ORDER BY id DESC LIMIT 1",$nameloc['username'],$from_id)->fetchColumn();
        $prev=json_decode((string)$last,true)['code_product']??null;
        $field=$prev?'code_product':'name_product';
        $plans=nrQuery("SELECT * FROM product WHERE (Location=? OR Location='/all') AND agent=? AND one_buy_status='0' AND status_product!='disable' AND $field=?",$nameloc['Service_location'],$user['agent'],$prev?:$nameloc['name_product'])->fetchAll(PDO::FETCH_ASSOC);
        $plans = array_values(array_filter($plans,
            fn($plan) => nuroPurchasePlanVisible($plan, $nameloc['Service_location']) && strlen($plan['code_product']) <= 44));
        $rows=[];
        if(count($plans)===1 && strlen($plans[0]['code_product'])<=44) {
            $rows[]=[nrrButton(n5('تمدید سریع','Quick renewal','Быстрое продление','快速续费').' · '.n5Plan(array_replace($plans[0],['price_product'=>nrPrice($plans[0]['price_product'],$user)['total']]),$nameloc['Service_location']),'serviceextendselect_'.$plans[0]['code_product'],'','success')];
        }
        $rows[]=[nrrButton(n5('📦 انتخاب پلن تمدید','📦 Choose renewal plan','📦 Выбрать тариф','📦 选择续费套餐'),'nrplans_'.$id_invoice)];
        $rows[]=nuroCommerceFooter('extendbtn',$textbotlang);
        Editmessagetext($from_id,$message_id,$nrrDetail.$textbotlang['users']['extend']['selectservice'],nrrMarkup($rows));
        return;
    }
    if ($setting['statuscategory'] == "offcategory" && $setting['statuscategorygenral'] == "oncategorys") {
        Editmessagetext($from_id, $message_id, $nrrDetail.$textbotlang['users']['extend']['selectservice'], KeyboardCategory($nameloc['Service_location'], $user['agent'], "extend_" . $nameloc['id_invoice'], "extcategorynames_"));
    } elseif ($setting['statuscategory'] == "offcategory") {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :service_location OR Location = '/all') AND agent = :agent AND one_buy_status = '0' ORDER BY display_order, id");
        $stmt->execute([
            ':service_location' => $nameloc['Service_location'],
            ':agent' => $user['agent'],
        ]);
        $productextend = ['inline_keyboard' => []];
        $statusshowprice = config_get('shop', "statusshowprice");
        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (!nuroPurchasePlanVisible($result, $nameloc['Service_location']) || strlen($result['code_product']) > 44)
                continue;
            $result['price_product']=nrPrice($result['price_product'],$user)['total'];
        $namekeyboard = n5Plan($result,$nameloc['Service_location']);
            $productextend['inline_keyboard'][] = [
                ['text' => $namekeyboard, 'callback_data' => "serviceextendselect_" . $result['code_product']]
            ];
        }

        $productextend['inline_keyboard'][] = nuroCommerceFooter('extend_'.$nameloc['id_invoice'], $textbotlang);

        $json_list_product_lists = json_encode($productextend);
        Editmessagetext($from_id, $message_id, $nrrDetail.$textbotlang['users']['extend']['selectservice'], $json_list_product_lists);
    } else {
        $monthkeyboard = keyboardTimeCategory($nameloc['Service_location'], $user['agent'], "productextendmonths_", "extend_$id_invoice", false, true);
        Editmessagetext($from_id, $message_id, $nrrDetail.$textbotlang['users']['sell']['selectDuration'], $monthkeyboard);
    }
} elseif ($user['step'] == "gettimecustomvolomforextend" && empty($datain)) {
    $userdate = json_decode($user['Processing_value'], true);
    $nameloc = select("invoice", "*", "id_invoice", $userdate['id_invoice'] ?? '', "select");
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id,$textbotlang['users']['extend']['error'],null,'HTML'); return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
    $mainvolume = $mainvolume[$user['agent']];
    $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
    $maxvolume = $maxvolume[$user['agent']];
    $maintime = json_decode($marzban_list_get['maintime'], true);
    $maintime = $maintime[$user['agent']];
    $maxtime = json_decode($marzban_list_get['maxtime'], true);
    $maxtime = $maxtime[$user['agent']];
    if (!ctype_digit($text)) {
        sendmessage($from_id, $textbotlang['common']['invalidVolume'], $backuser, 'HTML');
        return;
    }
    if ($text > intval($maxvolume) || $text < intval($mainvolume)) {
        $texttime = strtr($textbotlang['users']['customSellVolume']['invalidVolume'], ['{mainvolume}' => $mainvolume, '{maxvolume}' => $maxvolume]);
        sendmessage($from_id, $texttime, $backuser, 'HTML');
        return;
    }
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    savedata("save", "volume", $text);
    $textcustom = sprintf($textbotlang['users']['sell']['customTimePrompt'], $customtimevalueprice, $maintime, $maxtime);
    sendmessage($from_id, $textcustom, nrrMarkup([nuroCommerceFooter('nrplans_'.$nameloc['id_invoice'], $textbotlang)]), 'HTML');
    step('getvolumecustomuserforextend', $from_id);
} elseif (preg_match('/productextendmonths_(\w+)/', $datain, $dataget)) {
    $monthenumber = $dataget[1];
    $userdate = json_decode($user['Processing_value'], true);
    $nameloc = select("invoice", "*", "id_invoice", $userdate['id_invoice'] ?? '', "select");
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id,$textbotlang['users']['extend']['error'],null,'HTML'); return;
    }
    if ($setting['statuscategorygenral'] == "oncategorys") {
        savedata("save", "extmonth", $monthenumber);
        Editmessagetext($from_id, $message_id, $textbotlang['users']['extend']['selectservice'], KeyboardCategory($nameloc['Service_location'], $user['agent'], "nrplans_" . $nameloc['id_invoice'], "extcategorynames_", $monthenumber));
        return;
    }
    $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :service_location OR Location = '/all') AND agent = :agent AND Service_time = :monthe AND one_buy_status = '0' ORDER BY display_order, id");
    $stmt->execute([
        ':service_location' => $nameloc['Service_location'],
        ':agent' => $user['agent'],
        'monthe' => $monthenumber
    ]);
    $productextend = ['inline_keyboard' => []];
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $statusshowprice = config_get('shop', "statusshowprice");
    while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (!nuroPurchasePlanVisible($result, $nameloc['Service_location']) || strlen($result['code_product']) > 44) {
            continue;
        }
        $result['price_product']=nrPrice($result['price_product'],$user)['total'];
        $namekeyboard = n5Plan($result,$nameloc['Service_location']);
        $productextend['inline_keyboard'][] = [
            ['text' => $namekeyboard, 'callback_data' => "serviceextendselect_" . $result['code_product']]
        ];
    }
    if ($nameloc['name_product'] == $textbotlang['users']['customSellVolume']['btnVolume'] || $nameloc['name_product'] == $textbotlang['users']['customSellVolume']['btnService']) {
        $productextend['inline_keyboard'][] = [
            ['text' => $textbotlang['keyboard']['selectCurrentService'], 'callback_data' => "serviceextendselect_pre"]
        ];
    }
    $productextend['inline_keyboard'][] = nuroCommerceFooter('nrplans_'.$nameloc['id_invoice'], $textbotlang);

    $json_list_product_lists = json_encode($productextend);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['extend']['selectservice'], $json_list_product_lists);
} elseif (preg_match('/^serviceextendselect_(.*)/', $datain, $dataget) || ($user['step'] == "getvolumecustomuserforextend" && empty($datain)) || $datain == "exntedagei") {
    $userdate = json_decode($user['Processing_value'], true);
    $nameloc = select("invoice", "*", "id_invoice", $userdate['id_invoice'] ?? '', "select");
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id,$textbotlang['users']['extend']['error'],null,'HTML'); return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if ($user['step'] == "getvolumecustomuserforextend" && $datain === '') {
        if (!ctype_digit($text)) {
            sendmessage($from_id, $textbotlang['common']['invalidTime'], $backuser, 'HTML');
            return;
        }
        $maintime = json_decode($marzban_list_get['maintime'], true);
        $maintime = $maintime[$user['agent']];
        $maxtime = json_decode($marzban_list_get['maxtime'], true);
        $maxtime = $maxtime[$user['agent']];
        if (intval($text) > intval($maxtime) || intval($text) < intval($maintime)) {
            $texttime = strtr($textbotlang['users']['customSellVolume']['invalidTimeRange'], ['{maintime}' => $maintime, '{maxtime}' => $maxtime]);
            sendmessage($from_id, $texttime, $backuser, 'HTML');
            return;
        }
    } elseif ($datain == "exntedagei") {
        $stmt = $pdo->prepare("SELECT value FROM service_other WHERE username = :username AND type = 'extend_user' AND status = 'paid' ORDER BY time DESC");
        $stmt->execute([
            ':username' => $nameloc['username'],
        ]);
        if ($stmt->rowCount() == 0) {
            $codeproduct = select("product", "*", "name_product", $nameloc['name_product']);
        } else {
            $service_other = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($service_other == false || !(is_string($service_other['value']) && is_array(json_decode($service_other['value'], true)))) {
                sendmessage($from_id, $textbotlang['users']['extend']['planNotAvailable'], $keyboard, 'HTML');
                return;
            }
            $service_other = json_decode($service_other['value'], true);
            $codeproduct = select("product", "code_product", "code_product", $service_other['code_product'], "select");
        }
        if ($codeproduct == false) {
            sendmessage($from_id, $textbotlang['users']['extend']['planNotAvailable'], $keyboard, 'HTML');
            return;
        }
        $codeproduct = $codeproduct['code_product'];
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    } else {
        $codeproduct = $dataget[1];
    }
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    if ($user['step'] == "getvolumecustomuserforextend" && $datain === '') {
        $product['name_product'] = $nameloc['name_product'];
        $product['code_product'] = "customvolume";
        $product['note'] = "";
        $product['price_product'] = (intval($userdate['volume']) * $custompricevalue) + ($text * $customtimevalueprice);
        $product['Service_time'] = $text;
        $product['Volume_constraint'] = $userdate['volume'];
        step("home", $from_id);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :service_location OR Location = '/all') AND agent = :agent AND code_product = :code_product AND one_buy_status = '0'");
        $stmt->execute([
            ':service_location' => $nameloc['Service_location'],
            ':agent' => $user['agent'],
            ':code_product' => $codeproduct,
        ]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if (!$product || !nuroPurchasePlanVisible($product, $nameloc['Service_location'])) {
        sendmessage($from_id, $textbotlang['users']['extend']['restartError'], $keyboard, 'HTML');
        return;
    }
    savedata("save", "time", $product['Service_time']);
    savedata("save", "data_limit", $product['Volume_constraint']);
    savedata("save", "price_product", $product['price_product']);
    savedata("save", "code_product", $product['code_product']);
    $quote=nrQuote($nameloc,$marzban_list_get,$product,$user,0,null,'normal');
    if(!$quote)return;
    [$nrrToken,$textextend,$nrLabel]=$quote;
    $keyboardextend = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $nrLabel, 'callback_data' => "confirmserivce:" . $nrrToken, 'style' => 'success'],
                ['text' => $textbotlang['users']['extend']['discount'], 'callback_data' => "discountextend:" . $nrrToken],
            ],
            nvExit('nrplans_'.$nameloc['id_invoice'])
        ]
    ]);

    if ($user['step'] == "getvolumecustomuserforextend") {
        sendmessage($from_id, $textextend, $keyboardextend, 'HTML');
    } else {
        Editmessagetext($from_id, $message_id, $textextend, $keyboardextend);
    }
} elseif (preg_match('/^discountextend(?::([a-f0-9]{24}))?$/D',(string)$datain,$nrrMatch)) {
    if (nrrTake($pdo,$from_id,$nrrMatch[1]??'','normal') === null) {
        sendmessage($from_id,$textbotlang['users']['extend']['restartError'],null,'HTML'); return;
    }
    $renewData = json_decode((string) $user['Processing_value'], true);
    sendmessage($from_id, $textbotlang['users']['Discount']['getcodesell'],
        nrrMarkup([nvExit('nrplans_'.($renewData['id_invoice'] ?? ''))]), 'HTML');
    step('getcodesellDiscountextend', $from_id);
    deletemessage($from_id, $message_id);
} elseif ($user['step'] == "getcodesellDiscountextend" && empty($datain)) {
    cancelPendingGatewayOrders($from_id);
    $userdate = json_decode($user['Processing_value'], true);
    $nameloc = select("invoice", "*", "id_invoice", $userdate['id_invoice'] ?? '', "select");
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id,$textbotlang['users']['extend']['error'],null,'HTML'); return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if (!rowExists("discountsell", "codeDiscount", $text)) {
        sendmessage($from_id, $textbotlang['users']['Discount']['notcode'], $backuser, 'HTML');
        return;
    }
    $stmt = $pdo->prepare("SELECT * FROM discountsell WHERE (code_product = :code_product OR code_product = 'all') AND (code_panel = :code_panel OR code_panel = '/all') AND codeDiscount = :codeDiscount AND (agent = :agent OR agent = 'allusers') AND (type = 'all' OR type = 'extend')");
    $stmt->bindParam(':code_product', $userdate['code_product'], PDO::PARAM_STR);
    $stmt->bindParam(':code_panel', $marzban_list_get['code_panel'], PDO::PARAM_STR);
    $stmt->bindParam(':agent', $user['agent'], PDO::PARAM_STR);
    $stmt->bindParam(':codeDiscount', $text, PDO::PARAM_STR);
    $stmt->execute();
    $SellDiscountlimit = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt = $pdo->prepare("SELECT * FROM giftcodeconsumed WHERE id_user = :from_id AND code = :code");
    $stmt->bindParam(':from_id', $from_id, PDO::PARAM_STR);
    $stmt->bindParam(':code', $text, PDO::PARAM_STR);
    $stmt->execute();
    $Checkcodesql = $stmt->rowCount();
    if (intval($SellDiscountlimit['time']) != 0 and time() >= intval($SellDiscountlimit['time'])) {
        sendmessage($from_id, $textbotlang['users']['Discount']['expired'], null, 'HTML');
        return;
    }
    if ($SellDiscountlimit == 0) {
        sendmessage($from_id, $textbotlang['users']['Discount']['invalidCode'], null, 'HTML');
        return;
    }
    if (($SellDiscountlimit['limitDiscount'] <= $SellDiscountlimit['usedDiscount'])) {
        sendmessage($from_id, $textbotlang['users']['Discount']['errorLimit'], null, 'HTML');
        return;
    }
    if (intval($Checkcodesql) >= $SellDiscountlimit['useuser']) {
        $textoncode = strtr($textbotlang['users']['Discount']['useLimit'], ['{useuser}' => $SellDiscountlimit['useuser']]);
        sendmessage($from_id, $textoncode, $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    if ($SellDiscountlimit['usefirst'] == "1") {
        $countinvoice = select("invoice", "*", "id_user", $from_id, "count");
        if ($countinvoice != 0) {
            sendmessage($from_id, $textbotlang['users']['Discount']['firstdiscount'], null, 'HTML');
            return;
        }
    }
    sendmessage($from_id, strtr($textbotlang['users']['Discount']['applied'], ['{discount_price}' => $SellDiscountlimit['price']]), $keyboard, 'HTML');
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    if (($userdate['code_product'] ?? '') === 'customvolume') {
        $info_product['code_product'] = "customvolume";
        $info_product['name_product'] = $nameloc['name_product'];
        $info_product['price_product'] = ($userdate['data_limit'] * $custompricevalue) + ($userdate['time'] * $customtimevalueprice);
        $info_product['Service_time'] = $userdate['time'];
        $info_product['Volume_constraint'] = $userdate['data_limit'];
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE code_product = :code_product AND (Location = :Location or Location = '/all') AND agent=:agent AND one_buy_status='0' LIMIT 1");
        $stmt->bindValue(':agent',$user['agent']);
        $stmt->bindParam(':code_product', $userdate['code_product'], PDO::PARAM_STR);
        $stmt->bindParam(':Location', $marzban_list_get['name_panel'], PDO::PARAM_STR);
        $stmt->execute();
        $info_product = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if(!$info_product || !nuroPurchasePlanVisible($info_product, $nameloc['Service_location'])){sendmessage($from_id,'تعرفه در دسترس نیست.',null,'HTML');return;}
    $quote=nrQuote($nameloc,$marzban_list_get,$info_product,$user,$SellDiscountlimit['price'],$text,'discount');
    if(!$quote)return;
    [$nrrToken,$textextend,$nrLabel]=$quote;
    $keyboardextend = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $nrLabel, 'callback_data' => "confirmserdiscount:" . $nrrToken, 'style' => 'success'],
            ],
            nvExit('nrplans_'.$nameloc['id_invoice'])
        ]
    ]);
    step("home", $from_id);
    sendmessage($from_id, $textextend, $keyboardextend, 'HTML');
} elseif (preg_match('/^(confirmserivce|confirmserdiscount)(?::([a-f0-9]{24}))?$/D',(string)$datain,$nrrMatch)) {
    $datain=$nrrMatch[1];
    $userdata=nrrTake($pdo,$from_id,$nrrMatch[2]??'', $datain==='confirmserdiscount'?'discount':'normal');
    if ($userdata===null) {
        sendmessage($from_id,$textbotlang['users']['extend']['restartError'],null,'HTML'); return;
    }
    Editmessagetext($from_id, $message_id, $text_inline, json_encode(['inline_keyboard' => []]));
    $partsdic=[null,$userdata['nrQuote']['coupon']??null];
    $id_invoice = $userdata['id_invoice'];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id, $textbotlang['users']['extend']['error'], null, 'HTML');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if (!$marzban_list_get || $marzban_list_get['status_extend'] == "off_extend") {
        sendmessage($from_id, $textbotlang['users']['extend']['notSupportedPanel'], null, 'html');
        return;
    }
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    $randomString = bin2hex(random_bytes(2));
    if (($userdata['code_product'] ?? '') === 'customvolume') {
        if (($userdata['code_product'] ?? null) !== "customvolume" || !ctype_digit((string) ($userdata['data_limit'] ?? '')) || !ctype_digit((string) ($userdata['time'] ?? ''))) {
            sendmessage($from_id, $textbotlang['users']['extend']['error'], null, 'HTML');
            return;
        }
        $prodcut['code_product'] = "custom_volume";
        $prodcut['name_product'] = $nameloc['name_product'];
        $prodcut['price_product'] = ($userdata['data_limit'] * $custompricevalue) + ($userdata['time'] * $customtimevalueprice);
        $prodcut['Service_time'] = $userdata['time'];
        $prodcut['Volume_constraint'] = $userdata['data_limit'];
        $prodcut['inbounds'] = $marzban_list_get['inboundid'];
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :service_location OR Location = '/all') AND agent = :agent AND code_product = :code_product AND one_buy_status = '0'");
        $stmt->execute([
            ':service_location' => $nameloc['Service_location'],
            ':agent' => $user['agent'],
            ':code_product' => $userdata['code_product'],
        ]);
        $prodcut = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$prodcut || !nuroPurchasePlanVisible($prodcut, $nameloc['Service_location']) || !in_array($nameloc['Status'], ['active', 'end_of_time', 'end_of_volume', 'sendedwarn', 'send_on_hold'])) {
        sendmessage($from_id, $textbotlang['users']['extend']['error'], null, 'HTML');
        return;
    }
    if ($datain == "confirmserdiscount") {
        cancelPendingGatewayOrders($from_id);
        $stmt = $pdo->prepare("SELECT * FROM discountsell WHERE (code_product = :code_product OR code_product = 'all') AND (code_panel = :code_panel OR code_panel = '/all') AND codeDiscount = :codeDiscount AND (agent = :agent OR agent = 'allusers') AND (type = 'all' OR type = 'extend')");
        $stmt->execute([
            ':code_product' => $userdata['code_product'],
            ':code_panel' => $marzban_list_get['code_panel'],
            ':codeDiscount' => $partsdic[1],
            ':agent' => $user['agent']
        ]);
        $SellDiscountlimit = $stmt->fetch(PDO::FETCH_ASSOC);
        $usedByUser = $pdo->prepare("SELECT COUNT(*) FROM giftcodeconsumed WHERE id_user = ? AND code = ?");
        $usedByUser->execute([$from_id, $partsdic[1]]);
        if ($SellDiscountlimit == false || (intval($SellDiscountlimit['time']) != 0 && time() >= intval($SellDiscountlimit['time'])) || $SellDiscountlimit['limitDiscount'] <= $SellDiscountlimit['usedDiscount'] || intval($usedByUser->fetchColumn()) >= intval($SellDiscountlimit['useuser'])) {
            sendmessage($from_id, $textbotlang['users']['Discount']['notAllowed'], null, 'HTML');
            return;
        }
    }
    $pct=$datain==='confirmserdiscount'?$SellDiscountlimit['price']:0;
    $coupon=$datain==='confirmserdiscount'?$partsdic[1]:null;
    $bill=nrPrice($prodcut['price_product'],$user,$pct);
    $quotedPlan=$prodcut;
    if($prodcut['code_product']==='custom_volume') $quotedPlan['code_product']='customvolume';
    if(($userdata['nrQuote']??null)!==nrSnapshot($quotedPlan,$marzban_list_get,$bill,$coupon)){
        sendmessage($from_id,'قیمت، موجودی یا تعرفه تغییر کرده است. فاکتور تازه بگیرید.',nrrMarkup([[nrrButton('تمدید سرویس','extendbtn')]]),'HTML');return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if (!is_array($DataUserOut) || empty($DataUserOut['status']) || $DataUserOut['status']==='Unsuccessful' || $DataUserOut['status']==='on_hold') {
        sendmessage($from_id,$textbotlang['users']['extend']['error'],null,'HTML'); return;
    }
    if ($bill['due']>0) {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = json_decode(config_get('pay', "minbalance"), true)[$user['agent']];
            $maxbalance = json_decode(config_get('pay', "maxbalance"), true)[$user['agent']];
            $minbalance = number_format($minbalance);
            $maxbalance = number_format($maxbalance);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            $rows = [[nrrButton('➕ شارژ کیف پول','Add_Balance')], nuroCommerceFooter('nrplans_'.$id_invoice, $textbotlang)];
            Editmessagetext($from_id, $message_id, sprintf($textbotlang['users']['Balance']['insufficientbalance'], $minbalance, $maxbalance), nrrMarkup($rows), 'HTML');
            step('home', $from_id);
            return;
        } else {
            $Balance_prim=$bill['due'];
            cancelPendingGatewayOrders($from_id);
            $service_order_id=nrOrder($from_id,$nameloc,$prodcut,$DataUserOut,$bill,$coupon,$pct,$marzban_list_get);
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            update("user", "Processing_value_one", $service_order_id, "id", $from_id);
            sendmessage($from_id, n5Payment($Balance_prim), nvMethods('renew'), 'HTML');
            step('get_step_payment_service', $from_id);
            return;
        }
    }
    $nrId=nrOrder($from_id,$nameloc,$prodcut,$DataUserOut,$bill,$coupon,$pct,$marzban_list_get);
    nrSettle($nrId,$from_id);
    return;
} elseif (preg_match('/changelink_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    if(n13Trial($nameloc,$textbotlang)&&invoiceBelongsToUser($nameloc,$from_id)){[$msg,$kb]=n13Card('', '{}');sendmessage($from_id,$msg,$kb,'HTML');return;}
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    if ($DataUserOut['status'] == "disabled" || $DataUserOut['status'] == "on_hold") {
        sendmessage($from_id, $textbotlang['users']['changeLink']['serviceInactive'], null, 'html');
        return;
    }
    $keyboardextend = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['changeLink']['confirm'], 'callback_data' => "confirmchange_" . $nameloc['id_invoice']],
            ],
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['changeLink']['warnchange'], $keyboardextend);
} elseif (preg_match('/confirmchange_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    if(n13Trial($nameloc,$textbotlang)&&invoiceBelongsToUser($nameloc,$from_id)){[$msg,$kb]=n13Card('', '{}');sendmessage($from_id,$msg,$kb,'HTML');return;}
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $DataUserOut = $ManagePanel->Revoke_sub($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['changeLink']['error'], null, 'HTML');
        return;
    }
    $textconfig = $textbotlang['users']['changeLink']['updated'];
    if ($marzban_list_get['sublink'] == "onsublink") {
        $output_config_link = $DataUserOut['subscription_url'];
        $textconfig .= strtr($textbotlang['users']['status']['subscriptionLine'], ['{output_config_link}' => $output_config_link]);
    }
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    if ($marzban_list_get['config'] == "onconfig") {
        Editmessagetext($from_id, $message_id, $textconfig, keyboard_config($DataUserOut['configs'], $nameloc['id_invoice'], true));
    } else {
        Editmessagetext($from_id, $message_id, $textconfig, $bakinfos);
    }
    sendWireguardFiles($from_id, $DataUserOut['wireguard'] ?? [], $nameloc['username']);
    $timejalali = jdate('Y/m/d H:i:s');
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['linkChanged'], $from_id, $username, $nameloc['username'], $first_name, $marzban_list_get['name_panel'], $user['agent'], $timejalali);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherservice,
            'text' => $text_report,
            'parse_mode' => "HTML",
        ]);
    }
} elseif (preg_match('/Extra_volume_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if ($marzban_list_get['status_extend'] == "off_extend") {
        sendmessage($from_id, $textbotlang['users']['extraVolume']['notSupportedPanel'], null, 'html');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $eextraprice = json_decode($marzban_list_get['priceextravolume'], true);
    $extrapricevalue = $eextraprice[$user['agent']];
    update("user", "Processing_value", $nameloc['id_invoice'], "id", $from_id);
    $textextra = sprintf($textbotlang['users']['extraVolume']['prompt'], $extrapricevalue);
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textextra, $bakinfos);
    step('getvolumeextra', $from_id);
} elseif ($user['step'] == "getvolumeextra") {
    if (!ctype_digit($text)) {
        sendmessage($from_id, $textbotlang['common']['invalidVolume'], $backuser, 'HTML');
        return;
    }
    if ($text < 1) {
        sendmessage($from_id, $textbotlang['users']['extraVolume']['invalidprice'], $backuser, 'HTML');
        return;
    }
    $nameloc = select("invoice", "*", "id_invoice", $user['Processing_value'], "select");
    $marzban_list_get = $nameloc ? select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select") : false;
    $eextraprice = $marzban_list_get ? json_decode($marzban_list_get['priceextravolume'], true) : [];
    $extrapricevalue = $eextraprice[$user['agent']] ?? 0;
    if (!invoiceBelongsToUser($nameloc, $from_id) || intval($extrapricevalue) <= 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    $priceextra = $extrapricevalue * $text;
    $keyboardsetting = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['extraVolume']['extracheck'], 'callback_data' => 'extravolumebuy_' . $nameloc['id_invoice'] . '_' . intval($text)],
            ]
        ]
    ]);
    $priceextra = number_format($priceextra, 0);
    $extrapricevalues = number_format($extrapricevalue, 0);
    $textextra = sprintf($textbotlang['users']['extraVolume']['invoiceCreated'], $extrapricevalues, $text, $priceextra);
    sendmessage($from_id, $textextra, $keyboardsetting, 'HTML');
    step('home', $from_id);
} elseif (preg_match('/^extravolumebuy_([0-9a-zA-Z]+)_(\d+)$/', $datain, $dataget)) {
    $nameloc = select("invoice", "*", "id_invoice", $dataget[1], "select");
    if (!invoiceBelongsToUser($nameloc, $from_id) || intval($dataget[2]) < 1) {
        return;
    }
    if (!in_array($nameloc['Status'], ['active', 'end_of_time', 'end_of_volume', 'sendedwarn', 'send_on_hold'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $eextraprice = json_decode($marzban_list_get['priceextravolume'], true);
    $extrapricevalue = $eextraprice[$user['agent']];
    if (intval($extrapricevalue) <= 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    $volume = intval($dataget[2]) * intval($extrapricevalue);
    try {
        $volumepricelast = nuroPurchasePrice($volume, 0, $user['pricediscount'] ?? 0);
    } catch (DomainException $e) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    if ($volumepricelast < $volume) {
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    if ($user['Balance'] < $volumepricelast && $user['agent'] != "n2") {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            n10Fund('account',true);
            return;
        } else {
            $valuevolume = intval($volume) / intval($extrapricevalue);
            $Balance_prim = $volumepricelast - $user['Balance'];
            $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
            cancelPendingGatewayOrders($from_id);
            $stmt = $pdo->prepare("INSERT INTO service_other (id_user, username, value, type, time, price, status, output, payable_amount) VALUES (?, ?, ?, ?, ?, ?, 'unpaid', '', ?)");
            $stmt->execute([$from_id, $nameloc['username'], json_encode([
                'volume_value' => $valuevolume,
                'priceـper_gig' => $extrapricevalue,
                'old_volume' => $DataUserOut['data_limit'],
                'expire_old' => $DataUserOut['expire']
            ]), 'extra_user', date('Y/m/d H:i:s'), $volumepricelast, $Balance_prim]);
            $service_order_id = $pdo->lastInsertId();
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            update("user", "Processing_value_one", $service_order_id, "id", $from_id);
            Editmessagetext($from_id, $message_id, n5Payment($Balance_prim), nvMethods('renew'));
            step('get_step_payment_service', $from_id);
            return;
        }
    }
    deletemessage($from_id, $message_id);
    if (!deductBalance($user, $volumepricelast, ['source' => 'service_extra_volume', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:volume-debit:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':volume-debit'), 0, 40)])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    $data_for_database = json_encode(array(
        'volume_value' => intval($volume) / intval($extrapricevalue),
        'priceـper_gig' => $extrapricevalue,
        'old_volume' => $DataUserOut['data_limit'],
        'expire_old' => $DataUserOut['expire']
    ));
    $data_limit = intval($volume) / intval($extrapricevalue);
    $extra_volume = $ManagePanel->extra_volume($nameloc['username'], $marzban_list_get['code_panel'], $data_limit);
    if ($extra_volume['status'] == false) {
        addBalance($from_id, $volumepricelast, ['source' => 'service_extra_volume_refund', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:volume-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':volume-refund'), 0, 40)]);
        $extra_volume['msg'] = json_encode($extra_volume['msg']);
        $textreports = sprintf($textbotlang['Admin']['reportgroup']['errorExtraVolume'], $marzban_list_get['name_panel'], $nameloc['username'], $extra_volume['msg']);
        sendmessage($from_id, $textbotlang['users']['extraVolume']['serviceError'], null, 'HTML');
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $errorreport,
                'text' => $textreports,
                'parse_mode' => "HTML"
            ]);
        }
        return;
    }
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username, value, type, time, price, output) VALUES (:id_user, :username, :value, :type, :time, :price, :output)");
    $value = $data_for_database;
    $dateacc = date('Y/m/d H:i:s');
    $type = "extra_user";
    $stmt->execute([
        ':id_user' => $from_id,
        ':username' => $nameloc['username'],
        ':value' => $value,
        ':type' => $type,
        ':time' => $dateacc,
        ':price' => $volumepricelast,
        ':output' => json_encode($extra_volume),
    ]);
    $keyboardextrafnished = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backservice'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    if (intval($setting['scorestatus']) == 1 and !in_array($from_id, $admin_ids)) {
        sendmessage($from_id, $textbotlang['users']['affiliates']['pointsEarned1Alt'], null, 'html');
        $scorenew = $user['score'] + 1;
        update("user", "score", $scorenew, "id", $from_id);
    }
    $volumesformat = number_format($volumepricelast, 0);
    $volumes = $volume / $extrapricevalue;
    $textvolume = sprintf($textbotlang['users']['extraVolume']['success'], $nameloc['username'], $volumes, $volumesformat);
    sendmessage($from_id, $textvolume, $keyboardextrafnished, 'HTML');
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['extraVolume'], $from_id, $volumes, $volumesformat, $nameloc['username'], $user['Balance']);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherservice,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
} elseif (preg_match('/changeloc_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $limitchangeloc = json_decode($setting['limitnumber'], true);
    if ($user['limitchangeloc'] > $limitchangeloc['all'] and intval($setting['statuslimitchangeloc']) == 1) {
        sendmessage($from_id, $textbotlang['users']['changeLocation']['limitReached'], null, 'html');
        return;
    }
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    update("user", "Processing_value", $nameloc['id_invoice'], "id", $from_id);
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if ($marzban_list_get['changeloc'] == "offchangeloc") {
        sendmessage($from_id, $textbotlang['users']['featureUnavailable2'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful" || $DataUserOut['status'] == "disabled") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    Editmessagetext($from_id, $message_id, $textbotlang['textbot']['selectLocation'], $list_marzban_panel_userschange);
} elseif (preg_match('/changelocselectlo-(\w+)/', $datain, $dataget)) {
    update("user", "Processing_value_one", $dataget[1], "id", $from_id);
    $limitchangeloc = json_decode($setting['limitnumber'], true);
    $userlimitlast = $limitchangeloc['all'] - $user['limitchangeloc'];
    $userlimitlastfree = $limitchangeloc['free'] - $user['limitchangeloc'];
    if ($userlimitlastfree < 0)
        $userlimitlastfree = 0;
    $Pricechange = select("marzban_panel", "*", "code_panel", $dataget[1], "select")['priceChangeloc'];
    $textchange = sprintf($textbotlang['users']['changeLocation']['confirmPrompt'], $Pricechange, $userlimitlast, $userlimitlastfree);
    $keyboardextend = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['changeLocation']['confirm'], 'callback_data' => "confirmchangeloccha_" . $user['Processing_value']],
            ],
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $user['Processing_value']],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textchange, $keyboardextend);
} elseif (preg_match('/confirmchangeloccha_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $marzban_list_get_new = select("marzban_panel", "*", "code_panel", $user['Processing_value_one'], "select");
    $limitchangeloc = json_decode($setting['limitnumber'], true);
    $limitfree = true;
    if ($user['limitchangeloc'] < $limitchangeloc['free'] and intval($setting['statuslimitchangeloc']) == 1) {
        $limitfree = false;
    }
    if ($user['limitchangeloc'] >= $limitchangeloc['all'] and intval($setting['statuslimitchangeloc']) == 1) {
        sendmessage($from_id, $textbotlang['users']['changeLocation']['limitReached'], null, 'html');
        return;
    }
    if ($marzban_list_get_new['changeloc'] == "offchangeloc") {
        sendmessage($from_id, $textbotlang['users']['featureUnavailable2'], null, 'html');
        return;
    }
    if ($marzban_list_get_new == false) {
        sendmessage($from_id, $textbotlang['users']['genericRestart'], null, 'html');
        return;
    }
    $Pricechange = $marzban_list_get_new['priceChangeloc'];
    if ($nameloc['name_product'] == $textbotlang['users']['customSellVolume']['btnVolume'] || $nameloc['name_product'] == $textbotlang['users']['customSellVolume']['btnService']) {
        $prodcut['code_product'] = $textbotlang['users']['customSellVolume']['btnVolume'];
        $prodcut['inbounds'] = null;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :service_location OR Location = '/all') AND agent= :agent AND name_product = :name_product");
        $stmt->execute([
            ':service_location' => $nameloc['Service_location'],
            ':agent' => $user['agent'],
            'name_product' => $nameloc['name_product']
        ]);
        $prodcut = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if (!empty($prodcut['inbounds'])) {
        $marzban_list_get_new['inboundid'] = $prodcut['inbounds'];
    }
    if ($marzban_list_get_new['type'] == "Manualsale" && $marzban_list_get['url_panel'] == $marzban_list_get_new['url_panel']) {
        sendmessage($from_id, $textbotlang['users']['changeLocation']['notPossible'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "on_hold") {
        sendmessage($from_id, $textbotlang['users']['changeLocation']['configUnused'], null, 'html');
        return;
    }
    if ($DataUserOut['status'] != "active") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    if ($limitfree == false) {
        $Pricechange = 0;
    }
    if ($user['Balance'] < $Pricechange && $user['agent'] != "n2" && $limitfree) {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            n10Fund('account',true);
            return;
        } else {
            if (intval($user['pricediscount']) != 0) {
                $result = ($Pricechange * $user['pricediscount']) / 100;
                $Pricechange = $Pricechange - $result;
                sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
            }
            if (intval($Pricechange) != 0) {
                $Balance_prim = $Pricechange - $user['Balance'];
                update("user", "Processing_value", $Balance_prim, "id", $from_id);
                Editmessagetext($from_id, $message_id, n5Payment($Balance_prim), nvMethods('other'));
                step('get_step_payment', $from_id);
                return;
            }
        }
    }
    if (intval($user['pricediscount']) != 0 and intval($Pricechange) != 0) {
        $result = ($Pricechange * $user['pricediscount']) / 100;
        $Pricechange = $Pricechange - $result;
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    if (!deductBalance($user, $Pricechange, ['source' => 'service_change_location', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:location-debit:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':location-debit'), 0, 40)])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    $keyboardextend = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    $value = json_encode(array(
        "old_panel" => $marzban_list_get['code_panel'],
        "new_panel" => $marzban_list_get_new['code_panel'],
        "volume" => $DataUserOut['data_limit'],
        "used_traffic" => $DataUserOut['used_traffic'],
        "expire" => $DataUserOut['expire'],
        "stateus" => $DataUserOut['status']
    ));
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username,value,type,time,price) VALUES (?, ?, ?, ?,?,?)");
    $dateacc = date('Y/m/d H:i:s');
    $type = "change_location";
    $stmt->execute([$from_id, $nameloc['username'], $value, $type, $dateacc, $Pricechange]);
    if ($DataUserOut['data_limit'] == 0 || $DataUserOut['data_limit'] == null) {
        $data_limit = 0;
    } else {
        $data_limit = $DataUserOut['data_limit'] - $DataUserOut['used_traffic'];
    }
    $datac = array(
        'expire' => $DataUserOut['expire'],
        'data_limit' => $data_limit,
        'from_id' => $from_id,
        'username' => $username,
        'type' => 'usertest'
    );
    $expirationDate = $DataUserOut['expire'] ? jdate('Y/m/d', $DataUserOut['expire']) : $textbotlang['users']['status']['unlimited'];
    $timeDiff = $DataUserOut['expire'] - time();
    $day = $DataUserOut['expire'] ? floor($timeDiff / 86400) . $textbotlang['users']['status']['day'] : $textbotlang['users']['status']['unlimited'];
    $output = $DataUserOut['data_limit'] - $DataUserOut['used_traffic'];
    $RemainingVolume = $DataUserOut['data_limit'] ? formatBytes($output) : $textbotlang['common']['labels']['unlimitedShort'];
    if ($marzban_list_get['url_panel'] == $marzban_list_get_new['url_panel']) {
        $ManagePanel->RemoveUser($nameloc['Service_location'], $nameloc['username']);
        $dataoutput = $ManagePanel->createUser($marzban_list_get_new['name_panel'], "usertest", $DataUserOut['username'], $datac);
        if ($dataoutput['username'] == null) {
            addBalance($from_id, $Pricechange, ['source' => 'service_change_location_refund', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:location-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':location-refund'), 0, 40)]);
            $dataoutput['msg'] = json_encode($dataoutput['msg']);
            sendmessage($from_id, $textbotlang['users']['sell']['errorConfig'], $keyboard, 'HTML');
            $texterros = sprintf($textbotlang['Admin']['reportgroup']['errorChangeLocation'], $dataoutput['msg'], $from_id, $username, $marzban_list_get['name_panel'], $marzban_list_get_new['name_panel']);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $texterros,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
    } else {
        $dataoutput = $ManagePanel->createUser($marzban_list_get_new['name_panel'], "usertest", $DataUserOut['username'], $datac);
        if ($dataoutput['username'] == null) {
            addBalance($from_id, $Pricechange, ['source' => 'service_change_location_refund', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:location-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':location-refund'), 0, 40)]);
            $dataoutput['msg'] = json_encode($dataoutput['msg']);
            sendmessage($from_id, $textbotlang['users']['sell']['errorConfig'], $keyboard, 'HTML');
            $texterros = sprintf($textbotlang['Admin']['reportgroup']['errorChangeLocation'], $dataoutput['msg'], $from_id, $username, $marzban_list_get['name_panel'], $marzban_list_get_new['name_panel']);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $texterros,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        $ManagePanel->RemoveUser($nameloc['Service_location'], $nameloc['username']);
    }
    $output_config_link = "";
    if ($marzban_list_get_new['sublink'] == "onsublink") {
        $output_config_link = $dataoutput['subscription_url'];
    }
    if ($marzban_list_get_new['config'] == "onconfig") {
        if (is_array($dataoutput['configs'])) {
            foreach ($dataoutput['configs'] as $configs) {
                $output_config_link .= "\n" . $configs;
            }
        }
    }
    $limitnew = $user['limitchangeloc'] + 1;
    update("user", "limitchangeloc", $limitnew, "id", $from_id);
    $textchangeloc = sprintf($textbotlang['users']['changeLocation']['success'], $marzban_list_get_new['name_panel'], $nameloc['username'], $RemainingVolume, $expirationDate, $day, $output_config_link);
    update("invoice", "Service_location", $marzban_list_get_new['name_panel'], "username", $nameloc['username']);
    if ($marzban_list_get_new['inboundid'] != null) {
        update("invoice", "inboundid", $marzban_list_get_new['inboundid'], "username", $nameloc['username']);
    }
    Editmessagetext($from_id, $message_id, $textchangeloc, $keyboardextend);
    sendWireguardFiles($from_id, $dataoutput['wireguard'] ?? [], $nameloc['username']);
    $balanceformatsell = number_format(select("user", "Balance", "id", $from_id, "select")['Balance'], 0);
    $format_byte = formatBytes($data_limit);
    $textreport = sprintf($textbotlang['Admin']['reportgroup']['locationChanged'], $from_id, $username, $marzban_list_get['name_panel'], $marzban_list_get_new['name_panel'], $nameloc['username'], $format_byte, $balanceformatsell);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherservice,
            'text' => $textreport,
            'parse_mode' => "HTML"
        ]);
    }
} elseif (preg_match('/disorder-(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    update("user", "Processing_value", $id_invoice, "id", $from_id);
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $textdisorder = $textbotlang['users']['support']['disruptionPrompt'];
    $keyboarddisorder = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $id_invoice],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textdisorder, $keyboarddisorder);
    step("getdesdisorder", $from_id);
} elseif ($user['step'] == "getdesdisorder") {
    update("user", "Processing_value", $text, "id", $from_id);
    $nameloc = select("invoice", "*", "id_invoice", $user['Processing_value'], "select");
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $textdisorder = $textbotlang['users']['support']['disruptionConfirm'];
    $keyboarddisorder = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['confirmDisruptionReport'], 'callback_data' => "confirmdisorders-" . $user['Processing_value']],
            ],
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $user['Processing_value']],
            ]
        ]
    ]);
    sendmessage($from_id, $textdisorder, $keyboarddisorder, 'html');
    step("home", $from_id);
} elseif (preg_match('/confirmdisorders-(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['support']['answermessage'], 'callback_data' => 'Response_' . $from_id],
            ],
        ]
    ]);
    $textdisorder = sprintf($textbotlang['Admin']['reportgroup']['disruption'], $username, $from_id, $nameloc['username'], $nameloc['name_product'], $nameloc['Service_location'], $user['Processing_value']);
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['online_at'] == "online") {
        $lastonline = $textbotlang['common']['connection']['onlineAlt'];
    } elseif ($DataUserOut['online_at'] == "offline") {
        $lastonline = $textbotlang['common']['connection']['offlineAlt'];
    } else {
        if (isset($DataUserOut['online_at']) && $DataUserOut['online_at'] !== null) {
            $dateString = $DataUserOut['online_at'];
            $lastonline = jdate('Y/m/d H:i:s', strtotime($dateString));
        } else {
            $lastonline = $textbotlang['common']['connection']['notConnectedAlt'];
        }
    }
    #-------------status----------------#
    $status = $DataUserOut['status'] ?? 'Unknown';
    $status_var = [
        'active' => $textbotlang['users']['status']['active'],
        'limited' => $textbotlang['users']['status']['limited'],
        'disabled' => $textbotlang['users']['status']['disabled'],
        'expired' => $textbotlang['users']['status']['expired'],
        'on_hold' => $textbotlang['users']['status']['on_hold'],
        'Unknown' => $textbotlang['users']['status']['unknown'],
        'deactivev' => $textbotlang['users']['status']['disabled'],
    ][$status] ?? $textbotlang['users']['status']['unknown'];
    #--------------[ expire ]---------------#
    $expirationDate = $DataUserOut['expire'] ? jdate('Y/m/d', $DataUserOut['expire']) : $textbotlang['users']['status']['unlimited'];
    #-------------[ data_limit ]----------------#
    $LastTraffic = $DataUserOut['data_limit'] ? formatBytes($DataUserOut['data_limit']) : $textbotlang['users']['status']['unlimited'];
    #---------------[ RemainingVolume ]--------------#
    $output = $DataUserOut['data_limit'] - $DataUserOut['used_traffic'];
    $RemainingVolume = $DataUserOut['data_limit'] ? formatBytes($output) : $textbotlang['common']['labels']['unlimitedShort'];
    #---------------[ used_traffic ]--------------#
    $usedTrafficGb = $DataUserOut['used_traffic'] ? formatBytes($DataUserOut['used_traffic']) : $textbotlang['users']['status']['notConsumed'];
    #--------------[ day ]---------------#
    $timeDiff = $DataUserOut['expire'] - time();
    $day = $DataUserOut['expire'] ? floor($timeDiff / 86400) . $textbotlang['users']['status']['day'] : $textbotlang['users']['status']['unlimited'];
    #--------------[ subsupdate ]---------------#
    if ($DataUserOut['sub_updated_at'] !== null) {
        $sub_updated = $DataUserOut['sub_updated_at'];
        $dateTime = new DateTime($sub_updated, new DateTimeZone('UTC'));
        $dateTime->setTimezone(new DateTimeZone('Asia/Tehran'));
        $lastupdate = jdate('Y/m/d H:i:s', $dateTime->getTimestamp());
    }
    if ($DataUserOut['data_limit'] != null && $DataUserOut['used_traffic'] != null) {
        $Percent = ($DataUserOut['data_limit'] - $DataUserOut['used_traffic']) * 100 / $DataUserOut['data_limit'];
    } else {
        $Percent = "100";
    }
    if ($Percent < 0)
        $Percent = -($Percent);
    $Percent = round($Percent, 2);
    $textdisorder .= sprintf($textbotlang['users']['status']['summary'], $status_var, $LastTraffic, $usedTrafficGb, $RemainingVolume, $Percent, $expirationDate, $day, $DataUserOut['subscription_url'], $lastonline, $lastupdate, $DataUserOut['sub_last_user_agent']);
    foreach ($admin_ids as $admin) {
        $adminrulecheck = select("admin", "*", "id_admin", $admin, "select");
        if ($adminrulecheck['rule'] == "Seller")
            continue;
        sendmessage($admin, $textdisorder, $Response, 'html');
    }
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_$id_invoice"],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['support']['requestSubmitted'], $bakinfos, 'html');
} elseif (preg_match('/Extra_time_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    if ($marzban_list_get['status_extend'] == "off_extend") {
        sendmessage($from_id, $textbotlang['users']['extraTime']['notSupportedPanel'], null, 'html');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    if ($DataUserOut['status'] == "on_hold") {
        sendmessage($from_id, $textbotlang['users']['extend']['connectFirst'], null, 'html');
        return;
    }
    $eextraprice = json_decode($marzban_list_get['priceextratime'], true);
    $extratimepricevalue = $eextraprice[$user['agent']];
    update("user", "Processing_value", $nameloc['id_invoice'], "id", $from_id);
    $textextra = sprintf($textbotlang['users']['extraTime']['prompt'], $extratimepricevalue);
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textextra, $bakinfos);
    step('gettimeextra', $from_id);
} elseif ($user['step'] == "gettimeextra") {
    if (!ctype_digit($text) || $text < 1) {
        sendmessage($from_id, $textbotlang['common']['invalidTime'], $backuser, 'HTML');
        return;
    }
    $nameloc = select("invoice", "*", "id_invoice", $user['Processing_value'], "select");
    $marzban_list_get = $nameloc ? select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select") : false;
    $eextraprice = $marzban_list_get ? json_decode($marzban_list_get['priceextratime'], true) : [];
    $extratimepricevalue = $eextraprice[$user['agent']] ?? 0;
    if (!invoiceBelongsToUser($nameloc, $from_id) || intval($extratimepricevalue) <= 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    $eextraprice = json_decode($marzban_list_get['priceextravolume'], true);
    $extrapricevalue = $eextraprice[$user['agent']];
    $priceextratime = $extratimepricevalue * $text;
    $keyboardsetting = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['extraTime']['extratimecheck'], 'callback_data' => 'extratimebuy_' . $nameloc['id_invoice'] . '_' . intval($text)],
            ]
        ]
    ]);
    $priceextratime = number_format($priceextratime, 0);
    $extrapricevalues = number_format($extrapricevalue, 0);
    $textextra = sprintf($textbotlang['users']['extraTime']['invoiceCreated'], $extratimepricevalue, $text, $priceextratime);
    sendmessage($from_id, $textextra, $keyboardsetting, 'HTML');
    step('home', $from_id);
} elseif (preg_match('/^extratimebuy_([0-9a-zA-Z]+)_(\d+)$/', $datain, $dataget)) {
    $nameloc = select("invoice", "*", "id_invoice", $dataget[1], "select");
    if (!invoiceBelongsToUser($nameloc, $from_id) || intval($dataget[2]) < 1) {
        return;
    }
    if (!in_array($nameloc['Status'], ['active', 'end_of_time', 'end_of_volume', 'sendedwarn', 'send_on_hold'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $eextraprice = json_decode($marzban_list_get['priceextratime'], true);
    $extratimepricevalue = $eextraprice[$user['agent']];
    if (intval($extratimepricevalue) <= 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    $tmieextra = intval($dataget[2]) * intval($extratimepricevalue);
    try {
        $pricelasttime = nuroPurchasePrice($tmieextra, 0, $user['pricediscount'] ?? 0);
    } catch (DomainException $e) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    if ($pricelasttime < $tmieextra) {
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    if ($user['Balance'] < $pricelasttime && $user['agent'] != "n2") {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            n10Fund('account',true);
            return;
        } else {
            $valuetime = $tmieextra / $extratimepricevalue;
            $Balance_prim = $pricelasttime - $user['Balance'];
            $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
            cancelPendingGatewayOrders($from_id);
            $stmt = $pdo->prepare("INSERT INTO service_other (id_user, username, value, type, time, price, status, output, payable_amount) VALUES (?, ?, ?, ?, ?, ?, 'unpaid', '', ?)");
            $stmt->execute([$from_id, $nameloc['username'], json_encode([
                'day' => $valuetime,
                'priceـper_day' => $extratimepricevalue,
                'old_volume' => $DataUserOut['data_limit'],
                'expire_old' => $DataUserOut['expire']
            ]), 'extra_time_user', date('Y/m/d H:i:s'), $pricelasttime, $Balance_prim]);
            $service_order_id = $pdo->lastInsertId();
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            update("user", "Processing_value_one", $service_order_id, "id", $from_id);
            Editmessagetext($from_id, $message_id, n5Payment($Balance_prim), nvMethods('renew'));
            step('get_step_payment_service', $from_id);
            return;
        }
    }
    deletemessage($from_id, $message_id);
    if (!deductBalance($user, $pricelasttime, ['source' => 'service_extend_time', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:extend-debit:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':extend-debit'), 0, 40)])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    $extratimeday = $tmieextra / $extratimepricevalue;
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    $data_for_database = json_encode(array(
        'day' => $extratimeday,
        'priceـper_day' => $extratimepricevalue,
        'old_volume' => $DataUserOut['data_limit'],
        'expire_old' => $DataUserOut['expire']
    ));
    $timeservice = $DataUserOut['expire'] - time();
    $day = floor($timeservice / 86400);
    $extra_time = $ManagePanel->extra_time($nameloc['username'], $marzban_list_get['code_panel'], $extratimeday);
    if ($extra_time['status'] == false) {
        addBalance($from_id, $pricelasttime, ['source' => 'service_extend_time_refund', 'reference' => (string)($nameloc['id_invoice'] ?? $message_id), 'event_key' => 'ix:extend-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':extend-refund'), 0, 40)]);
        $extra_time['msg'] = json_encode($extra_time['msg']);
        $textreports = sprintf($textbotlang['Admin']['reportgroup']['errorExtraTime'], $marzban_list_get['name_panel'], $nameloc['username'], $extra_time['msg']);
        sendmessage($from_id, $textbotlang['users']['extraVolume']['serviceError'], null, 'HTML');
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $errorreport,
                'text' => $textreports,
                'parse_mode' => "HTML"
            ]);
        }
        return;
    }
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username, value, type, time, price, output) VALUES (:id_user, :username, :value, :type, :time, :price, :output)");
    $value = $data_for_database;
    $dateacc = date('Y/m/d H:i:s');
    $type = "extra_time_user";
    $output = json_encode($extra_time);
    $stmt->execute([
        ':id_user' => $from_id,
        ':username' => $nameloc['username'],
        ':value' => $value,
        ':type' => $type,
        ':time' => $dateacc,
        ':price' => $pricelasttime,
        ':output' => $output,
    ]);
    $keyboardextrafnished = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backservice'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    if (intval($setting['scorestatus']) == 1 and !in_array($from_id, $admin_ids)) {
        sendmessage($from_id, $textbotlang['users']['affiliates']['pointsEarned1Alt'], null, 'html');
        $scorenew = $user['score'] + 1;
        update("user", "score", $scorenew, "id", $from_id);
    }
    $volumesformat = number_format($tmieextra);
    $textextratime = sprintf($textbotlang['users']['extraTime']['success'], $nameloc['username'], $extratimeday, $volumesformat);
    sendmessage($from_id, $textextratime, $keyboardextrafnished, 'HTML');
    $volumes = $tmieextra / $extratimepricevalue;
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['extraTime'], $from_id, $volumes, $volumesformat, $nameloc['username']);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherservice,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
} elseif (preg_match('/removeserviceuser_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    savedata("clear", "id_invoice", $id_invoice);
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['status']['askDeleteReason'], $bakinfos);
    step("getdisdeleteconfig", $from_id);
} elseif ($user['step'] == "getdisdeleteconfig") {
    $userdata = json_decode($user['Processing_value'], true);
    $id_invoice = $userdata['id_invoice'];
    savedata("save", "descritionsremove", $text);
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if ($nameloc['name_product'] == $textbotlang['common']['labels']['testService3']) {
        sendmessage($from_id, $textbotlang['users']['status']['errorusertest'], null, 'html');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if (isset($DataUserOut['status']) && in_array($DataUserOut['status'], ["expired", "limited", "disabled"])) {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        step("home", $from_id);
        return;
    }
    $requestcheck = select("cancel_service", "*", "username", $nameloc['username'], "count");
    if ($requestcheck != 0) {
        sendmessage($from_id, $textbotlang['users']['status']['errorexits'], null, 'html');
        return;
    }
    $confirmremove = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['confirmDeleteService'], 'callback_data' => "confirmremoveservices-$id_invoice"],
            ],
        ]
    ]);
    sendmessage($from_id, $textbotlang['users']['status']['descriptionsRemoveService'], $confirmremove, "html");
    step("home", $from_id);
} elseif (preg_match('/confirmremoveservices-(\w+)/', $datain, $dataget)) {
    $userdata = json_decode($user['Processing_value'], true);
    $stmt = $pdo->prepare("SELECT * FROM cancel_service WHERE id_user = :from_id AND status = 'waiting'");
    $stmt->execute([
        ':from_id' => $from_id
    ]);
    $checkcancelservicecount = $stmt->rowCount();
    if ($checkcancelservicecount != 0) {
        sendmessage($from_id, $textbotlang['users']['status']['exitsRequests'], null, 'HTML');
        return;
    }
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $stmt = $pdo->prepare("INSERT IGNORE INTO cancel_service (id_user, username,description,status) VALUES (?, ?, ?, ?)");
    $descriptions = "0";
    $Status = "waiting";
    $stmt->execute([$from_id, $nameloc['username'], $descriptions, $Status]);
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if (isset($DataUserOut['msg']) && $DataUserOut['msg'] == "User not found") {
        sendmessage($from_id, $textbotlang['users']['status']['userNotFound'], null, 'html');
        step('home', $from_id);
        return;
    }
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['status']['panelNotConnected'], null, 'html');
        step('home', $from_id);
        return;
    }
    #-------------status----------------#
    if ($DataUserOut['online_at'] == "online") {
        $lastonline = $textbotlang['common']['connection']['onlineAlt'];
    } elseif ($DataUserOut['online_at'] == "offline") {
        $lastonline = $textbotlang['common']['connection']['offlineAlt'];
    } else {
        if (isset($DataUserOut['online_at']) && $DataUserOut['online_at'] !== null) {
            $dateString = $DataUserOut['online_at'];
            $lastonline = jdate('Y/m/d H:i:s', strtotime($dateString));
        } else {
            $lastonline = $textbotlang['common']['connection']['notConnectedAlt'];
        }
    }
    $status = $DataUserOut['status'];
    $status_var = [
        'active' => $textbotlang['users']['status']['active'],
        'limited' => $textbotlang['users']['status']['limited'],
        'disabled' => $textbotlang['users']['status']['disabled'],
        'expired' => $textbotlang['users']['status']['expired'],
        'on_hold' => $textbotlang['users']['status']['on_hold'],
        'Unknown' => $textbotlang['users']['status']['unknown'],
        'deactivev' => $textbotlang['users']['status']['disabled'],

    ][$status];
    #--------------[ expire ]---------------#
    $expirationDate = $DataUserOut['expire'] ? jdate('Y/m/d', $DataUserOut['expire']) : $textbotlang['users']['status']['unlimited'];
    #-------------[ data_limit ]----------------#
    $LastTraffic = $DataUserOut['data_limit'] ? formatBytes($DataUserOut['data_limit']) : $textbotlang['users']['status']['unlimited'];
    #---------------[ RemainingVolume ]--------------#
    $output = $DataUserOut['data_limit'] - $DataUserOut['used_traffic'];
    $RemainingVolume = $DataUserOut['data_limit'] ? formatBytes($output) : $textbotlang['common']['labels']['unlimitedShort'];
    #---------------[ used_traffic ]--------------#
    $usedTrafficGb = $DataUserOut['used_traffic'] ? formatBytes($DataUserOut['used_traffic']) : $textbotlang['users']['status']['notConsumed'];
    #--------------[ day ]---------------#
    $timeDiff = $DataUserOut['expire'] - time();
    $day = $DataUserOut['expire'] ? floor($timeDiff / 86400) . $textbotlang['users']['status']['day'] : $textbotlang['users']['status']['unlimited'];
    #-----------------------------#
    $textinfoadmin = sprintf($textbotlang['Admin']['reportgroup']['deleteServiceRequest'], $from_id, $username, $nameloc['username'], $status_var, $nameloc['Service_location'], $nameloc['id_invoice'], $lastonline, $usedTrafficGb, $LastTraffic, $RemainingVolume, $expirationDate, $day, $userdata['descritionsremove']);
    $confirmremoveadmin = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['manualDelete'], 'callback_data' => "remoceserviceadminmanual-{$nameloc['id_invoice']}"],
                ['text' => $textbotlang['keyboard']['rejectDelete'], 'callback_data' => "rejectremoceserviceadmin-{$nameloc['id_invoice']}"],
            ],
        ]
    ]);
    foreach ($admin_ids as $admin) {
        sendmessage($admin, $textinfoadmin, $confirmremoveadmin, 'html');
        step("home", $admin);
    }
    deletemessage($from_id, $message_id);
    sendmessage($from_id, $textbotlang['users']['status']['sendrequestsremove'], $keyboard, 'html');
} elseif (preg_match('/transfer_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    if ($nameloc['name_product'] == $textbotlang['common']['labels']['testService4']) {
        sendmessage($from_id, $textbotlang['users']['transfer']['transferNotValid'], null, 'html');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
    $DataUserOut = $ManagePanel->DataUser($nameloc['Service_location'], $nameloc['username']);
    if (isset($DataUserOut['status']) && in_array($DataUserOut['status'], ["expired", "limited", "disabled"])) {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $nameloc['id_invoice']],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['transfer']['description'], $bakinfos);
    step("getidfortransfer", $from_id);
    savedata("clear", "transfer_invoice", $nameloc['id_invoice']);
} elseif ($user['step'] == "getidfortransfer") {
    if (!rowExists("user", "id", $text)) {
        sendmessage($from_id, $textbotlang['users']['transfer']['notUserTrans'], $backuser, 'HTML');
        return;
    }
    savedata("save", "transfer_to", $text);
    $confirmtransfer = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['confirmTransferService'], 'callback_data' => "confrimtransfers"],
            ],
        ]
    ]);
    sendmessage($from_id, $textbotlang['users']['transfer']['confirm'], $confirmtransfer, 'HTML');
    step("home", $from_id);
} elseif ($datain == "confrimtransfers") {
    $userdata = json_decode((string) $user['Processing_value'], true);
    if (empty($userdata['transfer_invoice']) || empty($userdata['transfer_to'])) {
        return;
    }
    $transferTo = $userdata['transfer_to'];
    if ($from_id == $transferTo) {
        sendmessage($from_id, $textbotlang['users']['transfer']['notSendServiceYou'], $keyboard, 'HTML');
        return;
    }
    if (!rowExists("user", "id", $transferTo)) {
        sendmessage($from_id, $textbotlang['users']['transfer']['notUserTrans'], $keyboard, 'HTML');
        return;
    }
    $id_invoice = $userdata['transfer_invoice'];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    savedata("clear", "transfer_invoice", null);
    update("invoice", "id_user", $transferTo, "id_invoice", $id_invoice);
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "backorder"],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['transfer']['confirmed'], $bakinfos);
    $texttransfer = strtr($textbotlang['users']['transfer']['receivedNotice'], ['{service_username}' => $nameloc['username'], '{from_id}' => $from_id]);
    sendmessage($transferTo, $texttransfer, $keyboard, 'HTML');
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username,value,type,time,price) VALUES (?, ?, ?, ?,?,?)");
    $value = $transferTo;
    $dateacc = date('Y/m/d H:i:s');
    $type = "transfertouser";
    $price = "0";
    $stmt->execute([$from_id, $nameloc['username'], $value, $type, $dateacc, $price]);
} elseif (($user['step'] === 'createusertest' && empty($datain))
    || preg_match('/^(locationtest_|trial_create:)([^\s]{1,48})$/D', (string) $datain, $trialMatch)
    || nuroUiSameLabel($text, $textbotlang['textbot']['userTest']) || $datain === 'usertestbtn' || $text === 'usertest' || $text === '/free') {
    if (!check_active_btn($setting['keyboardmain'], 'text_usertest')) {
        sendmessage($from_id, $textbotlang['users']['usertest']['unavailable'], null, 'HTML');
        return;
    }
    $userlimit = select('user', '*', 'id', $from_id, 'select');
    if ($userlimit['limit_usertest'] <= 0 && !in_array($from_id, $admin_ids)) {
        sendmessage($from_id, $textbotlang['users']['usertest']['limitwarning'], $keyboard_buy, 'HTML');
        return;
    }
    if ($setting['get_number'] === 'onAuthenticationphone' && $user['number'] === 'none') {
        sendmessage($from_id, $textbotlang['users']['number']['confirming'], $request_contact, 'HTML');
        step('get_number', $from_id);
        return;
    }
    $fa = ($user['lang'] ?? 'fa') === 'fa';
    $main = ['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser'];
    $footer = [
        ['text' => $fa ? '↩️ صفحه قبل' : $textbotlang['users']['page']['previous'], 'callback_data' => 'usertestbtn'],
        $main,
    ];
    $entry = nuroUiSameLabel($text, $textbotlang['textbot']['userTest']) || $datain === 'usertestbtn' || $text === 'usertest' || $text === '/free';
    $usernameInput = !$entry && empty($datain) && $user['step'] === 'createusertest';
    $location = $trialMatch[2] ?? ($usernameInput ? $user['Processing_value_one'] : null);
    $panel = $location === null ? null : ($trialPanels[$location] ?? null);
    require_once __DIR__ . '/nuro_edu_user.php';
    $editId = empty($datain) ? 0 : $message_id;
    if ($entry || !$panel) {
        step('home', $from_id);
        $rows = json_decode($list_marzban_usertest, true)['inline_keyboard'];
        $specs=array_unique(array_map('n6TrialSpecs',$trialPanels));
        $prompt=$trialPanels?n5Trial().(count($specs)===1?"\n".reset($specs):'')."\n\n".n5('کشور را انتخاب کنید.','Select a location.','Выберите страну.','请选择地区。'):$textbotlang['users']['sell']['nullPanel'];
        neu_render($from_id, $editId, $prompt, $rows);
        return;
    }
    if (($trialMatch[1] ?? '') === 'locationtest_') {
        step('home', $from_id);
        $country = n7Server($panel['name_panel'],$panel);
        $body=n5Trial()."\n\n$country\n".n6TrialSpecs($panel);
        neu_render($from_id, $editId, $body, [
            [['text' => n5('✅ دریافت اشتراک آزمایشی','✅ Start trial','✅ Начать пробный период','✅ 开始试用'), 'callback_data' => 'trial_create:' . $location, 'style' => 'success']],
            $footer,
        ]);
        return;
    }
    $marzban_list_get = $panel;
    $name_panel = $location;
    $footer[0]['callback_data'] = 'locationtest_' . $location;
    $trialBack = json_encode(['inline_keyboard' => [$footer]], JSON_UNESCAPED_UNICODE);
    if (in_array(usernameMethodKey($panel['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        if (!$usernameInput) {
            if (neu_render($from_id, $editId, $textbotlang['users']['selectusername'], [$footer])) {
                update('user', 'Processing_value_one', $location, 'id', $from_id);
                step('createusertest', $from_id);
            }
            return;
        }
        if (!preg_match('~(?!_)^[a-z][a-z\d_]{2,32}(?<!_)$~i', (string) $text)) {
            sendmessage($from_id, $textbotlang['users']['invalidusername'], $trialBack, 'HTML');
            return;
        }
    }
    if ($marzban_list_get['type'] == "Manualsale") {
        $stmt = $pdo->prepare("SELECT * FROM manualsell WHERE codepanel = :codepanel AND codeproduct = :codeproduct AND status = 'active'");
        $value = "usertest";
        $stmt->bindParam(':codepanel', $marzban_list_get['code_panel']);
        $stmt->bindParam(':codeproduct', $value);
        $stmt->execute();
        $configexits = $stmt->rowCount();
        if (intval($configexits) == 0) {
            sendmessage($from_id, $textbotlang['users']['sell']['stockFinished'], null, 'HTML');
            return;
        }
    }
    $trialAdmin = in_array($from_id, $admin_ids);
    if (!$trialAdmin) {
        $reserve = $pdo->prepare('UPDATE user SET limit_usertest = limit_usertest - 1 WHERE id = ? AND limit_usertest > 0');
        $reserve->execute([$from_id]);
        if ($reserve->rowCount() !== 1) {
            step('home', $from_id);
            sendmessage($from_id, $textbotlang['users']['usertest']['limitwarning'], $keyboard_buy, 'HTML');
            return;
        }
    }
    if ($editId) {
        neu_close($from_id, $editId);
    }
    $randomString = bin2hex(random_bytes(4));
    $text = strtolower($text);
    $marzban_list_get = select("marzban_panel", "*", "code_panel", $name_panel, "select");
    $text = strtolower($text);
    $username_ac = generateUsername($from_id, $marzban_list_get['MethodUsername'], $user['username'], $randomString, $text, $marzban_list_get['namecustom'], $user['namecustom']);
    $username_ac = strtolower($username_ac);
    $DataUserOut = $ManagePanel->DataUser($marzban_list_get['name_panel'], $username_ac);
    $random_number = rand(1000000, 9999999);
    if (isset($DataUserOut['username']) || rowExists("invoice", "username", $username_ac)) {
        $username_ac = $random_number . "_" . $username_ac;
    }
    $datac = array(
        'expire' => strtotime(date("Y-m-d H:i:s", strtotime("+" . $marzban_list_get['time_usertest'] . "hours"))),
        'data_limit' => $marzban_list_get['val_usertest'] * 1048576,
        'from_id' => $from_id,
        'username' => $username,
        'type' => 'usertest'
    );
    $date = time();
    $notifctions = json_encode(array(
        'volume' => false,
        'time' => false,
    ));
    $stmt = $pdo->prepare("INSERT IGNORE INTO invoice (id_user, id_invoice, username,time_sell, Service_location, name_product, price_product, Volume, Service_time,Status,notifctions) VALUES (?, ?,  ?, ?, ?, ?, ?,?,?,?,?)");
    $Status = "active";
    $info_product['name_product'] = $textbotlang['common']['labels']['testService5'];
    $info_product['price_product'] = "0";
    $Status = "active";
    $stmt->execute([$from_id, $randomString, $username_ac, $date, $marzban_list_get['name_panel'], $info_product['name_product'], $info_product['price_product'], $marzban_list_get['val_usertest'], $marzban_list_get['time_usertest'], $Status, $notifctions]);
    $dataoutput = $ManagePanel->createUser($marzban_list_get['name_panel'], "usertest", $username_ac, $datac);
    if (!is_array($dataoutput) || empty($dataoutput['username'])) {
        $dataoutput['msg'] = json_encode($dataoutput['msg'] ?? $dataoutput ?? 'unknown error');
        sendmessage($from_id, $textbotlang['users']['usertest']['errorcreat'], $keyboard, 'html');
        $texterros = sprintf($textbotlang['Admin']['reportgroup']['errorTestAccountCreate'], $dataoutput['msg'], $from_id, $username, $marzban_list_get['name_panel']);
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $errorreport,
                'text' => $texterros,
                'parse_mode' => "HTML"
            ]);
        }
        step('home', $from_id);
        update("invoice", "Status", "Unsuccessful", "id_invoice", $randomString);
        if (!$trialAdmin) {
            $pdo->prepare('UPDATE user SET limit_usertest = limit_usertest + 1 WHERE id = ?')->execute([$from_id]);
        }
        return;
    }
    $output_config_link = "";
    $config = "";
    $output_config_link = $marzban_list_get['sublink'] == "onsublink" ? $dataoutput['subscription_url'] : "";
    if ($marzban_list_get['config'] == "onconfig" && is_array($dataoutput['configs'])) {
        for ($i = 0; $i < count($dataoutput['configs']); ++$i) {
            $output_config_link .= "\n" . $dataoutput['configs'][$i];
        }
    }

    $usertestinfo = json_encode(['inline_keyboard' => [
        [['text' => $textbotlang['users']['help']['btninlinebuy'], 'callback_data' => 'helpbtn']],
        [$main],
    ]], JSON_UNESCAPED_UNICODE);
    if ($marzban_list_get['type'] == "WGDashboard") {
        $textbotlang['textbot']['afterText'] = $textbotlang['users']['sell']['created'];
    }
    $textbotlang['textbot']['afterText'] = $marzban_list_get['type'] == "ibsng" || $marzban_list_get['type'] == "mikrotik" ? $textbotlang['textbot']['afterPayIbsng'] : $textbotlang['textbot']['afterText'];
    $textcreatuser = str_replace('{username}', $dataoutput['username'], $textbotlang['textbot']['afterText']);
    $textcreatuser = str_replace('{name_service}', $textbotlang['common']['labels']['test'], $textcreatuser);
    $textcreatuser = str_replace('{location}', htmlspecialchars(nuroCommercePanelLabel($marzban_list_get),ENT_QUOTES,'UTF-8'), $textcreatuser);
    $textcreatuser = str_replace('{day}', $marzban_list_get['time_usertest'], $textcreatuser);
    $textcreatuser = str_replace('{volume}', $marzban_list_get['val_usertest'], $textcreatuser);
    $textcreatuser = str_replace('{config}', "<code>{$output_config_link}</code>", $textcreatuser);
    $textcreatuser = str_replace('{links}', $config, $textcreatuser);
    $textcreatuser = str_replace('{links2}', $output_config_link, $textcreatuser);
    if ($marzban_list_get['type'] == "ibsng" || $marzban_list_get['type'] == "mikrotik") {
        $textcreatuser = str_replace('{password}', $dataoutput['subscription_url'], $textcreatuser);
        update("invoice", "user_info", $dataoutput['subscription_url'], "id_invoice", $randomString);
    }
    sendMessageService($marzban_list_get, $dataoutput['configs'], $output_config_link, $dataoutput['username'], $usertestinfo, $textcreatuser, $randomString, wireguard: $dataoutput['wireguard'] ?? []);
    sendmessage($from_id, $textbotlang['users']['selectoption'], $keyboard, 'HTML');
    step('home', $from_id);
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customTextSequential', 'usernameSequential', 'numericIdSequential', 'agentCustomTextSequential'], true)) {
        $value = intval($user['number_username']) + 1;
        update("user", "number_username", $value, "id", $from_id);
        if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customTextSequential', 'agentCustomTextSequential'], true)) {
            $value = intval($setting['numbercount']) + 1;
            config_set('setting', "numbercount", $value);
        }
    }
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['Admin']['manageUser']['manageUserBtn'], 'callback_data' => 'manageuser_' . $from_id],
            ],
        ]
    ]);
    $timejalali = jdate('Y/m/d H:i:s');
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['testAccountCreated'], $from_id, $username, $username_ac, $first_name, $marzban_list_get['name_panel'], $marzban_list_get['time_usertest'], $marzban_list_get['val_usertest'], $randomString, $user['agent'], $user['number'], $timejalali);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $reporttest,
            'text' => $text_report,
            'parse_mode' => "HTML",
            'reply_markup' => $Response
        ]);
    }
} elseif (($user['lang'] ?? 'fa') === 'fa' && (in_array($datain, ['helpbtn','helpbtns'], true) || preg_match('/^helpos_[1-9][0-9]{0,9}$/D',(string)$datain) || str_starts_with((string)$datain,'neu_') || nuroUiSameLabel($text, $textbotlang['textbot']['help']) || (is_string($text) && nuroPlainIcons($text) === nuroPlainIcons($textbotlang['textbot']['help'])) || $text == '/help' || $text == 'help')) {
    require_once __DIR__.'/nuro_edu_user.php';
    neu_show($pdo,$from_id,empty($datain)?0:$message_id,str_starts_with((string)$datain,'neu_')?$datain:(preg_match('/^helpos_([1-9][0-9]{0,9})$/D',(string)$datain,$legacyEdu)?'neu_view:'.$legacyEdu[1]:'neu_home'),$setting);
    return;
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['help']) || $datain == "helpbtn" || $datain == "helpbtns" || $text == "/help" || $text == "help") {
    if (!check_active_btn($setting['keyboardmain'], "text_help")) {
        sendmessage($from_id, $textbotlang['users']['help']['disablehelp'], null, 'HTML');
        return;
    }
    if ($setting['categoryhelp'] == "1") {
        if ($datain == "helpbtns") {
            Editmessagetext($from_id, $message_id, $textbotlang['users']['sell']['selectCategoryShort'], $json_list_helpـcategory, 'HTML');
        } else {
            sendmessage($from_id, $textbotlang['users']['sell']['selectCategoryShort'], $json_list_helpـcategory, 'HTML');
        }
    } else {
        $helplist = select("help", "*", null, null, "fetchAll");
        $helpidos = ['inline_keyboard' => []];
        foreach ($helplist as $result) {
            $helpidos['inline_keyboard'][] = [
                ['text' => $result['name_os'], 'callback_data' => "helpos_{$result['id']}"]
            ];
        }
        if ($setting['linkappstatus'] == "1") {
            $helpidos['inline_keyboard'][] = [
                ['text' => $textbotlang['keyboard']['appDownloadLink'], 'callback_data' => "linkappdownlod"],
            ];
        }
        $helpidos['inline_keyboard'][] = [
            ['text' => $textbotlang['users']['backmenu'], 'callback_data' => "backuser"],
        ];
        $json_list_help = json_encode($helpidos);
        if ($datain == "helpbtns") {
            Editmessagetext($from_id, $message_id, $textbotlang['users']['selectoption'], $json_list_help, 'HTML');
        } else {
            sendmessage($from_id, $textbotlang['users']['selectoption'], $json_list_help, 'HTML');
        }
    }
} elseif (preg_match('/^helpctg_([0-9a-f]+)/', $datain, $dataget) || preg_match('/^helpctgoryـ(.*)/', $datain, $dataget)) {
    if (isset($helpCategoryMap) && isset($helpCategoryMap[$dataget[1]])) {
        $helpCategoryName = $helpCategoryMap[$dataget[1]];
    } else {
        $helpCategoryName = $dataget[1];
    }
    $helplist = select("help", "*", "category", $helpCategoryName, "fetchAll");
    $helpidos = ['inline_keyboard' => []];
    foreach ($helplist as $result) {
        $helpidos['inline_keyboard'][] = [
            ['text' => $result['name_os'], 'callback_data' => "helpos_{$result['id']}"]
        ];
    }
    $helpidos['inline_keyboard'][] = [
        ['text' => $textbotlang['users']['backmenu'], 'callback_data' => "helpbtns"],
    ];
    $json_list_help = json_encode($helpidos);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['selectoption'], $json_list_help, 'HTML');
} elseif (preg_match('/^helpos_(.*)/', $datain, $dataget)) {
    $backinfoss = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "helpbtns"],
            ]
        ]
    ]);
    $helpid = $dataget[1];
    $helpdata = select("help", "*", "id", $helpid, "select");
    if ($helpdata !== false) {
        if (strlen($helpdata['Media_os'] ?? '') != 0) {
            deletemessage($from_id, $message_id);
            if ($helpdata['type_Media_os'] == "video") {
                $backinfoss = json_encode([
                    'inline_keyboard' => [
                        [
                            ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "helpbtn"],
                        ]
                    ]
                ]);
                telegram('sendvideo', [
                    'chat_id' => $from_id,
                    'video' => $helpdata['Media_os'],
                    'caption' => $helpdata['Description_os'],
                    'reply_markup' => $backinfoss,
                    'parse_mode' => "HTML"
                ]);
            } elseif ($helpdata['type_Media_os'] == "document") {
                $backinfoss = json_encode([
                    'inline_keyboard' => [
                        [
                            ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "helpbtn"],
                        ]
                    ]
                ]);
                telegram('sendDocument', [
                    'chat_id' => $from_id,
                    'document' => $helpdata['Media_os'],
                    'caption' => $helpdata['Description_os'],
                    'reply_markup' => $backinfoss,
                    'parse_mode' => "HTML"
                ]);
            } elseif ($helpdata['type_Media_os'] == "photo") {
                $backinfoss = json_encode([
                    'inline_keyboard' => [
                        [
                            ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "helpbtn"],
                        ]
                    ]
                ]);
                telegram('sendphoto', [
                    'chat_id' => $from_id,
                    'photo' => $helpdata['Media_os'],
                    'caption' => $helpdata['Description_os'],
                    'reply_markup' => $backinfoss,
                    'parse_mode' => "HTML"
                ]);
            }
        } else {
            Editmessagetext($from_id, $message_id, $helpdata['Description_os'], $backinfoss, 'HTML');
        }
    }
} elseif (($user['lang']??'fa')==='fa' && $Chat_type==='private' && (
    $text==='/support' || (is_string($text) && $text!=='' && nuroPlainIcons($text)===nuroPlainIcons($textbotlang['textbot']['support']))
    || in_array($datain,['supportbtns','support','fqQuestions'],true)
    || preg_match('/^nsp_(?:support|depts|faq|dept:[1-9][0-9]{0,9})$/D',(string)$datain)
    || preg_match('/^departman_([1-9][0-9]{0,9})$/D',(string)$datain,$legacyDept))) {
    require_once __DIR__.'/nuro_edu_user.php';
    $act=match($datain){
        'support'=>'nsp_depts','fqQuestions'=>'nsp_faq',
        default=>isset($legacyDept[1])?'nsp_dept:'.$legacyDept[1]:(str_starts_with((string)$datain,'nsp_')?$datain:'nsp_support')
    };
    neu_show($pdo,$from_id,empty($datain)?0:$message_id,$act,$setting);
    return;
} elseif (($user['lang']??'fa')==='fa' && $Chat_type==='private' &&
    (preg_match('/^Responsesusera_(\w+)$/D',(string)$datain,$replyMatch) || in_array($user['step']??'',['gettextticket','getextuserfors'],true) && empty($datain) && isset($update['message']))) {
    require_once __DIR__.'/nuro_edu_user.php';
    nsp_receive($pdo,$from_id,$user,$update['message']??[],$replyMatch[1]??null,$setting);
    return;
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['support']) || (function_exists('nuroPlainIcons') && nuroPlainIcons((string)$text) === nuroPlainIcons((string)($textbotlang['textbot']['support'] ?? ''))) || $datain == "supportbtns" || $text == "/support") {
    if (!check_active_btn($setting['keyboardmain'], "text_support")) {
        sendmessage($from_id, $textbotlang['users']['buttonDisabled'], null, 'HTML');
        return;
    }
    if ($datain == "supportbtns") {
        Editmessagetext($from_id, $message_id, $textbotlang['users']['support']['btnsupport'], $supportoption);
    } else {
        sendmessage($from_id, $textbotlang['users']['support']['btnsupport'], $supportoption, 'HTML');
    }
} elseif ($datain == "support") {
    Editmessagetext($from_id, $message_id, $textbotlang['users']['support']['selectDepartment'], $list_departman, 'HTML');
} elseif (preg_match('/^departman_([1-9][0-9]{0,9})$/D', $datain, $dataget)) {
    $iddeparteman = $dataget[1];
    if (!ns11_dept($pdo,$iddeparteman)) {
        step('home',$from_id);
        Editmessagetext($from_id,$message_id,'این بخش دیگر در دسترس نیست؛ دپارتمان دیگری انتخاب کنید.',$list_departman,'HTML');
        return;
    }
    savedata("clear", "iddeparteman", $iddeparteman);
    deletemessage($from_id, $message_id);
    sendmessage($from_id, $textbotlang['users']['support']['sendMessage'], nvRows([nvExit('nv_support_back')]), 'HTML');
    step("gettextticket", $from_id);
} elseif (($user['lang']??'fa')!=='fa' && $user['step'] == "gettextticket" && $text) {
    $userdata = json_decode($user['Processing_value'], true);
    $departeman = isset($userdata['iddeparteman']) ? ns11_dept($pdo,$userdata['iddeparteman']) : null;
    if (!$departeman) {
        step('home',$from_id);
        sendmessage($from_id,'این دپارتمان دیگر در دسترس نیست؛ دوباره بخش موردنظر را انتخاب کنید.',$list_departman,'HTML');
        return;
    }
    $time = date('Y/m/d H:i:s');
    $timejalali = jdate('Y/m/d H:i:s');
    $randomString = bin2hex(random_bytes(4));
    $stmt = $pdo->prepare("INSERT IGNORE INTO support_message (Tracking,idsupport,iduser,name_departman,text,time,status) VALUES (:Tracking,:idsupport,:iduser,:name_departman,:text,:time,:status)");
    $status = "Unseen";
    $stmt->bindParam(':Tracking', $randomString);
    $stmt->bindParam(':idsupport', $departeman['idsupport']);
    $stmt->bindParam(':iduser', $from_id);
    $stmt->bindParam(':name_departman', $departeman['name_departman']);
    $stmt->bindParam(':text', $text, PDO::PARAM_STR);
    $stmt->bindParam(':time', $time);
    $stmt->bindParam(':status', $status);
    $stmt->execute();
    if ($photo) {
        sendphoto($departeman['idsupport'], $photoid, null);
    }
    if ($video) {
        sendvideo($departeman['idsupport'], $videoid, null);
    }
    $textsuppoer = sprintf($textbotlang['Admin']['reportgroup']['supportMessage'], $from_id, $from_id, $timejalali, $username, $departeman['name_departman'], $text, $caption);
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['support']['answermessage'], 'callback_data' => 'Responsesupport_' . $randomString],
            ],
        ]
    ]);
    sendmessage($departeman['idsupport'], $textsuppoer, $Response, 'HTML');
    sendmessage($from_id, $textbotlang['users']['support']['sentForReview'], $keyboard, 'HTML');
    step("home", $from_id);
    step("home", $departeman['idsupport']);
} elseif (preg_match('/Responsesupport_(\w+)/', $datain, $dataget)) {
    $idtraking = $dataget[1];
    $trakingdetail = select("support_message", "*", "Tracking", $idtraking);
    if ($trakingdetail['status'] == "Answered") {
        sendmessage($from_id, $textbotlang['Admin']['messageBulk']['answeredByOther'], null, 'HTML');
        return;
    }
    sendmessage($from_id, $textbotlang['users']['support']['sendMessageText'], $backuser, 'HTML');
    update("user", "Processing_value", $idtraking, "id", $from_id);
    step("getextsupport", $from_id);
} elseif ($user['step'] == "getextsupport") {
    $trakingdetail = select("support_message", "*", "Tracking", $user['Processing_value']);
    $time = date('Y/m/d H:i:s');
    update("support_message", "status", "Answered", "Tracking", $user['Processing_value']);
    update("support_message", "result", $text, "Tracking", $user['Processing_value']);
    $textSendAdminToUser = sprintf($textbotlang['users']['support']['messageFromAdmin'], $text);
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['support']['answermessage'], 'callback_data' => 'Responsesusera_' . $trakingdetail['Tracking']],
            ],
        ]
    ]);
    sendmessage($trakingdetail['iduser'], $textSendAdminToUser, $Response, 'HTML');
    sendmessage($from_id, $textbotlang['users']['support']['sentSuccess'], null, 'HTML');
    step("home", $from_id);
} elseif (($user['lang']??'fa')!=='fa' && preg_match('/Responsesusera_(\w+)/', $datain, $dataget)) {
    $idtraking = $dataget[1];
    sendmessage($from_id, $textbotlang['users']['support']['sendMessageText'], $backuser, 'HTML');
    update("user", "Processing_value", $idtraking, "id", $from_id);
    step("getextuserfors", $from_id);
} elseif (($user['lang']??'fa')!=='fa' && $user['step'] == "getextuserfors") {
    $trakingdetail = select("support_message", "*", "Tracking", $user['Processing_value']);
    step("home", $from_id);
    $time = date('Y/m/d H:i:s');
    $timejalali = jdate('Y/m/d H:i:s');
    Editmessagetext($from_id, $message_id, $text_inline, json_encode(['inline_keyboard' => []]));
    $randomString = bin2hex(random_bytes(4));
    $stmt = $pdo->prepare("INSERT IGNORE INTO support_message (Tracking,idsupport,iduser,name_departman,text,time,status) VALUES (:Tracking,:idsupport,:iduser,:name_departman,:text,:time,:status)");
    $status = "Customerresponse";
    $stmt->bindParam(':Tracking', $randomString);
    $stmt->bindParam(':idsupport', $trakingdetail['idsupport']);
    $stmt->bindParam(':iduser', $trakingdetail['iduser']);
    $stmt->bindParam(':name_departman', $trakingdetail['name_departman']);
    $stmt->bindParam(':text', $text, PDO::PARAM_STR);
    $stmt->bindParam(':time', $time);
    $stmt->bindParam(':status', $status);
    $stmt->execute();
    $textsuppoer = sprintf($textbotlang['Admin']['reportgroup']['supportMessage2'], $from_id, $from_id, $timejalali, $username, $trakingdetail['name_departman'], $text);
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['support']['answermessage'], 'callback_data' => 'Responsesupport_' . $randomString],
            ],
        ]
    ]);
    if ($photo) {
        sendphoto($trakingdetail['idsupport'], $photoid, null);
    }
    if ($video) {
        sendvideo($trakingdetail['idsupport'], $videoid, null);
    }
    sendmessage($trakingdetail['idsupport'], $textsuppoer, $Response, 'HTML');
    sendmessage($from_id, $textbotlang['users']['support']['sentForRequestReview'], null, 'HTML');
} elseif ($datain == "fqQuestions") {
    Editmessagetext($from_id, $message_id, $textbotlang['textbot']['faqDesc'], json_encode(['inline_keyboard'=>[[['text'=>$textbotlang['users']['backbtn'],'callback_data'=>'supportbtns']]]]));

} elseif (is_string($datain) && preg_match('/^wallet_history(?::(all|credit|debit))?(?::([1-9][0-9]{0,5}))?$/D', $datain, $walletHistoryMatch)) {
    $filter = ($walletHistoryMatch[1] ?? '') ?: 'all';
    $page = (int) ($walletHistoryMatch[2] ?? 1);
    $perPage = 5;
    $params = [(string) $from_id];
    $where = 'user_id = ?';
    if ($filter !== 'all') {
        $where .= ' AND direction = ?';
        $params[] = $filter;
    }
    $countQuery = $pdo->prepare("SELECT COUNT(*) FROM nuro_wallet_ledger WHERE $where");
    $countQuery->execute($params);
    $count = (int) $countQuery->fetchColumn();
    $lastPage = max(1, (int) ceil($count / $perPage));
    $page = min($page, $lastPage);
    $offset = ($page - 1) * $perPage;
    $query = $pdo->prepare("SELECT direction, amount, balance_after, source, reference, created_at
        FROM nuro_wallet_ledger WHERE $where ORDER BY id DESC LIMIT $perPage OFFSET $offset");
    $query->execute($params);
    $entries = $query->fetchAll(PDO::FETCH_ASSOC);
    $labels = [
        'all' => 'همه',
        'credit' => 'واریزها',
        'debit' => 'برداشت‌ها',
    ];
    $reasons = [
        'gateway_topup' => 'شارژ کیف پول',
        'deposit_cashback' => 'پاداش شارژ',
        'service_purchase_debit' => 'خرید اشتراک',
        'service_extend_time' => 'تمدید اشتراک',
        'payment_wallet_portion' => 'سهم کیف پول از پرداخت سفارش',
        'membership_referral_gift' => 'هدیه دعوت دوستان',
        'membership_join_gift' => 'هدیه عضویت',
        'affiliate_signup_gift' => 'هدیه ثبت دعوت',
        'affiliate_commission_bot' => 'پورسانت خرید دوست',
        'affiliate_first_purchase' => 'پورسانت اولین خرید دوست',
        'affiliate_purchase' => 'پورسانت خرید دوست',
    ];
    $body = "<b>🧾 تراکنش‌های کیف پول</b>\n" . $labels[$filter] . " · صفحه $page از $lastPage";
    if (!$entries) {
        $body .= "\n\nتراکنشی در این دسته ثبت نشده.";
    }
    foreach ($entries as $entry) {
        $credit = $entry['direction'] === 'credit';
        $source = (string) $entry['source'];
        $reason = $reasons[$source] ?? match (true) {
            str_contains($source, 'refund'), $source === 'renew_unavailable' => 'برگشت وجه',
            str_contains($source, 'cashback') => 'پاداش پرداخت',
            str_contains($source, 'wheel') => 'گردونه شانس',
            str_starts_with($source, 'admin') => 'اصلاح موجودی',
            default => $credit ? 'واریز کیف پول' : 'برداشت کیف پول',
        };
        $date = htmlspecialchars((string) $entry['created_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $reference = htmlspecialchars((string) ($entry['reference'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $amount = number_format($entry['amount']);
        $body .= "\n\n" . ($credit ? '🟢 +' : '🔴 −') . "<b>$amount تومان</b> · $reason";
        $body .= "\nموجودی پس از تراکنش: " . number_format($entry['balance_after']) . ' تومان';
        $body .= "\n📅 <code>$date</code>" . ($reference !== '' ? "\n🔖 پیگیری: <code>$reference</code>" : '');
    }
    $rows = [[]];
    foreach ($labels as $key => $label) {
        $rows[0][] = ['text' => ($key === $filter ? '✅ ' : '') . $label, 'callback_data' => (empty($nvHistAccount)?'wallet_history:':'nv_hist:') . $key];
    }
    $pager = [];
    if ($page > 1) {
        $pager[] = ['text' => '⬅️ جدیدتر', 'callback_data' => (empty($nvHistAccount)?'wallet_history:':'nv_hist:') . $filter . ':' . ($page - 1)];
    }
    if ($page < $lastPage) {
        $pager[] = ['text' => '➡️ قدیمی‌تر', 'callback_data' => (empty($nvHistAccount)?'wallet_history:':'nv_hist:') . $filter . ':' . ($page + 1)];
    }
    if ($pager) {
        $rows[] = $pager;
    }
    $rows[] = [
        ['text' => nvText('prev'), 'callback_data' => empty($nvHistAccount)?'wallet_home':'account'],
        ['text' => nvText('home'), 'callback_data' => 'backuser'],
    ];
    require_once __DIR__ . '/nuro_edu_user.php';
    neu_render($from_id, $message_id, $body, $rows);
    return;
} elseif ($datain === 'account') {
    $dateacc = jdate('Y/m/d');
    $current_time = time();
    $timeacc = jdate('H:i:s', $current_time);
    if ($user['codeInvitation'] == null) {
        $randomString = bin2hex(random_bytes(6));
        update("user", "codeInvitation", $randomString, "id", $from_id);
        $user['codeInvitation'] = $randomString;
    }
    $first_name = htmlspecialchars($first_name);
    $Balanceuser = number_format($user['Balance'], 0);
    if ($user['number'] == "none") {
        $numberphone = $textbotlang['common']['labels']['notSent'];
    } else {
        $numberphone = $user['number'];
    }
    if ($user['number'] == "confrim number by admin") {
        $numberphone = $textbotlang['common']['labels']['confirmedByAdminAlt'];
    } else {
        $numberphone = $numberphone;
    }
    $stmt = $pdo->prepare("SELECT * FROM invoice WHERE id_user = :id_user AND name_product != :mp1 AND (status = 'active' OR status = 'end_of_time'  OR status = 'end_of_volume' OR status = 'sendedwarn' OR Status = 'send_on_hold')");
    $stmt->bindValue(':mp1', $textbotlang['common']['labels']['testServiceName'], PDO::PARAM_STR);
    $stmt->bindValue(':id_user', $from_id, PDO::PARAM_INT);
    $stmt->execute();
    $countorder = $stmt->rowCount();
    $stmt = $pdo->prepare("SELECT * FROM payment_report WHERE id_user = :from_id AND payment_Status = 'paid'");
    $stmt->execute([
        ':from_id' => $from_id
    ]);
    $countpayment = $stmt->rowCount();
    $groupuser = [
        'f' => $textbotlang['common']['roles']['normalAlt'],
        'n' => $textbotlang['common']['roles']['agentAlt'],
        'n2' => $textbotlang['common']['roles']['advancedAgentAlt'],
    ][$user['agent']];
    $userjoin = jdate('Y/m/d H:i:s', $user['register']);
    if (intval($setting['scorestatus']) == 1) {
        $textscore = strtr($textbotlang['users']['affiliates']['accountScore'], ['{score}' => $user['score']]);
    } else {
        $textscore = "";
    }
    $textinvite = "";
    if ($setting['verifybucodeuser'] == "onverify" and $setting['verifystart'] == "onverify") {
        $textscore = sprintf($textbotlang['users']['affiliates']['referralLink'], $usernamebot, $user['codeInvitation']);
    }
    $text_account = sprintf($textbotlang['users']['account']['info'], $from_id, $first_name, $user['codeInvitation'], $numberphone, $userjoin, $Balanceuser, $countorder, $countpayment, $user['affiliatescount'], $groupuser, $textscore, $textinvite, $dateacc, $timeacc);
    $accountRows=json_decode($keyboardPanel,true)['inline_keyboard'];
    foreach($accountRows as &$row)foreach($row as &$btn){
        if(($btn['callback_data']??'')==='Add_Balance')$btn['callback_data']='nv_account_fund';
        if(($btn['callback_data']??'')==='wallet_history'){$btn['text']=nvText('history');$btn['callback_data']='nv_hist';}
    }
    unset($row,$btn);
    $accountRows[count($accountRows)-1]=[nvB('prev','wallet_home'),nvB('home','backuser')];
    $keyboardPanel=nvRows($accountRows);
    if ($datain == "account") {
        Editmessagetext($from_id, $message_id, $text_account, $keyboardPanel);
    } else {
        sendmessage($from_id, $text_account, $keyboardPanel, 'HTML');
    }
    step('home', $from_id);
    return;
} elseif ((nuroUiSameLabel($text, $textbotlang['textbot']['sell']) || $datain == "buy" || $datain == "buyback" || $text == "/buy" || $text == "buy") && $statusnote) {
    if ($setting['get_number'] == "onAuthenticationphone" && $user['step'] != "get_number" && $user['number'] == "none") {
        sendmessage($from_id, $textbotlang['users']['number']['confirming'], $request_contact, 'HTML');
        if(!empty($ntFromTariff))sendmessage($from_id,'خرید اشتراک | بازگشت',ntFooter(null),'HTML');
        step('get_number', $from_id);
    }
    if ($user['number'] == "none" && $setting['get_number'] == "onAuthenticationphone")
        return;
    if (!check_active_btn($setting['keyboardmain'], "text_sell")) {
        sendmessage($from_id, $textbotlang['users']['buttonDisabled'], null, 'HTML');
        return;
    }
    if ($datain == "buy") {
        nuroPurchaseScreen($from_id, $message_id, $textbotlang['users']['sell']['notestep'], isset($r14Footer)?nrrMarkup([$r14Footer]):$backuser);
    } elseif ($datain == "buyback") {
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['sell']['notestep'], $backuser, 'HTML');
    } else {
        sendmessage($from_id, $textbotlang['users']['sell']['notestep'], $backuser, 'HTML');
    }
    step("statusnamecustom", $from_id);
    return;
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['sell']) || $datain == "buy" || $datain == "buybacktow" || $datain == "buyback" || $text == "/buy" || $text == "buy" || $user['step'] == "statusnamecustom") {
    if (!check_active_btn($setting['keyboardmain'], "text_sell")) {
        sendmessage($from_id, $textbotlang['users']['buttonDisabled'], null, 'HTML');
        return;
    }
    $locationproduct = $pdo->prepare("SELECT * FROM marzban_panel  WHERE status = 'active' AND (agent = ? OR agent = 'all') ORDER BY display_order, id");
    $locationproduct->bindValue(1, $user['agent'], PDO::PARAM_STR);
    $locationproduct->execute();
    if (($locationproduct)->rowCount() == 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['nullPanel'], null, 'HTML');
        return;
    }
    if ($setting['get_number'] == "onAuthenticationphone" && $user['step'] != "get_number" && $user['number'] == "none") {
        sendmessage($from_id, $textbotlang['users']['number']['confirming'], $request_contact, 'HTML');
        if(!empty($ntFromTariff))sendmessage($from_id,'خرید اشتراک | بازگشت',ntFooter(null),'HTML');
        step('get_number', $from_id);
    }
    if ($user['number'] == "none" && $setting['get_number'] == "onAuthenticationphone")
        return;
    #-----------------------#
    if (($locationproduct)->rowCount() == 1) {
        $location = ($locationproduct)->fetch(PDO::FETCH_ASSOC)['name_panel'];
        $locationproduct = select("marzban_panel", "*", "name_panel", $location, "select");
        if ($locationproduct['hide_user'] != null) {
            $list_user = json_decode($locationproduct['hide_user'], true);
            if (in_array($from_id, $list_user)) {
                sendmessage($from_id, $textbotlang['users']['sell']['nullPanel'], null, 'HTML');
                return;
            }
        }
        $stmt = $pdo->prepare("SELECT * FROM invoice WHERE (status = 'active' OR status = 'end_of_time' OR status = 'end_of_volume' OR status = 'sendedwarn' OR Status = 'send_on_hold') AND Service_location = :mp2");
        $stmt->execute([':mp2' => $location]);
        $countinovoice = $stmt->rowCount();
        if (is_numeric($locationproduct['limit_panel'])) {
            if ($countinovoice >= intval($locationproduct['limit_panel'])) {
                sendmessage($from_id, $textbotlang['users']['sell']['capacityFull'], null, 'HTML');
                return;
            }
        }
        if ($user['step'] == "statusnamecustom") {
            savedata('clear', "nameconfig", $text);
            savedata('save', "name_panel", $location);
            step("home", $from_id);
        } else {
            savedata('clear', "name_panel", $location);
        }
        if ($setting['statuscategory'] == "offcategory") {
            $marzban_list_get = $locationproduct;
            $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
            $custompricevalue = $eextraprice[$user['agent']];
            $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
            $mainvolume = $mainvolume[$user['agent']];
            $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
            $maxvolume = $maxvolume[$user['agent']];
            $nullproduct = select("product", "*", null, null, "count");
            if ($nullproduct == 0) {
                $textcustom = sprintf($textbotlang['users']['sell']['customVolumePrompt3'], $custompricevalue, $mainvolume, $maxvolume);
                sendmessage($from_id, $textcustom, $backuser, 'html');
                step('gettimecustomvol', $from_id);
                return;
            }
            if ($setting['statuscategorygenral'] == "oncategorys") {
                $marzban_list_get = select("marzban_panel", "*", "name_panel", $location, "select");
                if ($statusnote) {
                    $backtarget = "buyback";
                } else {
                    $backtarget = "backuser";
                }
                if ($datain == "buy") {
                    $n7Title=""; $n7Keys=KeyboardCategory($location, $user['agent'], $backtarget, "categorynames_", null, $n7Title, $marzban_list_get);
                    nuroPurchaseScreen($from_id, $message_id, $n7Title, $n7Keys);
                } else {
                    $n7Title=""; $n7Keys=KeyboardCategory($location, $user['agent'], $backtarget, "categorynames_", null, $n7Title, $marzban_list_get);
                    sendmessage($from_id, $n7Title, $n7Keys, 'HTML');
                }
            } else {
                $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent ORDER BY display_order, id";
                $queryParams = [':loc' => $location, ':agent' => $user['agent']];
                $marzban_list_get = select("marzban_panel", "*", "name_panel", $location, "select");
                $statuscustomvolume = json_decode($marzban_list_get['customvolume'], true)[$user['agent']];
                if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
                    $datakeyboard = "prodcutservices_";
                } else {
                    $datakeyboard = "prodcutservice_";
                }
                if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale") {
                    $statuscustom = true;
                } else {
                    $statuscustom = false;
                }
                $textproduct = $textbotlang['users']['sell']['serviceSelectFirst'];
                if ($datain == "buy") {
                    $n7Title=""; $n7Keys=KeyboardProduct($marzban_list_get['name_panel'], $query, $user['pricediscount'], $datakeyboard, $statuscustom, "backuser", null, "customsellvolume", $queryParams, $n7Title);
                    nuroPurchaseScreen($from_id, $message_id, $n7Title, $n7Keys);
                } else {
                    $n7Title=""; $n7Keys=KeyboardProduct($marzban_list_get['name_panel'], $query, $user['pricediscount'], $datakeyboard, $statuscustom, "backuser", null, "customsellvolume", $queryParams, $n7Title);
                    sendmessage($from_id, $n7Title, $n7Keys, 'HTML');
                }
            }
        } else {
            $nullproduct = select("product", "*", null, null, "count");
            if ($nullproduct == 0) {
                sendmessage($from_id, $textbotlang['users']['sell']['nullProduct'], null, 'HTML');
                return;
            }
            $marzban_list_get = select("marzban_panel", "*", "name_panel", $location, "select");
            $statuscustom = false;
            $statuscustomvolume = json_decode($marzban_list_get['customvolume'], true)[$user['agent']];
            if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale")
                $statuscustom = true;
            if ($statusnote) {
                $back = "buyback";
            } else {
                $back = "backuser";
            }
            $monthkeyboard = keyboardTimeCategory($marzban_list_get['name_panel'], $user['agent'], "productmonth_", $back, $statuscustom, false);
            if ($datain == "buy" || $datain == "buybacktow") {
                nuroPurchaseScreen($from_id, $message_id, $textbotlang['users']['sell']['selectDuration'], $monthkeyboard);
            } else {
                sendmessage($from_id, $textbotlang['users']['sell']['selectDuration'], $monthkeyboard, 'HTML');
            }
        }
        return;
    }
    if ($user['step'] == "statusnamecustom") {
        savedata('clear', "nameconfig", $text);
        step("home", $from_id);
    }
    if ($datain == "buy" || $datain == "buybacktow" || $datain == "buyback") {
        nuroPurchaseScreen($from_id, $message_id, n8Shop(), $list_marzban_panel_user);
    } else {
        sendmessage($from_id, n8Shop(), $list_marzban_panel_user, 'HTML');
    }
} elseif (preg_match('/^location_(.*)/', $datain, $dataget) || $datain == "backproduct") {
    $userdate = json_decode($user['Processing_value'], true);
    if ($datain != "backproduct") {
        $location = select("marzban_panel", "*", "code_panel", $dataget[1], "select")['name_panel'];
    } else {
        $location = $userdate['name_panel'];
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $location, "select");
    if (!nuroPurchasePanelVisible($marzban_list_get, $user)) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], json_encode([
            'inline_keyboard' => [nuroCommerceFooter('buybacktow', $textbotlang)],
        ], JSON_UNESCAPED_UNICODE), 'HTML');
        return;
    }
    savedata('save', 'buy_quote', null);
    step('home', $from_id);
    $stmt = $pdo->prepare("SELECT * FROM invoice WHERE (status = 'active' OR status = 'end_of_time' OR status = 'end_of_volume' OR status = 'sendedwarn' OR Status = 'send_on_hold') AND  Service_location = :mp2");
    $stmt->execute([':mp2' => $marzban_list_get['name_panel']]);
    $countinovoice = $stmt->rowCount();
    if (is_numeric($marzban_list_get['limit_panel'])) {
        if ($countinovoice >= intval($marzban_list_get['limit_panel'])) {
            sendmessage($from_id, $textbotlang['users']['sell']['panelCapacityFull'], null, 'HTML');
            return;
        }
    }
    if ($statusnote) {
        savedata('save', "name_panel", $location);
    } else {
        savedata('clear', "name_panel", $location);
    }
    $nullproduct = select("product", "*", null, null, "count");
    if ($nullproduct == 0) {
        $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
        $custompricevalue = $eextraprice[$user['agent']];
        $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
        $mainvolume = $mainvolume[$user['agent']];
        $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
        $maxvolume = $maxvolume[$user['agent']];
        $textcustom = sprintf($textbotlang['users']['sell']['customVolumePrompt4'], $custompricevalue, $mainvolume, $maxvolume);
        sendmessage($from_id, $textcustom, $backuser, 'html');
        step('gettimecustomvol', $from_id);
        return;
    }
    $activePanelCount = $pdo->prepare("SELECT COUNT(*) FROM marzban_panel WHERE status = 'active' AND (agent = :agent OR agent = 'all')");
    $activePanelCount->execute([':agent' => $user['agent']]);
    $panelBack = $activePanelCount->fetchColumn() == 1 ? ($statusnote ? "buyback" : "backuser") : "buybacktow";
    if ($setting['statuscategory'] == "offcategory") {
        if ($setting['statuscategorygenral'] == "oncategorys") {
            $marzban_list_get = select("marzban_panel", "*", "name_panel", $location, "select");
            $n7Title=""; $n7Keys=KeyboardCategory($location, $user['agent'], $panelBack, "categorynames_", null, $n7Title, $marzban_list_get);
            Editmessagetext($from_id, $message_id, $n7Title, $n7Keys);
        } else {
            $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent ORDER BY display_order, id";
            $queryParams = [':loc' => $location, ':agent' => $user['agent']];
            $statuscustomvolume = json_decode($marzban_list_get['customvolume'], true)[$user['agent']];
            if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
                $datakeyboard = "prodcutservices_";
            } else {
                $datakeyboard = "prodcutservice_";
            }
            if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale") {
                $statuscustom = true;
            } else {
                $statuscustom = false;
            }
            if (isset($userdate['nameconfig'])) {
                $back = "buybacktow";
            } else {
                $back = "buyback";
            }
            $n7Title=""; $n7Keys=KeyboardProduct($marzban_list_get['name_panel'], $query, $user['pricediscount'], $datakeyboard, $statuscustom, $back, null, "customsellvolume", $queryParams, $n7Title);
            Editmessagetext($from_id, $message_id, $n7Title, $n7Keys);
        }
    } else {
        $nullproduct = select("product", "*", null, null, "count");
        if ($nullproduct == 0) {
            sendmessage($from_id, $textbotlang['users']['sell']['nullProduct'], null, 'HTML');
            return;
        }
        $statuscustom = false;
        $statuscustomvolume = json_decode($marzban_list_get['customvolume'], true)[$user['agent']];
        if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale")
            $statuscustom = true;
        $monthkeyboard = keyboardTimeCategory($marzban_list_get['name_panel'], $user['agent'], "productmonth_", $panelBack, $statuscustom, false);
        Editmessagetext($from_id, $message_id, $textbotlang['users']['sell']['selectDuration'], $monthkeyboard);
    }
} elseif ($datain == "extendcatback") {
    $userdate = json_decode($user['Processing_value'], true);
    $nameloc = select("invoice", "*", "id_invoice", $userdate['id_invoice'] ?? '', "select");
    if (!nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id, $textbotlang['users']['extend']['error'], null, 'HTML');
        return;
    }
    $month = $userdate['extmonth'] ?? null;
    Editmessagetext($from_id, $message_id, $textbotlang['users']['extend']['selectservice'],
        KeyboardCategory($nameloc['Service_location'], $user['agent'],
            ($month ? 'nrplans_' : 'extend_') . $nameloc['id_invoice'], 'extcategorynames_', $month));
} elseif (preg_match('/^extcategorynames_(\d+)$/', $datain, $dataget)) {
    $catname = select("category", "remark", "id", $dataget[1], "select")['remark'] ?? null;
    $userdate = json_decode($user['Processing_value'], true);
    $nameloc = select("invoice", "*", "id_invoice", $userdate['id_invoice'] ?? '', "select");
    if ($catname === null || !nrrEligible($nameloc,$from_id,$textbotlang)) {
        sendmessage($from_id, $textbotlang['users']['extend']['error'], null, 'HTML');
        return;
    }
    Editmessagetext($from_id, $message_id, $textbotlang['users']['extend']['selectservice'], extend_product_keyboard($nameloc, $user, $catname, $userdate['extmonth'] ?? null, "extendcatback"));
} elseif (preg_match('/^categorynames_(.*)/', $datain, $dataget)) {
    $categorynames = $dataget[1];
    $categorynames = select("category", "remark", "id", $categorynames, "select")['remark'];
    $userdate = json_decode($user['Processing_value'], true);
    if (isset($userdate['monthproduct'])) {
        $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent AND category = :category AND Service_time = :stime ORDER BY display_order, id";
        $queryParams = [':loc' => $userdate['name_panel'], ':agent' => $user['agent'], ':category' => $categorynames, ':stime' => $userdate['monthproduct']];
    } else {
        $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent AND category = :category ORDER BY display_order, id";
        $queryParams = [':loc' => $userdate['name_panel'], ':agent' => $user['agent'], ':category' => $categorynames];
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    $statuscustomvolume = json_decode($marzban_list_get['customvolume'], true)[$user['agent']];
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        $datakeyboard = "prodcutservices_";
    } else {
        $datakeyboard = "prodcutservice_";
    }
    if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale") {
        $statuscustom = true;
    } else {
        $statuscustom = false;
    }
    $backcat = isset($userdate['monthproduct']) ? "productmonth_" . $userdate['monthproduct'] : "backproduct";
    $n7Title=""; $n7Keys=KeyboardProduct($marzban_list_get['name_panel'], $query, $user['pricediscount'], $datakeyboard, $statuscustom, $backcat, null, "customsellvolume", $queryParams, $n7Title);
    Editmessagetext($from_id, $message_id, $n7Title, $n7Keys);
} elseif (preg_match('/^productmonth_(\w+)/', $datain, $dataget)) {
    $monthenumber = $dataget[1];
    $userdate = json_decode($user['Processing_value'], true);
    if (!is_array($userdate) || empty($userdate['name_panel'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    if (empty($marzban_list_get)) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    if ($setting['statuscategorygenral'] == "oncategorys") {
        savedata("save", "monthproduct", $monthenumber);
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
        $stmt = $pdo->prepare("SELECT * FROM marzban_panel  WHERE status = 'active' AND (agent = :mp3 OR agent = 'all') ORDER BY display_order, id");
        $stmt->execute([':mp3' => $user['agent']]);
        $count_panel = $stmt->rowCount();
        if ($count_panel == 1) {
            $back = "buybacktow";
        } else {
            $back = "location_{$marzban_list_get['code_panel']}";
        }
        $n7Title=""; $n7Keys=KeyboardCategory($marzban_list_get['name_panel'], $user['agent'], $back, "categorynames_", $monthenumber, $n7Title, $marzban_list_get);
        Editmessagetext($from_id, $message_id, $n7Title, $n7Keys);
    } else {
        $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent AND Service_time = :stime ORDER BY display_order, id";
        $queryParams = [':loc' => $userdate['name_panel'], ':agent' => $user['agent'], ':stime' => $monthenumber];
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
        $statuscustomvolume = json_decode($marzban_list_get['customvolume'] ?? '[]', true)[$user['agent']] ?? null;
        if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
            $datakeyboard = "prodcutservices_";
        } else {
            $datakeyboard = "prodcutservice_";
        }
        if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale") {
            $statuscustom = true;
        } else {
            $statuscustom = false;
        }
        $n7Title=""; $n7Keys=KeyboardProduct($marzban_list_get['name_panel'], $query, $user['pricediscount'], $datakeyboard, $statuscustom, "backproduct", null, "customsellvolume", $queryParams, $n7Title);
        Editmessagetext($from_id, $message_id, $n7Title, $n7Keys);
    }
} elseif ($datain == "customsellvolume") {
    $userdate = json_decode($user['Processing_value'], true);
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
    $mainvolume = $mainvolume[$user['agent']];
    $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
    $maxvolume = $maxvolume[$user['agent']];
    $textcustom = sprintf($textbotlang['users']['sell']['customVolumePrompt5'], $custompricevalue, $mainvolume, $maxvolume);
    sendmessage($from_id, $textcustom, $backuser, 'html');
    deletemessage($from_id, $message_id);
    step('gettimecustomvol', $from_id);
} elseif (($user['step'] == "gettimecustomvol" && empty($datain))) {
    $userdate = json_decode($user['Processing_value'], true);
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
    $mainvolume = $mainvolume[$user['agent']];
    $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
    $maxvolume = $maxvolume[$user['agent']];
    $maintime = json_decode($marzban_list_get['maintime'], true);
    $maintime = $maintime[$user['agent']];
    $maxtime = json_decode($marzban_list_get['maxtime'], true);
    $maxtime = $maxtime[$user['agent']];
    if ($text > intval($maxvolume) || $text < intval($mainvolume)) {
        $texttime = strtr($textbotlang['users']['customSellVolume']['invalidVolume'], ['{mainvolume}' => $mainvolume, '{maxvolume}' => $maxvolume]);
        sendmessage($from_id, $texttime, $backuser, 'HTML');
        return;
    }
    if (!ctype_digit($text)) {
        sendmessage($from_id, $textbotlang['common']['invalidVolume'], $backuser, 'HTML');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    update("user", "Processing_value_one", $text, "id", $from_id);
    $textcustom = sprintf($textbotlang['users']['sell']['customTimePrompt2'], $customtimevalueprice, $maintime, $maxtime);
    sendmessage($from_id, $textcustom, $backuser, 'html');
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        step('getvolumecustomusername', $from_id);
    } else {
        step('getvolumecustomuser', $from_id);
    }
} elseif ($datain == "productsoldout" || (preg_match('/^prodcutservices?(?:om)?_([^-]+)/', $datain, $soldOutMatch) && (select("product", "status_product", "code_product", $soldOutMatch[1], "select")['status_product'] ?? '') == "disable")) {
    telegram('answerCallbackQuery', [
        'callback_query_id' => $callback_query_id,
        'text' => $textbotlang['users']['sell']['productSoldOut'],
        'show_alert' => true,
    ]);
} elseif (($user['step'] == "getvolumecustomusername" && empty($datain)) || preg_match('/^prodcutservices_(.*)/', $datain, $dataget)) {
    $prodcut = $dataget[1] ?? '';
    $userdate = json_decode($user['Processing_value'], true);
    if ($user['step'] == "getvolumecustomusername") {
        if (!ctype_digit($text)) {
            sendmessage($from_id, $textbotlang['common']['invalidTime'], $backuser, 'HTML');
            return;
        }
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
        $maintime = json_decode($marzban_list_get['maintime'], true);
        $maintime = $maintime[$user['agent']];
        $maxtime = json_decode($marzban_list_get['maxtime'], true);
        $maxtime = $maxtime[$user['agent']];
        if (intval($text) > intval($maxtime) || intval($text) < intval($maintime)) {
            $texttime = strtr($textbotlang['users']['customSellVolume']['invalidTimeRange'], ['{maintime}' => $maintime, '{maxtime}' => $maxtime]);
            sendmessage($from_id, $texttime, $backuser, 'HTML');
            return;
        }
        $customvalue = "customvolume_" . $text . "_" . $user['Processing_value_one'];
        update("user", "Processing_value_one", $customvalue, "id", $from_id);
        step('endstepusers', $from_id);
    } else {
        update("user", "Processing_value_one", $prodcut, "id", $from_id);
        step('endstepuser', $from_id);
        deletemessage($from_id, $message_id);
    }
    sendmessage($from_id, $textbotlang['users']['selectusername'], $backuser, 'html');
} elseif (($user['step'] == "endstepuser" && empty($datain)) || ($user['step'] == "endstepusers" && empty($datain)) || preg_match('/prodcutservice_(.*)/', $datain, $dataget) || ($user['step'] == "getvolumecustomuser" && empty($datain))) {
    $userdate = json_decode($user['Processing_value'], true);
    if (!is_array($userdate) || empty($userdate['name_panel'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    if ($user['step'] == "getvolumecustomuser") {
        if (!ctype_digit($text)) {
            sendmessage($from_id, $textbotlang['users']['customSellVolume']['invalidTime'], $backuser, 'HTML');
            return;
        }
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
        $maintime = json_decode($marzban_list_get['maintime'], true);
        $maintime = $maintime[$user['agent']];
        $maxtime = json_decode($marzban_list_get['maxtime'], true);
        $maxtime = $maxtime[$user['agent']];
        if (intval($text) > intval($maxtime) || intval($text) < intval($maintime)) {
            $texttime = strtr($textbotlang['users']['customSellVolume']['invalidTimeRange'], ['{maintime}' => $maintime, '{maxtime}' => $maxtime]);
            sendmessage($from_id, $texttime, $backuser, 'HTML');
            return;
        }
        $prodcut = "customvolume_" . $text . "_" . $user['Processing_value_one'];
    } elseif ($user['step'] == "endstepusers" || $user['step'] == "endstepuser") {
        $prodcut = $user['Processing_value_one'];
    } else {
        $prodcut = $dataget[1] ?? '';
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    if (!nuroPurchasePanelVisible($marzban_list_get, $user)) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], $backuser, 'html');
        step("home", $from_id);
        return;
    }
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        if (!preg_match('~(?!_)^[a-z][a-z\d_]{2,32}(?<!_)$~i', $text)) {
            sendmessage($from_id, $textbotlang['users']['invalidusername'], $backuser, 'HTML');
            return;
        }
        $loc = $user['Processing_value_one'];
    } else {
        $loc = $prodcut;
    }
    update("user", "Processing_value_one", $loc, "id", $from_id);
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    $parts = explode("_", $loc);
    if ($parts[0] == "customvolume") {
        $info_product['Volume_constraint'] = $parts[2];
        $info_product['name_product'] = $textbotlang['users']['customSellVolume']['title'];
        $info_product['code_product'] = $textbotlang['users']['customSellVolume']['title'];
        $info_product['Service_time'] = $parts[1];
        $info_product['price_product'] = ($parts[2] * $custompricevalue) + ($parts[1] * $customtimevalueprice);
    } else {
        $info_product = $pdo->prepare("SELECT * FROM product WHERE code_product = :code_product AND (Location = :location OR Location = '/all') LIMIT 1");
        $info_product->bindValue(':code_product', $loc, PDO::PARAM_STR);
        $info_product->bindValue(':location', $userdate['name_panel'], PDO::PARAM_STR);
        $info_product->execute();
        $info_product = $info_product->fetch(PDO::FETCH_ASSOC);
    }
    if (!isset($info_product['price_product']) || !nuroPurchasePlanVisible($info_product, $userdate['name_panel'])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['confirmError'], $keyboard, 'HTML');
        return;
    }
    $info_product['price_product'] = nuroPurchasePrice($info_product['price_product'], 0, $user['pricediscount']);
    $randomString = bin2hex(random_bytes(2));
    $text = strtolower($text);
    $username_ac = generateUsername($from_id, $marzban_list_get['MethodUsername'], $username, $randomString, $text, $marzban_list_get['namecustom'], $user['namecustom']);
    $username_ac = strtolower($username_ac);
    cancelPendingGatewayOrders($from_id);
    $DataUserOut = $ManagePanel->DataUser($marzban_list_get['name_panel'], $username_ac);
    $random_number = rand(1000000, 9999999);
    if (isset($DataUserOut['username']) || rowExists("invoice", "username", $username_ac)) {
        $username_ac = $random_number . "_" . $username_ac;
    }
    if (isset($username_ac))
        update("user", "Processing_value_tow", $username_ac, "id", $from_id);
    if (intval($info_product['Volume_constraint']) == 0)
        $info_product['Volume_constraint'] = $textbotlang['users']['status']['unlimited'];
    if (intval($info_product['Service_time']) == 0)
        $info_product['Service_time'] = $textbotlang['users']['status']['unlimited'];
    $info_product_price_product = number_format($info_product['price_product']);
    $userBalance = number_format($user['Balance']);
    $replacements = [
        '{username}' => $username_ac,
        '{name_product}' => nuroShopDisplay((string)($info_product['name_product']), nuroUiLanguage()),
        '{Service_time}' => $info_product['Service_time'],
        '{note}' => nuroShopDisplay((string)($info_product['note'] ?? ''), nuroUiLanguage()),
        '{price}' => $info_product_price_product,
        '{Volume}' => $info_product['Volume_constraint'],
        '{userBalance}' => $userBalance
    ];
    if (($user['lang'] ?? 'fa') === 'fa') {
        $replacements['{location}'] = nuroCommercePanelLabel($marzban_list_get);
        $replacements['{durationLabel}'] = is_numeric($info_product['Service_time'])
            ? $info_product['Service_time'] . ' روز' : $info_product['Service_time'];
        $replacements['{volumeLabel}'] = is_numeric($info_product['Volume_constraint'])
            ? $info_product['Volume_constraint'] . ' گیگابایت' : $info_product['Volume_constraint'];
        foreach (['{username}', '{name_product}', '{location}'] as $field) {
            $replacements[$field] = htmlspecialchars((string) $replacements[$field], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
    }
    $template=$textbotlang['textbot']['preInvoice'];
    if(str_contains($template,'{name_product}') && (str_contains($template,'{Volume}')||str_contains($template,'{volumeLabel}'))){
        $location=$marzban_list_get['name_panel'];
        $summary=n5Plan($info_product,$location,true);
        if(!str_contains($template,'{location}'))$summary=nuroCommercePanelLabel($marzban_list_get).' · '.$summary;
        $replacements['{name_product}']=htmlspecialchars($summary,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
        $template=str_replace('🌍 {location}','{location}',$template);
    }
    $textin = strtr($template, $replacements);
    $textin=preg_replace_callback('/^([^\n]*)\n/',fn($m)=>$m[1].n16Header(4)."\n",$textin,1);
    $purchaseQuote = nuroPurchaseQuote((string) $loc, $username_ac, $info_product['price_product'], $info_product);
    savedata('save', 'buy_quote', $purchaseQuote);
    $payment = nvQuote(nuroPurchaseActions($purchaseQuote, $textbotlang));
    if (intval($info_product['Volume_constraint']) == 0) {
        $textin = str_replace($textbotlang['common']['units']['gb'], "", $textin);
    }
    if ($user['step'] != "getvolumecustomuser" && !in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        Editmessagetext($from_id, $message_id, $textin, $payment);
    } else {
        sendmessage($from_id, $textin, $payment, 'HTML');
    }
    step('payment', $from_id);
} elseif ($user['step'] == 'payment' && preg_match('/^(confirmandgetservice(?:Discount)?)(?::([a-f0-9]{24}))?$/D', (string) $datain, $buyConfirm)) {
    $datain = $buyConfirm[1];
    $userdate = json_decode((string) $user['Processing_value'], true);
    $quote = $userdate['buy_quote'] ?? null;
    if (!nuroPurchaseQuoteValid($quote, $buyConfirm[2] ?? '', $user)
        || ($quote['coupon'] !== null) !== ($datain === 'confirmandgetserviceDiscount')) {
        sendmessage($from_id, 'پیش‌فاکتور منقضی شده. دوباره پلن را انتخاب کن.', json_encode([
            'inline_keyboard' => [nuroCommerceFooter('backproduct', $textbotlang)],
        ], JSON_UNESCAPED_UNICODE), 'HTML');
        return;
    }
    $parts = explode('_', (string) $user['Processing_value_one']);
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
    if (!nuroPurchasePanelVisible($marzban_list_get, $user)) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], $backuser, 'html');
        step("home", $from_id);
        return;
    }
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    if ($parts[0] == "customvolume") {
        $mainvolume = intval(json_decode($marzban_list_get['mainvolume'], true)[$user['agent']] ?? 0);
        $maxvolume = intval(json_decode($marzban_list_get['maxvolume'], true)[$user['agent']] ?? 0);
        $maintime = intval(json_decode($marzban_list_get['maintime'], true)[$user['agent']] ?? 0);
        $maxtime = intval(json_decode($marzban_list_get['maxtime'], true)[$user['agent']] ?? 0);
        if (((json_decode($marzban_list_get['customvolume'] ?? '[]', true)[$user['agent']] ?? null) != "1" && select("product", "*", null, null, "count") != 0) || $marzban_list_get['type'] == "Manualsale"
            || !ctype_digit((string) $parts[1]) || !ctype_digit((string) $parts[2])
            || $parts[2] < $mainvolume || $parts[2] > $maxvolume || $parts[1] < $maintime || $parts[1] > $maxtime) {
            sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], $backuser, 'html');
            step("home", $from_id);
            return;
        }
        $info_product['Volume_constraint'] = $parts[2];
        $info_product['name_product'] = $textbotlang['users']['customSellVolume']['title'];
        $info_product['code_product'] = "customvolume";
        $info_product['Service_time'] = $parts[1];
        $info_product['price_product'] = ($parts[2] * $custompricevalue) + ($parts[1] * $customtimevalueprice);
        $info_product['data_limit_reset'] = "no_reset";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE code_product = :code_product AND (Location = :location OR Location = '/all') AND agent = :agent AND status_product != 'disable' LIMIT 1");
        $stmt->execute([
            ':code_product' => $user['Processing_value_one'],
            ':location' => $userdate['name_panel'],
            ':agent' => $user['agent']
        ]);
        $info_product = $stmt->fetch(PDO::FETCH_ASSOC);
        if (($info_product['one_buy_status'] ?? '0') == "1") {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM invoice WHERE id_user = ? AND (Status != 'unpaid' OR id_payment IS NOT NULL)");
            $stmt->execute([$from_id]);
            if ((int) $stmt->fetchColumn() != 0) {
                $info_product = false;
            }
        }
    }
    if (!isset($info_product['price_product']) || !nuroPurchasePlanVisible($info_product, $userdate['name_panel'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['productNotFound'], null, 'HTML');
        return;
    }
    cancelPendingGatewayOrders($from_id);
    if ($datain == "confirmandgetserviceDiscount") {
        $stmt = $pdo->prepare("SELECT * FROM discountsell WHERE (code_product = :code_product OR code_product = 'all') AND (code_panel = :code_panel OR code_panel = '/all') AND codeDiscount = :codeDiscount AND (agent = :agent OR agent = 'allusers') AND (type = 'all' OR type = 'buy')");
        $stmt->execute([
            ':code_product' => $info_product['code_product'],
            ':code_panel' => $marzban_list_get['code_panel'],
            ':codeDiscount' => $quote['coupon'],
            ':agent' => $user['agent']
        ]);
        $discountcode = $stmt->fetch(PDO::FETCH_ASSOC);
        $usedByUser = $pdo->prepare("SELECT COUNT(*) FROM giftcodeconsumed WHERE id_user = ? AND code = ?");
        $usedByUser->execute([$from_id, $quote['coupon']]);
        $previousPurchases = $pdo->prepare("SELECT COUNT(*) FROM invoice WHERE id_user = ? AND name_product != ? AND Status NOT IN ('unpaid', 'Unsuccessful')");
        $previousPurchases->execute([$from_id, $textbotlang['common']['labels']['testServiceName']]);
        if ($discountcode == false || (intval($discountcode['time']) != 0 && time() >= intval($discountcode['time'])) || $discountcode['limitDiscount'] <= $discountcode['usedDiscount'] || intval($usedByUser->fetchColumn()) >= intval($discountcode['useuser']) || ($discountcode['usefirst'] == "1" && intval($previousPurchases->fetchColumn()) != 0)) {
            sendmessage($from_id, $textbotlang['users']['Discount']['notAllowed'], null, 'HTML');
            return;
        }
    }
    $priceproduct = nuroPurchasePrice($info_product['price_product'], $discountcode['price'] ?? 0, $user['pricediscount']);
    if ($priceproduct !== $quote['amount'] || (int) $info_product['Service_time'] !== $quote['days']
        || (float) $info_product['Volume_constraint'] !== (float) $quote['volume']) {
        savedata('save', 'buy_quote', null);
        sendmessage($from_id, 'قیمت پلن تغییر کرده. پیش‌فاکتور تازه بگیر.', json_encode([
            'inline_keyboard' => [nuroCommerceFooter('backproduct', $textbotlang)],
        ], JSON_UNESCAPED_UNICODE), 'HTML');
        return;
    }
    $username_ac = strtolower($user['Processing_value_tow']);
    $DataUserOut = $ManagePanel->DataUser($marzban_list_get['name_panel'], $username_ac);
    if (isset($DataUserOut['username']) || rowExists("invoice", "username", $username_ac)) {
        sendmessage($from_id, $textbotlang['users']['sell']['restartProcess'], null, 'HTML');
        return;
    }
    $date = time();
    $randomString = bin2hex(random_bytes(4));
    $random_number = rand(1000000, 9999999);
    if (rowExists("invoice", "id_invoice", $randomString)) {
        $randomString = $random_number . $randomString;
    }
    if ($marzban_list_get['type'] == "Manualsale") {
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $userdate['name_panel'], "select");
        $stmt = $pdo->prepare("SELECT * FROM manualsell WHERE codepanel = :codepanel AND codeproduct = :codeproduct AND status = 'active'");
        $stmt->bindParam(':codepanel', $marzban_list_get['code_panel']);
        $stmt->bindParam(':codeproduct', $info_product['code_product']);
        $stmt->execute();
        $configexits = $stmt->rowCount();
        if (intval($configexits) == 0) {
            sendmessage($from_id, $textbotlang['users']['sell']['stockFinishedBuyAnother'], null, 'HTML');
            return;
        }
    }
    if (intval($user['pricediscount']) != 0) {
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    savedata('save', 'buy_quote', null);
    Editmessagetext($from_id, $message_id, $text_inline, json_encode(['inline_keyboard' => []]));
    $discountApplied = $datain == "confirmandgetserviceDiscount" ? $quote['coupon'] : null;
    $pdo->beginTransaction();
    try {
        if ($discountApplied !== null && !consumeDiscountCode($discountApplied, $from_id)) {
            $pdo->rollBack();
            sendmessage($from_id, $textbotlang['users']['Discount']['notAllowed'], null, 'HTML');
            return;
        }
        $notifctions = json_encode(array(
            'volume' => false,
            'time' => false,
        ));
        $stmt = $pdo->prepare("INSERT IGNORE INTO invoice (id_user, id_invoice, username,time_sell, Service_location, name_product, price_product, Volume, Service_time,Status,note,refral,notifctions,discount_code) VALUES (?,  ?, ?, ?, ?, ?, ?,?,?,?,?,?,?,?)");
        $Status = "unpaid";
        $stmt->execute([$from_id, $randomString, $username_ac, $date, $marzban_list_get['name_panel'], $info_product['name_product'], $priceproduct, $info_product['Volume_constraint'], $info_product['Service_time'], $Status, $userdate['nameconfig'] ?? null, $user['affiliates'], $notifctions, $discountApplied]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Invoice insert was not accepted');
        }
        $pdo->commit();
    } catch (Throwable $purchaseError) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        clearSelectCache('discountsell');
        error_log('NURO purchase invoice failed: ' . get_class($purchaseError));
        sendmessage($from_id, $textbotlang['users']['sell']['restartProcess'], null, 'HTML');
        return;
    }
    if ($priceproduct > $user['Balance'] && $user['agent'] != "n2" && intval($priceproduct) != 0) {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        $Balance_prim = $priceproduct - (int) $user['Balance'];
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            $rows = [[['text' => '➕ شارژ کیف پول', 'callback_data' => 'Add_Balance']], nuroCommerceFooter('backproduct', $textbotlang)];
            Editmessagetext($from_id, $message_id, sprintf($textbotlang['users']['Balance']['insufficientbalance'], $minbalance, $maxbalance), json_encode(['inline_keyboard' => $rows], JSON_UNESCAPED_UNICODE), 'HTML');
            step('home', $from_id);
        } else {
            update("invoice", "payable_amount", $Balance_prim, "id_invoice", $randomString);
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            update("user", "Processing_value_one", $randomString, "id", $from_id);
            sendmessage($from_id, n5Payment($Balance_prim), nvMethods('buy'), 'HTML');
            step('get_step_payment_buy', $from_id);
        }
        return;
    }
    if (!deductBalance($user, $priceproduct, [
        'source' => 'service_purchase_debit',
        'reference' => (string) $randomString,
        'actor_id' => (string) $from_id,
        'description' => 'Wallet debit for service purchase',
        'event_key' => 'service-buy-debit:' . (string) $randomString,
    ])) {
        if ($discountApplied !== null) {
            releaseDiscountCode($discountApplied, $from_id);
            $pdo->prepare("UPDATE invoice SET discount_code = NULL WHERE id_invoice = ?")->execute([$randomString]);
        }
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    Editmessagetext($from_id, $message_id, $textbotlang['users']['sell']['creating'], null);
    if ($discountApplied !== null && strlen($setting['Channel_Report']) > 0) {
        $text_report = strtr($textbotlang['Admin']['reportgroup']['discountUsed'], ['{username}' => $username, '{from_id}' => $from_id, '{discount_code}' => $discountApplied]);
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherreport,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
    $datetimestep = strtotime("+" . $info_product['Service_time'] . "days");
    if ($info_product['Service_time'] == 0) {
        $datetimestep = 0;
    } else {
        $datetimestep = strtotime(date("Y-m-d H:i:s", $datetimestep));
    }
    $datac = array(
        'expire' => $datetimestep,
        'data_limit' => $info_product['Volume_constraint'] * pow(1024, 3),
        'from_id' => $from_id,
        'username' => $username,
        'type' => 'buy'
    );
    $Shoppinginfo = [
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['help']['btninlinebuy'], 'callback_data' => "helpbtn"],
            ]
        ]
    ];
    $dataoutput = $ManagePanel->createUser($marzban_list_get['name_panel'], $info_product['code_product'], $username_ac, $datac);
    if (!isset($dataoutput['username']) || $dataoutput['username'] === null || $dataoutput['username'] === '') {
        $errorMessage = $dataoutput['msg'] ?? 'unknown error';
        if (is_array($errorMessage) || is_object($errorMessage)) {
            $errorMessage = json_encode($errorMessage, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            $errorMessage = (string) $errorMessage;
        }
        $dataoutput['msg'] = $errorMessage;
        addBalance($from_id, $priceproduct, [
            'source' => 'service_purchase_refund',
            'reference' => (string) $randomString,
            'actor_id' => 'system',
            'description' => 'Refund after service creation failure',
            'event_key' => 'service-buy-refund:' . (string) $randomString,
        ]);
        if ($discountApplied !== null) {
            releaseDiscountCode($discountApplied, $from_id);
            $pdo->prepare("UPDATE invoice SET discount_code = NULL WHERE id_invoice = ?")->execute([$randomString]);
        }
        sendmessage($from_id, $textbotlang['users']['sell']['errorConfig'], $keyboard, 'HTML');
        $texterros = sprintf($textbotlang['Admin']['reportgroup']['errorSubscriptionCreate'], $dataoutput['msg'], $from_id, $username, $marzban_list_get['name_panel']);
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $errorreport,
                'text' => $texterros,
                'parse_mode' => "HTML"
            ]);
        }
        step('home', $from_id);
        return;
    }
    update("invoice", "Status", "active", "username", $username_ac);
    $output_config_link = "";
    $config = "";
    $output_config_link = $marzban_list_get['sublink'] == "onsublink" ? $dataoutput['subscription_url'] : "";
    if ($marzban_list_get['config'] == "onconfig" && is_array($dataoutput['configs'])) {
        foreach ($dataoutput['configs'] as $link) {
            $config .= "\n" . $link;
        }
    }
    $Shoppinginfo = json_encode($Shoppinginfo);
    $textbotlang['textbot']['afterPay'] = $marzban_list_get['type'] == "Manualsale" ? $textbotlang['textbot']['manual'] : $textbotlang['textbot']['afterPay'];
    $textbotlang['textbot']['afterPay'] = $marzban_list_get['type'] == "WGDashboard" ? $textbotlang['textbot']['wgDashboard'] : $textbotlang['textbot']['afterPay'];
    $textbotlang['textbot']['afterPay'] = $marzban_list_get['type'] == "ibsng" || $marzban_list_get['type'] == "mikrotik" ? $textbotlang['textbot']['afterPayIbsng'] : $textbotlang['textbot']['afterPay'];
    if (intval($info_product['Service_time']) == 0)
        $info_product['Service_time'] = $textbotlang['users']['status']['unlimited'];
    if (intval($info_product['Volume_constraint']) == 0)
        $info_product['Volume_constraint'] = $textbotlang['users']['status']['unlimited'];
    $textcreatuser = str_replace('{username}', "<code>{$dataoutput['username']}</code>", $textbotlang['textbot']['afterPay']);
    $textcreatuser = str_replace('{name_service}', $info_product['name_product'], $textcreatuser);
    $textcreatuser = str_replace('{location}', $marzban_list_get['name_panel'], $textcreatuser);
    $textcreatuser = str_replace('{day}', $info_product['Service_time'], $textcreatuser);
    $textcreatuser = str_replace('{volume}', $info_product['Volume_constraint'], $textcreatuser);
    $textcreatuser = str_replace('{config}', "<code>{$output_config_link}</code>", $textcreatuser);
    $textcreatuser = str_replace('{links}', $config, $textcreatuser);
    $textcreatuser = str_replace('{links2}', $output_config_link, $textcreatuser);
    if (intval($info_product['Volume_constraint']) == 0) {
        $textcreatuser = str_replace($textbotlang['common']['units']['gigabyte'], "", $textcreatuser);
    }
    if ($marzban_list_get['type'] == "Manualsale" || $marzban_list_get['type'] == "ibsng" || $marzban_list_get['type'] == "mikrotik") {
        $textcreatuser = str_replace('{password}', $dataoutput['subscription_url'], $textcreatuser);
        update("invoice", "user_info", $dataoutput['subscription_url'], "id_invoice", $randomString);
    }
    sendMessageService($marzban_list_get, $dataoutput['configs'], $output_config_link, $dataoutput['username'], $Shoppinginfo, $textcreatuser, $randomString, wireguard: $dataoutput['wireguard'] ?? []);
    if ($priceproduct > 0 && $marzban_list_get['type'] !== 'Manualsale' && $info_product['name_product'] !== $textbotlang['common']['labels']['testServiceName']) {
        nw72WalletBuy($pdo,(string)$from_id,(string)$randomString,(string)$username_ac);
    }
    sendmessage($from_id, $textbotlang['users']['selectoption'], $keyboard, 'HTML');
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customTextSequential', 'usernameSequential', 'numericIdSequential', 'agentCustomTextSequential'], true)) {
        $value = intval($user['number_username']) + 1;
        update("user", "number_username", $value, "id", $from_id);
        if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customTextSequential', 'agentCustomTextSequential'], true)) {
            $value = intval($setting['numbercount']) + 1;
            config_set('setting', "numbercount", $value);
        }
    }
    $affiliatescommission = select("affiliates", "*", null, null, "select");
    $isFirstReferralPurchase = nuroReferralFirstPaidInvoice($pdo, (string) $from_id, $textbotlang['common']['labels']['testServiceName']) === (string) $randomString;
    if ($affiliatescommission['status_commission'] == "oncommission" && ($user['affiliates'] != null && intval($user['affiliates']) != 0)) {
        if ($affiliatescommission['porsant_one_buy'] == "on_buy_porsant") {
            if ($isFirstReferralPurchase) {
                $result = nuroWalletPercentAmount($priceproduct, $setting['affiliatespercentage']);
                $user_Balance = select("user", "*", "id", $user['affiliates'], "select");
                $Balance_prim = $user_Balance['Balance'] + $result;
                if (intval($setting['scorestatus']) == 1 and !in_array($user['affiliates'], $admin_ids)) {
                    sendmessage($user['affiliates'], $textbotlang['users']['affiliates']['pointsEarned2Alt'], null, 'html');
                    $scorenew = $user_Balance['score'] + 2;
                    update("user", "score", $scorenew, "id", $user['affiliates']);
                }
                addBalance($user['affiliates'], $result, [
                    'source' => 'affiliate_commission_bot',
                    'reference' => (string) $randomString,
                    'actor_id' => (string) $from_id,
                    'description' => 'Affiliate commission for bot purchase',
                    'event_key' => 'affiliate-bot:' . (string) $randomString,
                ]);
                $result = number_format($result);
                $dateacc = date('Y/m/d H:i:s');
                $textadd = sprintf($textbotlang['users']['affiliates']['commissionPaid'], $result);
                $textreportport = sprintf($textbotlang['Admin']['reportgroup']['commissionPaid'], $result, $user['affiliates'], $from_id, $dateacc);
                if (strlen($setting['Channel_Report']) > 0) {
                    telegram('sendmessage', [
                        'chat_id' => $setting['Channel_Report'],
                        'message_thread_id' => $porsantreport,
                        'text' => $textreportport,
                        'parse_mode' => "HTML"
                    ]);
                }
                sendmessage($user['affiliates'], $textadd, null, 'HTML');
            }
        } else {

            $result = nuroWalletPercentAmount($priceproduct, $setting['affiliatespercentage']);
            $user_Balance = select("user", "*", "id", $user['affiliates'], "select");
            $Balance_prim = $user_Balance['Balance'] + $result;
            if (intval($setting['scorestatus']) == 1 and !in_array($user['affiliates'], $admin_ids)) {
                sendmessage($user['affiliates'], $textbotlang['users']['affiliates']['pointsEarned2Alt'], null, 'html');
                $scorenew = $user_Balance['score'] + 2;
                update("user", "score", $scorenew, "id", $user['affiliates']);
            }
            addBalance($user['affiliates'], $result, [
                    'source' => 'affiliate_commission_bot',
                    'reference' => (string) $randomString,
                    'actor_id' => (string) $from_id,
                    'description' => 'Affiliate commission for bot purchase',
                    'event_key' => 'affiliate-bot:' . (string) $randomString,
                ]);
            $result = number_format($result);
            $dateacc = date('Y/m/d H:i:s');
            $textadd = sprintf($textbotlang['users']['affiliates']['commissionPaid2'], $result);
            $textreportport = sprintf($textbotlang['Admin']['reportgroup']['commissionPaid2'], $result, $user['affiliates'], $from_id, $dateacc);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $porsantreport,
                    'text' => $textreportport,
                    'parse_mode' => "HTML"
                ]);
            }
            sendmessage($user['affiliates'], $textadd, null, 'HTML');
        }
    }
    if (intval($setting['scorestatus']) == 1 and !in_array($from_id, $admin_ids)) {
        sendmessage($from_id, $textbotlang['users']['affiliates']['pointsEarned1Alt'], null, 'html');
        $scorenew = $user['score'] + 1;
        update("user", "score", $scorenew, "id", $from_id);
    }
    $balanceformatsell = number_format(select("user", "Balance", "id", $from_id, "select")['Balance'], 0);
    $textonebuy = "";
    if ($isFirstReferralPurchase) {
        $textonebuy = $textbotlang['common']['labels']['firstPurchaseAlt'];
    }
    $balanceformatsellbefore = number_format($user['Balance'], 0);
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['Admin']['manageUser']['manageUserBtn'], 'callback_data' => 'manageuser_' . $from_id],
            ],
        ]
    ]);
    $timejalali = jdate('Y/m/d H:i:s');
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['accountCreated'], $textonebuy, $from_id, $username, $username_ac, $first_name, $userdate['name_panel'], $info_product['name_product'], $info_product['Service_time'], $info_product['Volume_constraint'], $balanceformatsellbefore, $balanceformatsell, $randomString, $user['agent'], $user['number'], $info_product['category'] ?? '', $info_product['price_product'], $priceproduct, $timejalali);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $buyreport,
            'text' => $text_report,
            'parse_mode' => "HTML",
            'reply_markup' => $Response
        ]);
    }
    update("user", "Processing_value_four", "none", "id", $from_id);
    step('home', $from_id);
} elseif (preg_match('/^aptdc(?::([a-f0-9]{24}))?$/D', (string) $datain, $buyDiscount) && $user['step'] === 'payment') {
    $purchaseData = json_decode((string) $user['Processing_value'], true);
    if (!nuroPurchaseQuoteValid($purchaseData['buy_quote'] ?? null, $buyDiscount[1] ?? '', $user)) {
        sendmessage($from_id, 'برای ثبت کد، یک پیش‌فاکتور تازه بگیر.', null, 'HTML');
        return;
    }
    sendmessage($from_id, $textbotlang['users']['Discount']['getcodesell'], json_encode(['inline_keyboard' => [nvExit('backproduct')]], JSON_UNESCAPED_UNICODE), 'HTML');
    step('getcodesellDiscount', $from_id);
    deletemessage($from_id, $message_id);
} elseif ($user['step'] == "getcodesellDiscount" && empty($datain)) {
    cancelPendingGatewayOrders($from_id);
    $userdate = json_decode($user['Processing_value'], true);
    if (!isset($userdate['name_panel'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['restartFromStart'], $keyboard, 'HTML');
        return;
    }
    $marzban_list_get = select('marzban_panel', '*', 'name_panel', $userdate['name_panel'], 'select');
    if (!nuroPurchasePanelVisible($marzban_list_get, $user)) {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], null, 'HTML');
        return;
    }
    $selection = (string) $user['Processing_value_one'];
    if (preg_match('/^customvolume_([0-9]+)_([0-9]+)$/D', $selection, $dimensions)) {
        $dayRate = json_decode((string) $marzban_list_get['pricecustomtime'], true)[$user['agent']] ?? 0;
        $gbRate = json_decode((string) $marzban_list_get['pricecustomvolume'], true)[$user['agent']] ?? 0;
        $info_product = [
            'code_product' => 'customvolume',
            'name_product' => $textbotlang['users']['customSellVolume']['title'],
            'Service_time' => $dimensions[1],
            'Volume_constraint' => $dimensions[2],
            'price_product' => ($dimensions[1] * $dayRate) + ($dimensions[2] * $gbRate),
        ];
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE code_product = ? AND (Location = ? OR Location = '/all') AND agent = ? LIMIT 1");
        $stmt->execute([$selection, $userdate['name_panel'], $user['agent']]);
        $info_product = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if (!is_array($info_product) || !nuroPurchasePlanVisible($info_product, $userdate['name_panel'])) {
        sendmessage($from_id, $textbotlang['users']['sell']['productNotFound'], null, 'HTML');
        return;
    }
    if (!rowExists("discountsell", "codeDiscount", $text)) {
        sendmessage($from_id, $textbotlang['users']['Discount']['notcode'], $backuser, 'HTML');
        return;
    }
    $stmt = $pdo->prepare("SELECT * FROM discountsell WHERE (code_product = :code_product OR code_product = 'all') AND (code_panel = :code_panel OR code_panel = '/all') AND codeDiscount = :codeDiscount AND (agent = :agent OR agent = 'allusers') AND (type = 'all' OR type = 'buy')");
    $stmt->bindParam(':code_product', $info_product['code_product'], PDO::PARAM_STR);
    $stmt->bindParam(':code_panel', $marzban_list_get['code_panel'], PDO::PARAM_STR);
    $stmt->bindParam(':agent', $user['agent'], PDO::PARAM_STR);
    $stmt->bindParam(':codeDiscount', $text, PDO::PARAM_STR);
    $stmt->execute();
    $SellDiscountlimit = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt = $pdo->prepare("SELECT * FROM giftcodeconsumed WHERE id_user = :from_id AND code = :code");
    $stmt->bindParam(':from_id', $from_id, PDO::PARAM_STR);
    $stmt->bindParam(':code', $text, PDO::PARAM_STR);
    $stmt->execute();
    $Checkcodesql = $stmt->rowCount();
    if ($SellDiscountlimit == 0) {
        sendmessage($from_id, $textbotlang['users']['Discount']['invalidCode'], null, 'HTML');
        return;
    }
    if (intval($SellDiscountlimit['time']) != 0 and time() >= intval($SellDiscountlimit['time'])) {
        sendmessage($from_id, $textbotlang['users']['Discount']['expired'], null, 'HTML');
        return;
    }
    if (($SellDiscountlimit['limitDiscount'] <= $SellDiscountlimit['usedDiscount'])) {
        sendmessage($from_id, $textbotlang['users']['Discount']['errorLimit'], null, 'HTML');
        return;
    }
    if ($Checkcodesql >= $SellDiscountlimit['useuser']) {
        $textoncode = strtr($textbotlang['users']['Discount']['useLimit'], ['{useuser}' => $SellDiscountlimit['useuser']]);
        sendmessage($from_id, $textoncode, $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    if ($SellDiscountlimit['usefirst'] == "1") {
        $countinvoice = $pdo->prepare("SELECT * FROM invoice WHERE id_user = ? AND name_product != ? AND Status NOT IN ('unpaid', 'Unsuccessful')");
        $countinvoice->execute([$from_id, $textbotlang['common']['labels']['testServiceName']]);
        if (($countinvoice)->rowCount() != 0) {
            sendmessage($from_id, $textbotlang['users']['Discount']['firstdiscount'], null, 'HTML');
            return;
        }
    }
    sendmessage($from_id, strtr($textbotlang['users']['Discount']['applied'], ['{discount_price}' => $SellDiscountlimit['price']]), null, 'HTML');
    step('payment', $from_id);
    $base = nuroPurchasePrice($info_product['price_product']);
    $amount = nuroPurchasePrice($info_product['price_product'], $SellDiscountlimit['price'], $user['pricediscount']);
    $days = (int) $info_product['Service_time'] > 0 ? $info_product['Service_time'] . ' روز' : 'زمان نامحدود';
    $volume = (float) $info_product['Volume_constraint'] > 0 ? $info_product['Volume_constraint'] . ' گیگابایت' : 'حجم نامحدود';
    $plan = htmlspecialchars((string) $info_product['name_product'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $location = htmlspecialchars((string) $userdate['name_panel'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $textin = "<b>🧾 پیش‌فاکتور خرید</b>\n\n🌍 $location\n📦 $plan\n📅 $days · 📶 $volume\n\n"
        . '🏷️ تخفیف اعمال‌شده: ' . number_format($base - $amount) . " تومان\n"
        . '💳 <b>مبلغ نهایی: ' . number_format($amount) . ' تومان</b>';
    $newQuote = nuroPurchaseQuote((string) $user['Processing_value_one'], (string) $user['Processing_value_tow'], $amount, $info_product, $text);
    savedata('save', 'buy_quote', $newQuote);
    $paymentDiscount = nvQuote(nuroPurchaseActions($newQuote, $textbotlang));
    sendmessage($from_id, $textin, $paymentDiscount, 'HTML');
} elseif (nuroUiSameLabel($text, $textbotlang['keyboard']['bulkPurchase']) || $datain == "kharidanbuh") {
    if(!empty($callback_query_id))telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
    $n10Back=in_array($user['agent'],['n','n2'],true)?'na3_dash':'backuser';
    $n10Nav=nuroCommerceFooter($n10Back,$textbotlang);
    if (($setting['bulkbuy']??'offbulk') == "offbulk") {
        sendmessage($from_id, $textbotlang['users']['Major']['disabled'], null, 'HTML');
        return;
    }
    $PaySetting = config_get('pay', "minbalancebuybulk");
    if ($user['Balance'] < $PaySetting) {
        sendmessage($from_id, strtr($textbotlang['users']['Major']['minBalance'], ['{PaySetting}' => $PaySetting]), nvRows([[nvB('fund','Add_Balance')],$n10Nav]), 'HTML');
        return;
    }
    $locationproduct = $pdo->prepare("SELECT * FROM marzban_panel ORDER BY display_order, id");
    $locationproduct->execute();
    if (($locationproduct)->rowCount() == 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['nullPanel'], null, 'HTML');
        return;
    }
    if ($setting['get_number'] == "onAuthenticationphone" && $user['step'] != "get_number" && $user['number'] == "none") {
        sendmessage($from_id, $textbotlang['users']['number']['confirming'], $request_contact, 'HTML');
        step('get_number', $from_id);
    }
    if ($user['number'] == "none" && $setting['get_number'] == "onAuthenticationphone")
        return;
    #-----------------------#
    $prompt=n5('📦 تعداد سرویس‌ها را از ۱ تا ۱۵ وارد کنید.','📦 Enter the number of services (1–15).','📦 Введите количество услуг (1–15).','📦 请输入购买数量（1–15）。');
    $res=$datain==='kharidanbuh'?Editmessagetext($from_id,$message_id,$prompt,nvRows([$n10Nav]),'HTML'):[];
    if(empty($res['ok'])&&!str_contains($res['description']??'','message is not modified')){
        $res=sendmessage($from_id,$prompt,nvRows([$n10Nav]),'HTML');
        if(empty($res['ok']))return;
    }
    step('getcountconfig', $from_id);
} elseif ($user['step'] == "getcountconfig" && empty($datain)) {
    $text=n10Digits($text);
    if (!ctype_digit($text))
        return sendmessage($from_id, $textbotlang['users']['Balance']['errorprice'], null, 'HTML');
    if (intval($text) > 15 || intval($text) < 1)
        return sendmessage($from_id, $textbotlang['common']['invalidInput'], $backuser, 'HTML');
    if(count(json_decode($list_marzban_panel_userom,true)['inline_keyboard']??[])<2){
        step('home',$from_id);
        sendmessage($from_id,$textbotlang['users']['sell']['nullPanel'],nvRows([nuroCommerceFooter(in_array($user['agent'],['n','n2'],true)?'na3_dash':'backuser',$textbotlang)]),'HTML');return;
    }
    sendmessage($from_id, n8Shop(), $list_marzban_panel_userom, 'HTML');
    update("user", "Processing_value_four", $text, "id", $from_id);
    step('home', $from_id);
} elseif (preg_match('/^locationom_(.*)/', $datain, $dataget)) {
    $location = select("marzban_panel", "*", "code_panel", $dataget[1], "select")['name_panel'];
    $marzban_list_get = select("marzban_panel", "*", "code_panel", $dataget[1], "select");
    if(!nuroPurchasePanelVisible($marzban_list_get,$user)){sendmessage($from_id,$textbotlang['users']['sell']['panelUnavailable'],null,'HTML');return;}
    $nullproduct = select("product", "*", null, null, "count");
    if ($nullproduct == 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['nullProduct'], null, 'HTML');
        return;
    }
    update("user", "Processing_value", $location, "id", $from_id);
    $statuscustomvolume = json_decode($marzban_list_get['customvolume'], true)[$user['agent']];
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        $datakeyboard = "prodcutservicesom_";
    } else {
        $datakeyboard = "prodcutserviceom_";
    }
    if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale") {
        $statuscustom = true;
    } else {
        $statuscustom = false;
    }
    $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent ORDER BY display_order, id";
    $queryParams = [':loc' => $location, ':agent' => $user['agent']];
    $n7Title=""; $n7Keys=KeyboardProduct($marzban_list_get['name_panel'], $query, 0, $datakeyboard, $statuscustom, "backuser", null, "customsellvolumeom", $queryParams, $n7Title);
    Editmessagetext($from_id, $message_id, $n7Title, $n7Keys);
} elseif ($datain == "customsellvolumeom") {
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $textcustom = sprintf($textbotlang['users']['sell']['volumePrompt'], $custompricevalue);
    sendmessage($from_id, $textcustom, $backuser, 'html');
    deletemessage($from_id, $message_id);
    step('gettimecustomvolom', $from_id);
} elseif ($user['step'] == "gettimecustomvolom") {
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    $mainvolume = json_decode($marzban_list_get['mainvolume'], true);
    $mainvolume = $mainvolume[$user['agent']];
    $maxvolume = json_decode($marzban_list_get['maxvolume'], true);
    $maxvolume = $maxvolume[$user['agent']];
    $maintime = json_decode($marzban_list_get['maintime'], true);
    $maintime = $maintime[$user['agent']];
    $maxtime = json_decode($marzban_list_get['maxtime'], true);
    $maxtime = $maxtime[$user['agent']];
    if ($text > intval($maxvolume) || $text < intval($mainvolume)) {
        $texttime = strtr($textbotlang['users']['customSellVolume']['invalidVolume'], ['{mainvolume}' => $mainvolume, '{maxvolume}' => $maxvolume]);
        sendmessage($from_id, $texttime, $backuser, 'HTML');
        return;
    }
    if (!ctype_digit($text)) {
        sendmessage($from_id, $textbotlang['common']['invalidVolume'], $backuser, 'HTML');
        return;
    }
    update("user", "Processing_value_one", $text, "id", $from_id);
    $textcustom = sprintf($textbotlang['users']['sell']['timePrompt'], $customtimevalueprice, $maintime, $maxtime);
    sendmessage($from_id, $textcustom, $backuser, 'html');
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        step('getvolumecustomusernameom', $from_id);
    } else {
        step('getvolumecustomuserom', $from_id);
    }
} elseif ($user['step'] == "getvolumecustomusernameom" || preg_match('/^prodcutservicesom_(.*)/', $datain, $dataget)) {
    $prodcut = $dataget[1];
    if ($user['step'] == "getvolumecustomusernameom") {
        if (!ctype_digit($text)) {
            sendmessage($from_id, $textbotlang['users']['customSellVolume']['invalidTime'], $backuser, 'HTML');
            return;
        }
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
        $maintime = json_decode($marzban_list_get['maintime'], true);
        $maintime = $maintime[$user['agent']];
        $maxtime = json_decode($marzban_list_get['maxtime'], true);
        $maxtime = $maxtime[$user['agent']];
        if (intval($text) > intval($maxtime) || intval($text) < intval($maintime)) {
            $texttime = strtr($textbotlang['users']['customSellVolume']['invalidTimeRange'], ['{maintime}' => $maintime, '{maxtime}' => $maxtime]);
            sendmessage($from_id, $texttime, $backuser, 'HTML');
            return;
        }
        $customvalue = "customvolume_" . $text . "_" . $user['Processing_value_one'];
        update("user", "Processing_value_one", $customvalue, "id", $from_id);
        step('endstepusersom', $from_id);
    } else {
        update("user", "Processing_value_one", $prodcut, "id", $from_id);
        step('endstepuserom', $from_id);
    }
    sendmessage($from_id, $textbotlang['users']['selectusername'], $backuser, 'html');
} elseif ($user['step'] == "endstepuserom" || $user['step'] == "endstepusersom" || preg_match('/prodcutserviceom_(.*)/', $datain, $dataget) || $user['step'] == "getvolumecustomuserom") {
    if ($user['step'] == "getvolumecustomuserom") {
        if (!ctype_digit($text)) {
            sendmessage($from_id, $textbotlang['users']['customSellVolume']['invalidTime'], $backuser, 'HTML');
            return;
        }
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
        $maintime = json_decode($marzban_list_get['maintime'], true);
        $maintime = $maintime[$user['agent']];
        $maxtime = json_decode($marzban_list_get['maxtime'], true);
        $maxtime = $maxtime[$user['agent']];
        if (intval($text) > $maxtime || intval($text) < $maintime) {
            $texttime = strtr($textbotlang['users']['customSellVolume']['invalidTimeRange'], ['{maintime}' => $maintime, '{maxtime}' => $maxtime]);
            sendmessage($from_id, $texttime, $backuser, 'HTML');
            return;
        }
        $prodcut = "customvolume_" . $text . "_" . $user['Processing_value_one'];
    } elseif ($user['step'] == "endstepusersom" || $user['step'] == "endstepuserom") {
        $prodcut = $user['Processing_value_one'];
    } else {
        $prodcut = $dataget[1];
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        if (!preg_match('~(?!_)^[a-z][a-z\d_]{2,32}(?<!_)$~i', $text)) {
            sendmessage($from_id, $textbotlang['users']['invalidusername'], $backuser, 'HTML');
            return;
        }
        $loc = $user['Processing_value_one'];
    } else {
        $loc = $prodcut;
    }
    update("user", "Processing_value_one", $loc, "id", $from_id);
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    $parts = explode("_", $loc);
    if ($parts[0] == "customvolume") {
        $info_product['Volume_constraint'] = $parts[2];
        $info_product['name_product'] = $textbotlang['users']['customSellVolume']['title'];
        $info_product['code_product'] = $textbotlang['users']['customSellVolume']['title'];
        $info_product['Service_time'] = $parts[1];
        $info_product['price_product'] = ($parts[2] * $custompricevalue) + ($parts[1] * $customtimevalueprice);
    } else {
        $__q8 = $pdo->prepare("SELECT * FROM product WHERE code_product = ? AND (Location = ? or Location = '/all') LIMIT 1");
        $__q8->bindValue(1, $loc, PDO::PARAM_STR);
        $__q8->bindValue(2, $user['Processing_value'], PDO::PARAM_STR);
        $__q8->execute();
        $info_product = $__q8->fetch(PDO::FETCH_ASSOC);
    }
    $randomString = bin2hex(random_bytes(2));
    $username_ac = generateUsername($from_id, $marzban_list_get['MethodUsername'], $username, $randomString, $text, $marzban_list_get['namecustom'], $user['namecustom']);
    $username_ac = strtolower($username_ac);
    update("user", "Processing_value_tow", $username_ac, "id", $from_id);
    if ($info_product['Volume_constraint'] == 0)
        $info_product['Volume_constraint'] = $textbotlang['users']['status']['unlimited'];
    if ($info_product['Service_time'] == 0)
        $info_product['Service_time'] = $textbotlang['users']['status']['unlimited'];
    $info_product['price_product'] = intval($info_product['price_product']) * intval($user['Processing_value_four']);
    $price_product_format = number_format($info_product['price_product']);
    $userbalancepish = number_format($user['Balance']);
    $textin = sprintf($textbotlang['users']['sell']['preInvoice2'], $username_ac, nuroShopDisplay((string)$info_product['name_product'], nuroUiLanguage()), $info_product['Service_time'], $price_product_format, $info_product['Volume_constraint'], $userbalancepish, $user['Processing_value_four']);
    sendmessage($from_id, $textin, $paymentom, 'HTML');
    step('payments', $from_id);
} elseif ($user['step'] == "payments" && $datain == "confirmandgetservice") {
    if (!ctype_digit((string) $user['Processing_value_four']) || intval($user['Processing_value_four']) < 1 || intval($user['Processing_value_four']) > 15) {
        sendmessage($from_id, $textbotlang['common']['invalidInput'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    $user['Processing_value_four'] = intval($user['Processing_value_four']);
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
    if ($marzban_list_get == false || $marzban_list_get['status'] == "disable") {
        sendmessage($from_id, $textbotlang['users']['sell']['panelUnavailable'], $keyboard, 'html');
        step('home', $from_id);
        return;
    }
    $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
    $custompricevalue = $eextraprice[$user['agent']];
    $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
    $customtimevalueprice = $eextraprice[$user['agent']];
    $parts = explode("_", $user['Processing_value_one']);
    if ($parts[0] == "customvolume") {
        $mainvolume = intval(json_decode($marzban_list_get['mainvolume'], true)[$user['agent']] ?? 0);
        $maxvolume = intval(json_decode($marzban_list_get['maxvolume'], true)[$user['agent']] ?? 0);
        $maintime = intval(json_decode($marzban_list_get['maintime'], true)[$user['agent']] ?? 0);
        $maxtime = intval(json_decode($marzban_list_get['maxtime'], true)[$user['agent']] ?? 0);
        if ((json_decode($marzban_list_get['customvolume'] ?? '[]', true)[$user['agent']] ?? null) != "1" || $marzban_list_get['type'] == "Manualsale"
            || !ctype_digit((string) $parts[1]) || !ctype_digit((string) $parts[2])
            || $parts[2] < $mainvolume || $parts[2] > $maxvolume || $parts[1] < $maintime || $parts[1] > $maxtime) {
            sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], $backuser, 'html');
            step("home", $from_id);
            return;
        }
        $info_product['Volume_constraint'] = $parts[2];
        $info_product['name_product'] = $textbotlang['users']['customSellVolume']['title'];
        $info_product['code_product'] = "customvolume";
        $info_product['Service_time'] = $parts[1];
        $info_product['price_product'] = ($parts[2] * $custompricevalue) + ($parts[1] * $customtimevalueprice);
        $info_product['data_limit_reset'] = "no_reset";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product WHERE code_product = :code_product AND (Location = :location OR Location = '/all') AND agent = :agent AND status_product != 'disable' AND one_buy_status = '0' LIMIT 1");
        $stmt->bindValue(':code_product', $user['Processing_value_one'], PDO::PARAM_STR);
        $stmt->bindValue(':location', $user['Processing_value'], PDO::PARAM_STR);
        $stmt->bindValue(':agent', $user['agent'], PDO::PARAM_STR);
        $stmt->execute();
        $info_product = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if (empty($info_product['price_product']) || empty($info_product['price_product']))
        return;
    $priceproduct = $info_product['price_product'] * $user['Processing_value_four'];
    Editmessagetext($from_id, $message_id, $text_inline, null);
    $username_ac = $user['Processing_value_tow'];
    $date = time();
    if (intval($user['pricediscount']) != 0) {
        $result = ($priceproduct * $user['pricediscount']) / 100;
        $priceproduct = $priceproduct - $result;
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    $single_price = intval($user['Processing_value_four']) != 0 ? $priceproduct / intval($user['Processing_value_four']) : $priceproduct;
    if ($priceproduct > $user['Balance'] && $user['agent'] != "n2") {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            n10Fund('account',true);
            return;
        } else {
            $Balance_prim = $priceproduct - $user['Balance'];
            $Balance_prims = $user['Balance'] - $priceproduct;
            if ($Balance_prims <= 1)
                $Balance_prims = 0;
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            sendmessage($from_id, n5Payment($Balance_prim), nvMethods('other'), 'HTML');
            step('get_step_payment', $from_id);
            return;
        }
    }
    if (!deductBalance($user, $priceproduct, ['source' => 'bulk_service_purchase', 'reference' => (string)$message_id, 'event_key' => 'ix:bulk-debit:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':bulk-debit'), 0, 40)])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    $datep = strtotime("+" . $info_product['Service_time'] . "days");
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customTextSequential', 'usernameSequential', 'numericIdSequential', 'agentCustomTextSequential'], true)) {
        $value = intval($user['number_username']) + $user['Processing_value_four'];
        update("user", "number_username", $value, "id", $from_id);
        if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customTextSequential', 'agentCustomTextSequential'], true)) {
            $value = intval($setting['numbercount']) + $user['Processing_value_four'];
            config_set('setting', "numbercount", $value);
        }
    }
    if ($info_product['Service_time'] == 0) {
        $datep = 0;
    } else {
        $datep = strtotime(date("Y-m-d H:i:s", $datep));
    }
    $datac = array(
        'expire' => strtotime(date("Y-m-d H:i:s", $datep)),
        'data_limit' => $info_product['Volume_constraint'] * pow(1024, 3),
        'from_id' => $from_id,
        'username' => $username,
        'type' => 'buyomdh'
    );
    if ($info_product['inbounds'] != null) {
        $marzban_list_get['inboundid'] = $info_product['inbounds'];
    }
    $notifctions = json_encode(array(
        'volume' => false,
        'time' => false,
    ));
    $Shoppinginfo = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['help']['btninlinebuy'], 'callback_data' => "helpbtn"],
            ]
        ]
    ]);
    for ($i = 0; $i < $user['Processing_value_four']; $i++) {
        $random_number = rand(1000000, 9999999);
        $username_acc = $username_ac . "_" . $i;
        $get_username_Check = $ManagePanel->DataUser($marzban_list_get['name_panel'], $username_acc);
        if (isset($get_username_Check['username']) || rowExists("invoice", "username", $username_acc)) {
            $username_acc = $random_number . "_" . $username_acc;
        }
        $randomString = bin2hex(random_bytes(4));
        if (rowExists("invoice", "id_invoice", $randomString)) {
            $randomString = $random_number . $randomString;
        }
        $dataoutput = $ManagePanel->createUser($marzban_list_get['name_panel'], $info_product['code_product'], $username_acc, $datac);
        if ($dataoutput['username'] == null) {
            addBalance($from_id, $single_price * (intval($user['Processing_value_four']) - $i), ['source' => 'bulk_service_purchase_refund', 'reference' => (string)$message_id, 'event_key' => 'ix:bulk-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':bulk-refund'), 0, 40)]);
            $dataoutput['msg'] = json_encode($dataoutput['msg']);
            sendmessage($from_id, $textbotlang['users']['sell']['errorConfig'], $keyboard, 'HTML');
            $texterros = sprintf($textbotlang['Admin']['reportgroup']['errorBulkAccountCreate'], $dataoutput['msg'], $from_id, $username, $marzban_list_get['name_panel']);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $texterros,
                    'parse_mode' => "HTML"
                ]);
            }
            step('home', $from_id);
            return;
        }
        $stmt = $pdo->prepare("INSERT IGNORE INTO invoice (id_user, id_invoice, username,time_sell, Service_location, name_product, price_product, Volume, Service_time,Status,notifctions) VALUES (?, ?, ?, ?, ?, ?, ?,?,?,?,?)");
        $Status = "active";
        $stmt->execute([$from_id, $randomString, $username_acc, $date, $user['Processing_value'], $info_product['name_product'], $single_price, $info_product['Volume_constraint'], $info_product['Service_time'], $Status, $notifctions]);
        $config = "";
        $output_config_link = $marzban_list_get['sublink'] == "onsublink" ? $dataoutput['subscription_url'] : "";
        if ($marzban_list_get['config'] == "onconfig") {
            if (is_array($dataoutput['configs'])) {
                foreach ($dataoutput['configs'] as $configs) {
                    $config .= $configs;
                }
            }
        }
        $textbotlang['textbot']['afterPay'] = $marzban_list_get['type'] == "Manualsale" ? $textbotlang['textbot']['manual'] : $textbotlang['textbot']['afterPay'];
        if ($marzban_list_get['type'] == "WGDashboard") {
            $textbotlang['textbot']['afterPay'] = $textbotlang['users']['sell']['created2'];
        }
        $textcreatuser = str_replace('{username}', "<code>{$dataoutput['username']}</code>", $textbotlang['textbot']['afterPay']);
        $textcreatuser = str_replace('{name_service}', $info_product['name_product'], $textcreatuser);
        $textcreatuser = str_replace('{location}', $marzban_list_get['name_panel'], $textcreatuser);
        $textcreatuser = str_replace('{day}', $info_product['Service_time'], $textcreatuser);
        $textcreatuser = str_replace('{volume}', $info_product['Volume_constraint'], $textcreatuser);
        $textcreatuser = str_replace('{config}', "<code>{$output_config_link}</code>", $textcreatuser);
        $textcreatuser = str_replace('{links}', "<code>{$config}</code>", $textcreatuser);
        $textcreatuser = str_replace('{links2}', "{$output_config_link}", $textcreatuser);
        sendMessageService($marzban_list_get, $dataoutput['configs'], $output_config_link, $dataoutput['username'], $Shoppinginfo, $textcreatuser, $randomString, wireguard: $dataoutput['wireguard'] ?? []);
        // NURO bulk purchase bonus
        if ($single_price > 0 && $marzban_list_get['type'] !== 'Manualsale' && !in_array($info_product['name_product'], [$textbotlang['common']['labels']['testServiceName'] ?? null, $textbotlang['common']['labels']['testService2'] ?? null], true)) {
            nw72WalletBuy($pdo, (string)$from_id, (string)$randomString, (string)$username_acc);
        }
    }
    sendmessage($from_id, $textbotlang['users']['selectoption'], $keyboard, 'HTML');
    $balanceformatsell = number_format(select("user", "Balance", "id", $from_id, "select")['Balance'], 0);
    $balanceformatsellbefore = number_format($user['Balance'], 0);
    $count_service = $user['Processing_value_four'];
    $timejalali = jdate('Y/m/d H:i:s');
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['bulkAccountCreated'], $from_id, $username, $username_ac, $count_service, $first_name, $user['Processing_value'], $info_product['name_product'], $info_product['Service_time'], $info_product['Volume_constraint'], $balanceformatsellbefore, $balanceformatsell, $randomString, $user['agent'], $user['number'], $info_product['price_product'], $info_product['price_product'], $user['Processing_value_four'], $timejalali);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $buyreport,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
    step('home', $from_id);
 } elseif ($datain === 'Add_Balance') {
    n10Fund(!empty($fromAccount)?'account':'wallet_home');
    return;
} elseif ($user['step'] === 'getprice') {
    $isPreset = preg_match('/^wallet_amount:([1-9][0-9]{0,9})$/D', (string) $datain, $preset);
    if ($isPreset && (int) $user['Processing_value'] !== (int) $message_id) {
        return;
    }
    $rawAmount = $isPreset ? $preset[1] : n10Digits($text);
    if (!$isPreset && !empty($datain)) {
        return;
    }
    if (!preg_match('/^[0-9]{1,10}$/D', $rawAmount)) {
        sendmessage($from_id, $textbotlang['users']['Balance']['errorprice'], null, 'HTML');
        return;
    }
    [$minimum, $maximum] = nuroWalletTopupLimits($user, $setting);
    $amount = (int) $rawAmount;
    if ($amount < $minimum || $amount > $maximum) {
        sendmessage($from_id, sprintf($textbotlang['users']['Balance']['amountRangeError'], number_format($minimum), number_format($maximum)), null, 'HTML');
        return;
    }
    $prompt = (int) $user['Processing_value'];
    if ($prompt > 0) {
        deletemessage($from_id, $prompt);
    }
    if ($isPreset && !empty($callback_query_id)) {
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    }
    update('user', 'Processing_value', $amount, 'id', $from_id);
    $paymentBody=n5Payment($amount);
    sendmessage($from_id, $paymentBody, nvMethods('wallet'), 'HTML');
    step('get_step_payment', $from_id);
} elseif (in_array($user['step'], ["get_step_payment", "get_step_payment_buy", "get_step_payment_service"]) && in_array($datain, ["cart_to_offline", "aqayepardakht", "zarinpal", "variza", "plisio", "nowpayment", "iranpay1", "iranpay2", "iranpay4", "iranpay3", "digitaltron", "startelegrams"])) {
    if ($user['step'] == "get_step_payment_buy") {
        $pending_order = select("invoice", "*", "id_invoice", $user['Processing_value_one'], "select");
        if (!$pending_order || (string) $pending_order['id_user'] !== (string) $from_id || $pending_order['Status'] !== 'unpaid') {
            sendmessage($from_id, $textbotlang['users']['sell']['restartFromStart'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $user['Processing_value'] = $pending_order['payable_amount'];
    } elseif ($user['step'] == "get_step_payment_service") {
        $pending_order = select("service_other", "*", "id", $user['Processing_value_one'], "select");
        if (!$pending_order || $pending_order['id_user']!=$from_id || $pending_order['status'] != "unpaid") {
            sendmessage($from_id, $textbotlang['users']['sell']['restartFromStart'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $user['Processing_value'] = $pending_order['payable_amount'];
    }
    if ($datain == "cart_to_offline") {
        $mainbalance = config_get('pay', "minbalancecart");
        $maxbalance = config_get('pay', "maxbalancecart");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRange'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        $cardQuery = $pdo->prepare("SELECT * FROM card_number  ORDER BY RAND() LIMIT 1");
        $cardQuery->execute();
        if ($cardQuery === false) {
            error_log('Failed to fetch card_number data: ' . implode(' ', $pdo->errorInfo()));
            sendmessage($from_id, $textbotlang['users']['Balance']['cardRetrieveError'], null, 'HTML');
            return;
        }

        $card_info = ($cardQuery)->fetch(PDO::FETCH_ASSOC);
        if (!$card_info || empty($card_info['cardnumber']) || empty($card_info['namecard'])) {
            sendmessage($from_id, $textbotlang['users']['Balance']['noActiveCard'], null, 'HTML');
            /* freed */
            $cardQuery = null;
            return;
        }

        $card_number = $card_info['cardnumber'];
        $PaySettingname = nvHolder($card_info['namecard']);
        /* freed */
        $cardQuery = null;
        $price_copy = $user['Processing_value'];
        $valueprice = number_format($user['Processing_value']);
        $replacements = [
            '{price}' => $valueprice,
            '{card_number}' => $card_number,
            '{name_card}' => $PaySettingname,
        ];
        $price_copy = intval(round(floatval($user['Processing_value']) * 10));
        $textcart = strtr($textbotlang['textbot']['cart'], $replacements);
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method) VALUES (?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "cart to cart";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method]);
        linkPaymentToOrder($randomString, $user);
        deletemessage($from_id, $message_id);
        if ($setting['statuscopycart'] == "1") {
            $sendresidcart = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['keyboard']['copyCardNumber'], 'copy_text' => ["text" => $card_number]],
                        ['text' => $textbotlang['keyboard']['copyAmount'], 'copy_text' => ["text" => $price_copy]]
                    ],
                    [
                        ['text' => $textbotlang['keyboard']['paidSendReceipt'], 'callback_data' => "sendresidcart-" . $randomString]
                    ]
                ]
            ]);
        } else {
            $sendresidcart = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['keyboard']['paidSendReceipt'], 'callback_data' => "sendresidcart-" . $randomString]
                    ]
                ]
            ]);
        }
        $gethelp = config_get('pay', "helpcart");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], $data['text']);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], $data['text']);
            }
        }
        $textcart.="\n\n".nvText('warn');
        $message_id = telegram('sendmessage', [
            'chat_id' => $from_id,
            'text' => $textcart,
            'reply_markup' => nvPayment($sendresidcart,$randomString,$datain),
            'parse_mode' => "html",
        ]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "aqayepardakht") {
        if ($user['Processing_value'] < 5000) {
            sendmessage($from_id, $textbotlang['users']['Balance']['zarinpal'], null, 'HTML');
            return;
        }
        $mainbalance = config_get('pay', "minbalanceaqayepardakht");
        $maxbalance = config_get('pay', "maxbalanceaqayepardakht");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRange'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $pay = createPayaqayepardakht($user['Processing_value'], $randomString);
        if ($pay['status'] != "success") {
            $text_error = json_encode($pay);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorAqayePardakhtLink'], $text_error, $from_id, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method,dec_not_confirmed) VALUES (?,?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "aqayepardakht";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method, $pay['transid']]);
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => "https://panel.aqayepardakht.ir/startpay/" . $pay['transid']],
                ]
            ]
        ]);
        $price_format = number_format($user['Processing_value'], 0);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['invoiceCreated'], $randomString, $price_format);
        $gethelp = config_get('pay', "helpaqayepardakht");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "zarinpal") {
        if ($user['Processing_value'] < 5000) {
            sendmessage($from_id, $textbotlang['users']['Balance']['zarinpal'], null, 'HTML');
            return;
        }
        $mainbalance = config_get('pay', "minbalancezarinpal");
        $maxbalance = config_get('pay', "maxbalancezarinpal");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRange'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $randomString = bin2hex(random_bytes(5));
        $pay = createPayZarinpal($user['Processing_value'], $randomString);
        if ($pay['data']['code'] != 100) {
            $text_error = json_encode($pay['errors']);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorZarinpalLink'], $text_error, $from_id, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        $dateacc = date('Y/m/d H:i:s');
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method,dec_not_confirmed) VALUES (?,?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "zarinpal";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method, $pay['data']['authority']]);
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => "https://www.zarinpal.com/pg/StartPay/" . $pay['data']['authority']],
                ]
            ]
        ]);
        $price_format = number_format($user['Processing_value'], 0);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['invoiceCreated2'], $randomString, $price_format);
        $gethelp = config_get('pay', "helpzarinpal");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "variza") {
        if ($user['Processing_value'] < 5000) {
            sendmessage($from_id, $textbotlang['users']['Balance']['variza'], null, 'HTML');
            return;
        }
        $mainbalance = config_get('pay', "minbalancevariza");
        $maxbalance = config_get('pay', "maxbalancevariza");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRange'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $randomString = bin2hex(random_bytes(5));
        $pay = createPayVariza($user['Processing_value'], $randomString);
        if (!isset($pay['pay_url']) || empty($pay['pay_url'])) {
            $text_error = isset($pay['error']) ? $pay['error'] : json_encode($pay);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorZarinpalLink'] ?? 'Variza link error: %s user %s', $text_error, $from_id);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        $dateacc = date('Y/m/d H:i:s');
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method,dec_not_confirmed) VALUES (?,?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "variza";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method, $pay['slug'] ?? $randomString]);
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => $pay['pay_url']],
                ]
            ]
        ]);
        $price_format = number_format($user['Processing_value'], 0);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['invoiceCreated2'], $randomString, $price_format);
        $gethelp = config_get('pay', "helpvariza");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "plisio") {
        $rates = rate_arze();
        if ($rates === null) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $trx = $rates['TRX'];
        $usd = $rates['USD'];
        $trxprice = $user['Processing_value'] / $trx;
        $usdprice = $user['Processing_value'] / $usd;
        if ($usdprice <= 1) {
            sendmessage($from_id, $textbotlang['users']['Balance']['nowpayments'], null, 'HTML');
            return;
        }
        $mainbalanceplisio = config_get('pay', "minbalanceplisio");
        $maxbalanceplisio = config_get('pay', "maxbalanceplisio");
        if ($user['Processing_value'] < $mainbalanceplisio || $user['Processing_value'] > $maxbalanceplisio) {
            $mainbalanceplisio = number_format($mainbalanceplisio);
            $maxbalanceplisio = number_format($maxbalanceplisio);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalanceplisio, '{maxbalance}' => $maxbalanceplisio]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $pay = plisio($randomString, $usdprice, $from_id);
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method,dec_not_confirmed) VALUES (?,?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "plisio";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method, $pay['txn_id']]);
        if (isset($pay['message'])) {
            $text_error = $pay['message'];
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorCryptoLink'], $text_error, $from_id, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => $pay['invoice_url']],
                ]
            ]
        ]);
        $price_format = number_format($user['Processing_value'], 0);
        $USD = number_format($usd);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['cryptoInstruction'], $randomString, $price_format, $USD);
        $gethelp = config_get('pay', "helpplisio");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "nowpayment") {
        $rates = rate_arze();
        if ($rates === null) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $trx = $rates['TRX'];
        $usd = $rates['USD'];
        $trxprice = $user['Processing_value'] / $trx;
        $usdprice = $user['Processing_value'] / $usd;
        $mainbalance = config_get('pay', "minbalancenowpayment");
        $maxbalance = config_get('pay', "maxbalancenowpayment");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $pay = nowPayments('invoice', $usdprice, $randomString, 'TopUp - ' . $from_id);
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method,dec_not_confirmed) VALUES (?,?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "nowpayment";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method, $pay['id']]);
        if (!isset($pay['id'])) {
            $text_error = json_encode($pay);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorCryptoLink2'], $text_error, $from_id, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => $pay['invoice_url']],
                ]
            ]
        ]);
        $price_format = number_format($user['Processing_value'], 0);
        $USD = number_format($usd);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['cryptoInstruction2'], $randomString, $price_format, $USD);
        $gethelp = config_get('pay', "helpnowpayment");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "iranpay1") {
        $rates = rate_arze();
        if ($rates === null || empty($rates['TRX']) || empty($rates['USD'])) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $trx = $rates['TRX'];
        $usd = $rates['USD'];
        $trxprice = round($user['Processing_value'] / $trx, 2);
        $usdprice = $user['Processing_value'] / $usd;
        $mainbalance = config_get('pay', "minbalanceiranpay1");
        $maxbalance = config_get('pay', "maxbalanceiranpay1");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method) VALUES (?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "Currency Rial 1";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method]);
        $pay = createInvoiceiranpay1($user['Processing_value'], $randomString);
        if ($pay['status'] != "100") {
            $text_error = $pay['message'];
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorPaymentLink'], $text_error, $from_id, $Payment_Method, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);
        update("payment_report", "dec_not_confirmed", $pay['Authority'], "id_order", $randomString);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['keyboard']['payment'], 'url' => $pay['payment_url_bot']]
                ]
            ]
        ]);
        $pricetoman = number_format($user['Processing_value'], 0);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['transactionCreated'], $randomString, $pricetoman);
        $gethelp = config_get('pay', "helpiranpay1");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "iranpay2") {
        $mainbalance = config_get('pay', "minbalanceiranpay2");
        $maxbalance = config_get('pay', "maxbalanceiranpay2");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method) VALUES (?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "Currency Rial 2";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method]);
        $payment = cubepay($randomString, $user['Processing_value'], $from_id);
        if (empty($payment['success'])) {
            $text_error = json_encode($payment);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorPaymentLink2'], $text_error, $from_id, $Payment_Method, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => $payment['payment_link']]
                ]
            ]
        ]);
        $pricetoman = number_format($user['Processing_value'], 0);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['transactionCreated2'], $randomString, $pricetoman);
        $gethelp = config_get('pay', "helpiranpay2");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
        $cubepayCardText = cubepayCardDetailsText($payment);
        if ($cubepayCardText !== null) {
            sendmessage($from_id, $cubepayCardText, null, 'HTML');
        }
    } elseif ($datain == "iranpay4") {
        $mainbalance = getPaySettingValue('minbalanceiranpay4', '0');
        $maxbalance = getPaySettingValue('maxbalanceiranpay4', '0');
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }

        $dailylimit = intval(getPaySettingValue('dailylimitiranpay4', '0'));
        if ($dailylimit > 0) {
            $dateacc = date('Y/m/d');
            $stmt = $pdo->prepare("SELECT SUM(price) as price FROM payment_report WHERE Payment_Method = 'AbanGateway' AND payment_Status = 'paid' AND time LIKE :today");
            $stmt->execute([':today' => '%' . $dateacc . '%']);
            $sumpayment = $stmt->fetch(PDO::FETCH_ASSOC);
            if (intval($sumpayment['price']) >= $dailylimit) {
                sendmessage($from_id, $textbotlang['users']['Balance']['queueBusy'], null, 'HTML');
                return;
            }
        }

        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));

        // The row is written before the link is asked for. A confirmation that
        // arrives while the gateway is still answering finds an order to attach
        // itself to instead of being told it does not exist.
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method) VALUES (?,?,?,?,?,?)");
        $Payment_Method = "AbanGateway";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], "Unpaid", $Payment_Method]);

        $pay = createPayiranpay4($user['Processing_value'], $randomString, $from_id);
        if (empty($pay['success']) || empty($pay['payment_link'])) {
            $text_error = json_encode($pay);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorPaymentLink3'], $text_error, $from_id, $Payment_Method, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);

        $pricetoman = number_format($user['Processing_value'], 0);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => $pay['payment_link']]
                ]
            ]
        ]);
        $textiranpay4 = sprintf($textbotlang['users']['Balance']['transactionCreated3'], $randomString, $pricetoman);
        $cardInvoice = abangatewayCardInvoice($pay, $randomString);
        $message_id = $cardInvoice === null ? null : sendmessage($from_id, $cardInvoice['text'], nvExternal($cardInvoice['keyboard']), 'HTML');
        if (empty($message_id['ok'])) {
            $message_id = sendmessage($from_id, $textiranpay4, nvExternal($paymentkeyboard), 'HTML');
        }
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
        step('home', $from_id);
    } elseif ($datain == "iranpay3") {
        $dateacc = date('Y/m/d');
        $query = "SELECT SUM(price) as price FROM payment_report WHERE  Payment_Method = 'Currency Rial 3' AND  time LIKE :dateacc";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':dateacc' => "%$dateacc%"]);
        $sumpayment = $stmt->fetch(PDO::FETCH_ASSOC);
        if (intval($sumpayment['price']) > 1000000) {
            sendmessage($from_id, $textbotlang['users']['Balance']['queueBusy'], null, 'HTML');
            return;
        }
        $rates = rate_arze();
        if ($rates === null) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $trx = $rates['TRX'];
        $usd = $rates['USD'];
        $trxprice = $user['Processing_value'] / $trx;
        $usdprice = $user['Processing_value'] / $usd;
        $mainbalance = config_get('pay', "minbalanceiranpay");
        $maxbalance = config_get('pay', "maxbalanceiranpay");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], null, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method) VALUES (?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "Currency Rial 3";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method]);
        $paylink = createInvoice($trxprice);
        if (!$paylink['success']) {
            $text_error = $paylink['message'];
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorPaymentLink3'], $text_error, $from_id, $Payment_Method, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);
        update("payment_report", "dec_not_confirmed", $paylink['data']['id'], "id_order", $randomString);
        $pricetoman = number_format($user['Processing_value'], 0);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['keyboard']['diamondPayment'], 'url' => "t.me/AvidTrx_Bot?start=" . $paylink['data']['id']]
                ],
            ]
        ]);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['transactionCreated3'], $randomString, $pricetoman);
        $gethelp = config_get('pay', "helpiranpay3");
        if ($gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        sendmessage($from_id, $textnowpayments, $paymentkeyboard, 'HTML');
        step("getvoocherx", $from_id);
        savedata("clear", "id_payment", $randomString);
    } elseif ($datain == "digitaltron") {
        $rates = rate_arze();
        if ($rates === null) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $trx = $rates['TRX'];
        $usd = $rates['USD'];
        $trxprice = round($user['Processing_value'] / $trx, 2);
        $usdprice = round($user['Processing_value'] / $usd, 2);
        if ($trxprice <= 1) {
            sendmessage($from_id, $textbotlang['users']['Balance']['changeto'], null, 'HTML');
            return;
        }
        $mainbalancedigitaltron = config_get('pay', "minbalancedigitaltron");
        $maxbalancedigitaltron = config_get('pay', "maxbalancedigitaltron");
        if ($user['Processing_value'] < $mainbalancedigitaltron || $user['Processing_value'] > $maxbalancedigitaltron) {
            $mainbalance = number_format($mainbalancedigitaltron);
            $maxbalance = number_format($maxbalancedigitaltron);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRangePlisio'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method) VALUES (?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "arze digital offline";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method]);
        linkPaymentToOrder($randomString, $user);
        $affilnecurrency = config_get('pay', "walletaddress");
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['keyboard']['sendDepositLink'], 'callback_data' => "sendresidarze-{$randomString}"]
                ]
            ]
        ]);
        $formatprice = number_format($user['Processing_value'], 0);
        $textnowpayments = sprintf($textbotlang['users']['Balance']['transactionCreatedTron'], $randomString, $affilnecurrency, $trxprice, $formatprice);
        $gethelp = getPaySettingValue('helpofflinearze');
        if ($gethelp !== null && $gethelp != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $message_id = sendmessage($from_id, $textnowpayments, nvExternal($paymentkeyboard), 'HTML');
        nvState([]);
        updatePaymentMessageId($message_id, $randomString);
    } elseif ($datain == "startelegrams") {
        $rates = rate_arze(['USD', 'Ton']);
        if ($rates === null) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            return;
        }
        $usd = (float) ($rates['USD'] ?? 0);
        if (!is_finite($usd) || $usd <= 0) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            return;
        }
        $usdprice = round($user['Processing_value'] / $usd, 2);
        $starAmount = $usd * 0.016;
        $starAmount = intval($user['Processing_value'] / $starAmount);
        $mainbalance = config_get('pay', "minbalancestar");
        $maxbalance = config_get('pay', "maxbalancestar");
        if ($user['Processing_value'] < $mainbalance || $user['Processing_value'] > $maxbalance) {
            $mainbalance = number_format($mainbalance);
            $maxbalance = number_format($maxbalance);
            sendmessage($from_id, strtr($textbotlang['users']['Balance']['depositRange'], ['{mainbalance}' => $mainbalance, '{maxbalance}' => $maxbalance]), null, 'HTML');
            return;
        }
        if ($starAmount <= 0) {
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            return;
        }
        deletemessage($from_id, $message_id);
        sendmessage($from_id, $textbotlang['users']['Balance']['linkpayments'], $keyboard, 'HTML');
        $dateacc = date('Y/m/d H:i:s');
        $randomString = bin2hex(random_bytes(5));
        $stmt = $pdo->prepare("INSERT INTO payment_report (id_user,id_order,time,price,payment_Status,Payment_Method,dec_not_confirmed) VALUES (?,?,?,?,?,?,?)");
        $payment_Status = "Unpaid";
        $Payment_Method = "Star Telegram";
        $stmt->execute([$from_id, $randomString, $dateacc, $user['Processing_value'], $payment_Status, $Payment_Method, json_encode(['nav4'=>1, 'currency' => 'XTR', 'total_amount' => $starAmount])]);
        $affilnecurrency = config_get('pay', "walletaddress");
        $straCreateLink = telegram('createInvoiceLink', [
            'title' => "Buy for Price {$user['Processing_value']}",
            'description' => "Buy price",
            'payload' => $randomString,
            'currency' => "XTR",
            'prices' => json_encode(array(
                array(
                    'label' => "Price",
                    'amount' => $starAmount
                )
            ))
        ]);
        if ($straCreateLink['ok'] == false) {
            $text_error = json_encode($straCreateLink);
            sendmessage($from_id, $textbotlang['users']['Balance']['errorLinkPayment'], $keyboard, 'HTML');
            step('home', $from_id);
            $ErrorsLinkPayment = sprintf($textbotlang['Admin']['reportgroup']['errorStarInvoice'], $text_error, $from_id, $Payment_Method, $username);
            if (strlen($setting['Channel_Report']) > 0) {
                telegram('sendmessage', [
                    'chat_id' => $setting['Channel_Report'],
                    'message_thread_id' => $errorreport,
                    'text' => $ErrorsLinkPayment,
                    'parse_mode' => "HTML"
                ]);
            }
            return;
        }
        linkPaymentToOrder($randomString, $user);
        $paymentkeyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['payments'], 'url' => $straCreateLink['result']]
                ]
            ]
        ]);
        $formatprice = number_format($user['Processing_value'], 0);
        $textstar = sprintf($textbotlang['users']['Balance']['transactionCreatedStar'], $randomString, $starAmount, $formatprice, $formatprice);
        $gethelp = config_get('pay', "helpstar");
        if (intval($gethelp) != 2) {
            $data = json_decode($gethelp, true);
            if ($data['type'] == "text") {
                sendmessage($from_id, $data['text'], null, 'HTML');
            } elseif ($data['type'] == "photo") {
                sendphoto($from_id, $data['photoid'], null);
            } elseif ($data['type'] == "video") {
                sendvideo($from_id, $data['videoid'], null);
            }
        }
        $textstar.="\n\n".nvText('warn');
        $message_id = sendmessage($from_id, $textstar, nvPayment($paymentkeyboard,$randomString,$datain), 'HTML');
        updatePaymentMessageId($message_id, $randomString);
    }
} elseif (preg_match('/^sendresidcart-(.*)/', $datain, $dataget)) {
    $nav=nvState();
    if($nav && $nav['order']!==$dataget[1]){nvAlert();return;}
    $timefivemin = time() - 120;
    $timefivemin = date('Y/m/d H:i:s', intval($timefivemin));
    $sql = "SELECT * FROM payment_report WHERE id_user = :from_id AND Payment_Method = 'cart to cart' AND at_updated > :timefivemin";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':from_id', $from_id, PDO::PARAM_STR);
    $stmt->bindParam(':timefivemin', $timefivemin, PDO::PARAM_STR);
    $stmt->execute();
    $paymentcount = $stmt->rowCount();
    if ($paymentcount != 0 and !in_array($from_id, $admin_ids)) {
        sendmessage($from_id, $textbotlang['users']['Balance']['receiptCooldown'], null, 'HTML');
        return;
    }
    $payemntcheck = select("payment_report", "*", "id_order", $dataget[1], "select");
    if (!is_array($payemntcheck) || (string) $payemntcheck['id_user'] !== (string) $from_id) {
        return;
    }
    if ($payemntcheck['payment_Status'] == "paid") {
        sendmessage($from_id, $textbotlang['users']['Balance']['alreadyConfirmed'], null, 'HTML');
        return;
    }
    if ($payemntcheck['payment_Status'] == "expire") {
        sendmessage($from_id, $textbotlang['users']['Balance']['transactionExpired'], null, 'HTML');
        return;
    }
    if(!nvOpen($payemntcheck,$from_id)||$payemntcheck['Payment_Method']!=='cart to cart'
        || (!empty($payemntcheck['message_id']) && (int)$payemntcheck['message_id']!==(int)$message_id)){
        nvAlert();return;
    }
    if(!$nav){
        $nav=['key'=>bin2hex(random_bytes(8)),'order'=>$dataget[1],'kind'=>'legacy','until'=>time()+3600,
              'amount'=>$payemntcheck['price'],'ref'=>$user['Processing_value_one']??''];
        nvState($nav);
    }
    // Keep the original card message for Previous.
    $promptResult=sendmessage($from_id, $textbotlang['users']['Balance']['askReceiptImage'], nvReceiptRows($nav['key']), 'HTML');
    if(empty($promptResult['ok']))return;
    step('cart_to_cart_user', $from_id);
    update("user", "Processing_value", $dataget[1], "id", $from_id);
} elseif (preg_match('/^sendresidarze-(.*)/', $datain, $dataget) and $text_inline != null) {
    $payemntcheck = select("payment_report", "*", "id_order", $dataget[1], "select");
    if (!is_array($payemntcheck) || (string) $payemntcheck['id_user'] !== (string) $from_id) {
        return;
    }
    if ($payemntcheck['payment_Status'] == "paid") {
        sendmessage($from_id, $textbotlang['users']['Balance']['alreadyConfirmed'], null, 'HTML');
        return;
    }
    if ($payemntcheck['payment_Status'] == "expire") {
        sendmessage($from_id, $textbotlang['users']['Balance']['transactionExpired'], null, 'HTML');
        return;
    }
    deletemessage($from_id, $message_id);
    sendmessage($from_id, $textbotlang['users']['Balance']['askReceiptOrTron'], $backuser, 'HTML');
    step('getresidcurrency', $from_id);
    update("user", "Processing_value", $dataget[1], "id", $from_id);
} elseif ($user['step'] == "getresidcurrency") {
    $format_balance = number_format($user['Balance'], 0);
    step('home', $from_id);
    $PaymentReport = select("payment_report", "*", "id_order", $user['Processing_value'], "select");
    $Paymentusercount = select("payment_report", "*", "id_user", $PaymentReport['id_user'], "count");
    if ($PaymentReport == false) {
        sendmessage($from_id, $textbotlang['users']['Balance']['restartPurchaseOrPay'], $keyboard, 'HTML');
        return;
    }
    $Confirm_pay = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['Balance']['confirmPaying'], 'callback_data' => "Confirm_pay_{$PaymentReport['id_order']}"],
                ['text' => $textbotlang['users']['Balance']['rejectPay'], 'callback_data' => "reject_pay_{$PaymentReport['id_order']}"],
            ],
            [
                ['text' => $textbotlang['users']['Balance']['addBalanceUser'], 'callback_data' => "addbalamceuser_{$PaymentReport['id_order']}"],
                ['text' => $textbotlang['users']['Balance']['blockedfake'], 'callback_data' => "blockuserfake_{$PaymentReport['id_user']}"],
            ]
        ]
    ]);
    $textdiscount = "";
    $format_price_cart = number_format($PaymentReport['price'], 0);
    $payment_order = paymentOrder($PaymentReport['id_order']);
    $get_invoice = $payment_order['invoice'];
    $service_order = $payment_order['service'];
    $service_value = $service_order ? json_decode($service_order['value'], true) : [];
    if ($get_invoice) {
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentService'], $get_invoice['username'], $get_invoice['name_product'], $get_invoice['Volume'], $get_invoice['Service_time'], $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $Paymentusercount, $format_price_cart, $caption, $text);
    } elseif ($service_order && $service_order['type'] == "extend_user") {
        $usernamepanel = $service_order['username'];
        $service_other = $service_value;
        $nameloc = select("invoice", "*", "username", $usernamepanel, "select");
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
        $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
        $custompricevalue = $eextraprice[$user['agent']];
        $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
        $customtimevalueprice = $eextraprice[$user['agent']];
        $codeproduct = $service_other['code_product'];
        if ($codeproduct == "custom_volume") {
            $prodcut['code_product'] = "custom_volume";
            $prodcut['name_product'] = $nameloc['name_product'];
            $prodcut['price_product'] = ($service_other['volumebuy'] * $custompricevalue) + ($nameloc['Service_time'] * $customtimevalueprice);
            $prodcut['Service_time'] = $service_other['Service_time'];
            $prodcut['Volume_constraint'] = $service_other['volumebuy'];
        } else {
            $nameloc = select("invoice", "*", "username", $usernamepanel, "select");
            $__q11 = $pdo->prepare("SELECT * FROM product WHERE (Location = ? OR Location = '/all') AND agent= ? AND code_product = ?");
            $__q11->bindValue(1, $nameloc['Service_location'], PDO::PARAM_STR);
            $__q11->bindValue(2, $user['agent'], PDO::PARAM_STR);
            $__q11->bindValue(3, $codeproduct, PDO::PARAM_STR);
            $__q11->execute();
            $prodcut = $__q11->fetch(PDO::FETCH_ASSOC);
        }
        $Confirm_pay = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['confirmPaying'], 'callback_data' => "Confirm_pay_{$PaymentReport['id_order']}"],
                    ['text' => $textbotlang['users']['Balance']['rejectPay'], 'callback_data' => "reject_pay_{$PaymentReport['id_order']}"],
                ],
                [
                    ['text' => $textbotlang['users']['Balance']['addBalanceUser'], 'callback_data' => "addbalamceuser_{$PaymentReport['id_order']}"],
                    ['text' => $textbotlang['users']['Balance']['blockedfake'], 'callback_data' => "blockuserfake_{$PaymentReport['id_user']}"],
                ],
                [
                    ['text' => $textbotlang['keyboard']['configInfo'], 'callback_data' => "manageinvoice_{$nameloc['id_invoice']}"],
                ]
            ]
        ]);
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentRenew'], $usernamepanel, $prodcut['name_product'], $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $Paymentusercount, $format_price_cart, $caption, $text);
    } elseif ($service_order && $service_order['type'] == "extra_user") {
        $usernamepanel = $service_order['username'];
        $volumes = $service_value['volume_value'];
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentExtraVolume'], $usernamepanel, $volumes, $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $Paymentusercount, $format_price_cart, $caption, $text);
    } elseif ($service_order && $service_order['type'] == "extra_time_user") {
        $usernamepanel = $service_order['username'];
        $time = $service_value['day'];
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentExtraTime'], $usernamepanel, $time, $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $Paymentusercount, $format_price_cart, $caption, $text);
    } else {

        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentBalance'], $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $Paymentusercount, $format_price_cart, $caption, $text);
    }
    foreach ($admin_ids as $id_admin) {
        $adminrulecheck = select("admin", "*", "id_admin", $id_admin, "select");
        if ($adminrulecheck['rule'] == "support")
            continue;
        if ($photo) {
            telegram('sendphoto', [
                'chat_id' => $id_admin,
                'photo' => $photoid,
                'caption' => $textbotlang['users']['Balance']['receiptimage'],
                'parse_mode' => "HTML",
            ]);
        }
        sendmessage($id_admin, $textsendrasid, $Confirm_pay, 'HTML');
    }
    if ($get_invoice) {
        sendmessage($from_id, $textbotlang['users']['Balance']['sendReceiptAndConfig'], $keyboard, 'HTML');
    } else {
        sendmessage($from_id, $textbotlang['users']['Balance']['sendReceipt'], $keyboard, 'HTML');
    }
    update("payment_report", "payment_Status", "waiting", "id_order", $PaymentReport['id_order']);
    update("payment_report", "dec_not_confirmed", "$text $caption", "id_order", $PaymentReport['id_order']);
    $dateacc = date('Y/m/d H:i:s');
    update("payment_report", "at_updated", $dateacc, "id_order", $PaymentReport['id_order']);
} elseif ($user['step'] == "cart_to_cart_user") {
    $format_balance = number_format($user['Balance'], 0);
    if (!$photo or isset($update['message']['media_group_id'])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['onlyOneImage'], null, 'HTML');
        return;
    }
    step('home', $from_id);
    $PaymentReport = select("payment_report", "*", "id_order", $user['Processing_value']);
    if (!nvOpen($PaymentReport,$from_id) || $PaymentReport['Payment_Method']!=='cart to cart') {
        sendmessage($from_id, $textbotlang['users']['infoFetchErrorRestart'], $keyboard, 'HTML');
        return;
    }
    nvState([]);
    $Confirm_pay = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['Balance']['confirmPaying'], 'callback_data' => "Confirm_pay_{$PaymentReport['id_order']}"],
                ['text' => $textbotlang['users']['Balance']['rejectPay'], 'callback_data' => "reject_pay_{$PaymentReport['id_order']}"],
            ],
            [
                ['text' => $textbotlang['users']['Balance']['addBalanceUser'], 'callback_data' => "addbalamceuser_{$PaymentReport['id_order']}"],
                ['text' => $textbotlang['users']['Balance']['blockedfake'], 'callback_data' => "blockuserfake_{$PaymentReport['id_user']}"],
            ]
        ]
    ]);
    $format_price_cart = number_format($PaymentReport['price'], 0);
    $payment_order = paymentOrder($PaymentReport['id_order']);
    $get_invoice = $payment_order['invoice'];
    $service_order = $payment_order['service'];
    $service_value = $service_order ? json_decode($service_order['value'], true) : [];
    if ($get_invoice) {
        $textdiscount = "";
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentService2'], $get_invoice['username'], $get_invoice['name_product'], $get_invoice['Volume'], $get_invoice['Service_time'], $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $format_price_cart);
        sendmessage($from_id, $textbotlang['users']['Balance']['sendReceiptAndConfig'], $keyboard, 'HTML');
    } elseif ($service_order && $service_order['type'] == "extend_user") {
        $usernamepanel = $service_order['username'];
        $service_other = $service_value;
        $nameloc = select("invoice", "*", "username", $usernamepanel, "select");
        $marzban_list_get = select("marzban_panel", "*", "name_panel", $nameloc['Service_location'], "select");
        $eextraprice = json_decode($marzban_list_get['pricecustomvolume'], true);
        $custompricevalue = $eextraprice[$user['agent']];
        $eextraprice = json_decode($marzban_list_get['pricecustomtime'], true);
        $customtimevalueprice = $eextraprice[$user['agent']];
        $codeproduct = $service_other['code_product'];
        if ($codeproduct == "custom_volume") {
            $prodcut['code_product'] = "custom_volume";
            $prodcut['name_product'] = $nameloc['name_product'];
            $prodcut['price_product'] = ($service_other['volumebuy'] * $custompricevalue) + ($service_other['Service_time'] * $customtimevalueprice);
            $prodcut['Service_time'] = $service_other['Service_time'];
            $prodcut['Volume_constraint'] = $service_other['volumebuy'];
        } else {
            $nameloc = select("invoice", "*", "username", $usernamepanel, "select");
            $__q12 = $pdo->prepare("SELECT * FROM product WHERE (Location = ? OR Location = '/all') AND agent= ? AND code_product = ?");
            $__q12->bindValue(1, $nameloc['Service_location'], PDO::PARAM_STR);
            $__q12->bindValue(2, $user['agent'], PDO::PARAM_STR);
            $__q12->bindValue(3, $codeproduct, PDO::PARAM_STR);
            $__q12->execute();
            $prodcut = $__q12->fetch(PDO::FETCH_ASSOC);
        }
        $Confirm_pay = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $textbotlang['users']['Balance']['confirmPaying'], 'callback_data' => "Confirm_pay_{$PaymentReport['id_order']}"],
                    ['text' => $textbotlang['users']['Balance']['rejectPay'], 'callback_data' => "reject_pay_{$PaymentReport['id_order']}"],
                ],
                [
                    ['text' => $textbotlang['users']['Balance']['addBalanceUser'], 'callback_data' => "addbalamceuser_{$PaymentReport['id_order']}"],
                    ['text' => $textbotlang['users']['Balance']['blockedfake'], 'callback_data' => "blockuserfake_{$PaymentReport['id_user']}"],
                ],
                [
                    ['text' => $textbotlang['keyboard']['configInfo'], 'callback_data' => "manageinvoice_{$nameloc['id_invoice']}"],
                ]
            ]
        ]);
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentRenew2'], $usernamepanel, $prodcut['name_product'], $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $format_price_cart);
        sendmessage($from_id, $textbotlang['users']['Balance']['receiptSentRenew'], $keyboard, 'HTML');
    } elseif ($service_order && $service_order['type'] == "extra_user") {
        $usernamepanel = $service_order['username'];
        $volumes = $service_value['volume_value'];
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentExtraVolume2'], $usernamepanel, $volumes, $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $format_price_cart);
        sendmessage($from_id, $textbotlang['users']['Balance']['receiptSentExtraVolume'], $keyboard, 'HTML');
    } elseif ($service_order && $service_order['type'] == "extra_time_user") {
        $usernamepanel = $service_order['username'];
        $time = $service_value['day'];
        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentExtraTime2'], $usernamepanel, $time, $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $format_price_cart);
        sendmessage($from_id, $textbotlang['users']['Balance']['receiptSentExtraTime'], $keyboard, 'HTML');
    } else {

        $textsendrasid = sprintf($textbotlang['Admin']['reportgroup']['newPaymentBalance2'], $first_name, $from_id, $from_id, $format_balance, $PaymentReport['id_order'], $username, $format_price_cart);
        sendmessage($from_id, $textbotlang['users']['Balance']['sendReceipt'], $keyboard, 'HTML');
    }
    foreach ($admin_ids as $id_admin) {
        $adminrulecheck = select("admin", "*", "id_admin", $id_admin, "select");
        if ($adminrulecheck['rule'] == "support")
            continue;
        telegram('sendphoto', [
            'chat_id' => $id_admin,
            'photo' => $photoid,
            'caption' => $caption,
            'parse_mode' => "HTML",
        ]);
        sendmessage($id_admin, $textsendrasid, $Confirm_pay, 'HTML');
    }
    update("payment_report", "payment_Status", "waiting", "id_order", $PaymentReport['id_order']);
    $dateacc = date('Y/m/d H:i:s');
    update("payment_report", "at_updated", $dateacc, "id_order", $PaymentReport['id_order']);
} elseif ($datain == "Discount") {
    $bakinfos = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
            ]
        ]
    ]);
    $bakinfos=nvRows([nvExit('account')]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['Discount']['getcode'], $bakinfos);
    step('get_code_user', $from_id);
} elseif ($user['step'] == "get_code_user") {
    if (!rowExists("discount", "code", $text)) {
        sendmessage($from_id, $textbotlang['users']['Discount']['notcode'], null, 'HTML');
        return;
    }
    $checklimit = select("discount", "*", "code", $text, "select");
    if ($checklimit['limitused'] >= $checklimit['limituse']) {
        sendmessage($from_id, $textbotlang['users']['Discount']['errorLimitDiscount'], $backuser, 'HTML');
        return;
    }
    $stmt = $pdo->prepare("SELECT * FROM giftcodeconsumed WHERE id_user = :from_id AND code = :code");
    $stmt->bindParam(':from_id', $from_id, PDO::PARAM_STR);
    $stmt->bindParam(':code', $text, PDO::PARAM_STR);
    $stmt->execute();
    $Checkcodesql = $stmt->rowCount();
    if ($Checkcodesql != 0) {
        sendmessage($from_id, $textbotlang['users']['Discount']['giftcodeonce'], $keyboard, 'HTML');
        step('home', $from_id);
        return;
    }
    $stmt = $pdo->prepare("SELECT * FROM discount WHERE code = :code LIMIT 1");
    $stmt->bindParam(':code', $text);
    $stmt->execute();
    $get_codesql = $stmt->fetch(PDO::FETCH_ASSOC);
    $claim = $pdo->prepare("UPDATE discount SET limitused = COALESCE(CAST(limitused AS UNSIGNED), 0) + 1 WHERE code = ? AND COALESCE(CAST(limitused AS UNSIGNED), 0) < CAST(limituse AS UNSIGNED)");
    $claim->execute([$text]);
    clearSelectCache('discount');
    if ($claim->rowCount() == 0) {
        sendmessage($from_id, $textbotlang['users']['Discount']['errorLimitDiscount'], $backuser, 'HTML');
        return;
    }
    addBalance($from_id, $get_codesql['price'], ['source' => 'discount_code_credit', 'reference' => (string)$text, 'event_key' => 'ix:giftcode:' . substr(hash('sha256', (string)$from_id . ':' . (string)$text), 0, 48)]);
    step('home', $from_id);
    $text_balance_code = sprintf($textbotlang['users']['Discount']['giftcodesuccess'], $get_codesql['price']);
    sendmessage($from_id, $text_balance_code, $keyboard, 'HTML');
    $stmt = $pdo->prepare("INSERT INTO giftcodeconsumed (id_user, code) VALUES (:id_user, :code)");
    $stmt->execute([
        ':id_user' => $from_id,
        ':code' => $text,
    ]);
    $text_report = sprintf($textbotlang['users']['Discount']['giftcodeused'], $username, $from_id, $text);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherreport,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['tariffList']) || $datain == "Tariff_list") {
    $shopMarkup=ntMenu($textbotlang);
    if ($datain === 'Tariff_list') Editmessagetext($from_id,$message_id,$textbotlang['textbot']['tariffListDesc'],$shopMarkup);
    else sendmessage($from_id,$textbotlang['textbot']['tariffListDesc'],$shopMarkup,'HTML');
} elseif ($datain == "colselist") {
    deletemessage($from_id, $message_id);
    sendmessage($from_id, $textbotlang['users']['back'], $keyboard, 'HTML');
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['affiliates']) || in_array($datain, ['affiliatesbtn', 'referral_stats'], true)
    || ($isReferralHistory = preg_match('/^referral_rewards(?::([1-9][0-9]{0,5}))?$/D', (string) $datain, $referralHistoryMatch))) {
    if (!check_active_btn($setting['keyboardmain'], "text_affiliates")) {
        sendmessage($from_id, $textbotlang['users']['buttonDisabled'], null, 'HTML');
        return;
    }
    $fa = ($user['lang'] ?? 'fa') === 'fa';
    $referralRewardLabels = [
        'affiliate_signup_gift' => ['هدیه ثبت دعوت', n5('Referral signup gift','Referral signup gift','Бонус за приглашение','邀请注册奖励')],
        'membership_referral_gift' => ['سهم معرف از هدیه عضویت', n5('Referrer membership gift','Referrer membership gift','Бонус пригласившему','邀请人奖励')],
        'membership_join_gift' => ['هدیه عضویت با لینک دعوت', n5('Invited member gift','Invited member gift','Бонус приглашённому','受邀人奖励')],
        'affiliate_commission_bot' => ['پورسانت خرید دوست', n5('Referral purchase commission','Referral purchase commission','Комиссия за покупки','购买佣金')],
        'affiliate_first_purchase' => ['پورسانت اولین خرید دوست', n5('First purchase commission','First purchase commission','Комиссия за первую покупку','首购佣金')],
        'affiliate_purchase' => ['پورسانت خرید دوست', n5('Referral purchase commission','Referral purchase commission','Комиссия за покупки','购买佣金')],
    ];
    $rewardSources = "'" . implode("','", array_keys($referralRewardLabels)) . "'";
    $rewardWhere = "user_id = ? AND direction = 'credit' AND source IN ($rewardSources)";
    $referralFooter = static fn($parent) => [
        ['text' => $fa ? '↩️ صفحه قبل' : $textbotlang['users']['page']['previous'], 'callback_data' => $parent],
        ['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser'],
    ];
    if (!empty($datain) && !empty($callback_query_id)) {
        telegram('answerCallbackQuery', ['callback_query_id' => $callback_query_id]);
    }
    if (!empty($isReferralHistory)) {
        $countQuery = $pdo->prepare("SELECT COUNT(*) FROM nuro_wallet_ledger WHERE $rewardWhere");
        $countQuery->execute([$from_id]);
        $count = (int) $countQuery->fetchColumn();
        $perPage = 8;
        $lastPage = max(1, (int) ceil($count / $perPage));
        $page = min((int) ($referralHistoryMatch[1] ?? 1), $lastPage);
        $offset = ($page - 1) * $perPage;
        $query = $pdo->prepare("SELECT source, amount, created_at FROM nuro_wallet_ledger
            WHERE $rewardWhere ORDER BY created_at DESC, id DESC LIMIT $perPage OFFSET $offset");
        $query->execute([$from_id]);
        $entries = $query->fetchAll(PDO::FETCH_ASSOC);
        $body = $fa ? '<b>🧾 تاریخچه پاداش‌ها</b>' : n5('<b>🧾 Reward history</b>','<b>🧾 Reward history</b>','<b>🧾 История наград</b>','<b>🧾 奖励记录</b>');
        if (!$entries) {
            $body .= $fa ? "\n\nهنوز پاداشی به کیف پولت واریز نشده." : n5("\n\nNo rewards have been credited yet.","\n\nNo rewards have been credited yet.","\n\nПока нет начислений.","\n\n暂无奖励到账。");
        }
        foreach ($entries as $entry) {
            $reason = $referralRewardLabels[$entry['source']][$fa ? 0 : 1];
            $date = htmlspecialchars((string) $entry['created_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $amount = number_format($entry['amount']);
            $body .= "\n\n<b>" . $reason . "</b>\n💰 +" . $amount . ($fa ? ' تومان' : n5(' toman',' toman',' томан',' 托曼')) . "\n📅 <code>" . $date . '</code>';
        }

        $pager = [];
        if ($page > 1) {
            $pager[] = ['text' => $fa ? '⬅️ واریزهای جدیدتر' : n5('⬅️ Newer','⬅️ Newer','⬅️ Новее','⬅️ 较新'), 'callback_data' => 'referral_rewards:' . ($page - 1)];
        }
        if ($page < $lastPage) {
            $pager[] = ['text' => $fa ? '➡️ واریزهای قدیمی‌تر' : n5('➡️ Older','➡️ Older','➡️ Старее','➡️ 较早'), 'callback_data' => 'referral_rewards:' . ($page + 1)];
        }
        $rows = $pager ? [$pager] : [];
        $rows[] = $referralFooter('referral_stats');
        require_once __DIR__ . '/nuro_edu_user.php';
        neu_render($from_id, $message_id, $body, $rows);
        return;
    }
    if ($datain === 'referral_stats') {
        $testName = $textbotlang['common']['labels']['testServiceName'];
        $paid = nuroReferralPaidStatuses();
        $orders = $pdo->prepare("SELECT COUNT(*) FROM invoice
            WHERE Status IN ($paid) AND refral = ? AND name_product <> ? AND price_product > 0");
        $orders->execute([$from_id, $testName]);
        $invites = $pdo->prepare("SELECT COUNT(*) FROM user WHERE affiliates = ?");
        $invites->execute([$from_id]);
        $rewards = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM nuro_wallet_ledger WHERE $rewardWhere");
        $rewards->execute([$from_id]);

        $counts = [number_format($invites->fetchColumn()), number_format($orders->fetchColumn()), number_format($rewards->fetchColumn())];
        $stats = $fa
            ? sprintf("👥 دعوت ثبت‌شده: <b>%s</b> نفر\n🛍️ خرید موفق: <b>%s</b>\n💰 پاداش واریزشده: <b>%s تومان</b>", ...$counts)
            : sprintf(n5("👥 Registered referrals: %s\n🛍️ Successful purchases: %s\n💰 Rewards credited: %s toman","👥 Registered referrals: %s\n🛍️ Successful purchases: %s\n💰 Rewards credited: %s toman","👥 Приглашено: %s\n🛍️ Успешные покупки: %s\n💰 Начислено: %s томан","👥 已登记邀请: %s\n🛍️ 成功购买: %s\n💰 已发放奖励: %s 托曼"), ...$counts);
        if ($fa && $counts[0] === '0') {
            $stats .= "\n\nهنوز دعوتی ثبت نشده. لینک اختصاصی‌ات را برای دوستانت بفرست.";
        }
        require_once __DIR__ . '/nuro_edu_user.php';
        neu_render($from_id, $message_id, ($fa ? '<b>📈 عملکرد دعوت من</b>' : n5('<b>📈 Referral activity</b>','<b>📈 Referral activity</b>','<b>📈 Статистика приглашений</b>','<b>📈 邀请统计</b>')) . "\n\n" . $stats, [
            [['text' => $fa ? '🧾 تاریخچه پاداش‌ها' : n5('🧾 Reward history','🧾 Reward history','🧾 История наград','🧾 奖励记录'), 'callback_data' => 'referral_rewards']],
            $referralFooter('affiliatesbtn'),
        ]);
        return;
    }

    $affiliates = select('affiliates', '*', null, null, 'select');
    $inviteLink = "https://t.me/$usernamebot?start=$from_id";
    $benefits = [];
    $totalGift = (int) ($affiliates['price_Discount'] ?? 0);
    $giftEnabled = ($affiliates['Discount'] ?? '') === 'onDiscountaffiliates' && $totalGift > 0;
    $buttons = [[
        ['text' => $fa ? '📋 کپی لینک' : n5('📋 Copy link','📋 Copy link','📋 Копировать ссылку','📋 复制链接'), 'copy_text' => ['text' => $inviteLink]],
        ['text' => $fa ? '📤 ارسال لینک' : n5('📤 Share link','📤 Share link','📤 Поделиться','📤 分享链接'), 'url' => 'https://t.me/share/url?' . http_build_query([
            'url' => $inviteLink,
            'text' => $fa ? 'نوروتونل | لینک دعوت من' : n5('NuroTunnel | My invite link','NuroTunnel | My invite link','NuroTunnel · Моя ссылка для приглашения','NuroTunnel · 我的邀请链接'),
        ], '', '&', PHP_QUERY_RFC3986)],
    ]];
    if ($giftEnabled) {
        [$referrerGift, $inviteeGift] = nuroReferralGiftShares($totalGift);
        $benefits[] = $fa
            ? '🎁 هدیهٔ عضویت: معرف ' . number_format($referrerGift) . '، دوست ' . number_format($inviteeGift) . ' تومان'
            : sprintf($textbotlang['users']['affiliates']['membershipGiftInfo'], $totalGift);
        $claim = $pdo->prepare('SELECT 1 FROM reagent_report WHERE user_id = ? AND reagent = ? AND get_gift = 0');
        $claim->execute([$from_id, $user['affiliates'] ?? '']);
        if ($claim->fetchColumn()) {
            $buttons[] = [['text' => $textbotlang['keyboard']['receiveMembershipGift'], 'callback_data' => 'get_gift_start']];
        }
    }
    if (($affiliates['status_commission'] ?? '') === 'oncommission' && (float) ($setting['affiliatespercentage'] ?? 0) > 0) {
        $rate = $setting['affiliatespercentage'];
        $firstOnly = ($affiliates['porsant_one_buy'] ?? '') === 'on_buy_porsant';
        $benefits[] = $fa ? ('💸 پورسانت: ' . $rate . '٪ از ' . ($firstOnly ? 'اولین خرید موفق' : 'خریدهای موفق'))
            : sprintf($textbotlang['users']['affiliates']['purchaseCommissionInfo'], $rate);
    }
    $buttons[] = [['text' => $fa ? '📈 عملکرد من' : n5('📈 My activity','📈 My activity','📈 Моя статистика','📈 我的统计'), 'callback_data' => 'referral_stats']];
    $buttons[] = [['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser']];
    $title = $fa ? '👥 دعوت دوستان نوروتونل' : n5('🤝 NuroTunnel | Invite friends','🤝 NuroTunnel | Invite friends','🤝 NuroTunnel · Пригласить друзей','🤝 NuroTunnel · 邀请好友');
    $description = trim((string) ($affiliates['description'] ?? ''));
    if (in_array(strtolower(trim(strip_tags($description))), ['', 'none', 'null', '0'], true)) {
        $description = '';
    }
    $instructions = $fa
        ? 'لینک اختصاصی‌ات را برای دوستت بفرست. وقتی با همان لینک وارد ربات شود، دعوت در بخش «عملکرد من» ثبت می‌شود.'
        : n5('Share your link. When your friend opens the bot through it, the referral appears under My activity.','Share your link. When your friend opens the bot through it, the referral appears under My activity.','Share your link. When your friend opens the bot through it, the referral appears under Моя статистика.','Share your link. When your friend opens the bot through it, the referral appears under 我的统计.');
    $body = "<b>$title</b>\n\n" . $instructions;
    if ($benefits) {
        $body .= ($fa ? "\n\n<b>شرایط پاداش</b>\n" : n5("\n\n<b>Rewards</b>\n","\n\n<b>Rewards</b>\n","\n\n<b>Награды</b>\n","\n\n<b>奖励</b>\n")) . implode("\n", $benefits);
    } elseif ($fa) {
        $body .= "\n\n\u{200F}🎁 پاداش دعوت فعلاً غیرفعال است.";
    }
    if ($description !== '') {
        $body .= "\n\n" . $description;
    }
    require_once __DIR__ . '/nuro_edu_user.php';
    $mediaId = trim((string) ($affiliates['id_media'] ?? ''));
    $media = !in_array(strtolower($mediaId), ['', 'none', 'null', '0'], true) && strlen($mediaId) >= 5
        ? ['type_Media_os' => 'photo', 'Media_os' => $mediaId] : null;
    neu_render($from_id, $datain === 'affiliatesbtn' ? $message_id : 0, $body, $buttons, $media);
} elseif ($datain == "get_gift_start") {
    $gift_status = select("affiliates", "*", null, null, "select");
    $giftTotal = (int) ($gift_status['price_Discount'] ?? 0);
    if (!check_active_btn($setting['keyboardmain'], 'text_affiliates')
        || ($gift_status['Discount'] ?? '') !== 'onDiscountaffiliates' || $giftTotal <= 0) {
        sendmessage($from_id, $textbotlang['users']['sectionDisabled'], $keyboard, 'HTML');
        return;
    }
    if (!rowExists("user", "id", $user['affiliates'])) {
        sendmessage($from_id, $textbotlang['users']['affiliates']['notReferral'], $keyboard, 'HTML');
        return;
    }
    $reagent = select("reagent_report", "*", "user_id", $from_id, "select");
    if (!$reagent || (string) $reagent['reagent'] !== (string) $user['affiliates']
        || (string) $reagent['reagent'] === (string) $from_id) {
        sendmessage($from_id, $textbotlang['users']['affiliates']['notReferral'], $keyboard, 'HTML');
        return;
    }
    // Claim and both wallet credits are one atomic operation. If either credit
    // fails, the claim is rolled back so the user can safely retry.
    $giftOwnsTransaction = !$pdo->inTransaction();
    $giftSavepoint = 'nuro_membership_gift';
    if ($giftOwnsTransaction) {
        $pdo->beginTransaction();
    } else {
        $pdo->exec('SAVEPOINT ' . $giftSavepoint);
    }
    try {
        $claimGift = $pdo->prepare("UPDATE reagent_report SET get_gift = 1 WHERE user_id = ? AND reagent = ? AND get_gift = 0");
        $claimGift->execute([$from_id, $reagent['reagent']]);
        if ($claimGift->rowCount() !== 1) {
            if ($giftOwnsTransaction) {
                $pdo->rollBack();
            } else {
                $pdo->exec('ROLLBACK TO SAVEPOINT ' . $giftSavepoint);
                $pdo->exec('RELEASE SAVEPOINT ' . $giftSavepoint);
            }
            sendmessage($from_id, $textbotlang['users']['affiliates']['membershipGiftClaimed'], $keyboard, 'HTML');
            return;
        }
        $reagent['get_gift'] = true;
        [$referrerGift, $inviteeGift] = nuroReferralGiftShares($giftTotal);
        $useraffiliates = select("user", "*", 'id', $reagent['reagent'], "select");
        $Balance_add_regent = $useraffiliates['Balance'] + $referrerGift;
        if (!addBalance($reagent['reagent'], $referrerGift, [
            'source' => 'membership_referral_gift',
            'reference' => (string) $from_id,
            'actor_id' => 'system',
            'description' => 'Membership gift for referring user',
            'event_key' => 'membership-gift-referrer:' . (string) $from_id,
        ])) {
            throw new RuntimeException('Unable to credit referral gift');
        }
        $Balance_add_user = $user['Balance'] + $inviteeGift;
        if (!addBalance($from_id, $inviteeGift, [
            'source' => 'membership_join_gift',
            'reference' => (string) $from_id,
            'actor_id' => 'system',
            'description' => 'Membership gift for newly joined user',
            'event_key' => 'membership-gift-new:' . (string) $from_id,
        ])) {
            throw new RuntimeException('Unable to credit referral gift');
        }
        if ($giftOwnsTransaction) {
            $pdo->commit();
        } else {
            $pdo->exec('RELEASE SAVEPOINT ' . $giftSavepoint);
        }
    } catch (Throwable $giftError) {
        if ($giftOwnsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        } elseif (!$giftOwnsTransaction && $pdo->inTransaction()) {
            $pdo->exec('ROLLBACK TO SAVEPOINT ' . $giftSavepoint);
            $pdo->exec('RELEASE SAVEPOINT ' . $giftSavepoint);
        }
        throw $giftError;
    }
    sendmessage($reagent['reagent'], $textbotlang['users']['affiliates']['joinedGift'], null, 'html');
    sendmessage($from_id, $textbotlang['users']['affiliates']['joinGiftActivated'], null, 'html');
    $report_join_gift = sprintf($textbotlang['Admin']['reportgroup']['membershipGiftPaid'], $from_id, $username, $reagent['reagent'], $user['Balance'], $Balance_add_user, $useraffiliates['Balance'], $Balance_add_regent);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $porsantreport,
            'text' => $report_join_gift,
            'parse_mode' => "HTML"
        ]);
    }
} elseif ($datain == "Extra_volumes") {
    $userdata = json_decode((string) $user['Processing_value'], true);
    if (empty($userdata['username']) || empty($userdata['code_panel'])) {
        return;
    }
    $locations = select("marzban_panel", "*", "code_panel", $userdata['code_panel'], "select");
    if ($locations == false) {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $eextraprice = json_decode($locations['priceextravolume'], true);
    $extrapricevalue = $eextraprice[$user['agent']];
    $textextra = sprintf($textbotlang['users']['extraVolume']['enterextravolume'], $extrapricevalue);
    sendmessage($from_id, $textextra, $backuser, 'HTML');
    step('getvolumeextras', $from_id);
} elseif ($user['step'] == "getvolumeextras") {
    if (!ctype_digit($text)) {
        sendmessage($from_id, $textbotlang['common']['invalidVolume'], $backuser, 'HTML');
        return;
    }
    if ($text < 1) {
        sendmessage($from_id, $textbotlang['users']['extraVolume']['invalidprice'], $backuser, 'HTML');
        return;
    }
    $userdata = json_decode((string) $user['Processing_value'], true);
    $marzban_list_get = select("marzban_panel", "*", "code_panel", $userdata['code_panel'] ?? '', "select");
    if ($marzban_list_get == false) {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $eextraprice = json_decode($marzban_list_get['priceextravolume'], true);
    $extrapricevalue = $eextraprice[$user['agent']];
    $priceextra = $extrapricevalue * $text;
    savedata("save", "volume", $text);
    $keyboardsetting = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['extraVolume']['extracheck'], 'callback_data' => 'confirmaextras'],
            ]
        ]
    ]);
    $priceextra = number_format($priceextra, 0);
    $extrapricevalues = number_format($extrapricevalue, 0);
    $textextra = sprintf($textbotlang['users']['extraVolume']['extravolumeinvoice'], $extrapricevalues, $priceextra, $text);
    sendmessage($from_id, $textextra, $keyboardsetting, 'HTML');
    step('home', $from_id);
} elseif ($datain == "confirmaextras") {
    $userdata = json_decode((string) $user['Processing_value'], true);
    if (empty($userdata['username']) || empty($userdata['volume'])) {
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "code_panel", $userdata['code_panel'] ?? '', "select");
    if ($marzban_list_get == false) {
        sendmessage($from_id, $textbotlang['users']['status']['error'], null, 'html');
        return;
    }
    $eextraprice = json_decode($marzban_list_get['priceextravolume'], true);
    $extrapricevalue = $eextraprice[$user['agent']];
    if (intval($extrapricevalue) <= 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    $volume = $extrapricevalue * $userdata['volume'];
    $usernamepanel = $userdata['username'];
    $location = $marzban_list_get['name_panel'];
    try {
        $volumepricelast = nuroPurchasePrice($volume, 0, $user['pricediscount'] ?? 0);
    } catch (DomainException $e) {
        sendmessage($from_id, $textbotlang['users']['sell']['purchaseError'], null, 'HTML');
        return;
    }
    if ($volumepricelast < $volume) {
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    if ($user['Balance'] < $volumepricelast && $user['agent'] != "n2") {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            n10Fund('account',true);
            return;
        } else {
            $Balance_prim = $volumepricelast - $user['Balance'];
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            sendmessage($from_id, n5Payment($Balance_prim), nvMethods('other'), 'HTML');
            step('get_step_payment', $from_id);
            return;
        }
    }
    deletemessage($from_id, $message_id);
    savedata("save", "volume", 0);
    if (!deductBalance($user, $volumepricelast, ['source' => 'service_extra_volume', 'reference' => (string)$message_id, 'event_key' => 'ix:extra-volume-debit:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':extra-volume-debit'), 0, 40)])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    $DataUserOut = $ManagePanel->DataUser($location, $usernamepanel);
    $data_limit = $DataUserOut['data_limit'] + (intval($volume) / intval($extrapricevalue) * pow(1024, 3));
    $data_limit_new = (intval($volume) / intval($extrapricevalue));
    $extra_volume = $ManagePanel->extra_volume($usernamepanel, $marzban_list_get['code_panel'], $data_limit_new);
    if ($extra_volume['status'] == false) {
        addBalance($from_id, $volumepricelast, ['source' => 'service_extra_volume_refund', 'reference' => (string)$message_id, 'event_key' => 'ix:extra-volume-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':extra-volume-refund'), 0, 40)]);
        $extra_volume['msg'] = json_encode($extra_volume['msg']);
        $textreports = sprintf($textbotlang['Admin']['reportgroup']['errorExtraVolume2'], $location, $usernamepanel, $extra_volume['msg']);
        sendmessage($from_id, $textbotlang['users']['extraVolume']['serviceError'], null, 'HTML');
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $errorreport,
                'text' => $textreports,
                'parse_mode' => "HTML"
            ]);
        }
        return;
    }
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username, value, type, time, price) VALUES (:id_user, :username, :value, :type, :time, :price)");
    $value = $data_limit;
    $dateacc = date('Y/m/d H:i:s');
    $type = "extra_not_user";
    $stmt->execute([
        ':id_user' => $from_id,
        ':username' => $usernamepanel,
        ':value' => $value,
        ':type' => $type,
        ':time' => $dateacc,
        ':price' => $volumepricelast,
    ]);
    $back = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['backbtn'], 'callback_data' => 'backuser'],
            ]
        ]
    ]);
    sendmessage($from_id, $textbotlang['users']['extend']['thanks'], $back, 'HTML');
    $volumes = $volume / $extrapricevalue;
    $volumes = number_format($volumes, 0);
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['volumePurchase'], $from_id, $volumes, $volumepricelast, $user['Balance'], $usernamepanel);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherservice,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
} elseif ($datain == "searchservice") {
    $hasInvoice = $pdo->prepare("SELECT 1 FROM invoice WHERE id_user = ? AND Status IN ('active','end_of_time','end_of_volume','sendedwarn','send_on_hold') LIMIT 1");
    $hasInvoice->execute([$from_id]);
    if (!$hasInvoice->fetchColumn()) {
        Editmessagetext($from_id, $message_id, $textbotlang['users']['sell']['service_not_available'],
            json_encode(['inline_keyboard' => [[['text' => ($user['lang'] ?? 'fa') === 'fa' ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser']]]]));
        return;
    }
    $fa = ($user['lang'] ?? 'fa') === 'fa';
    $returnToServices = json_encode(['inline_keyboard' => [[
        ['text' => $fa ? '↩️ صفحه قبل' : $textbotlang['users']['page']['previous'], 'callback_data' => 'backorder'],
        ['text' => $fa ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser'],
    ]]], JSON_UNESCAPED_UNICODE);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['search']['usernamgeget'], $returnToServices);
    step('getuseragnetservice', $from_id);
} elseif ($datain == "Responseuser") {
    step('getmessageAsuser', $from_id);
    sendmessage($from_id, $textbotlang['Admin']['manageUser']['getTextResponse'], $backuser, 'HTML');
} elseif ($user['step'] == "getmessageAsuser") {
    sendmessage($from_id, $textbotlang['users']['support']['sendmessageadmin'], $keyboard, 'HTML');
    $Response = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['support']['answermessage'], 'callback_data' => 'Response_' . $from_id],
            ],
        ]
    ]);
    foreach ($admin_ids as $id_admin) {
        $adminrulecheck = select("admin", "*", "id_admin", $id_admin, "select");
        if ($adminrulecheck['rule'] == "Seller")
            continue;
        if ($text) {
            $textsendadmin = sprintf($textbotlang['Admin']['messageBulk']['userMessage'], $from_id, $username, $caption . $text);
            sendmessage($id_admin, $textsendadmin, $Response, 'HTML');
        }
        if ($photo) {
            $textsendadmin = sprintf($textbotlang['Admin']['messageBulk']['userResponse'], $from_id, $username, $caption);
            telegram('sendphoto', [
                'chat_id' => $id_admin,
                'photo' => $photoid,
                'reply_markup' => $Response,
                'caption' => $textsendadmin,
                'parse_mode' => "HTML",
            ]);
        }
    }
    step('home', $from_id);
} elseif ($text == "/privacy") {
    sendmessage($from_id, $textbotlang['textbot']['rules'], null, 'HTML');
} elseif ((nuroUiSameLabel($text, $textbotlang['textbot']['wheelLuck']) || (is_string($text) && nuroPlainIcons($text) === nuroPlainIcons($textbotlang['textbot']['wheelLuck']))) || $datain == "wheel_luck" || $text == "/gift" || preg_match('/^nw6_spin:[0-9]+$/D',(string)$datain) || in_array($datain, ["nw6_spin","nw6_prizes","nw6_history","nw6_rules","nw6_more","nw6_home"], true)) {
    $wheelAction=(string)$datain;
    $spinVersion=null;
    if(str_starts_with($wheelAction,'nw6_')){
        $current=nw7UiGet($pdo,(string)$from_id);
        $stale=$current<=0 || $current!==(int)$message_id;
        $oldSpin=$wheelAction==='nw6_spin';
        if($callback_query_id) telegram('answerCallbackQuery',[
            'callback_query_id'=>$callback_query_id,
            'text'=>$stale?'منوی قدیمی است. گردونه را دوباره باز کنید.':($oldSpin?'منو به‌روز شد. دوباره انتخاب کنید.':'')
        ]);
        if($stale)return;
        if($oldSpin)$datain='nw6_home';
        if(preg_match('/^nw6_spin:([0-9]+)$/D',$wheelAction,$matchWheel)){
            $spinVersion=$matchWheel[1];
            $datain='nw6_spin';
        }
    }
    if (!check_active_btn($setting['keyboardmain'], "text_wheel_luck")) {
        sendmessage($from_id, $textbotlang['users']['buttonDisabled'], null, 'HTML');
        return;
    }
    if ($setting['wheelagent'] == "0" and $user['agent'] != "f") {
        sendmessage($from_id, $textbotlang['users']['buttonDisabledForYou'], null, 'HTML');
        return;
    }
    $stmt = $pdo->prepare("SELECT * FROM invoice WHERE name_product != :name_product  AND id_user = :id_user AND status != 'Unpaid'");
    $stmt->bindParam(':id_user', $from_id);
    $stmt->bindParam(':name_product', $textbotlang['common']['labels']['testServiceName']);
    $stmt->execute();
    $countinvoice = $stmt->rowCount();
    if (intval($setting['statusfirstwheel']) == 1 and $countinvoice != 0) {
        sendmessage($from_id, $textbotlang['users']['sell']['noPurchaseUsersOnly'], null, 'HTML');
        return;
    }
    $stmt = $pdo->prepare("SELECT w.* FROM wheel_list w WHERE w.id_user = :from_id AND NOT EXISTS (SELECT 1 FROM nuro_wheel_chance c WHERE c.wheel_id=w.id AND c.delta=-1) ORDER BY w.time DESC,w.id DESC LIMIT 1");
    $stmt->bindParam(':from_id', $from_id);
    $stmt->execute();
    $USER = $stmt->fetch(PDO::FETCH_ASSOC);
    $timelast = isset($USER['time']) ? strtotime($USER['time']) : false;
    $nw7cHours = nw7cHours($setting);
    $nw7cSeconds = $nw7cHours * 3600;
    // NURO beta.6: read-only presentation; original award path below.
    if ($datain !== 'nw6_spin') {
        $gift=nw7dBalance($pdo,$from_id);
        $remaining=nw8Wait($timelast,$nw7cHours,time());
        $btn = 'nw7FinalBtn';
        $back = ['text' => '↩️ صفحه قبل', 'callback_data' => 'nw6_home'];
        $main = ['text' => '🏠 منوی اصلی', 'callback_data' => 'nw6_close'];
        $amount = number_format((int)$setting['wheelـluck_price']);
        $rows = [[$back, $main]];
        switch ($datain) {
            case 'nw6_prizes':
                $body = '💰 <b>جایزه باشگاه</b>'."\n\n".'ارزش هر برد: <b>'.$amount.' تومان</b>'."\n".'در صورت برنده‌شدن، اعتبار به‌صورت خودکار به کیف پول شما اضافه می‌شود.';
                break;
            case 'nw6_history':
                $q=$pdo->prepare('SELECT time,price FROM wheel_list WHERE id_user=? ORDER BY time DESC,id DESC LIMIT 10');
                $q->execute([$from_id]);
                $body='🧾 <b>تاریخچه شانس‌های شما</b>'."\n";
                $items=$q->fetchAll(PDO::FETCH_ASSOC);
                foreach($items as $item) {
                    $paid=(int)$item['price'];
                    $body.="\n".($paid>0?'🏆 برد · <b>'.number_format($paid).' تومان</b>':'▫️ بدون جایزه').
                        "\n<code>".htmlspecialchars($item['time'],ENT_QUOTES,'UTF-8')."</code>\n";
                }
                if(!$items) $body.="\nهنوز نتیجه‌ای برای حساب شما ثبت نشده است.";
                break;
            case 'nw6_rules':
                $body='📘 <b>راهنمای شرکت در گردونه</b>'."\n\n".'• شانس رایگان هر <b>'.$nw7cHours.' ساعت</b> شارژ می‌شود.'."\n".'• شانس هدیه پس از مصرف شانس رایگان قابل استفاده است.'."\n".'• نتیجه هر بار چرخش مستقل است و دریافت جایزه تضمین‌شده نیست.';
                break;
            case 'nw6_more':
                $body='🎁 <b>شانس‌های هدیه</b>'."\n\n".'موجودی شانس هدیه: <b>'.$gift.'</b>'."\n".'با خرید، تمدید یا معرفی واجد شرایط، مطابق تنظیمات باشگاه ممکن است شانس هدیه دریافت کنید.';
                break;
            default:
                $q=$pdo->prepare('SELECT COUNT(*) FROM wheel_list WHERE id_user=? AND CAST(price AS SIGNED)>0');
                $q->execute([$from_id]);
                $wins=(int)$q->fetchColumn();
                $available=(($remaining?0:1)+$gift);
                $free=$remaining?0:1;
                $body='🎡 <b>گردونه شانس نوروتونل</b>'."\n\n".
                    '💰 جایزه هر برد  <b>'.$amount." تومان</b>\n\n".
                    '⏱ شانس رایگان  <b>'.$free."</b>\n".
                    '🎁 شانس هدیه  <b>'.$gift."</b>\n".
                    '🏆 تعداد بردها  <b>'.$wins."</b>\n\n";
                if(!$remaining) $body.='شانس رایگان شما آماده است.';
                else {
                    if($gift>0)$body.="شانس هدیه آماده است.\n";
                    $nextFree = $timelast + $nw7cSeconds;
                    $body.='📅 <b>شانس رایگان بعدی</b>'."\n<b>".jdate('Y/m/d',$nextFree).' ساعت '.jdate('H:i:s',$nextFree).'</b> به وقت تهران';
                }
                $rows=[];
                if($available>0) $rows[]=[$btn('شروع چرخش','nw6_spin:'.nw8Version($pdo,$from_id),'6032949275732742941')];
                $rows[]=[$btn('میزان جایزه','nw6_prizes','5773677501825945508'),$btn('تاریخچه من','nw6_history','6034969813032374911')];
                $rows[]=[$btn('شانس هدیه','nw6_more','5431513546301128371'),$btn('راهنمای بازی','nw6_rules','6037286673010660132')];
                $rows[]=[$btn('🔄 به‌روزرسانی','nw6_home','5769248574499983619')];
                $rows[]=[$main];
        }
        $markup=json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE);
        // NURO 11C.1: one persistent bot-owned wheel panel per user.
        $preferredPanelId = in_array($datain,['nw6_home','nw6_prizes','nw6_history','nw6_rules','nw6_more'],true) ? (int)$message_id : 0;
        $openFresh = $wheelAction === '' || $wheelAction === 'wheel_luck';
        $panelId = nw7UiRender($pdo, (string) $from_id, (string) $from_id, $body, $markup, 'HTML', $preferredPanelId, $openFresh);
        if ($openFresh && $panelId === 0) {
            sendmessage($from_id, 'گردونه فعلاً باز نشد. کمی بعد دوباره امتحان کنید.', null, 'HTML');
        }
        return;
    }
    $nw7cLock = 'nuro-wheel-'.hash('sha1',(string)$from_id);
    $nw7cQ=$pdo->prepare('SELECT GET_LOCK(?,0)'); $nw7cQ->execute([$nw7cLock]);
    if ((int)$nw7cQ->fetchColumn() !== 1) { nw7UiRender($pdo,(string)$from_id,(string)$from_id,'درخواست قبلی در حال پردازش است.',nw7FinalResultMarkup(),'HTML',(int)$message_id); return; }
    $nw7Committed=false;
    try {
    // A second callback with another Telegram ID cannot spend the next chance.
    if($spinVersion===null || $spinVersion!==nw8Version($pdo,$from_id)
        || nw7UiGet($pdo,(string)$from_id)!==(int)$message_id) return;
    $spinUpdateId = (string)($callback_query_id ?? '');
    if(!$spinUpdateId)return;
    $spinKey='spin:'.$from_id.':'.hash('sha256',$spinUpdateId);
    $q=$pdo->prepare('SELECT event_key FROM nuro_wheel_chance WHERE event_key=?'); $q->execute([$spinKey]);
    if ($q->fetchColumn()) { nw7UiRender($pdo,(string)$from_id,(string)$from_id,'این درخواست قبلاً ثبت شده است. نتیجه را در تاریخچه ببینید.',nw7FinalResultMarkup(),'HTML',(int)$message_id); return; }
    $stmt->execute(); $USER=$stmt->fetch(PDO::FETCH_ASSOC);
    $timelast=isset($USER['time'])?strtotime($USER['time']):false;
    $useGift=nw8Wait($timelast,$nw7cHours,time())>0;
    if ($useGift && nw7dBalance($pdo,$from_id)<1) {
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,$textbotlang['users']['wheelLuck']['alreadyParticipated'],nw7FinalResultMarkup(),'HTML',(int)$message_id);
        return;
    }
    if (intval($setting['Dice']) == 1) {
        $diceResponse = telegram('sendDice', [
            'chat_id' => $from_id,
            'emoji' => "🎲",
        ]);
        sleep(4);
    } else {
        $diceResponse = telegram('sendDice', [
            'chat_id' => $from_id,
            'emoji' => "🎰",
        ]);
        sleep(2);
    }
    $diceMessageId=(int)($diceResponse['result']['message_id'] ?? 0);
    if ($diceMessageId>0) deletemessage($from_id,$diceMessageId);
    if (!is_array($diceResponse) || empty($diceResponse['ok']) || !isset($diceResponse['result']['dice']['value'])) {
        error_log('NURO wheel: dice result unavailable');
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,$textbotlang['users']['wheelLuck']['error'] ?? $textbotlang['users']['wheelLuck']['resultError'],nw7FinalResultMarkup(),'HTML',(int)$message_id);
        return;
    }
    $rawDice=$diceResponse['result']['dice']['value'];
    $maxDice=intval($setting['Dice'])===1?6:64;
    if (!is_int($rawDice) || $rawDice<1 || $rawDice>$maxDice) {
        error_log('NURO wheel: invalid dice result');
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,'نتیجه بازی قابل تأیید نیست؛ شانس مصرف نشد.',nw7FinalResultMarkup(),'HTML',(int)$message_id); return;
    }
    $diceValue = $rawDice;
    $dateacc = date('Y/m/d H:i:s');
    // Keep the chance selected before the Telegram animation.
    if ($useGift && nw7dBalance($pdo,$from_id)<1) {
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,$textbotlang['users']['wheelLuck']['alreadyParticipated'],nw7FinalResultMarkup(),'HTML',(int)$message_id);
        return;
    }
    $status = in_array($diceValue, nw7bWinningValues($setting), true);
    $pricelast = $status ? max(0,(int)$setting['wheelـluck_price']) : 0;
    if (!$pdo->beginTransaction()) throw new RuntimeException('wheel transaction failed');
    try {
        $q=$pdo->prepare('INSERT INTO wheel_list (id_user,first_name,wheel_code,time,price) VALUES (?,?,?,?,?)');
        if (!$q->execute([$from_id,$first_name,$diceValue,$dateacc,$pricelast])) throw new RuntimeException('wheel insert failed');
        $wheelId=(int)$pdo->lastInsertId();
        $q=$pdo->prepare('INSERT INTO nuro_wheel_chance(event_key,user_id,delta,actor,wheel_id) VALUES (?,?,?,?,?)');
        if (!$q->execute([$spinKey,(string)$from_id,$useGift?-1:0,(string)$from_id,$wheelId])) throw new RuntimeException('chance ledger failed');
        if ($pricelast > 0) {
            // NURO wallet stage: keep wheel payout and its ledger entry in the spin transaction.
            $credited = addBalance((string)$from_id, $pricelast, [
                'event_key' => $spinKey,
                'source' => 'wheel_prize',
                'reference' => (string)$wheelId,
                'actor_id' => (string)$from_id,
                'description' => 'Prize credit from wheel spin',
            ]);
            if (!$credited) throw new RuntimeException('wheel credit failed');
        }
        if (!$pdo->commit()) throw new RuntimeException('wheel commit failed');
        $nw7Committed=true;
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
    clearSelectCache('user');
    if ($status) {
        $price = number_format($setting['wheelـluck_price']);
        $resultText=sprintf($textbotlang['users']['wheelLuck']['winnerCongratulations'], $price);
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,$resultText,nw7FinalResultMarkup(),'HTML',(int)$message_id);
        $pricelast = $setting['wheelـluck_price'];
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $otherreport,
                'text' => sprintf($textbotlang['users']['wheelLuck']['wheelWinner'], $username, $from_id),
                'parse_mode' => "HTML"
            ]);
        }
    } else {
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,$textbotlang['users']['wheelLuck']['notWinner'],nw7FinalResultMarkup(),'HTML',(int)$message_id);
        $pricelast = 0;
    }
    } catch (Throwable $e) {
        error_log('NURO wheel: processing failure '.get_class($e));
        nw7UiRender($pdo,(string)$from_id,(string)$from_id,$nw7Committed?'نتیجه ثبت شده؛ برای مشاهده به تاریخچه بروید.':'ثبت نتیجه قابل تأیید نیست؛ ابتدا تاریخچه را بررسی کنید.',nw7FinalResultMarkup(),'HTML',(int)$message_id);
    } finally {
        try { $q=$pdo->prepare('SELECT RELEASE_LOCK(?)'); $q->execute([$nw7cLock]); }
        catch (Throwable $e) { error_log('NURO wheel: lock release failed'); }
    }
} elseif ($text == "/tron") {
    $rates = rate_arze(['TRX']);
    if ($rates === null) {
        sendmessage($from_id, $textbotlang['users']['priceArze']['fetchError'], null, 'HTML');
        return;
    }
    $price = $rates['TRX'];
    sendmessage($from_id, sprintf($textbotlang['users']['priceArze']['tronPrice'], $price), null, 'HTML');
} elseif ($text == "/usd") {
    $rates = rate_arze(['USD']);
    if ($rates === null) {
        sendmessage($from_id, $textbotlang['users']['priceArze']['fetchError'], null, 'HTML');
        return;
    }
    $price = $rates['USD'];
    sendmessage($from_id, sprintf($textbotlang['users']['priceArze']['tetherPrice'], $price), null, 'HTML');
} elseif (nuroUiSameLabel($text, $textbotlang['textbot']['extend']) || in_array($datain, ['extendbtn','next_page_extends','previous_page_extends'], true)) {
    try {
        nrrCancel($pdo,$from_id);
        [$body,$kb,$page]=nrrList($pdo,$from_id,$textbotlang,(int)($user['pagenumber']??1),(string)$datain,(bool)$statusnote);
        update('user','pagenumber',$page,'id',$from_id);
        step('home',$from_id);
    } catch (Throwable $e) {
        error_log('NURO renewal list: '.get_class($e));
        $body=$textbotlang['users']['extend']['error'];
        $kb=nrrMarkup([[nrrButton($textbotlang['textbot']['extend'],'extendbtn','6030657343744644592')],[nrrButton($textbotlang['users']['backbtn'],'backuser','5960671702059848143')]]);
    }
    if (in_array($datain,['extendbtn','next_page_extends','previous_page_extends'],true)) Editmessagetext($from_id,$message_id,$body,$kb,'HTML');
    else sendmessage($from_id,$body,$kb,'HTML');
    return;
} elseif ($datain == "linkappdownlod") {
    $countapp = select("app", "*", null, null, "count");
    if ($countapp == 0) {
        sendmessage($from_id, $textbotlang['users']['app']['appempty'], $json_list_helpـlink, "html");
        return;
    }
    sendmessage($from_id, $textbotlang['users']['app']['selectapp'], $json_list_helpـlink, "html");
} elseif (preg_match('/changenote_(\w+)/', $datain, $dataget)) {
    $id_invoice = $dataget[1];
    $nameloc = select("invoice", "*", "id_invoice", $id_invoice, "select");
    if (!invoiceBelongsToUser($nameloc, $from_id)) {
        return;
    }
    update("user", "Processing_value", $id_invoice, "id", $from_id);
    $backinfoss = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $id_invoice],
            ]
        ]
    ]);
    Editmessagetext($from_id, $message_id, $textbotlang['users']['note']['sendNote'], $backinfoss);
    step("getnotedit", $from_id);
} elseif ($user['step'] == "getnotedit") {
    $invoice = select("invoice", "*", "id_invoice", $user['Processing_value'], "select");
    if (!invoiceBelongsToUser($invoice, $from_id)) {
        return;
    }
    if (strlen($text) > 150) {
        sendmessage($from_id, $textbotlang['users']['note']['errorLongNote'], $keyboard, "html");
        return;
    }
    $text = sanitizeUserName($text);
    $id_invoice = $user['Processing_value'];
    $backinfoss = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_" . $id_invoice],
            ]
        ]
    ]);
    update("invoice", "note", $text, "id_invoice", $id_invoice);
    sendmessage($from_id, $textbotlang['users']['note']['changednote'], $backinfoss, "html");
    step("home", $from_id);
    $timejalali = jdate('Y/m/d H:i:s');
    $textreport = sprintf($textbotlang['Admin']['reportgroup']['noteChanged'], $invoice['username'], $invoice['note'], $text, $timejalali);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherreport,
            'text' => $textreport,
            'parse_mode' => "HTML"
        ]);
    }
} elseif (preg_match('/extends_(\w+)_(.*)/', $datain, $dataget)) {
    $username = $dataget[1];
    $location = select("marzban_panel", "*", "code_panel", $user['Processing_value_four'], "select");
    if ($location == false) {
        sendmessage($from_id, $textbotlang['users']['genericRestart2'], null, 'html');
        return;
    }
    $location = $location['name_panel'];
    update("user", "Processing_value", $location, "id", $from_id);
    $query = "SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent ORDER BY display_order, id";
    $queryParams = [':loc' => $location, ':agent' => $user['agent']];
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $location, "select");
    if (empty($marzban_list_get)) {
        sendmessage($from_id, $textbotlang['users']['status']['infoUnavailable'], null, 'HTML');
        step('home', $from_id);
        return;
    }
    $statuscustomvolume = json_decode($marzban_list_get['customvolume'] ?? '[]', true)[$user['agent']] ?? null;
    if (in_array(usernameMethodKey($marzban_list_get['MethodUsername']), ['customUsername', 'customUsernameRandom'], true)) {
        $datakeyboard = "prodcutservicesom_";
    } else {
        $datakeyboard = "prodcutserviceom_";
    }
    if ($statuscustomvolume == "1" && $marzban_list_get['type'] != "Manualsale") {
        $statuscustom = true;
    } else {
        $statuscustom = false;
    }
    Editmessagetext($from_id, $message_id, $textbotlang['users']['extend']['selectservice'], KeyboardProduct($marzban_list_get['name_panel'], $query, $user['pricediscount'], "serviceextendselects-", false, "backuser", $username, "customsellvolume", $queryParams));
} elseif (preg_match('/^serviceextendselects-(.*)-(.*)/', $datain, $dataget)) {
    deletemessage($from_id, $message_id);
    $codeproduct = $dataget[1];
    $username = $dataget[2];
    $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :processing_value OR Location = '/all') AND agent = :agent AND code_product = :code_product AND one_buy_status = '0'");
    $stmt->execute([
        ':processing_value' => $user['Processing_value'],
        ':agent' => $user['agent'],
        ':code_product' => $codeproduct,
    ]);
    $prodcut = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($prodcut == false) {
        sendmessage($from_id, $textbotlang['users']['erroroccurred'], $keyboard, 'html');
        return;
    }
    $keyboardextend = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['users']['extend']['confirm'], 'callback_data' => "confirmserivces-" . $codeproduct . "-" . $username],
            ]
        ]
    ]);
    sendmessage($from_id, sprintf($textbotlang['users']['extend']['renewalinvoice'], $username, $prodcut['name_product'], $prodcut['price_product'], $prodcut['Service_time'], $prodcut['Volume_constraint'], $prodcut['note'], $user['Balance']), $keyboardextend, 'html');
} elseif (preg_match('/^confirmserivces-(.*)-(.*)/', $datain, $dataget)) {
    $codeproduct = $dataget[1];
    $usernamePanelExtends = $dataget[2];
    deletemessage($from_id, $message_id);
    $stmt = $pdo->prepare("SELECT * FROM product WHERE (Location = :processing_value OR Location = '/all') AND agent = :agent AND code_product = :code_product AND one_buy_status = '0'");
    $stmt->execute([
        ':processing_value' => $user['Processing_value'],
        ':agent' => $user['agent'],
        ':code_product' => $codeproduct,
    ]);
    $prodcut = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($prodcut == false) {
        sendmessage($from_id, $textbotlang['users']['extend']['renewalerror'], $keyboard, 'HTML');
        return;
    }
    $marzban_list_get = select("marzban_panel", "*", "name_panel", $user['Processing_value'], "select");
    $DataUserOut = $ManagePanel->DataUser($marzban_list_get['name_panel'], $usernamePanelExtends);
    if ($DataUserOut['status'] == "Unsuccessful") {
        sendmessage($from_id, $textbotlang['users']['extend']['renewalerror'], $keyboard, 'HTML');
        return;
    }
    if ($marzban_list_get == false) {
        sendmessage($from_id, $textbotlang['users']['extend']['renewalerror'], $keyboard, 'HTML');
        return;
    }
    if ($user['Balance'] < $prodcut['price_product'] && $user['agent'] != "n2") {
        $marzbandirectpay = config_get('shop', "statusdirectpabuy");
        if ($marzbandirectpay == "offdirectbuy") {
            $minbalance = number_format(json_decode(config_get('pay', "minbalance"), true)[$user['agent']]);
            $maxbalance = number_format(json_decode(config_get('pay', "maxbalance"), true)[$user['agent']]);
            $bakinfos = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "account"],
                    ]
                ]
            ]);
            n10Fund('account',true);
            return;
        } else {
            if (intval($user['pricediscount']) != 0) {
                $result = ($prodcut['price_product'] * $user['pricediscount']) / 100;
                $prodcut['price_product'] = $prodcut['price_product'] - $result;
                sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
            }
            $Balance_prim = $prodcut['price_product'] - $user['Balance'];
            update("user", "Processing_value", $Balance_prim, "id", $from_id);
            sendmessage($from_id, n5Payment($Balance_prim), nvMethods('other'), 'HTML');
            step('get_step_payment', $from_id);
            return;
        }
    }
    if (intval($user['pricediscount']) != 0) {
        $result = ($prodcut['price_product'] * $user['pricediscount']) / 100;
        $prodcut['price_product'] = $prodcut['price_product'] - $result;
        sendmessage($from_id, sprintf($textbotlang['users']['Discount']['discountapplied'], $user['pricediscount']), null, 'HTML');
    }
    if (!deductBalance($user, $prodcut['price_product'], ['source' => 'service_renewal', 'reference' => (string)$message_id, 'event_key' => 'ix:renew-debit:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':renew-debit'), 0, 40)])) {
        sendmessage($from_id, $textbotlang['users']['Balance']['notEnoughBalance'], null, 'HTML');
        return;
    }
    $extend = $ManagePanel->extend($marzban_list_get['Methodextend'], $prodcut['Volume_constraint'], $prodcut['Service_time'], $usernamePanelExtends, $prodcut['code_product'], $marzban_list_get['code_panel']);
    if ($extend['status'] == false) {
        addBalance($from_id, $prodcut['price_product'], ['source' => 'service_renewal_refund', 'reference' => (string)$message_id, 'event_key' => 'ix:renew-refund:' . substr(hash('sha256', (string)$from_id . ':' . (string)$message_id . ':renew-refund'), 0, 40)]);
        $extend['msg'] = json_encode($extend['msg']);
        $textreports = sprintf($textbotlang['Admin']['reportgroup']['errorRenewService2'], $marzban_list_get['name_panel'], $usernamePanelExtends, $extend['msg']);
        sendmessage($from_id, $textbotlang['users']['extend']['errorSupport'], null, 'HTML');
        if (strlen($setting['Channel_Report']) > 0) {
            telegram('sendmessage', [
                'chat_id' => $setting['Channel_Report'],
                'message_thread_id' => $errorreport,
                'text' => $textreports,
                'parse_mode' => "HTML"
            ]);
        }
        return;
    }
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username, value, type, time, price,output) VALUES (:id_user, :username, :value, :type, :time, :price,:output)");
    $value = json_encode(array(
        "volumebuy" => $prodcut['Volume_constraint'],
        "Service_time" => $prodcut['Service_time'],
        "oldvolume" => $DataUserOut['data_limit'],
        "oldtime" => $DataUserOut['expire'],
        'code_product' => $prodcut['code_product'],
    ));
    $dateacc = date('Y/m/d H:i:s');
    $type = "extends_not_user";
    // NURO other renewal bonus: explicitly persist successful status.
    $stmt = $pdo->prepare("INSERT IGNORE INTO service_other (id_user, username, value, type, time, price, output, status) VALUES (:id_user, :username, :value, :type, :time, :price, :output, 'paid')");
    $stmt->execute([
        ':id_user' => $from_id,
        ':username' => $usernamePanelExtends,
        ':value' => $value,
        ':type' => $type,
        ':time' => $dateacc,
        ':price' => $prodcut['price_product'],
        ':output' => json_encode($extend)
    ]);
    if ($stmt->rowCount() === 1 && $prodcut['price_product'] > 0) {
        nw72RenewBonus($pdo, (string)$from_id, (string)$pdo->lastInsertId());
    }
    $prodcut['price_product'] = number_format($prodcut['price_product']);
    $balanceformatsell = number_format(select("user", "Balance", "id", $from_id, "select")['Balance'], 0);
    $textextend = sprintf($textbotlang['users']['extend']['success2'], $usernamePanelExtends, $prodcut['name_product'], $prodcut['price_product']);
    sendmessage($from_id, $textextend, $keyboard, 'HTML');
    $timejalali = jdate('Y/m/d H:i:s');
    $text_report = sprintf($textbotlang['Admin']['reportgroup']['renewalDetails'], $from_id, $username, $usernamePanelExtends, $first_name, $marzban_list_get['name_panel'], $prodcut['name_product'], $prodcut['Volume_constraint'], $prodcut['Service_time'], $prodcut['price_product'], $balanceformatsell, $timejalali);
    if (strlen($setting['Channel_Report']) > 0) {
        telegram('sendmessage', [
            'chat_id' => $setting['Channel_Report'],
            'message_thread_id' => $otherservice,
            'text' => $text_report,
            'parse_mode' => "HTML"
        ]);
    }
} elseif ($text != "" && $Chat_type == "private" && !in_array($from_id, $admin_ids)) {
    sendmessage($from_id, $textbotlang['users']['invalidCommand'], $keyboard, 'HTML');
}
if (in_array($from_id, $admin_ids))
    require_once 'admin.php';

$pdo = null;
