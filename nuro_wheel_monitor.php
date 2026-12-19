<?php
// Diagnostic data only. Award amounts and idempotency remain in the existing worker.
function nw7f2IsAdmin(PDO $pdo,string $id): bool {
    return preg_match('/^[1-9][0-9]{0,19}$/D',$id)===1 &&
        nw7fQuery($pdo,"SELECT 1 FROM admin WHERE id_admin=? AND `rule`='administrator' LIMIT 1",[$id])->fetchColumn()!==false;
}
function nw7f2Record(PDO $pdo,string $key,string $code): void {
    if ($pdo->inTransaction() || !in_array($code,['busy','error','done'],true)) return;
    try {
        if (nw7fQuery($pdo,'SELECT event_key FROM nuro_wheel_bonus_queue WHERE event_key=?',[$key])->fetchColumn()===false) return;
        nw7fQuery($pdo,'INSERT INTO nuro_wheel_monitor_event(event_key,result_code,recorded_at) VALUES (?,?,CURRENT_TIMESTAMP) ON DUPLICATE KEY UPDATE result_code=?,recorded_at=CURRENT_TIMESTAMP',[$key,$code,$code]);
    } catch (Throwable $e) { error_log('NURO wheel diagnostics unavailable'); }
}
function nw7f2Check(PDO $pdo): void {
    nw7fQuery($pdo,'SELECT slot_id,last_start,last_finish,worker_state,alert_user FROM nuro_wheel_monitor WHERE slot_id=1');
    nw7fQuery($pdo,'SELECT event_key,result_code,recorded_at FROM nuro_wheel_monitor_event LIMIT 0');
    nw7fQuery($pdo,'UPDATE nuro_wheel_monitor SET worker_state=worker_state WHERE 1=0');
    nw7fQuery($pdo,"INSERT INTO nuro_wheel_monitor_event(event_key,result_code,recorded_at) SELECT 'test','error',CURRENT_TIMESTAMP FROM DUAL WHERE 1=0");
}
function nw7f2Health(PDO $pdo): array {
    $q=nw7fQuery($pdo,"SELECT m.*,TIMESTAMPDIFF(SECOND,last_finish,CURRENT_TIMESTAMP) AS seconds_since_finish FROM nuro_wheel_monitor m WHERE slot_id=1");
    $m=$q->fetch(PDO::FETCH_ASSOC);
    if (!$m) throw new RuntimeException('worker state unavailable');
    return $m;
}
function nw7f2Begin(PDO $pdo): void {
    nw7fQuery($pdo,"UPDATE nuro_wheel_monitor SET last_start=CURRENT_TIMESTAMP,worker_state='running' WHERE slot_id=1");
}
function nw7f2Finish(PDO $pdo,?array $result): void {
    if ($result===null) {
        nw7fQuery($pdo,"UPDATE nuro_wheel_monitor SET last_finish=CURRENT_TIMESTAMP,worker_state='error' WHERE slot_id=1");
    } else {
        nw7fQuery($pdo,"UPDATE nuro_wheel_monitor SET last_finish=CURRENT_TIMESTAMP,last_success=CURRENT_TIMESTAMP,worker_state='ok',batch_done=?,batch_pending=? WHERE slot_id=1",[(int)$result['done'],(int)$result['pending']]);
    }
}
function nw7f2AlertText(PDO $pdo): ?string {
    $m=nw7f2Health($pdo); $s=nw7fStatus($pdo);
    if ($m['worker_state']!=='error' && (int)$s['delayed']===0) return null;
    return "❗ <b>هشدار سامانه گردونه نوروتونل</b>\nرویدادهای بیش از ۱۰ دقیقه در صف: ".(int)$s['delayed']."\nوضعیت آخرین پردازش: ".($m['worker_state']==='error'?'خطا':'پایان‌یافته')."\nاز مدیریت گردونه، بخش نظارت را بررسی کنید.";
}
function nw7f2Alert(PDO $pdo,callable $sender): void {
    try {
        $m=nw7f2Health($pdo); $target=(string)($m['alert_user']??'');
        if (!nw7f2IsAdmin($pdo,$target)) return;
        $body=nw7f2AlertText($pdo);
        if ($body===null) return;
        // Reserve before HTTP; no duplicate notification burst on network failures.
        $q=nw7fQuery($pdo,"UPDATE nuro_wheel_monitor SET alert_attempt=CURRENT_TIMESTAMP WHERE slot_id=1 AND alert_user=? AND (alert_attempt IS NULL OR alert_attempt<=TIMESTAMPADD(MINUTE,-30,CURRENT_TIMESTAMP))",[$target]);
        if ($q->rowCount()!==1 || !nw7f2IsAdmin($pdo,$target)) return;
        if ($sender($target,$body)===true) nw7fQuery($pdo,'UPDATE nuro_wheel_monitor SET alert_success=CURRENT_TIMESTAMP WHERE slot_id=1 AND alert_user=?',[$target]);
    } catch (Throwable $e) { error_log('NURO wheel alert unavailable'); }
}
function nw7f2SetAlert(PDO $pdo,string $id,bool $enabled): void {
    if (!nw7f2IsAdmin($pdo,$id)) throw new DomainException('admin required');
    if ($enabled) nw7fQuery($pdo,'UPDATE nuro_wheel_monitor SET alert_user=? WHERE slot_id=1',[$id]);
    else nw7fQuery($pdo,'UPDATE nuro_wheel_monitor SET alert_user=NULL WHERE slot_id=1');
}
function nw7f2Key(string $key): bool {
    return preg_match('/^(buy:[a-f0-9]{8,15}|renew:[0-9]{1,32}|referral:[0-9]{1,32})$/D',$key)===1;
}
function nw7f2Event(PDO $pdo,string $key): ?array {
    if (!nw7f2Key($key)) return null;
    $q=nw7fQuery($pdo,'SELECT q.*,d.result_code,d.recorded_at,c.delta AS awarded FROM nuro_wheel_bonus_queue q LEFT JOIN nuro_wheel_monitor_event d ON d.event_key=q.event_key LEFT JOIN nuro_wheel_chance c ON c.event_key=q.event_key WHERE q.event_key=?',[$key]);
    return $q->fetch(PDO::FETCH_ASSOC)?:null;
}
function nw7f2Retry(PDO $pdo,string $id,string $key): string {
    if (!nw7f2IsAdmin($pdo,$id)) throw new DomainException('admin required');
    $r=nw7f2Event($pdo,$key);
    if (!$r) return 'رویداد یافت نشد.';
    if ($r['done_at']!==null) return 'این رویداد قبلاً پردازش شده است.';
    $q=nw7fQuery($pdo,'UPDATE nuro_wheel_bonus_queue SET attempts=LEAST(attempts+1,4294967295),next_attempt=TIMESTAMPADD(SECOND,60,CURRENT_TIMESTAMP) WHERE event_key=? AND done_at IS NULL AND next_attempt<=CURRENT_TIMESTAMP',[$key]);
    if ($q->rowCount()!==1) return 'در حال پردازش یا در فاصله انتظار؛ کمی بعد تلاش کنید.';
    $ok=nw7fProcess($pdo,$key,(string)$r['user_id']);
    return $ok?'پردازش پایان یافت.':'رویداد همچنان در صف بازیابی باقی ماند.';
}
function nw7f2Btn(string $label,string $cb,string $icon=''): array {
    if (strlen($cb)>64) throw new InvalidArgumentException('callback too long');
    $b=['text'=>$label,'callback_data'=>$cb];
    if ($icon!=='') $b['icon_custom_emoji_id']=$icon;
    return $b;
}
function nw7f2Markup(array $rows): string {
    return json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
}
function nw7f2H($s): string {return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function nw7f2Home(PDO $pdo,string $id,string $notice=''): array {
    $m=nw7f2Health($pdo); $s=nw7fStatus($pdo);
    $health=$m['last_finish']===null?'هنوز بررسی نشده':((int)$m['seconds_since_finish']>180?'آخرین اجرا قدیمی است':($m['worker_state']==='error'?'خطای پردازش':($m['worker_state']==='running'?'در حال اجرا':'فعال')));
    $alert=$m['alert_user']===null?'خاموش':((string)$m['alert_user']===$id?'فعال برای شما':'فعال برای مدیر دیگر');
    $body="📊 <b>مرکز نظارت گردونه</b>\nوضعیت پردازشگر: <b>$health</b>\nآخرین پایان: ".nw7f2H($m['last_finish']??'—')."\nدر صف: ".(int)$s['pending']." | تکمیل‌شده: ".(int)$s['done']."\nبیش از ۱۰ دقیقه: ".(int)$s['delayed']."\nآخرین نوبت: ".(int)$m['batch_done']." تکمیل | ".(int)$m['batch_pending']." باقی‌مانده\nهشدار مدیریت: $alert";
    if ($notice!=='') $body.="\n\n".nw7f2H($notice);
    $rows=[[nw7f2Btn('در انتظار','nw7f2_l_p_0','5431513546301128371'),nw7f2Btn('دارای تأخیر','nw7f2_l_d_0','5891211339170326418')],
      [nw7f2Btn('تکمیل‌شده','nw7f2_l_c_0','5774022692642492953'),nw7f2Btn('خطاهای ثبت‌شده','nw7f2_l_e_0','5962952497197748583')],
      [nw7f2Btn('تلاش مجدد صف','nw7f2_bulk','5429363197909942892'),nw7f2Btn('به‌روزرسانی','nw7f2_home','5769248574499983619')],
      [nw7f2Btn('تنظیم هشدار','nw7f2_alert','6039486778597970865')],
      wheelAdminNavigation('wheelsettings')];
    return [$body,nw7f2Markup($rows)];
}
function nw7f2List(PDO $pdo,string $filter,int $page): array {
    $filters=['p'=>['در انتظار','q.done_at IS NULL'],'d'=>['دارای تأخیر','q.done_at IS NULL AND q.created_at<TIMESTAMPADD(MINUTE,-10,CURRENT_TIMESTAMP)'],'c'=>['تکمیل‌شده','q.done_at IS NOT NULL'],'e'=>['خطاهای باز','q.done_at IS NULL AND d.result_code IN (\'busy\',\'error\')']];
    if (!isset($filters[$filter])) throw new InvalidArgumentException('invalid filter');
    [$label,$where]=$filters[$filter]; $page=max(0,min(100000,$page)); $offset=$page*6;
    $list=nw7fQuery($pdo,"SELECT q.event_key,q.user_id,q.quantity FROM nuro_wheel_bonus_queue q LEFT JOIN nuro_wheel_monitor_event d ON d.event_key=q.event_key WHERE $where ORDER BY q.created_at DESC,q.event_key LIMIT 7 OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC);
    $rows=[]; foreach(array_slice($list,0,6) as $r) {
        if (!nw7f2Key($r['event_key'])) continue;
        $kind=['buy'=>'خرید','renew'=>'تمدید','referral'=>'معرفی'][explode(':',$r['event_key'])[0]];
        $rows[]=[nw7f2Btn($kind.' | '.$r['user_id'].' | '.$r['quantity'].' شانس','nw7f2_v_'.$r['event_key'].'~'.$filter.'~'.$page,'6034969813032374911')];
    }
    $nav=[]; if ($page) $nav[]=nw7f2Btn('صفحه قبل','nw7f2_l_'.$filter.'_'.($page-1),'5960671702059848143');
    if (count($list)>6) $nav[]=nw7f2Btn('صفحه بعد','nw7f2_l_'.$filter.'_'.($page+1),'5895383238473421210');
    if ($nav) $rows[]=$nav;
    $rows[]=wheelAdminNavigation('nw7f2_home');
    return ["📄 <b>$label</b> | صفحه ".($page+1)."\n".($list?'رویداد موردنظر را باز کنید.':'رویدادی در این صفحه نیست.'),nw7f2Markup($rows)];
}
function nw7f2Detail(PDO $pdo,string $key,string $notice='',string $filter='p',int $page=0): array {
    $context='~'.$filter.'~'.$page;
    $r=nw7f2Event($pdo,$key); $rows=[];
    if (!$r) $body='رویداد یافت نشد.';
    else {
        $result=['busy'=>'قفل کاربر مشغول است','error'=>'خطای پردازش','done'=>'پردازش پایان یافته'][$r['result_code']??'']??'هنوز ثبت نشده';
        $body="📄 <b>جزئیات رویداد شانس</b>\nشناسه: <code>".nw7f2H($key)."</code>\nکاربر: <code>".nw7f2H($r['user_id'])."</code>\nشانس درخواستی: ".(int)$r['quantity']."\nشانس ثبت‌شده: ".($r['awarded']===null?'—':(int)$r['awarded'])."\nوضعیت: ".($r['done_at']===null?'در صف':'پردازش‌شده')."\nآخرین نتیجه ثبت‌شده: $result\nتلاش‌های صف: ".(int)$r['attempts']."\nثبت: ".nw7f2H($r['created_at'])."\nتلاش بعدی: ".nw7f2H($r['next_attempt']);
        if ($r['done_at']===null) $rows[]=[nw7f2Btn('تلاش مجدد','nw7f2_r_'.$key.$context,'5429363197909942892')];
    }
    if ($notice!=='') $body.="\n\n".nw7f2H($notice);
    $rows[]=wheelAdminNavigation('nw7f2_l_'.$filter.'_'.$page);
    return [$body,nw7f2Markup($rows)];
}
function nw7f2Dispatch(PDO $pdo,string $id,string $cb): array {
    if (!nw7f2IsAdmin($pdo,$id)) throw new DomainException('admin required');
    if ($cb==='nw7f2_home') return nw7f2Home($pdo,$id);
    if (preg_match('/^nw7f2_l_([pdce])_([0-9]{1,6})$/D',$cb,$m)) return nw7f2List($pdo,$m[1],(int)$m[2]);
    if (preg_match('/^nw7f2_([vrx])_([^~]+)(?:~([pdce])~([0-9]{1,6}))?$/D',$cb,$m) && nw7f2Key($m[2])) {
        $k=$m[2]; $filter=$m[3]??'p'; $page=min(100000,(int)($m[4]??0)); $context='~'.$filter.'~'.$page;
        if ($m[1]==='v') return nw7f2Detail($pdo,$k,'',$filter,$page);
        if ($m[1]==='r') return ["<b>تأیید تلاش مجدد</b>\nفقط همان رویداد موجود بررسی می‌شود.",nw7f2Markup([[nw7f2Btn('تأیید','nw7f2_x_'.$k.$context,'5774022692642492953')],[nw7f2Btn('بازگشت','nw7f2_v_'.$k.$context,'5963223853231509569')]])];
        return nw7f2Detail($pdo,$k,nw7f2Retry($pdo,$id,$k),$filter,$page);
    }
    if ($cb==='nw7f2_bulk') return ["<b>تلاش مجدد صف</b>\nحداکثر ۵ رویداد آماده، بدون اعطای تکراری بررسی می‌شود.",nw7f2Markup([[nw7f2Btn('تأیید پردازش','nw7f2_bulk_go','5774022692642492953')],wheelAdminNavigation('nw7f2_home')])];
    if ($cb==='nw7f2_bulk_go') {
        $r=nw7fDrain($pdo,5);
        return nw7f2Home($pdo,$id,'پایان‌یافته: '.$r['done'].' | باقی‌مانده: '.$r['pending']);
    }
    if ($cb==='nw7f2_alert') return ["<b>هشدار هوشمند مدیریت</b>\nهنگام خطای پردازشگر یا تأخیر بیش از ۱۰ دقیقه، حداکثر هر ۳۰ دقیقه یک هشدار ارسال می‌شود. فقط یک مدیر گیرنده است. فعال‌سازی، گیرنده را به حساب شما تغییر می‌دهد.",nw7f2Markup([[nw7f2Btn('فعال برای من','nw7f2_alert_on','6039486778597970865'),nw7f2Btn('غیرفعال','nw7f2_alert_off','6039569594157371705')],wheelAdminNavigation('nw7f2_home')])];
    if ($cb==='nw7f2_alert_on' || $cb==='nw7f2_alert_off') {nw7f2SetAlert($pdo,$id,$cb==='nw7f2_alert_on'); return nw7f2Home($pdo,$id,'تنظیم هشدار ذخیره شد.');}
    return nw7f2Home($pdo,$id);
}
