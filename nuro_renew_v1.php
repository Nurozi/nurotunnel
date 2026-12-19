<?php
// NURO renewal v1: read-only list/report and single-use confirmation state.
function nrrNames(array $lang): array {
    $labels = $lang['common']['labels'] ?? [];
    $names = ['سرویس تست', 'Test service', 'Тестовый сервис', '测试服务'];
    foreach (['testServiceName','testService2','testServiceFn','testService5'] as $k) {
        if (is_string($labels[$k] ?? null) && trim($labels[$k]) !== '') $names[] = trim($labels[$k]);
    }
    return array_values(array_unique($names));
}
function nrrStatuses(): array {
    return ['active','end_of_time','end_of_volume','sendedwarn','send_on_hold'];
}
function nrrEligible($invoice, $uid, array $lang): bool {
    if (!is_array($invoice) || (string)($invoice['id_user'] ?? '') !== (string)$uid) return false;
    if (!in_array(strtolower((string)($invoice['Status'] ?? $invoice['status'] ?? '')), nrrStatuses(), true)) return false;
    $name = trim((string)($invoice['name_product'] ?? ''));
    foreach (nrrNames($lang) as $test) if (strcasecmp($name,$test) === 0) return false;
    return true;
}
function nrrPlain(string $s): string {
    return function_exists('nuroPlainIcons') ? nuroPlainIcons($s) : trim(preg_replace('/[\p{Extended_Pictographic}\x{FE0F}\x{200D}]/u','',$s) ?? $s);
}
function nrrHtml($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function nrrButton(string $label,string $cb,string $icon='',string $style=''): array {
    $b=['text'=>$label,'callback_data'=>$cb];
    if ($style!=='') $b['style']=$style;
    return $b;
}
function nrrMarkup(array $rows): string {
    return json_encode(['inline_keyboard'=>$rows], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
}
function nrrStatusLabel(string $status, array $lang): string {
    $key=['active'=>'active','end_of_time'=>'expired','end_of_volume'=>'limited','sendedwarn'=>'active','send_on_hold'=>'on_hold',
          'expired'=>'expired','limited'=>'limited','on_hold'=>'on_hold','disabled'=>'disabled','deactivev'=>'disabled'][strtolower($status)]??'unknown';
    return nrrPlain((string)($lang['users']['status'][$key]??$key));
}
function nrrList(PDO $pdo, $uid, array $lang, int $current, string $action, bool $notes): array {
    $names=nrrNames($lang);
    $ph=implode(',',array_fill(0,count($names),'?'));
    // Keep existing eligible states, but do not offer panels explicitly disabled for renewal.
    $where="i.id_user=? AND i.Status IN ('active','end_of_time','end_of_volume','sendedwarn','send_on_hold') AND TRIM(COALESCE(i.name_product,'')) NOT IN ($ph) AND EXISTS (SELECT 1 FROM marzban_panel p WHERE BINARY p.name_panel=BINARY i.Service_location AND COALESCE(p.status_extend,'') <> 'off_extend')";
    $params=array_merge([(string)$uid],$names);
    $stmt=$pdo->prepare("SELECT COUNT(*) FROM invoice i WHERE $where");
    $stmt->execute($params);
    $count=(int)$stmt->fetchColumn();
    $page=1;
    $rows=[];
    $back=nuroCommerceFooter('backuser',$lang);
    $title='<b>🔄 '.nrrHtml(nrrPlain($lang['textbot']['extend'])).'</b>';
    if (!$count) {
        $body=$title."\n\n".n5('اشتراک قابل تمدید ندارید. اشتراک‌های آزمایشی فقط در «اشتراک‌های من» نمایش داده می‌شوند.','No renewable subscriptions. Trials are listed under My subscriptions.','Нет подписок для продления. Пробные доступны в разделе «Мои подписки».','没有可续费的订阅。试用订阅可在「我的订阅」中查看。');
        $rows[]=[nrrButton($lang['textbot']['sell'],'r14_buy','','success'),nrrButton($lang['textbot']['purchasedServices'],'r14_list')];
        $rows[]=$back;
        return [$body,nrrMarkup($rows),1];
    }
    $max=(int)ceil($count/6);
    $page=match($action) { 'next_page_extends'=>$current+1, 'previous_page_extends'=>$current-1, default=>1 };
    $page=max(1,min($page,$max));
    $offset=($page-1)*6;
    $exp="CASE WHEN JSON_VALID(i.notifctions) THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(i.notifctions,'$.nrExpire')) AS UNSIGNED) END";
    $stmt=$pdo->prepare("SELECT i.id_invoice,i.username,i.note,i.Service_location,i.Status,$exp AS deadline FROM invoice i WHERE $where
        ORDER BY CASE WHEN ($exp) BETWEEN UNIX_TIMESTAMP() AND UNIX_TIMESTAMP()+259200 THEN 0
            WHEN i.Status IN ('end_of_time','end_of_volume') THEN 1 WHEN ($exp)>UNIX_TIMESTAMP() THEN 2 ELSE 3 END,
        deadline ASC,i.time_sell DESC,i.id_invoice DESC LIMIT 6 OFFSET $offset");
    $stmt->execute($params);
    while ($r=$stmt->fetch(PDO::FETCH_ASSOC)) {
        $label=n5Flag($r['Service_location']).' '.(string)$r['username'];
        if ($notes && !empty($r['note'])) $label.=' | '.$r['note'];
        $label.=' — '.nrrStatusLabel((string)$r['Status'],$lang);
        if(($r['deadline']??0)>time() && !in_array($r['Status'],['end_of_time','end_of_volume'])) $label.=' · '.ceil(($r['deadline']-time())/86400).n5(' روز',' d',' дн.',' 天');
        $cb='extend_'.$r['id_invoice'];
        if (strlen($cb)>64) continue;
        $soon=($r['deadline']??0)>time() && $r['deadline']<=time()+259200;
        $style=in_array($r['Status'],['end_of_time','end_of_volume'])?'danger':($soon?'primary':'');
        $rows[]=[nrrButton($label,$cb,'6030657343744644592',$style)];
    }
    $nav=[];
    if ($page>1) $back=nuroCommerceFooter('previous_page_extends',$lang);
    if ($page<$max) $nav[]=nrrButton($lang['users']['page']['next'],'next_page_extends');
    if ($nav) $rows[]=$nav;
    if (!$rows) $rows[]=[nrrButton($lang['textbot']['sell'],'buy','5920332557466997677','success')];
    $rows[]=$back;
    return [$title."\n\n".$lang['users']['extend']['selectOrderDirect']."\n$page / $max · $count",nrrMarkup($rows),$page];
}
function nrrDetails(array $invoice,array $live,array $lang): string {
    $labels=$lang['users']['status'];
    $expire=$live['expire']??null;
    $limit=$live['data_limit']??null;
    $used=$live['used_traffic']??null;
    $unknown=nrrPlain($labels['unknown']);
    $time=$unknown;
    if (array_key_exists('expire',$live)) {
        if (is_numeric($expire) && $expire>0) $time=(string)max(0,(int)ceil(((float)$expire-time())/86400)).$labels['day'];
        elseif ($expire===null || $expire===0 || $expire==='0') $time=$labels['unlimited'];
    }
    $volume=$unknown;
    if (array_key_exists('data_limit',$live)) {
        if ($limit===null || $limit===0 || $limit==='0') $volume=$labels['unlimited'];
        elseif (is_numeric($limit) && is_numeric($used)) $volume=formatBytes(max(0,(float)$limit-(float)$used));
    }
    return '<b>'.n5Flag($invoice['Service_location']).' '.nrrHtml(nrrPlain($lang['textbot']['extend']))."</b>\n\n".
        nrrHtml($labels['username']).' <code>'.nrrHtml($invoice['username'])."</code>\n".
        nrrHtml($labels['stateus']).' '.nrrHtml(nrrStatusLabel((string)($live['status']??''),$lang))."\n".
        nrrHtml($labels['daysleft']).' '.nrrHtml($time)."\n".
        nrrHtml($labels['remainingVolume']).' '.nrrHtml($volume)."\n\n";
}
function nrrIssue(PDO $pdo,$uid,string $mode,string $invoice,array $snapshot): ?string {
    $q=$pdo->prepare('SELECT Processing_value FROM user WHERE id=?');
    $q->execute([(string)$uid]);
    $raw=$q->fetchColumn();
    $data=json_decode((string)$raw,true);
    if (!is_array($data) || (string)($data['id_invoice']??'')!==$invoice || empty($data['code_product'])) return null;
    if((string)$data['code_product']!==$snapshot['plan']) return null;
    $data['nrQuote']=$snapshot;
    $token=bin2hex(random_bytes(12));
    $data['nrr_token']=$token; $data['nrr_mode']=$mode;
    $data['nrr_until']=time()+1800;
    $q=$pdo->prepare('UPDATE user SET Processing_value=? WHERE id=? AND BINARY Processing_value=BINARY ?');
    $q->execute([json_encode($data,JSON_THROW_ON_ERROR),(string)$uid,(string)$raw]);
    if ($q->rowCount()!==1) return null;
    if (function_exists('clearSelectCache')) clearSelectCache('user');
    return $token;
}
function nrrTake(PDO $pdo,$uid,string $token,string $mode): ?array {
    if (!preg_match('/^[a-f0-9]{24}$/D',$token)) return null;
    $q=$pdo->prepare('SELECT Processing_value FROM user WHERE id=?');
    $q->execute([(string)$uid]);
    $raw=$q->fetchColumn();
    $data=json_decode((string)$raw,true);
    if (!is_array($data) || !is_string($data['nrr_token']??null) || !hash_equals($data['nrr_token'],$token)
        || ($data['nrr_mode']??null)!==$mode || (int)($data['nrr_until']??0)<time()) return null;
    unset($data['nrr_token'],$data['nrr_mode'],$data['nrr_until']);
    $q=$pdo->prepare('UPDATE user SET Processing_value=? WHERE id=? AND BINARY Processing_value=BINARY ?');
    $q->execute([json_encode($data,JSON_THROW_ON_ERROR),(string)$uid,(string)$raw]);
    if ($q->rowCount()!==1) return null;
    if (function_exists('clearSelectCache')) clearSelectCache('user');
    return $data;
}
function nrrCancel(PDO $pdo,$uid): void {
    $q=$pdo->prepare('SELECT Processing_value FROM user WHERE id=?');
    $q->execute([(string)$uid]);
    $raw=$q->fetchColumn();
    $data=json_decode((string)$raw,true);
    if (!is_array($data) || !isset($data['nrr_token'])) return;
    unset($data['nrr_token'],$data['nrr_mode'],$data['nrr_until']);
    $q=$pdo->prepare('UPDATE user SET Processing_value=? WHERE id=? AND BINARY Processing_value=BINARY ?');
    $q->execute([json_encode($data,JSON_THROW_ON_ERROR),(string)$uid,(string)$raw]);
    if (function_exists('clearSelectCache')) clearSelectCache('user');
}
function nrrReport(PDO $pdo): array {
    $stmt=$pdo->query("SELECT status, COUNT(*) AS cnt, COALESCE(SUM(CASE WHEN status='paid' AND price REGEXP '^[0-9]+([.][0-9]+)?$' THEN CAST(price AS DECIMAL(20,2)) ELSE 0 END),0) AS gross FROM service_other WHERE type IN ('extend_user','extends_not_user') GROUP BY status");
    $counts=[]; $gross=0.0;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $counts[$r['status']]=(int)$r['cnt'];
        if ($r['status']==='paid') $gross=(float)$r['gross'];
    }
    $paid=$counts['paid']??0; $failed=$counts['failed']??0; $unpaid=$counts['unpaid']??0;
    $other=array_sum($counts)-$paid-$failed-$unpaid;
    $body="<b>گزارش تمدید سرویس</b>\n\nتمام سوابق ثبت‌شده\n".
        'موفق: '.number_format($paid)."\nناموفق: ".number_format($failed)."\nپرداخت‌نشده: ".number_format($unpaid).
        "\nسایر وضعیت‌ها: ".number_format($other)."\n\nمبلغ اسمی تمدیدهای موفق: ".number_format($gross,0).' تومان'.
        "\nاین مبلغ قبل از تطبیق تخفیف، بازگشت وجه و تسویه است؛ درآمد خالص نیست.";
    return [$body,nrrMarkup([
        [nrrButton('به‌روزرسانی','nrr1_report','5769248574499983619')],
        [nrrButton('بازگشت به آمار','stat_all_bot','5960671702059848143')]
    ])];
}

// Nuro renewal v2. Amounts are integer toman. Cashback reduces the invoice once.
function nrPrice($base,array $u,$coupon=0): array {
    $rate=$u['agent']==='f' ? config_get('shop','chashbackextend')
        : (json_decode((string)config_get('shop','chashbackextend_agent'),true)[$u['agent']]??0);
    $net=static fn($v,$pct)=>(int)round($v*(100-min(100,max(0,(float)$pct)))/100);
    if(!is_numeric($base)||$base<0||$base>2147483647) throw new DomainException('renew price');
    $base=(int)round($base);
    $d=$net($net($base,$coupon),$u['pricediscount']??0);
    $total=$net($d,$rate);
    return ['base'=>$base,'discount'=>$base-$d,'cash'=>$d-$total,'total'=>$total,
        'due'=>$u['agent']==='n2'?0:max(0,$total-max(0,(int)$u['Balance']))];
}
function nrPreview($live,$panel,$plan,$now): string {
    $e=$live['expire']??0;
    $m=extendMethodKey($panel['Methodextend']);
    if($m==='smartRenew') $m=$e>0 && $e<$now?'resetVolumeTime':'addTimeConvertVolume';
    $add=in_array($m,['addTimeConvertVolume','addTimeVolumeNextMonth','resetVolumeAddTime'],true);
    $days=(int)$plan['Service_time'];
    $gb=(float)$plan['Volume_constraint'];
    $until=$days?jdate('Y/m/d H:i',($add?max($now,(int)$e):$now)+86400*$days):n5('نامحدود','Unlimited','Без ограничений','不限');
    $bytes=$gb*1073741824;
    $rest=($live['data_limit']??0)-($live['used_traffic']??0);
    if($m==='addTimeConvertVolume') $bytes+=max(0,$rest);
    if(in_array($m,['resetTimeAddVolume','addTimeVolumeNextMonth'],true)) $bytes+= $rest;
    $vol=$gb?formatBytes(max(0,$bytes)):n5('نامحدود','Unlimited','Без ограничений','不限');
    if($gb && $m!=='resetVolumeTime' && $m!=='resetVolumeAddTime' && (!array_key_exists('data_limit',$live)||!isset($live['used_traffic']))) $vol=n5('نامشخص','Unknown','Неизвестно','未知');
    if($days && $add && !array_key_exists('expire',$live)) $until=n5('نامشخص','Unknown','Неизвестно','未知');
    return "".n5("حجم پس از تمدید","Data after renewal","Трафик после продления","续费后流量")." ≈ $vol\n".n5("پایان سرویس","Expires","Окончание","到期时间")." ≈ $until";
}
function nrQuote($invoice,$panel,$plan,$user,$percent,$code,$mode) {
    global $pdo,$ManagePanel,$textbotlang,$from_id;
    $live=$ManagePanel->DataUser($invoice['Service_location'],$invoice['username']);
    if(nrQuery("SELECT id FROM service_other WHERE id_user=? AND username=? AND type='extend_user' AND status IN ('processing','review') LIMIT 1",$from_id,$invoice['username'])->fetchColumn()){
        sendmessage($from_id,'تمدید قبلی در حال بررسی است. دوباره پرداخت نکنید.',null,'HTML');return null;
    }
    if(empty($live['status'])||in_array($live['status'],['Unsuccessful','on_hold'])) {
        sendmessage($from_id,n5('اطلاعات سرویس در دسترس نیست. دوباره تلاش کنید.','Service unavailable. Try again.','Сервис недоступен. Повторите попытку.','服务暂不可用，请重试。'),null,'HTML'); return null;
    }
    $bill=nrPrice($plan['price_product'],$user,$percent);
    $snapshot=nrSnapshot($plan,$panel,$bill,$code);
    $token=nrrIssue($pdo,$from_id,$mode,(string)$invoice['id_invoice'],$snapshot);
    if(!$token){sendmessage($from_id,n5('تعرفه تغییر کرد. دوباره انتخاب کنید.','Price changed. Choose again.','Цена изменилась. Выберите снова.','价格已变更，请重新选择。'),null,'HTML');return null;}
    if(!empty($panel['type']) && stripos($panel['type'],'mirza')!==false) $panel['remote']=true;
    $label=$bill['due']?n5('💳 ادامهٔ پرداخت','💳 Continue payment','💳 Продолжить оплату','💳 继续付款'):n5('✅ تأیید تمدید','✅ Confirm renewal','✅ Подтвердить продление','✅ 确认续费');
    $body=nrrDetails($invoice,$live,$textbotlang).'<b>'.nrrHtml(n5Plan($plan,$invoice['Service_location'],true))."</b>\n".
        ((float)$plan['Volume_constraint']?$plan['Volume_constraint'].n5(' گیگ',' GB',' ГБ',' GB'):n5('حجم نامحدود','Unlimited data','Безлимит','流量不限')).' · '.
        ((int)$plan['Service_time']?$plan['Service_time'].n5(' روز',' days',' дн.',' 天'):n5('زمان نامحدود','No expiry','Бессрочно','永久'))."\n".
        (!empty($panel['remote'])?n5('زمان و حجم نهایی را پنل بالادستی تعیین می‌کند.','The provider sets the final limits.','Лимиты определяет провайдер.','最终限制由服务商确定。'):nrPreview($live,$panel,$plan,time()))."\n\n<b>".n5("صورتحساب · تومان","Summary · toman","Итого · томан","账单 · 托曼")."</b>\n";
    $body .= n5('قیمت پایه: ','Base price: ','Базовая цена: ','原价：') . number_format($bill['base']) . "\n";
    if ($bill['discount'] > 0) $body .= n5('🏷️ تخفیف: ','🏷️ Discount: ','🏷️ Скидка: ','🏷️ 优惠：') . number_format($bill['discount']) . "\n";
    if ($bill['cash'] > 0) $body .= n5('🎁 اعتبار فوری: ','🎁 Instant credit: ','🎁 Бонус: ','🎁 即时抵扣：') . number_format($bill['cash']) . "\n";
    $body .= n5('💳 <b>مبلغ نهایی: ','💳 <b>Total: ','💳 <b>Итого: ','💳 <b>总计：') . number_format($bill['total']) . "</b>\n";
    $body .= n5('👛 موجودی: ','👛 Balance: ','👛 Баланс: ','👛 余额：') . number_format($user['Balance']);
    if ($bill['due'] > 0) $body .= "\n".n5("مبلغ قابل پرداخت","Amount due","К оплате","应付").": " . number_format($bill['due']);
    if(!empty($plan['note'])) $body.="\n".nrrHtml(nuroShopDisplay($plan['note'],nuroUiLanguage()));
    return [$token,$body,$label];
}
function nrSnapshot($p,$panel,$bill,$code) {
    return ['bill'=>$bill,'coupon'=>$code,'plan'=>(string)$p['code_product'],'days'=>(string)$p['Service_time'],
        'gb'=>(string)$p['Volume_constraint'],'method'=>$panel['Methodextend']];
}
function nrQuery($sql,...$params) {
    global $pdo;
    $q=$pdo->prepare($sql);
    if(!$q->execute($params)) throw new RuntimeException('renew query');
    return $q;
}
function nrOrder($uid,$inv,$plan,$live,$bill,$coupon,$pct,$panel) {
    global $pdo;
    $params=['nr'=>2,'invoice'=>$inv['id_invoice'],'code_product'=>$plan['code_product'],
        'volumebuy'=>$plan['Volume_constraint'],'Service_time'=>$plan['Service_time'],
        'oldvolume'=>$live['data_limit']??null,'oldtime'=>$live['expire']??null,
        'id_order'=>bin2hex(random_bytes(8)),'coupon'=>$coupon,'pct'=>$pct,'bill'=>$bill,
        'panelType'=>$panel['type'],'method'=>$panel['Methodextend'],'location'=>$inv['Service_location']];
    $json=json_encode($params,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
    if(strlen($json)>1000) throw new LengthException('renew order');
    nrQuery("INSERT INTO service_other (id_user,username,value,type,time,price,status,output,payable_amount)
        VALUES (?,?,?,'extend_user',?,?,?,'',?)",$uid,$inv['username'],$json,date('Y/m/d H:i:s'),$bill['total'],$bill['due']?'unpaid':'ready',$bill['due']);
    return $pdo->lastInsertId();
}
function nrConsume($d,$uid,$panel,$agent) {
    if($d['coupon']===null) return true;
    $c=$d['coupon'];
    $r=nrQuery("SELECT * FROM discountsell WHERE codeDiscount=? FOR UPDATE",$c)->fetch(PDO::FETCH_ASSOC);
    if(!$r || ($r['usefirst']??'0')==='1' || (float)$r['price']!==(float)$d['pct'] || ($r['time'] && time()>=(int)$r['time'])
        || !in_array($r['agent'],[$agent,'allusers']) || !in_array($r['type'],['extend','all'])
        || !in_array($r['code_product'],[$d['code_product'],'all',$d['code_product']==='custom_volume'?'customvolume':$d['code_product']])
        || !in_array($r['code_panel'],[$panel['code_panel'],'/all'])
        || nrQuery('SELECT COUNT(*) FROM giftcodeconsumed WHERE id_user=? AND code=?',$uid,$c)->fetchColumn()>=(int)$r['useuser']) return false;
    return consumeDiscountCode($c,$uid);
}
function nrFinish($id,$success,$reason='manual') {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $o=nrQuery('SELECT * FROM service_other WHERE id=? FOR UPDATE',$id)->fetch(PDO::FETCH_ASSOC);
        $d=json_decode($o['value']??'',true);
        if(($d['nr']??0)!==2 || !in_array($o['status'],['processing','review'],true)) throw new RuntimeException('not pending');
        $uid=$o['id_user'];
        if(!$success) {
            addBalance($uid,$o['price'],['source'=>'service_extend_failure_refund','reference'=>$id,'event_key'=>'nr:refund:'.$id]);
            if($d['coupon']!==null) releaseDiscountCode($d['coupon'],$uid);
        } else {
            nrQuery("UPDATE invoice SET Status='active',uuid=NULL,notifctions=?,user_info=CASE WHEN ?='WGDashboard' THEN user_info ELSE NULL END WHERE id_invoice=? AND id_user=?",
                '{"volume":false,"time":false}',$d['panelType']??'',$d['invoice'],$uid);
        }
        nrQuery('UPDATE service_other SET status=?,output=? WHERE id=?',$success?'paid':'failed',json_encode(['status'=>$success,'reason'=>$reason]),$id);
        $pdo->commit();
    } catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    clearSelectCache('invoice');clearSelectCache('service_other');
    if($success && $o['price']>0 && function_exists('nw72RenewBonus')) nw72RenewBonus($pdo,(string)$uid,(string)$id);
}
// Commit the local debit and coupon before external I/O. Never repeat an ambiguous panel call.
function nrSettle($id,$uid,$payment=null) {
    global $pdo,$ManagePanel,$textbotlang,$keyboard;
    $paid=(int)($payment['price']??0);
    $pdo->beginTransaction();
    try {
        $o=nrQuery('SELECT * FROM service_other WHERE id=? FOR UPDATE',$id)->fetch(PDO::FETCH_ASSOC);
        $d=json_decode($o['value']??'',true);
        if(($d['nr']??0)!==2 || $o['id_user']!=$uid || $o['type']!=='extend_user'
            || ($payment && $o['id_payment']!=$payment['id_order'])) throw new RuntimeException('renew mismatch');
        if($o['status']!==($payment?'unpaid':'ready')) {$pdo->rollBack();return;}
        $price=(int)$o['price'];
        if($price<0 || $paid<0 || $price!==$d['bill']['total']) throw new RuntimeException('invalid renewal amount');
        $inv=nrQuery('SELECT * FROM invoice WHERE id_invoice=? AND id_user=? FOR UPDATE',$d['invoice'],$uid)->fetch(PDO::FETCH_ASSOC);
        $u=nrQuery('SELECT * FROM user WHERE id=? FOR UPDATE',$uid)->fetch(PDO::FETCH_ASSOC);
        $panel=nrQuery('SELECT * FROM marzban_panel WHERE name_panel=?',$d['location'])->fetch(PDO::FETCH_ASSOC);
        $plan=$d['code_product']==='custom_volume'?['name_product'=>$inv['name_product']??'','Volume_constraint'=>$d['volumebuy'],'Service_time'=>$d['Service_time']]:
            nrQuery("SELECT * FROM product WHERE code_product=? AND agent=? AND (Location=? OR Location='/all') AND one_buy_status='0'",$d['code_product'],$u['agent'],$d['location'])->fetch(PDO::FETCH_ASSOC);
        $busy=nrQuery("SELECT id FROM service_other WHERE id_user=? AND username=? AND type='extend_user' AND status IN ('processing','review') AND id<>? LIMIT 1",$uid,$o['username'],$id)->fetchColumn();
        $ok=!$busy && $panel && $plan && nuroPurchasePlanVisible($plan, $d['location']) && nrrEligible($inv,$uid,$textbotlang) && $inv['username']===$o['username']
            && $inv['Service_location']===$d['location'] && $panel['status_extend']!=='off_extend'
            && $panel['type']===$d['panelType'] && $panel['Methodextend']===$d['method'] && ($d['code_product']==='custom_volume' || (int) round((float) $plan['price_product'])===(int) $d['bill']['base'])
            && $plan['Volume_constraint']==$d['volumebuy'] && $plan['Service_time']==$d['Service_time']
            && $paid===(int)$o['payable_amount'] && $paid<=$price;
        $pdo->exec('SAVEPOINT nr_start');
        if(!$ok || !nrConsume($d,$uid,$panel,$u['agent']) ||
            !deductBalance($uid,$price-$paid,['source'=>'service_extend_time','event_key'=>'nr:debit:'.$id,'reference'=>$id])) {
            $pdo->exec('ROLLBACK TO SAVEPOINT nr_start');
            if($paid>0) addBalance($uid,$paid,['source'=>'renew_unavailable','reference'=>$id,'event_key'=>'nr:unused:'.$id]);
            nrQuery("UPDATE service_other SET status='failed' WHERE id=?",$id);
            $pdo->commit();
            sendmessage($uid,'شرایط تمدید تغییر کرد. '.($paid?'پرداخت به کیف پول برگشت.':'دوباره انتخاب کنید.'),$keyboard,'HTML');return;
        }
        nrQuery("UPDATE service_other SET status='processing',output=? WHERE id=?",json_encode(['started'=>time()]),$id);
        $pdo->commit();
    } catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    try {
        $r=$ManagePanel->extend($d['method'],$d['volumebuy'],$d['Service_time'],$o['username'],$d['code_product'],$panel['code_panel'],true);
    } catch(Throwable $e){$r=null;}
    if(!in_array($r['status']??null,[true,'successful'],true)) {
        if(($r['nrRejected']??false)===true) {
            nrFinish($id,false,'preflight');
            $msg='تمدید انجام نشد. مبلغ به کیف پول برگشت.';
        } else {
            nrQuery("UPDATE service_other SET status='review' WHERE id=? AND status='processing'",$id);
            error_log('NURO renewal review #'.$id);
            $topic=config_all('setting');
            if(!empty($topic['Channel_Report'])) telegram('sendmessage',['chat_id'=>$topic['Channel_Report'],'message_thread_id'=>config_get('topic','errorreport'),'text'=>'تمدید نیازمند تطبیق با پنل #'.$id]);
            $msg='پاسخ قطعی پنل دریافت نشد. تا بررسی پشتیبانی دوباره پرداخت نکنید.';
        }
        sendmessage($uid,$msg."\nپیگیری #".$id,$keyboard,'HTML');return;
    }
    nrFinish($id,true,'panel');
    $settings=config_all('setting');
    if(!empty($settings['scorestatus']) && (int)$settings['scorestatus']===1 && !in_array($uid,select('admin','id_admin',null,null,'FETCH_COLUMN')))
        nrQuery('UPDATE user SET score=score+2 WHERE id=?',$uid);
    $msg="✅ <b>تمدید موفق</b>\n".nrrHtml($o['username']).' · '.nrrHtml($plan['name_product'])."\n".number_format($price)." تومان · پیگیری #".$id;
    sendmessage($uid,$msg,nrrMarkup([[nrrButton('جزئیات سرویس','product_'.$d['invoice'])],[nrrButton('سرویس‌های من','backorder')]]),'HTML');
    if(!empty($settings['Channel_Report'])) telegram('sendmessage',['chat_id'=>$settings['Channel_Report'],'message_thread_id'=>config_get('topic','otherservice'),'text'=>$msg."\nکاربر ".nrrHtml($uid),'parse_mode'=>'HTML']);
}
