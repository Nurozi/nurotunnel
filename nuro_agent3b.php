<?php
// NURO 0.9.0-beta.5 | Agent dashboard. No changes to the existing agent pricing engine.
function na3_query($sql, $args = []) {
    global $pdo;
    $q = $pdo->prepare($sql);
    if (!$q->execute($args)) throw new RuntimeException('Agent SQL failed');
    return $q;
}
function na3_one($sql, $args = []) { return na3_query($sql, $args)->fetch(PDO::FETCH_ASSOC) ?: null; }
function na3_h($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function na3_money($value) { return number_format((int)$value).' تومان'; }
// The public code is a stable, opaque alias; all financial operations retain the original key.
function na3_code($r) {
    $id=(string)$r['id']; $stamp=(string)$r['time'];
    for ($i=0;$i<8;$i++) {
        $old=na3_one('SELECT code FROM nuro_agent_code WHERE id=? AND stamp=?',[$id,$stamp]);
        if ($old) return 'NR-'.$old['code'];
        $code=strtoupper(bin2hex(random_bytes(4)));
        na3_query('INSERT INTO nuro_agent_code(id,stamp,code) VALUES (?,?,?) ON DUPLICATE KEY UPDATE code=code',[$id,$stamp,$code]);
    }
    $old=na3_one('SELECT code FROM nuro_agent_code WHERE id=? AND stamp=?',[$id,$stamp]);
    if ($old) return 'NR-'.$old['code'];
    throw new RuntimeException('Unable to allocate unique tracking code');
}
function na3_lookup_code($text) {
    $text=strtoupper(trim((string)$text));
    if (preg_match('/^NR-([A-F0-9]{8})$/D',$text,$m)) {
        $key=na3_one('SELECT id,stamp FROM nuro_agent_code WHERE code=?',[$m[1]]);
        if (!$key) return null;
        return [(string)$key['id'],(string)$key['stamp']];
    }
    if (preg_match('/^NR-(\d{1,20})-(\d{1,20})$/D',$text,$m)) return [$m[1],$m[2]];
    throw new DomainException('کد پیگیری را مانند NR-7A29C3F1 وارد کنید.');
}
function na3_date($t) { return ctype_digit((string)$t) && (int)$t > 0 ? date('Y/m/d H:i', (int)$t) : 'ثبت نشده'; }
function na3_status($s) { return ['waiting'=>'⏳ در انتظار بررسی','accept'=>'✅ تأیید شده','reject'=>'❌ رد شده','expired'=>'⏰ پایان همکاری','revoked'=>'❌ نمایندگی لغو شده'][$s] ?? '❓ نامشخص'; }
function na3_badge($count) {
    if($count>=100)return n5('🥇 طلایی','🥇 Gold','🥇 Золото','🥇 金牌');
    $label=$count>=30?n5('🥈 نقره‌ای','🥈 Silver','🥈 Серебро','🥈 银牌'):n5('🥉 برنزی','🥉 Bronze','🥉 Бронза','🥉 铜牌');
    return $label.' · '.n7Num($count.'/'.($count>=30?100:30));
}
function n10Level($pro){
    return $pro?n5('پیشرفته','Advanced','Продвинутый','高级'):n5('استاندارد','Standard','Стандартный','标准');
}
function na3_type($s) { return ['n'=>'نماینده عادی','n2'=>'نماینده پیشرفته','f'=>'غیرفعال'][$s] ?? 'تعیین نشده'; }
function na3_exp($s) { return ['new'=>'بدون سابقه','some'=>'کمتر از یک سال','pro'=>'بیش از یک سال'][$s] ?? '—'; }
function na3_volume($s) { return ['low'=>'کمتر از ۲۰ سرویس','mid'=>'۲۰ تا ۵۰ سرویس','high'=>'۵۱ تا ۱۰۰ سرویس','max'=>'بیش از ۱۰۰ سرویس'][$s] ?? '—'; }
function na3_btn($name, $cb) { return ['text'=>$name,'callback_data'=>$cb]; }
function na3_markup($rows) { return json_encode(['inline_keyboard'=>$rows], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR); }
function na3_home() { return [na3_btn('🏠 منوی اصلی','na3_home')]; }
function na3_nav($parent = 'na3_menu') { return [na3_btn('↩️ صفحه قبل',$parent),na3_btn('🏠 منوی اصلی','na3_home')]; }
function na3_support() { return ['text'=>'💬 چت آنلاین','url'=>'https://t.me/Nurotel']; }
function na3_show($id,$mid,$body,$rows,$hide=false) {
    $body = nuroUiDirectText((string)$body);
    $kb=na3_markup($rows);
    // No transient reply-keyboard removal message. A reply keyboard may remain available.
    if ($mid) {
        $res=Editmessagetext($id,$mid,$body,$kb,'HTML');
        if (!empty($res['ok']) || str_contains($res['description']??'', 'message is not modified')) return (int)$mid;
    }
    $res=sendmessage($id,$body,$kb,'HTML');
    return (int)($res['result']['message_id']??0);
}
function na3_current($id,$lock=false) { return na3_one('SELECT * FROM requestagent WHERE id=?'.($lock?' FOR UPDATE':''),[$id]); }
function na3_detail($r) { return na3_one('SELECT * FROM nuro_agent_detail WHERE id=? AND stamp=?',[$r['id'],$r['time']])??[]; }
function na3_card($r,$admin=false) {
    $d=na3_detail($r);
    $s="📄 <b>پرونده همکاری</b>\n".na3_status($r['status'])."\n🔎 کد پیگیری: <code>".na3_h(na3_code($r))."</code>\n📅 ثبت: ".na3_date($r['time'])."\n💰 هزینه ثبت: ".($r['price']===null?'نامشخص':na3_money($r['price']));
    if($r['status']==='waiting'&&($o=nxFind($r['id'],$r['time']))&&$o['state']==='due')$s=str_replace(na3_status('waiting'),'تأیید شده · در انتظار پرداخت · '.n10Level($o['tier']==='n2').' · '.nxMoney($o['amount']),$s);
    if (!empty($d['reviewed_at'])) $s.="\n🕓 بررسی: ".na3_date($d['reviewed_at']);
    if($r['status']==='waiting' && preg_match('/^سطح درخواستی: (استاندارد|پیشرفته)\n/u',$r['Description']??'',$level))$s.="\n".n5('سطح درخواستی','Requested level','Запрошенный уровень','申请等级').' · '.n10Level($level[1]==='پیشرفته');
    if ($r['status']==='accept') $s.="\n💼 نوع همکاری: ".na3_type($r['type']);
    if ($r['status']==='reject') {
        $s.="\n📝 دلیل رد: ".na3_h($d['reason']??'ثبت نشده');
        $s.="\n👛 بازگشت هزینه: ".(isset($d['refunded'])?na3_money($d['refunded']):'در سابقه جدید ثبت نشده');
    }
    if ($admin) { $wallet=na3_one('SELECT Balance FROM user WHERE id=?',[$r['id']]); $s.="\nموجودی کیف پول: ".($wallet?na3_money($wallet['Balance']):'نامشخص'); }
    if ($admin && !empty($d['review_by'])) $s.="\n👤 بررسی‌کننده: <code>".na3_h($d['review_by'])."</code>";
    if ($admin) $s.="\n\n👤 شناسه: <code>".na3_h($r['id'])."</code>\nنام کاربری: ".na3_h($r['username'])."\n".na3_h($r['Description'])."\n🔒 یادداشت داخلی: ".na3_h($d['internal_note']??'—');
    return $s;
}
function na3_price($lock=false) {
    return nxRates()['n'];



}
function na3_can_apply($u,$r) {
    return $u && $u['agent']==='f' && (!$r || in_array($r['status'],['reject','accept'],true));
}
function na3_archive($r,$status=null) {
    na3_query('INSERT INTO nuro_agent_history (id,username,time,Description,status,type,price) VALUES (?,?,?,?,?,?,?)',[$r['id'],$r['username'],$r['time'],$r['Description'],$status??$r['status'],$r['type'],$r['price']]);
    na3_query('DELETE FROM requestagent WHERE id=?',[$r['id']]);
}
function na3_revoke($id) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $u=na3_one('SELECT agent FROM user WHERE id=? FOR UPDATE',[$id]);
        $r=na3_current($id,true);
        if (!$u || ($r && $r['status']==='waiting')) throw new DomainException('ابتدا درخواست در انتظار را از مدیریت نمایندگی بررسی کنید.');
        if ($r) na3_archive($r,$r['status']==='accept'?'revoked':null);
        na3_query("UPDATE user SET agent='f',pricediscount='0',expire=NULL WHERE id=?",[$id]);
        $pdo->commit(); clearSelectCache('user'); clearSelectCache('requestagent');
    } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function na3_manual_activate($id,$type) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $u=na3_one('SELECT agent FROM user WHERE id=? FOR UPDATE',[$id]);
        $r=na3_current($id,true);
        if (!$u || !in_array($type,['n','n2'],true) || ($r && $r['status']==='waiting')) throw new DomainException('ابتدا پرونده در انتظار را بررسی کنید.');
        na3_query('UPDATE user SET agent=?,expire=? WHERE id=?',[$type,nxNextExpiry(0,time()),$id]);
        if ($r && $r['status']==='accept') na3_query('UPDATE requestagent SET type=? WHERE id=? AND time=?',[$type,$id,$r['time']]);
        $pdo->commit(); clearSelectCache('user'); clearSelectCache('requestagent');
    } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function na3_step($id,$step) { na3_query('UPDATE user SET step=? WHERE id=?',[$step,$id]); clearSelectCache('user'); }
function na3_reset($id) {
    na3_query('DELETE FROM nuro_agent_draft WHERE id=?',[$id]);
    na3_step($id,'home');
}
function na3_menu($id,$mid,$hide=false) {
    $u=na3_one('SELECT agent,expire FROM user WHERE id=?',[$id]); $r=na3_current($id);
    $active = $u && in_array($u['agent'], ['n','n2'], true);
    $status = $active ? '✅ نمایندگی فعال' : ($r
        ? na3_status($r['status'] === 'accept' ? 'expired' : $r['status'])
        : 'هنوز ثبت نشده');
    $body = "🤝 <b>نمایندگی نوروتونل</b>\nفروش سرویس با تعرفهٔ نمایندگی و مدیریت اشتراک‌ها در ربات.\n\n";
    $body .= "<b>وضعیت پرونده</b> · ".$status."\n";
    try {
        $fee = na3_price();
        $body.=nxTerms();
    } catch (DomainException $e) {
        $fee = null;
        $body .= "⚠️ هزینهٔ ثبت هنوز تنظیم نشده.";
    }

    $rows = [];
    if (!$active && (int)($u['expire'] ?? 0) > 0 && ($r['status'] ?? '') === 'accept' && in_array($r['type'],['n','n2'],true)) {
        $rows[] = [na3_btn('🔄 فعال‌سازی دوباره','na3_renew')+['style'=>'success']];
    }

    if ($active) {
        $rows[] = [na3_btn('💼 پنل نمایندگی','na3_dash') + ['style'=>'primary']];
    } elseif ($fee !== null && na3_can_apply($u,$r)) {
        $draft = na3_one('SELECT updated_at FROM nuro_agent_draft WHERE id=?',[$id]);
        if ($draft && time()-(int)$draft['updated_at']<=86400) {
            $rows[] = [na3_btn('▶️ ادامه فرم','na3_resume') + ['style'=>'success'], na3_btn('📝 فرم جدید','na3_new')];
        } else {
            $rows[] = [na3_btn('📝 ثبت درخواست','na3_new') + ['style'=>'success']];
        }
    }

    $rows[] = [na3_btn('🔎 پیگیری','na3_track'), na3_btn('🗂 سوابق','na3_hist_0')];
    $rows[] = [na3_btn('📋 شرایط','na3_terms'), na3_btn('❓ پرسش‌ها','na3_faq')];
    $rows[] = [na3_support(), na3_home()[0]];
    na3_show($id,$mid,$body,$rows,$hide);
}
function na3_form($id,$draft,$mid=0,$error='') {
    $token=$draft['token']; $phase=$draft['phase']; $rows=[];
    $base="📝 <b>ثبت درخواست نمایندگی</b>\n";
    $cb=fn($action)=>'na3_f_'.$token.'_'.$action;
    switch($phase) {
    case 'name': $body=$base."مرحله ۱ از ۵ | اطلاعات شما\nنام یا عنوان کاری خود را وارد کنید (۲ تا ۸۰ نویسه)."; break;
    case 'experience':
        $body=$base."مرحله ۲ از ۵ | سابقه همکاری\nسابقه فروش سرویس شما چقدر است؟";
        $rows[]=[na3_btn('🆕 بدون سابقه',$cb('e_new')),na3_btn('📅 کمتر از یک سال',$cb('e_some'))];
        $rows[]=[na3_btn('🏅 بیش از یک سال',$cb('e_pro'))]; break;
    case 'volume':
        $body=$base."مرحله ۳ از ۵ | پیش‌بینی فروش\nدر ماه حدوداً چند سرویس می‌فروشید؟";
        $rows[]=[na3_btn('📦 کمتر از ۲۰',$cb('v_low')),na3_btn('📈 ۲۰ تا ۵۰',$cb('v_mid'))];
        $rows[]=[na3_btn('📊 ۵۱ تا ۱۰۰',$cb('v_high')),na3_btn('⚡ بیش از ۱۰۰',$cb('v_max'))]; break;
    case 'note':
        $body=$base."مرحله ۴ از ۵ | توضیحات تکمیلی\nدر صورت نیاز توضیح کوتاهی بنویسید (حداکثر ۲۰۰ نویسه) یا از این مرحله عبور کنید.";
        $rows[]=[na3_btn('ادامه بدون توضیحات',$cb('skip'))]; break;
    case 'confirm':
        $body=$base."مرحله ۵ از ۵ | بررسی نهایی\n👤 نام: ".na3_h($draft['name'])."\n💼 سابقه: ".na3_exp($draft['experience'])."\n📊 فروش: ".na3_volume($draft['volume'])."\n📝 توضیحات: ".na3_h($draft['note']?:'—')."\n\n".nxTerms();
        $body.="\n\n".n5('سطح درخواستی را انتخاب کنید. تأیید با مدیر است.','Choose a level. Admin approval required.','Выберите уровень. Требуется одобрение администратора.','选择等级，需管理员审核。');
        $rows[]=[na3_btn('💼 '.n10Level(false),$cb('level_n')),na3_btn('💎 '.n10Level(true),$cb('level_n2'))]; break;
    default: throw new RuntimeException('Invalid draft phase');
    }
    if(nuroUiLanguage()!=='fa'){
        $i=array_search($phase,['name','experience','volume','note','confirm'],true);
        $intro=n5('','Partner application','Заявка на партнёрство','代理申请');
        $tip=[
            n5('','Enter your name or business name (2–80 characters).','Введите имя или название компании (2–80 символов).','请输入姓名或商号（2–80 个字符）。'),
            n5('','How long have you sold subscriptions?','Как долго вы продаёте подписки?','您销售订阅多久了？'),
            n5('','Expected sales per month?','Ожидаемые продажи в месяц?','预计每月销量？'),
            n5('','Add a note (up to 200 characters) or skip.','Комментарий до 200 символов или пропустите.','请填写备注（最多200字）或跳过。'),
            n5('','Choose a level. Pay after approval.','Выберите уровень. Оплата после одобрения.','请选择等级，审核后付款。')
        ];
        $labels=['e_new'=>n5('','No experience','Нет опыта','无经验'),'e_some'=>n5('','Under 1 year','Менее года','不到一年'),'e_pro'=>n5('','Over 1 year','Более года','一年以上'),'v_low'=>'< 20','v_mid'=>'20–50','v_high'=>'51–100','v_max'=>'> 100','skip'=>n5('','Continue without a note','Продолжить без комментария','不填写备注，继续')];
        $body='📝 <b>'.$intro.' · '.($i+1)."/5</b>\n".$tip[$i];
        if($phase==='confirm')$body.="\n👤 ".na3_h($draft['name'])."\n💼 ".$labels['e_'.$draft['experience']]."\n📊 ".htmlspecialchars($labels['v_'.$draft['volume']])."\n📝 ".na3_h($draft['note']?:'—');
        foreach($rows as &$row)foreach($row as &$btn){
            $key=substr($btn['callback_data'],strlen($cb('')));
            $btn['text']=$labels[$key]??$btn['text'];
        }
        unset($btn,$row);
    }
    if ($error!=='') $body.="\n\n❗ ".na3_h($error);
    $rows[]=[na3_btn(nvText('cancel'),$cb('cancel'))];
    $rows[]=na3_nav($phase==='name'?'na3_menu':$cb('back'));
    $new=na3_show($id,$mid?:$draft['message_id'],$body,$rows);
    if ($new) na3_query('UPDATE nuro_agent_draft SET message_id=? WHERE id=? AND token=?',[$new,$id,$token]);
}
function na3_submit($id,$token,$username,$level) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $u=na3_one('SELECT * FROM user WHERE id=? FOR UPDATE',[$id]);
        $r=na3_current($id,true);
        $d=na3_one('SELECT * FROM nuro_agent_draft WHERE id=? FOR UPDATE',[$id]);
        if (!$u || !$d || $d['token']!==$token || $d['phase']!=='confirm' || $u['step']!=='na3_form' || !na3_can_apply($u,$r)) throw new DomainException('درخواست قبلاً ثبت شده یا فرم معتبر نیست.');
        $fee=0;


        if (mb_strlen($d['name'])<2 || !in_array($d['experience'],['new','some','pro'],true) || !in_array($d['volume'],['low','mid','high','max'],true)) throw new DomainException('فرم ناقص است.');
        $description="سطح درخواستی: ".($level==='submit_n2'?'پیشرفته':'استاندارد')."\nنام: ".$d['name']."\nسابقه: ".na3_exp($d['experience'])."\nفروش پیش‌بینی‌شده: ".na3_volume($d['volume'])."\nتوضیحات: ".$d['note'];
        if (mb_strlen($description)>500) throw new DomainException('متن فرم بیش از حد طولانی است.');
        $last=na3_one('SELECT MAX(CAST(time AS UNSIGNED)) AS last_time FROM nuro_agent_history WHERE id=?',[$id]);
        $stamp=(string)max(time(),(int)($r['time']??0)+1,(int)($last['last_time']??0)+1);
        if ($r) {
            na3_archive($r,$r['status']==='accept'?'expired':null);
        }
        na3_query('INSERT INTO requestagent (id,username,time,Description,status,type,price) VALUES (?,?,?,?,?,?,?)',[$id,mb_substr((string)$username,0,500),$stamp,$description,'waiting','None',$fee]);
        nxNew($id,$stamp,false,$level==='submit_n2'?'n2':'n');








        na3_query("UPDATE user SET step='home' WHERE id=?",[$id]);
        na3_query('DELETE FROM nuro_agent_draft WHERE id=?',[$id]);
        $pdo->commit();
        clearSelectCache('user'); clearSelectCache('requestagent');
        return ['id'=>$id,'time'=>$stamp,'username'=>$username,'Description'=>$description,'status'=>'waiting','type'=>'None','price'=>$fee];
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function na3_admin_rows($r) {
    $key=$r['id'].'_'.$r['time']; $rows=[];
    if ($r['status']==='waiting' && (nxFind($r['id'],$r['time'])['state']??'')!=='due') {
        $rows[]=[na3_btn('✅ تأیید عادی','na3_a_yes_n_'.$key),na3_btn('✅ تأیید پیشرفته','na3_a_yes_n2_'.$key)];
        $rows[]=[na3_btn('❌ رد درخواست','na3_a_no_'.$key)];
    }
    if ($r['status']==='accept') {
        $rows[]=[na3_btn('💼 سطح عادی','na3_a_type_n_'.$key),na3_btn('💎 سطح پیشرفته','na3_a_type_n2_'.$key)];
        $rows[]=[na3_btn('📅 زمان انقضا','expireset_'.$r['id']),na3_btn('🏷 تخفیف شخصی','Percentlow_'.$r['id'])];
    }
    $rows[]=[na3_btn('📝 یادداشت داخلی','na3_a_note_'.$key),na3_btn('👤 مدیریت کاربر','manageuser_'.$r['id'])];
    $rows[]=[na3_btn('⬅ فهرست درخواست‌ها','na3_a_list_waiting_0')];
    return $rows;
}
function na3_review($id,$stamp,$by,$action,$value) {
    global $pdo;
    if(in_array($action,['yes','no'],true)&&($order=nxFind($id,$stamp))){
        $o=nxChange($id,$order['ref'],$action,$by,$value,$action==='no'?$value:'');
        return na3_current($id)+['nx'=>$o];
    }
    $pdo->beginTransaction();
    try {
        // Same lock order as submission prevents a user/reviewer deadlock.
        $u=na3_one('SELECT * FROM user WHERE id=? FOR UPDATE',[$id]);
        $r=na3_current($id,true);
        if (!$u || !$r || (string)$r['time']!==$stamp) throw new DomainException('این پرونده دیگر فعال نیست.');
        if ($action==='note') {
            na3_query('INSERT INTO nuro_agent_detail (id,stamp,internal_note) VALUES (?,?,?) ON DUPLICATE KEY UPDATE internal_note=VALUES(internal_note)',[$id,$stamp,$value]);
        } elseif ($action==='type') {
            if ($r['status']!=='accept' || !in_array($u['agent'],['n','n2'],true) || !in_array($value,['n','n2'],true)) throw new DomainException('نمایندگی فعال نیست.');
            na3_query('UPDATE requestagent SET type=? WHERE id=? AND time=?',[$value,$id,$stamp]);
            na3_query('UPDATE user SET agent=? WHERE id=?',[$value,$id]);
        } else {
            if ($r['status']!=='waiting' || $u['agent']!=='f') throw new DomainException('این درخواست قبلاً بررسی شده یا وضعیت کاربر تغییر کرده است.');
            if ($action==='no') {
                if ($r['price']===null || !ctype_digit((string)$r['price']) || (int)$r['price']>2147483647-(int)$u['Balance']) throw new DomainException('هزینه اصلی نامعتبر است؛ ابتدا با مدیر مالی بررسی کنید.');
                $refund=(int)$r['price'];
                na3_query("UPDATE requestagent SET status='reject' WHERE id=? AND time=?",[$id,$stamp]);
                if (!addBalance($id, $refund, [
                    'source' => 'agent_application_refund',
                    'reference' => $stamp,
                    'actor_id' => (string) $by,
                    'description' => 'Refund for rejected agent application',
                    'event_key' => 'agent-refund:' . $id . ':' . $stamp,
                ])) {
                    throw new RuntimeException('Agent application refund failed');
                }
                na3_query('INSERT INTO nuro_agent_detail (id,stamp,review_by,reviewed_at,reason,refunded) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE review_by=VALUES(review_by),reviewed_at=VALUES(reviewed_at),reason=VALUES(reason),refunded=VALUES(refunded)',[$id,$stamp,$by,time(),$value,$refund]);
            } elseif ($action==='yes' && in_array($value,['n','n2'],true)) {
                na3_query("UPDATE requestagent SET status='accept',type=? WHERE id=? AND time=?",[$value,$id,$stamp]);
                na3_query('UPDATE user SET agent=?,expire=? WHERE id=?',[$value,nxNextExpiry(0,time()),$id]);
                na3_query('INSERT INTO nuro_agent_detail (id,stamp,review_by,reviewed_at) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE review_by=VALUES(review_by),reviewed_at=VALUES(reviewed_at)',[$id,$stamp,$by,time()]);
            } else throw new DomainException('عملیات نامعتبر است.');
        }
        $r=na3_current($id);
        $pdo->commit(); clearSelectCache('user'); clearSelectCache('requestagent');
        return $r;
    } catch(Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function na3_notify($r) {
    if(isset($r['nx'])){nxView($r['nx']);return;}
    if ($r['status']==='accept') $rows=[[na3_btn('💼 پنل نمایندگی','na3_dash')]];
    else $rows=[[na3_btn('📝 درخواست جدید','na3_new')]];
    $rows[]=[na3_btn('🔎 پیگیری درخواست','na3_track'),na3_support()];
    $rows[]=na3_nav();
    sendmessage($r['id'],na3_card($r),na3_markup($rows),'HTML');
}
function na3_admin_allowed($id) {
    $a=na3_one('SELECT rule FROM admin WHERE id_admin=?',[$id]);
    return $a && $a['rule']==='administrator';
}
function na3_admin_dashboard($id,$mid) {
    $counts=na3_query('SELECT status,COUNT(*) AS total FROM requestagent GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
    $active=na3_one("SELECT COUNT(*) AS n FROM user WHERE agent IN ('n','n2')")['n'];
    $rows=[[na3_btn('⏳ درخواست‌های جدید ('.($counts['waiting']??0).')','na3_a_list_waiting_0')],
      [na3_btn('✅ تأیید شده','na3_a_list_accept_0'),na3_btn('❌ رد شده','na3_a_list_reject_0')],
      [na3_btn('👥 نمایندگان فعال','na3_a_active_0'),na3_btn('📂 تمام سوابق','na3_a_list_all_0')],
      [na3_btn('🔎 جست‌وجو','na3_a_search'),na3_btn('📊 گزارش مالی','na3_a_finance')],
      [na3_btn('💎 درخواست‌های ارتقا','na3_a_ups')],
      [na3_btn('⚙ تنظیم هزینه','na3_a_fee'),na3_btn('🔄 به‌روزرسانی','na3_a_dashboard')]];
    $body="<b>مرکز مدیریت نمایندگان</b>\nنسخه <code>0.9.0-beta.5</code>\n\nدرخواست جدید: ".($counts['waiting']??0)."\nنماینده فعال: ".$active."\nرد شده (جاری): ".($counts['reject']??0)."\n".nxTerms();
    $rows[]=[na3_btn('⬅ مدیریت کاربران','backlistuser')]; na3_show($id,$mid,$body,$rows);
}
function na3_admin_list($id,$mid,$status,$page) {
    $page=max(0,min(100000,$page)); $offset=$page*8; $rows=[];
    $source="(SELECT id COLLATE utf8mb4_unicode_ci AS id,username COLLATE utf8mb4_unicode_ci AS username,time COLLATE utf8mb4_unicode_ci AS time,status COLLATE utf8mb4_unicode_ci AS status,0 AS archived FROM requestagent UNION ALL SELECT id COLLATE utf8mb4_unicode_ci AS id,username COLLATE utf8mb4_unicode_ci AS username,time COLLATE utf8mb4_unicode_ci AS time,status COLLATE utf8mb4_unicode_ci AS status,1 AS archived FROM nuro_agent_history) AS records";
    $where=$status==='all'?'':' WHERE status=?'; $args=$status==='all'?[]:[$status];
    $list=na3_query("SELECT * FROM $source$where ORDER BY CAST(time AS UNSIGNED) DESC,id LIMIT 9 OFFSET $offset",$args)->fetchAll(PDO::FETCH_ASSOC);
    $body="<b>فهرست درخواست‌های نمایندگی</b>\n".($status==='all'?'تمام سوابق':na3_status($status))." | صفحه ".($page+1);
    if (!$list) $body.="\nدرخواستی در این صفحه نیست.";
    foreach(array_slice($list,0,8) as $r) {
        $label=mb_substr(trim($r['username']),0,24); if (!$label || strtoupper($label)==='NOT_USERNAME') $label='کاربر '.$r['id'];
        $rows[]=[na3_btn('📄 '.$label.' | '.na3_code($r),'na3_a_'.($r['archived']?'hist':'view').'_'.$r['id'].'_'.$r['time'])];
    }
    $nav=[]; if ($page>0) $nav[]=na3_btn('⬅ قبلی','na3_a_list_'.$status.'_'.($page-1)); if(count($list)>8) $nav[]=na3_btn('➡ بعدی','na3_a_list_'.$status.'_'.($page+1)); if($nav) $rows[]=$nav;
    $rows[]=[na3_btn('⬅ بازگشت به داشبورد','na3_a_dashboard')]; na3_show($id,$mid,$body,$rows);
}
function na3_admin_prompt($id,$mid,$target,$stamp,$action,$body) {
    $panel=na3_show($id,$mid,$body,[[na3_btn('⬅ بازگشت بدون ذخیره','na3_a_cancel')]]);
    na3_query('INSERT INTO nuro_agent_admin_draft (admin_id,target_id,stamp,action,message_id,updated_at) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE target_id=VALUES(target_id),stamp=VALUES(stamp),action=VALUES(action),message_id=VALUES(message_id),updated_at=VALUES(updated_at)',[$id,$target,$stamp,$action,$panel,time()]);
    na3_step($id,'na3_admin_input');
}
function na3_admin_handle($id,$mid,$cb,$text,$step) {
    if (!na3_admin_allowed($id)) { na3_show($id,$mid,'دسترسی به این بخش مجاز نیست.',[na3_home()]); return; }
    if($cb==='na3_a_ups'){
        $rows=[];
        foreach(na3_query("SELECT * FROM nuro12_orders WHERE upg=1 AND state='review' ORDER BY created LIMIT 20")->fetchAll(PDO::FETCH_ASSOC) as $o)
            $rows[]=[na3_btn($o['uid'].' · '.na3_money($o['amount']),'na3_a_up_view_'.$o['ref'])];
        $rows[]=[na3_btn('صفحه قبل','na3_a_dashboard')];na3_show($id,$mid,'درخواست‌های ارتقا · '.(count($rows)-1),$rows);return;
    }
    if(preg_match('/^na3_a_up_(view|yes|no)_([a-f0-9]{16})$/D',$cb,$m)){
        $o=na3_one('SELECT * FROM nuro12_orders WHERE upg=1 AND ref=?',[$m[2]]);
        if(!$o)throw new DomainException('درخواست پیدا نشد');
        $rows=[];
        if($m[1]!=='view'){
            $o=nxChange($o['uid'],$m[2],$m[1],$id,'n2');nxView($o);
        }elseif($o['state']==='review')$rows[]=nxReviewRow($m[2]);
        $rows[]=[na3_btn('صفحه قبل','na3_a_ups')];
        na3_show($id,$mid,'ارتقا · '.$o['uid'].' · '.na3_money($o['amount']).' · '.$o['state'],$rows);return;
    }
    if ($cb==='na3_a_dashboard') { na3_query('DELETE FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]); na3_step($id,'home'); na3_admin_dashboard($id,$mid); return; }
    if ($cb==='na3_a_finance') {
        $f=na3_one("SELECT COUNT(*) AS n,COALESCE(SUM(CASE WHEN status='accept' AND price REGEXP '^[0-9]+$' THEN CAST(price AS UNSIGNED) ELSE 0 END),0) AS paid FROM requestagent");
        $refund=na3_one('SELECT COALESCE(SUM(refunded),0) AS total FROM nuro_agent_detail');
        na3_show($id,$mid,"📊 <b>گزارش مالی نمایندگی</b>\nهزینه پرونده‌های تأییدشده جاری: ".na3_money($f['paid'])."\nبازپرداخت ثبت‌شده: ".na3_money($refund['total'])."\nاین گزارش گردش حساب کامل نیست.",[[na3_btn('⬅ بازگشت','na3_a_dashboard')]]); return;
    }
    if (preg_match('/^na3_a_(profile|confirmrevoke|revoke|records)_(\d{1,20})_(\d{1,6})$/D',$cb,$m)) {
        [, $action,$target,$page]=$m;
        $back='na3_a_active_'.$page;
        $profile='na3_a_profile_'.$target.'_'.$page;
        $u=na3_one('SELECT id,agent,Balance,expire,pricediscount FROM user WHERE id=?',[$target]);
        if (!$u || !in_array($u['agent'],['n','n2'],true)) { na3_show($id,$mid,'این حساب دیگر نماینده فعال نیست.',[[na3_btn('بازگشت به نمایندگان',$back)]]); return; }
        if ($action==='records') {
            $r=na3_current($target);
            na3_show($id,$mid,$r?na3_card($r,true):'پرونده ثبت‌شده‌ای برای این نماینده وجود ندارد.',[[na3_btn('بازگشت به پرونده نماینده',$profile)],[na3_btn('فهرست نمایندگان',$back)]]); return;
        }
        if ($action==='confirmrevoke') {
            na3_show($id,$mid,"<b>تأیید لغو نمایندگی</b>\nموجودی و سوابق خرید حفظ می‌شوند. دسترسی، تخفیف و اعتبار نمایندگی حذف خواهند شد.",[[na3_btn('تأیید لغو','na3_a_revoke_'.$target.'_'.$page),na3_btn('انصراف',$profile)]]); return;
        }
        if ($action==='revoke') {
            na3_revoke($target);
            sendmessage($target,'دسترسی نمایندگی شما توسط مدیریت لغو شد. برای اطلاعات بیشتر با پشتیبانی تماس بگیرید.',null,'HTML');
            na3_admin_handle($id,$mid,$back,'','home'); return;
        }
        $body="<b>مدیریت حساب نماینده</b>\nشناسه: <code>".na3_h($target)."</code>\nسطح: ".na3_type($u['agent'])."\nموجودی: ".na3_money($u['Balance'])."\nتخفیف: ".na3_h($u['pricediscount'])."٪\nاعتبار ثبت‌شده: ".na3_h($u['expire']??'بدون تاریخ ثبت‌شده');
        $cancel=na3_btn('لغو نمایندگی','na3_a_confirmrevoke_'.$target.'_'.$page); $cancel['style']='danger';
        na3_show($id,$mid,$body,[[na3_btn('پرونده همکاری','na3_a_records_'.$target.'_'.$page)],[na3_btn('مدیریت کامل کاربر','manageuser_'.$target)],[$cancel],[na3_btn('بازگشت به نمایندگان',$back)],[na3_btn('داشبورد نمایندگی','na3_a_dashboard')]]); return;
    }
    if (preg_match('/^na3_a_active_(\d{1,6})$/D',$cb,$m)) {
        $page=(int)$m[1]; $offset=$page*8;
        $list=na3_query("SELECT id,agent FROM user WHERE agent IN ('n','n2') ORDER BY id LIMIT 9 OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC); $rows=[];
        foreach(array_slice($list,0,8) as $u) $rows[]=[na3_btn('👤 '.$u['id'].' | '.na3_type($u['agent']),'na3_a_profile_'.$u['id'].'_'.$page)];
        $nav=[]; if($page) $nav[]=na3_btn('⬅ قبلی','na3_a_active_'.($page-1)); if(count($list)>8) $nav[]=na3_btn('➡ بعدی','na3_a_active_'.($page+1)); if($nav) $rows[]=$nav;
        $rows[]=[na3_btn('⬅ بازگشت','na3_a_dashboard')]; na3_show($id,$mid,'👥 <b>نمایندگان فعال</b>',$rows); return;
    }
    if (preg_match('/^na3_a_hist_(\d{1,20})_(\d{1,20})$/D',$cb,$m)) {
        $r=na3_one('SELECT * FROM nuro_agent_history WHERE id=? AND time=?',[$m[1],$m[2]]); if(!$r) throw new DomainException('پرونده پیدا نشد.');
        na3_show($id,$mid,na3_card($r,true),[[na3_btn('⬅ تمام سوابق','na3_a_list_all_0')]]); return;
    }
    if ($cb==='na3_a_cancel') {
        $draft=na3_one('SELECT * FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]);
        na3_query('DELETE FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]); na3_step($id,'home');
        if ($draft && in_array($draft['action'],['no','note'],true)) {
            $r=na3_current($draft['target_id']);
            if ($r && (string)$r['time']===(string)$draft['stamp']) { na3_show($id,$mid,na3_card($r,true),na3_admin_rows($r)); return; }
        }
        na3_admin_list($id,$mid,'waiting',0); return;
    }
    if ($step==='na3_admin_input' && !$cb) {
        $d=na3_one('SELECT * FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]);
        if (!$d || time()-(int)$d['updated_at']>1800) { na3_step($id,'home'); na3_admin_list($id,0,'waiting',0); return; }
        $text=trim((string)$text);
        if ($d['action']==='fee') {
            if(!preg_match('/^([1-9][0-9]{0,8})\s+([1-9][0-9]{0,8})$/D',n10Digits($text),$m)||(int)$m[2]<=(int)$m[1])throw new DomainException('دو مبلغ صعودی با فاصله وارد کنید.');
            na3_query('UPDATE nuro12_rates SET standard_fee=?,advanced_fee=? WHERE id=1',[$m[1],$m[2]]);

            na3_query('DELETE FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]); na3_step($id,'home');
            na3_admin_dashboard($id,$d['message_id']);return;
        }
        if ($d['action']==='search') {
            if (preg_match('/^\d{1,20}$/D',$text)) { $found=na3_current($text)??na3_one('SELECT * FROM nuro_agent_history WHERE id=? ORDER BY CAST(time AS UNSIGNED) DESC LIMIT 1',[$text]); $key=$found?[$found['id'],$found['time']]:null; } elseif (!str_starts_with(strtoupper($text),'NR-')) { $found=na3_one('SELECT * FROM requestagent WHERE username=? OR username=? ORDER BY CAST(time AS UNSIGNED) DESC LIMIT 1',[$text,ltrim($text,'@')]); $key=$found?[$found['id'],$found['time']]:null; } else $key=na3_lookup_code($text);
            if (!$key) throw new DomainException('پرونده پیدا نشد.');
            $r=na3_one('SELECT * FROM requestagent WHERE id=? AND time=?',$key);
            $archived=false;
            if (!$r) { $r=na3_one('SELECT * FROM nuro_agent_history WHERE id=? AND time=?',$key); $archived=true; }
            if (!$r) throw new DomainException('پرونده پیدا نشد.');
            na3_query('DELETE FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]); na3_step($id,'home');
            na3_show($id,$d['message_id'],na3_card($r,true),$archived?[[na3_btn('⬅ فهرست درخواست‌ها','na3_a_list_all_0')]]:na3_admin_rows($r)); return;
        }
        $max=$d['action']==='no'?250:500;
        if ($text==='' || mb_strlen($text)>$max) throw new DomainException('متن باید بین ۱ تا '.$max.' نویسه باشد.');
        $r=na3_review($d['target_id'],(string)$d['stamp'],$id,$d['action'],$text);
        na3_query('DELETE FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]); na3_step($id,'home');
        if ($d['action']==='no') na3_notify($r);
        na3_show($id,$d['message_id'],na3_card($r,true),na3_admin_rows($r)); return;
    }
    if (preg_match('/^na3_a_list_(waiting|accept|reject|all)_(\d{1,6})$/D',$cb,$m)) {
        na3_query('DELETE FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]); na3_step($id,'home');
        na3_admin_list($id,$mid,$m[1],(int)$m[2]); return;
    }
    if ($cb==='na3_a_fee' || $cb==='na3_a_search') {
        $fee=$cb==='na3_a_fee';
        na3_admin_prompt($id,$mid,'0','0',$fee?'fee':'search',$fee?"💰 <b>هزینه ثبت نمایندگی</b>\nاستاندارد و پیشرفته را به تومان با فاصله بفرستید. نمونه <code>20000 40000</code>":"🔎 <b>جست‌وجوی پرونده</b>\nکد پیگیری، آیدی عددی یا نام کاربری دقیق را وارد کنید."); return;
    }
    // Stage3A notifications remain valid, but un-stamped legacy buttons never mutate state.
    if (preg_match('/^(addagentrequest|rejectrequesta)_(\d+)(?:_(\d+))?$/D',$cb,$m)) {
        if (empty($m[3])) throw new DomainException('دکمه قدیمی است؛ پرونده را از فهرست مدیریت باز کنید.');
        $cb='na3_a_view_'.$m[2].'_'.$m[3];
    }
    if (preg_match('/^setagenttype_(n|n2)_(\d{1,20})$/D',$cb,$legacy)) {
        $current=na3_current($legacy[2]);
        if (!$current) throw new DomainException('پرونده فعال پیدا نشد.');
        $cb='na3_a_view_'.$legacy[2].'_'.$current['time'];
    }
    if (!preg_match('/^na3_a_(view|no|note|yes_n2|yes_n|type_n2|type_n)_(\d{1,20})_(\d{1,20})$/D',$cb,$m)) throw new DomainException('عملیات معتبر نیست.');
    [$all,$action,$target,$stamp]=$m;
    $r=na3_current($target);
    if (!$r || (string)$r['time']!==$stamp) throw new DomainException('پرونده تغییر کرده است؛ فهرست را دوباره باز کنید.');
    if ($action==='view') { na3_show($id,$mid,na3_card($r,true),na3_admin_rows($r)); return; }
    if ($action==='no' || $action==='note') {
        if ($action==='no' && $r['status']!=='waiting') throw new DomainException('پرونده قبلاً بررسی شده است.');
        na3_admin_prompt($id,$mid,$target,$stamp,$action,$action==='no'?"❌ <b>رد درخواست</b>\nدلیل رد را برای کاربر بنویسید (حداکثر ۲۵۰ نویسه). ":"🔒 <b>یادداشت داخلی</b>\nمتن را وارد کنید (حداکثر ۵۰۰ نویسه). کاربر آن را نمی‌بیند."); return;
    }
    [$mode,$type]=explode('_',$action,2);
    $r=na3_review($target,$stamp,$id,$mode,$type);
    na3_notify($r);
    na3_show($id,$mid,na3_card($r,true),na3_admin_rows($r));
}
function na3_user_handle($id,$mid,$cb,$text,$user,$setting,$username,$admins) {
    global $pdo,$textbotlang,$keyboard,$panelechekc;
    $r=na3_current($id);
    if ($cb === 'na3_renew') {
        nxView(nxRenewalQuote((string)$id), $mid);
        return;
    }
    if($cb==='na3_tariff'){
        $rows=json_decode(ntMenu($textbotlang),true)['inline_keyboard'];
        array_pop($rows);$rows[]=na3_nav('na3_dash');
        na3_show($id,$mid,$textbotlang['textbot']['tariffListDesc'],$rows);return;
    }
    if(preg_match('/^na3_pay_([a-f0-9]{16})$/D',$cb,$m)){
        nxView(nxChange($id,$m[1],'pay',$id),$mid);return;
    }
    if (in_array($cb, ['na3_upgrade', 'na3_upok'], true) && $user['agent'] === 'n2') {
        $cb = 'na3_dash';
    }
    if(in_array($cb,['na3_track','na3_upgrade','na3_upok'],true)){
        $o=nxOpen($id);
        if($o){nxView(nxChange($id,$o['ref'],'show',$id),$mid);return;}
        if($cb!=='na3_track'){
            if($user['agent']!=='n')throw new DomainException('Invalid level');
            if($cb==='na3_upgrade'){
                na3_show($id,$mid,'💎 '.n10Level(true)."\n".n5('مابه‌التفاوت','Price difference','Доплата','补差价').' · '.nxMoney(nxRates()['up'])."\n\n".nxTerms(),[[na3_btn(n5('ارسال درخواست','Apply','Отправить','提交申请'),'na3_upok')],na3_nav('na3_dash')]);return;
            }
            $pdo->beginTransaction();
            try{
                $u=na3_one('SELECT * FROM user WHERE id=? FOR UPDATE',[$id]);
                $r=na3_current($id,true);
                if($u['agent']!=='n'||nxOpen($id)||(!empty($u['expire'])&&$u['expire']<=time()))throw new DomainException('Invalid request');
                $ref=nxNew($id,$r['time']??0,true,'n2');$pdo->commit();
            }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
            $o=nxOpen($id);nxView($o,$mid);
            foreach($admins as $a)if(na3_admin_allowed($a))na3_show($a,0,'ارتقا به پیشرفته · '.$id.' · '.na3_money($o['amount']),[nxReviewRow($ref)]);
            return;
        }
    }
    if ($cb==='na3_home') {
        na3_step($id,'home');
        $markup=is_string($keyboard)?json_decode($keyboard,true):$keyboard;
        $body=$textbotlang['users']['back'];
        if (is_array($markup) && isset($markup['inline_keyboard'])) na3_show($id,$mid,$body,$markup['inline_keyboard']);
        else { if ($mid) deletemessage($id,$mid); sendmessage($id,$body,$keyboard,'HTML'); }
        return;
    }
    if ($cb==='na3_menu' || $cb==='requestagent') {
        if (!check_active_btn($setting['keyboardmain'],'text_requestagent') && $user['agent']==='f') throw new DomainException('بخش درخواست نمایندگی فعلاً غیرفعال است.');
        na3_step($id,'home'); na3_menu($id,$mid,!$mid); return;
    }
    if ($cb==='na3_dash' || $cb==='agentpanel') {
        if (!in_array($user['agent'],['n','n2'],true)) {
            if ((int)($user['expire'] ?? 0) > 0 && ($r['status'] ?? '') === 'accept') {
                na3_show($id,$mid,nxMembershipText((int)$user['expire'],time()),
                    [[na3_btn(n5('🔄 فعال‌سازی دوباره','🔄 Reactivate','🔄 Активировать','🔄 重新激活'),'na3_renew')],na3_nav()]);
                return;
            }
            throw new DomainException('نمایندگی فعال نیست.');
        }
        na3_reset($id);
        $stats=na3_one("SELECT COUNT(*) AS total,COALESCE(SUM(Status='active'),0) AS active,COALESCE(SUM(time_sell>=?),0) AS recent FROM invoice WHERE id_user=? AND Status IN ('active','end_of_time','end_of_volume','sendedwarn','send_on_hold') AND name_product<>?",[time()-2592000,$id,$textbotlang['common']['labels']['testServiceName']]);
        $products=na3_one("SELECT COUNT(*) AS total FROM product WHERE agent=? AND status_product='active'",[$user['agent']]);
        $now = time();
        $body='💼 <b>'.n5('پنل نمایندگی نوروتونل','NuroTunnel partners','Панель партнёра NuroTunnel','NuroTunnel 代理中心')."</b>\n".
            '✅ '.n5('فعال','Active','Активен','已启用').' ┃ '.n10Level($user['agent']==='n2')."\n".
            '👛 '.n5('موجودی','Balance','Баланс','余额').' · '.n7Num(number_format($user['Balance'])).n5(' تومان',' toman',' томан',' 托曼')."\n".
            '📊 '.n5('اشتراک فعال / کل','Active / total','Активные / всего','有效 / 总数').' · '.n7Num($stats['active'].'/'.$stats['total'])."\n".
            '📈 '.n5('سرویس‌های ۳۰ روز اخیر','Services in 30 days','Услуги за 30 дней','近30天服务数').' · '.n7Num($stats['recent'])."\n".
            '📦 '.n5('تعرفه‌های فعال','Active plans','Доступные тарифы','可用套餐').' · '.n7Num($products['total'])."\n".
            n5('نشان فعالیت','Activity badge','Уровень активности','活跃勋章').' ┃ '.nxBadge((int)$stats['total'])."\n".
            '🏷 '.n5('تخفیف','Discount','Скидка','折扣').' · '.n7Num($user['pricediscount']??0) .n5("٪","%","%","%")."\n".
            nxMembershipText((int)$user['expire'], $now);
        $rows=[[na3_btn(n5('🏪 خرید سرویس','🏪 Buy','🏪 Купить','🏪 购买'),'buy'),na3_btn(n5('📊 تعرفه‌ها','📊 Prices','📊 Тарифы','📊 价格'),'na3_tariff')],[na3_btn(n5('👛 کیف پول','👛 Wallet','👛 Кошелёк','👛 钱包'),'wallet_home'),na3_btn(n5('🔎 پرونده همکاری','🔎 Application','🔎 Заявка','🔎 申请记录'),'na3_track')]];
        if (nxInExpiryWindow((int)$user['expire'], $now, NX_RENEWAL_WINDOW)) {
            $body .= "\n\n".n5(
                '💡 برای حفظ تعرفه همکاری، اشتراک را پیش از انقضا تمدید کنید. ۳۰ روز به اعتبار فعلی اضافه می‌شود.',
                '💡 Renew before expiry to keep partner pricing. 30 days are added to your current term.',
                '💡 Продлите подписку до истечения, чтобы сохранить тариф партнёра. К текущему сроку добавятся 30 дней.',
                '💡 到期前续费可保留代理价格，有效期将在当前基础上延长30天。'
            );
            array_unshift($rows, [na3_btn(n5('🔄 تمدید ۳۰روزه','🔄 Renew for 30 days','🔄 Продлить на 30 дней','🔄 续费30天'),'na3_renew')+['style'=>'success']]);
        }
        if($user['agent']==='n'){
            $link=na3_support();
            $link['text']=n5('💎 درخواست ارتقا','💎 Request upgrade','💎 Повысить уровень','💎 申请升级');
            unset($link['url']);$link['callback_data']='na3_upgrade';
            $rows[]=[$link];
        }
        if (!empty($panelechekc)) $rows[]=[na3_btn('📝 نام سفارشی','selectname')];
        if (($setting['bulkbuy']??'offbulk')!=='offbulk') $rows[]=[na3_btn(n5('📦 خرید عمده','📦 Bulk purchase','📦 Оптовая закупка','📦 批量购买'),'kharidanbuh')];
        $rows[]=[['text'=>n5('🎧 چت آنلاین','🎧 Live chat','🎧 Онлайн-чат','🎧 在线客服'),'url'=>na3_support()['url']]]; $rows[]=na3_nav();
        na3_show($id,$mid,$body,$rows,!$mid); return;
    }
    if ($cb==='selectname') {
        if (!in_array($user['agent'],['n','n2'],true) || empty($panelechekc)) throw new DomainException('نام سفارشی برای نمایندگی شما فعال نیست.');
        $panel=na3_show($id,$mid,"📝 <b>نام سفارشی سرویس</b>\nنام را با حروف لاتین آغاز کنید؛ ۳ تا ۳۳ نویسه شامل حروف، عدد و زیرخط می‌پذیرد.",[na3_nav('na3_dash')],!$mid);
        na3_query("UPDATE user SET step='selectusernamecustom',Processing_value=? WHERE id=?",[(string)$panel,$id]); clearSelectCache('user'); return;
    }
    if ($cb==='' && ($user['step']??'')==='selectusernamecustom') {
        if (!in_array($user['agent'],['n','n2'],true) || empty($panelechekc)) throw new DomainException('نام سفارشی برای نمایندگی شما فعال نیست.');
        $panel=ctype_digit((string)($user['Processing_value']??''))?(int)$user['Processing_value']:0;
        if (!preg_match('~(?!_)^[a-z][a-z\d_]{2,32}(?<!_)$~iD',$text)) {
            na3_show($id,$panel,"❗ نام معتبر نیست. با حرف لاتین شروع کنید و نام ۳ تا ۳۳ نویسه‌ای وارد کنید.",[na3_nav('na3_dash')]); return;
        }
        na3_query("UPDATE user SET namecustom=?,step='home',Processing_value='0' WHERE id=?",[$text,$id]); clearSelectCache('user');
        na3_show($id,$panel,"✅ <b>نام سفارشی ذخیره شد</b>\n<code>".na3_h($text)."</code>",[na3_nav('na3_dash')]); return;
    }
    if ($cb==='na3_track') {
        $rows=[]; if (na3_can_apply($user,$r)) $rows[]=[na3_btn('📝 درخواست جدید','na3_new')];
        
        $rows[]=[na3_btn('🗂 تاریخچه درخواست‌ها','na3_hist_0'),na3_support()]; $rows[]=na3_nav($user['agent']==='f'?'na3_menu':'na3_dash');
        if ($r && $r['status']==='accept' && $user['agent']==='f') $r['status']='expired';
        na3_show($id,$mid,$r?na3_card($r):"🔎 <b>پیگیری درخواست</b>\nهنوز درخواستی ثبت نکرده‌اید.",$rows); return;
    }
    if (preg_match('/^na3_hist_(\d{1,6})$/D',$cb,$m)) {
        $page=min(100000,(int)$m[1]); $offset=$page*6;
        $list=na3_query("SELECT time,status FROM (SELECT time COLLATE utf8mb4_unicode_ci AS time,status COLLATE utf8mb4_unicode_ci AS status FROM requestagent WHERE id=? UNION ALL SELECT time COLLATE utf8mb4_unicode_ci,status COLLATE utf8mb4_unicode_ci FROM nuro_agent_history WHERE id=?) a ORDER BY CAST(time AS UNSIGNED) DESC LIMIT 7 OFFSET $offset",[$id,$id])->fetchAll(PDO::FETCH_ASSOC);
        $rows=[]; foreach(array_slice($list,0,6) as $item) $rows[]=[na3_btn(na3_status($item['status']).' | '.na3_date($item['time']),'na3_histview_'.$item['time'].'_'.$page)];
        $nav=[]; if($page) $nav[]=na3_btn('⬅ قبلی','na3_hist_'.($page-1)); if(count($list)>6) $nav[]=na3_btn('➡ بعدی','na3_hist_'.($page+1)); if($nav) $rows[]=$nav;
        $rows[]=na3_nav(); na3_show($id,$mid,"🗂 <b>تاریخچه همکاری</b>\n".($list?'پرونده موردنظر را انتخاب کنید.':'هنوز سابقه‌ای ندارید.'),$rows); return;
    }
    if (preg_match('/^na3_histview_(\d{1,20})(?:_(\d{1,6}))?$/D',$cb,$m)) {
        $record=na3_one('SELECT * FROM requestagent WHERE id=? AND time=?',[$id,$m[1]])??na3_one('SELECT * FROM nuro_agent_history WHERE id=? AND time=?',[$id,$m[1]]);
        if(!$record) throw new DomainException('پرونده پیدا نشد.');
        if ($r && $r['time']===$record['time'] && $record['status']==='accept' && $user['agent']==='f') $record['status']='expired';
        na3_show($id,$mid,na3_card($record),[na3_nav('na3_hist_'.($m[2]??'0'))]); return;
    }
    if ($cb==='na3_terms' || $cb==='na3_faq') {
        $body=$cb==='na3_terms'?"📖 <b>شرایط همکاری</b>\n• اطلاعات واقعی و قابل بررسی ثبت کنید.\n".nxTerms()."\n• قیمت خرید مطابق نوع نمایندگی و تعرفه فعال ربات است.\n• نشان فعالیت برنزی، نقره‌ای (۳۰ سرویس) و طلایی (۱۰۰ سرویس) صرفاً نمایشی است و قیمت را تغییر نمی‌دهد.":"❓ <b>سوالات متداول</b>\n<b>زمان بررسی چقدر است؟</b>\nپس از بررسی تیم، نتیجه در ربات اعلام می‌شود.\n<b>درخواست رد شود چه کنم؟</b>\nدلیل رد را در پرونده ببینید و دوباره درخواست دهید.\n<b>آیا خرید عمده فعال است؟</b>\nاگر مدیر فعال کرده باشد در پنل نمایندگی نمایش داده می‌شود.\n<b>تعرفه نمایندگی چقدر است؟</b>\nپس از فعال‌سازی طبق سطح و تعرفه‌های ربات قابل مشاهده است.";
        na3_show($id,$mid,$body,[[na3_support()],na3_nav()]); return;
    }
    if ($cb==='na3_resume') {
        $draft=na3_one('SELECT * FROM nuro_agent_draft WHERE id=?',[$id]);
        if (!check_active_btn($setting['keyboardmain'],'text_requestagent') || !na3_can_apply($user,$r)
            || !$draft || time()-(int)$draft['updated_at']>86400) {
            throw new DomainException('فرم قابل ادامه نیست. وضعیت درخواست را از مرکز همکاری بررسی کنید.');
        }
        na3_step($id,'na3_form');
        na3_form($id,$draft,$mid);
        return;
    }
    if ($cb==='na3_new') {
        if (!check_active_btn($setting['keyboardmain'],'text_requestagent') || !na3_can_apply($user,$r)) throw new DomainException('امکان ثبت درخواست جدید نیست؛ پرونده فعلی را پیگیری کنید.');
        $token=bin2hex(random_bytes(8)); $fee=na3_price();
        $pdo->beginTransaction();
        try {
            $locked=na3_one('SELECT agent FROM user WHERE id=? FOR UPDATE',[$id]); $current=na3_current($id,true);
            if (!na3_can_apply($locked,$current)) throw new DomainException('قبلاً درخواست ثبت شده است.');
            na3_query('DELETE FROM nuro_agent_draft WHERE id=?',[$id]);
            na3_query("INSERT INTO nuro_agent_draft (id,token,phase,fee,message_id,updated_at) VALUES (?,?,'name',?,?,?)",[$id,$token,$fee,$mid,time()]);
            na3_step($id,'na3_form'); $pdo->commit();
        } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        na3_form($id,na3_one('SELECT * FROM nuro_agent_draft WHERE id=?',[$id]),$mid); return;
    }
    if ($cb==='nuro_agent_submit' || ($user['step']==='getagentrequest' || $user['step']==='nuro_agent_confirm')) {
        na3_reset($id); na3_menu($id,$mid); return;
    }
    $draft=na3_one('SELECT * FROM nuro_agent_draft WHERE id=?',[$id]);
    if (!$draft && $r && preg_match('/^na3_f_[a-f0-9]{16}_submit_n2?$/D',$cb)) { na3_show($id,$mid,na3_card($r),[[na3_btn('🔎 پیگیری درخواست','na3_track')],na3_nav()]); return; }
    if (!$draft || $user['step']!=='na3_form' || time()-(int)$draft['updated_at']>86400) throw new DomainException('این فرم منقضی شده است. درخواست جدید را باز کنید.');
    $phase=$draft['phase']; $token=$draft['token']; $change=[]; $next=$phase;
    if ($cb) {
        if (!preg_match('/^na3_f_([a-f0-9]{16})_(cancel|back|skip|level_n2?|review|submit_n2?|e_(?:new|some|pro)|v_(?:low|mid|high|max))$/D',$cb,$m) || $m[1]!==$token) throw new DomainException('این دکمه به فرم فعلی تعلق ندارد.');
        $a=$m[2];
        if ($a==='cancel') { na3_reset($id); na3_menu($id,$mid); return; }
        if($phase==='confirm' && $a==='review'){na3_form($id,$draft,$mid);return;}
        if($phase==='confirm' && in_array($a,['level_n','level_n2'],true)){
            $pro=$a==='level_n2';
            $base='na3_f_'.$token.'_';
            $body='💼 <b>'.n10Level($pro)."</b>\n".nxMoney(nxRates()[$pro?'n2':'n'])."\n".n5('پرداخت پس از تأیید مدیر','Pay after approval','Оплата после одобрения','批准后付款');
            na3_show($id,$mid,$body,[[na3_btn(n5('✅ ثبت نهایی','✅ Submit application','✅ Отправить заявку','✅ 确认提交'),$base.($pro?'submit_n2':'submit_n'))],
                [na3_btn(nvText('prev'),$base.'review'),na3_btn(nvText('cancel'),$base.'cancel')]]);
            return;
        }
        if (in_array($a,['submit_n','submit_n2'],true) && $phase==='confirm') {
            if (!check_active_btn($setting['keyboardmain'],'text_requestagent')) throw new DomainException('ثبت درخواست فعلاً غیرفعال است.');
            $record=na3_submit($id,$token,$username,$a);
            na3_show($id,$mid,"✅ <b>درخواست شما ثبت شد</b>\n".na3_card($record),[[na3_btn('🔎 پیگیری درخواست','na3_track'),na3_btn('🗂 تاریخچه','na3_hist_0')],na3_nav()]);
            foreach($admins as $admin) if (na3_admin_allowed($admin)) sendmessage($admin,na3_card($record,true),na3_markup(na3_admin_rows($record)),'HTML');
            return;
        }
        if ($a==='back') $next=['experience'=>'name','volume'=>'experience','note'=>'volume','confirm'=>'note'][$phase]??'name';
        elseif ($phase==='experience' && str_starts_with($a,'e_')) { $change['experience']=substr($a,2); $next='volume'; }
        elseif ($phase==='volume' && str_starts_with($a,'v_')) { $change['volume']=substr($a,2); $next='note'; }
        elseif ($phase==='note' && $a==='skip') { $change['note']=''; $next='confirm'; }
        else throw new DomainException('این مرحله دیگر فعال نیست.');
    } else {
        $text=trim((string)$text);
        if ($phase==='name' && mb_strlen($text)>=2 && mb_strlen($text)<=80 && !str_contains($text,"\n")) { $change['name']=$text; $next='experience'; }
        elseif ($phase==='note' && $text!=='' && mb_strlen($text)<=200) { $change['note']=$text; $next='confirm'; }
        else { na3_form($id,$draft,0,'ورودی نامعتبر است؛ متن یا گزینه مناسب همین مرحله را وارد کنید.'); return; }
    }
    $set=['phase=?','updated_at=?']; $args=[$next,time()];
    foreach($change as $col=>$value) { $set[]=$col.'=?'; $args[]=$value; }
    $args=array_merge($args,[$id,$token,$phase]);
    $updated=na3_query('UPDATE nuro_agent_draft SET '.implode(',',$set).' WHERE id=? AND token=? AND phase=?',$args);
    if ($updated->rowCount()!==1) throw new DomainException('مرحله تغییر کرده است؛ فرم را دوباره باز کنید.');
    na3_form($id,na3_one('SELECT * FROM nuro_agent_draft WHERE id=?',[$id]),$mid);
}
function na3_route($id,$messageId,$cb,$text,$user,$setting,$username,$admins,$chatType) {
    global $callback_query_id,$textbotlang;
    if ($chatType!=='private') return false;
    $cb=(string)$cb; $text=(string)$text; $step=$user['step']??'';
    $admin=str_starts_with($cb,'na3_a_') || preg_match('/^(addagentrequest|rejectrequesta|setagenttype)_/D',$cb) || ($cb==='' && $step==='na3_admin_input' && !str_starts_with($text,'/'));
    if ($cb==='' && $text==='/agents' && in_array($id,$admins)) { $admin=true; $cb='na3_a_dashboard'; }
    $normal=str_starts_with($cb,'na3_') || in_array($cb,['requestagent','agentpanel','nuro_agent_submit','selectname'],true);
    if ($cb==='' && $text!=='' && nuroPlainIcons($text)===nuroPlainIcons($textbotlang['textbot']['requestAgent']??'')) { $normal=true; $cb='na3_menu'; }
    if ($cb==='' && $text===($textbotlang['textbot']['agentPanel']??null)) { $normal=true; $cb='na3_dash'; }
    if ($cb==='' && $text===($textbotlang['users']['agent']['customnameusername']??null)) { $normal=true; $cb='selectname'; }
    if ($cb==='' && in_array($step,['na3_form','getagentrequest','nuro_agent_confirm','selectusernamecustom'],true) && !str_starts_with($text,'/') && $text!==($textbotlang['users']['backbtn']??null)) $normal=true;
    if (!$admin && !$normal) return false;
    // A reply message ID belongs to the user, never attempt to edit it.
    $mid=empty($callback_query_id)?0:(int)$messageId;
    if (!empty($callback_query_id)) telegram('answerCallbackQuery',['callback_query_id'=>$callback_query_id]);
    try {
        if ($admin) na3_admin_handle($id,$mid,$cb,$text,$step);
        else na3_user_handle($id,$mid,$cb,$text,$user,$setting,$username,$admins);
    } catch (DomainException $e) {
        $body='❗ '.na3_h($e->getMessage());
        if ($admin && na3_admin_allowed($id)) {
            $d=na3_one('SELECT * FROM nuro_agent_admin_draft WHERE admin_id=?',[$id]);
            if ($d && $step==='na3_admin_input' && !$cb) na3_show($id,$d['message_id'],$body."\nدوباره وارد کنید.",[[na3_btn('⬅ بازگشت بدون ذخیره','na3_a_cancel')]]);
            else na3_show($id,$mid,$body,[[na3_btn('⬅ فهرست درخواست‌ها','na3_a_list_waiting_0')]]);
        } else na3_show($id,$mid,$body,[[na3_btn('👛 کیف پول','wallet_home'),na3_btn('🔎 پیگیری درخواست','na3_track')],[na3_btn('▶️ ادامه فرم','na3_resume'),na3_btn('📝 فرم جدید','na3_new')],na3_nav()]);
    } catch(Throwable $e) {
        error_log('NURO Stage3B: '.get_class($e).' '.$e->getMessage());
        na3_show($id,$mid,'❗ عملیات کامل نشد. وضعیت پرونده را دوباره بررسی کنید.',[$admin?[na3_btn('⬅ مدیریت درخواست‌ها','na3_a_list_waiting_0')]:na3_nav()]);
    }
    return true;
}

const NX_MEMBERSHIP_SECONDS = 30 * 86400;
const NX_RENEWAL_WINDOW = 5 * 86400;
const NX_REMINDER_WINDOW = 2 * 86400;

function nxInExpiryWindow(int $expiry, int $now, int $window): bool
{
    $remaining = $expiry - $now;
    return $remaining > 0 && $remaining <= $window;
}

function nxNextExpiry(int $expiry, int $now): int
{
    return max($expiry, $now) + NX_MEMBERSHIP_SECONDS;
}

function nxMembershipText(int $expiry, int $now): string
{
    $seconds = max(0, $expiry - $now);
    $days = intdiv($seconds, 86400);
    $hours = intdiv($seconds % 86400, 3600);
    $minutes = intdiv($seconds % 3600 + 59, 60);
    $remaining = $days || $hours
        ? n7Num($days).' '.n5('روز','days','дн.','天').' · '.n7Num($hours).' '.n5('ساعت','hours','ч.','小时')
        : n7Num($minutes).' '.n5('دقیقه','minutes','мин.','分钟');
    if ($expiry <= $now) $remaining = n5('منقضی','Expired','Истекла','已过期');
    $date = (new DateTimeImmutable('@'.$expiry))->setTimezone(new DateTimeZone('Asia/Tehran'));
    $display = nuroUiLanguage() === 'fa' && function_exists('jdate')
        ? jdate('Y/m/d H:i', $expiry, '', 'Asia/Tehran', 'fa') : $date->format('Y/m/d H:i');
    return '⏳ '.n5('اعتبار باقی‌مانده','Time remaining','Осталось','剩余时间').' · '.$remaining
        ."\n📅 ".n5('پایان اعتبار','Expires','Истекает','到期').' · '.$display
        .' ('.n5('تهران','Tehran','Тегеран','德黑兰').')';
}

function nxSyncMembership(array $user): array
{
    if (!in_array($user['agent'] ?? '', ['n','n2'], true)) return $user;
    $now = time();
    $expiry = (int) ($user['expire'] ?? 0);
    if ($expiry > $now) return $user;
    if ($expiry === 0) {
        $stmt = na3_query("UPDATE user SET expire=? WHERE id=? AND agent IN ('n','n2') AND (expire IS NULL OR expire='' OR expire='0')",
            [nxNextExpiry(0, $now), $user['id']]);
    } else {
        $stmt = na3_query("UPDATE user SET agent='f',pricediscount='0' WHERE id=? AND agent IN ('n','n2') AND expire=?",
            [$user['id'], $expiry]);
    }
    clearSelectCache('user');
    return na3_one('SELECT * FROM user WHERE id=?', [$user['id']]) ?? $user;
}

function nxRenewalQuote(string $id): array
{
    global $pdo;
    $pdo->beginTransaction();
    try {
        $u = na3_one('SELECT * FROM user WHERE id=? FOR UPDATE', [$id]);
        $r = na3_current($id, true);
        $expiry = (int) ($u['expire'] ?? 0);
        $tier = $u['agent'] ?? '';
        if ($tier === 'f' && $expiry > 0 && $expiry <= time() && ($r['status'] ?? '') === 'accept') {
            $tier = $r['type'];
        }
        if (!$expiry || !in_array($tier, ['n','n2'], true)) {
            throw new DomainException(n5('اشتراک قابل تمدید پیدا نشد.','No renewable membership.','Нет подписки для продления.','没有可续费的会员。'));
        }
        $now = time();
        if ($expiry > $now && !nxInExpiryWindow($expiry, $now, NX_RENEWAL_WINDOW)) {
            throw new DomainException(n5(
                'تمدید از ۵ روز مانده به پایان اعتبار فعال می‌شود.',
                'Renewal opens 5 days before expiry.',
                'Продление доступно за 5 дней до истечения.',
                '到期前5天开放续费。'
            ));
        }
        $order = na3_one("SELECT * FROM nuro12_orders WHERE uid=? AND upg=2 AND stamp=? AND tier=? AND state='due' AND deadline>? ORDER BY created DESC LIMIT 1",
            [$id,$expiry,$tier,$now]);
        if (!$order) {
            $ref = bin2hex(random_bytes(8));
            $price = nxRates()[$tier];
            na3_query("INSERT INTO nuro12_orders(ref,uid,stamp,upg,tier,amount,state,created,deadline) VALUES(?,?,?,2,?,?,'due',?,?)",
                [$ref,$id,$expiry,$tier,$price,$now,$now+86400]);
            $order = na3_one('SELECT * FROM nuro12_orders WHERE ref=?',[$ref]);
        }
        $pdo->commit();
        return $order;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function nxRates(){
    $a=na3_one('SELECT * FROM nuro12_rates WHERE id=1');
    $s=(int)$a['standard_fee']; $p=(int)$a['advanced_fee'];
    if($s<=0||$p<=$s)throw new DomainException('تعرفه نامعتبر');
    return ['n'=>$s,'n2'=>$p,'up'=>$p-$s];
}
function nxMoney($v){return n7Num(number_format($v)).n5(' تومان',' toman',' томан',' 托曼');}
function nxTerms(){
    $a=nxRates();
    return n10Level(false).' · '.nxMoney($a['n'])."\n".n10Level(true).' · '.nxMoney($a['n2'])."\n".n5('ثبت رایگان است. پس از تأیید مدیر، ۲۴ ساعت برای پرداخت فرصت دارید. اعتبار از پرداخت موفق، ۳۰ روز است.','Apply free. Pay within 24 hours of approval.','Заявка бесплатна. Оплатите в течение 24 часов после одобрения.','免费申请。审核通过后请在24小时内付款。');
}
function nxNew($id,$stamp,$up,$tier){
    $ref=bin2hex(random_bytes(8));
    na3_query("INSERT INTO nuro12_orders(ref,uid,stamp,upg,tier,amount,state,created) VALUES(?,?,?,?,?,?,'review',?)",[$ref,$id,$stamp,(int)$up,$tier,nxRates()[$up?'up':$tier],time()]);
    return $ref;
}
function nxOpen($id){
    return na3_one("SELECT * FROM nuro12_orders WHERE uid=? AND upg IN (0,1) AND state IN ('review','due') ORDER BY created DESC LIMIT 1",[$id]);
}
function nxChange($id,$ref,$op,$actor,$tier='',$reason=''){
    global $pdo;
    $pdo->beginTransaction();
    try{
        $u=na3_one('SELECT * FROM user WHERE id=? FOR UPDATE',[$id]);
        $r=na3_current($id,true);
        $o=na3_one('SELECT * FROM nuro12_orders WHERE uid=? AND ref=? FOR UPDATE',[$id,$ref]);
        if(!$u||!$o)throw new DomainException('Invalid invoice');
        $up=(int)$o['upg']===1; $renew=(int)$o['upg']===2; $stamp=$o['stamp'];
        $valid=$up?($u['agent']==='n' && (!$u['expire'] || (int)$u['expire']>time()) && (string)($r['time']??0)===(string)$stamp):($u['agent']==='f' && ($r['status']??'')==='waiting' && (string)$r['time']===(string)$stamp);
        if ($renew) {
            $sameTier = $u['agent'] === $o['tier'] || ($u['agent'] === 'f' && (int) $u['expire'] <= time()
                && ($r['status'] ?? '') === 'accept' && $r['type'] === $o['tier']);
            $valid = $sameTier && (int) $u['expire'] > 0 && (int) $u['expire'] === (int) $stamp;
        }

        if(!in_array($o['state'],['review','due'],true)){$pdo->commit();return $o;}
        if(!$valid||($o['state']==='due'&&time()>=(int)$o['deadline'])){
            na3_query("UPDATE nuro12_orders SET state='expired' WHERE ref=?",[$ref]);
            if(!$up&&!$renew)na3_query("UPDATE requestagent SET status='reject' WHERE id=? AND time=? AND status='waiting'",[$id,$stamp]);
        }elseif($op==='yes'||$op==='no'){
            if($renew || !na3_admin_allowed($actor)||$o['state']!=='review'||($op==='yes'&&!in_array($tier,$up?['n2']:['n','n2'],true)))throw new DomainException('Invalid review');
            if($op==='yes'){
                $amount=$tier===$o['tier']?$o['amount']:nxRates()[$tier];
                na3_query("UPDATE nuro12_orders SET state='due',amount=?,tier=?,deadline=?,reviewer=? WHERE ref=?",[$amount,$tier,time()+86400,$actor,$ref]);
            }else{
                na3_query("UPDATE nuro12_orders SET state='rejected',reviewer=? WHERE ref=?",[$actor,$ref]);
                if(!$up&&!$renew)na3_query("UPDATE requestagent SET status='reject' WHERE id=? AND time=?",[$id,$stamp]);
            }
            if(!$up)na3_query('INSERT INTO nuro_agent_detail(id,stamp,review_by,reviewed_at,reason) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE review_by=VALUES(review_by),reviewed_at=VALUES(reviewed_at),reason=VALUES(reason)',[$id,$stamp,$actor,time(),$reason]);
        }elseif($op==='pay'&&$o['state']==='due'&&(string)$actor===(string)$id){
            $price=(int)$o['amount'];
            if($price>0&&(int)$u['Balance']>=$price){
                if(!deductBalance($id,$price,['source'=>'agent_application_fee','reference'=>$ref,'actor_id'=>$id,'description'=>'Partner '.$o['tier'],'event_key'=>'nx12:'.$ref]))throw new RuntimeException('Debit failed');
                if($renew){
                    na3_query('UPDATE user SET agent=?,expire=? WHERE id=?',[$o['tier'],nxNextExpiry((int)$u['expire'],time()),$id]);
                }elseif($up){
                    na3_query("UPDATE user SET agent='n2' WHERE id=?",[$id]);
                    na3_query("UPDATE requestagent SET type='n2' WHERE id=? AND time=? AND status='accept'",[$id,$stamp]);
                }else{
                    na3_query("UPDATE user SET agent=?,expire=? WHERE id=?",[$o['tier'],nxNextExpiry(0,time()),$id]);
                    na3_query("UPDATE requestagent SET status='accept',type=?,price=? WHERE id=? AND time=?",[$o['tier'],$price,$id,$stamp]);
                }
                na3_query("UPDATE nuro12_orders SET state='paid' WHERE ref=?",[$ref]);
            }
        }
        $out=na3_one('SELECT * FROM nuro12_orders WHERE ref=?',[$ref]);
        $pdo->commit();if(function_exists('clearSelectCache')){clearSelectCache('user');clearSelectCache('requestagent');}return $out;
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
}
function nxView($o,$mid=0,$warn=false){
    $id=$o['uid'];$ref=$o['ref'];$save=$GLOBALS['user']??null;
    try{
        $GLOBALS['user']=na3_one('SELECT lang,Balance,agent FROM user WHERE id=?',[$id]);
        $due=$o['state']==='due'; $rows=[];
        $body=match($o['state']){
            'review'=>n5('در انتظار بررسی','Pending review','На рассмотрении','等待审核'),
            'due'=>n5('تأیید شد · در انتظار پرداخت','Approved · Awaiting payment','Одобрено · Ожидается оплата','已批准 · 待付款'),
            'paid'=>n5('پرداخت موفق · فعال شد','Paid · Activated','Оплачено · Активировано','已付款 · 已激活'),
            'rejected'=>n5('درخواست رد شد','Declined','Отклонено','已拒绝'),
            default=>n5('فاکتور منقضی شد','Invoice expired','Счёт истёк','账单已过期')};
        $renew = (int) $o['upg'] === 2;
        $body='<b>'.$body."</b>\n".($renew ? n5('تمدید ۳۰روزه','30-day renewal','Продление на 30 дней','续费30天').' · ' : ((int)$o['upg']===1?n5('ارتقا','Upgrade','Повышение','升级').' · ':'' )).n10Level($o['tier']==='n2').' ┃ '.nxMoney($o['amount'])."\n<code>".$ref.'</code>';
        if($o['state']==='rejected'&&!$o['upg']){
            $d=na3_detail(['id'=>$id,'time'=>$o['stamp']]);
            if(!empty($d['reason']))$body.="\n".na3_h($d['reason']);
        }
        if($due){
            if ((int)$o['upg'] !== 1) {
                $body .= "\n".n5('مدت: ۳۰ روز','Term: 30 days','Срок: 30 дней','有效期：30天');
                $body .= "\n".nxMembershipText(nxNextExpiry($renew ? (int)$o['stamp'] : 0,time()),time());
            }
            $body.="\n⏳ ".gmdate('Y-m-d H:i',$o['deadline']).' UTC';
            if((int)$GLOBALS['user']['Balance']<$o['amount']){
                $body.="\n".n5('کیف پول را شارژ کنید، سپس همین فاکتور را پرداخت کنید.','Top up, then pay this invoice.','Пополните кошелёк и оплатите этот счёт.','充值后请返回支付此账单。');
                $rows[]=[na3_btn(nvText('fund'),'Add_Balance')];
            }
            $rows[]=[na3_btn(n5('پرداخت از کیف پول','Pay from wallet','Оплатить из кошелька','钱包支付').' · '.nxMoney($o['amount']),'na3_pay_'.$ref)+['style'=>'success']];
        }
        $rows[]=na3_nav(in_array($GLOBALS['user']['agent'],['n','n2'])?'na3_dash':'na3_menu');
        na3_show($id,$mid,$body,$rows);
    }finally{$GLOBALS['user']=$save;}
}
function nxReviewRow($ref){return [na3_btn('تأیید ارتقا','na3_a_up_yes_'.$ref),na3_btn('رد','na3_a_up_no_'.$ref)];}
function nxFind($id,$stamp){return na3_one('SELECT * FROM nuro12_orders WHERE uid=? AND stamp=? AND upg=0',[$id,$stamp]);}

if(PHP_SAPI==='cli' && realpath($_SERVER['SCRIPT_FILENAME']??'')===__FILE__ && ($argv[1]??'')==='tick12'){
    chdir(__DIR__);require_once 'botapi.php';
    if(!na3_one("SELECT GET_LOCK('nuro12_tick',0) AS ok")['ok'])exit;
    $now=time();
    foreach(na3_query("SELECT o.*,u.lang FROM nuro12_orders o JOIN user u ON u.id=o.uid WHERE o.state='due' AND (o.deadline<=? OR (o.deadline<=? AND o.reminded=0)) ORDER BY o.deadline LIMIT 100",[$now,$now+7200])->fetchAll(PDO::FETCH_ASSOC) as $item){
        $o=nxChange($item['uid'],$item['ref'],'show',0);
        if($o['state']!=='due')continue;
        $msg=['fa'=>'یادآوری پرداخت نمایندگی · کمتر از دو ساعت باقی مانده','en'=>'Partner invoice due in under 2 hours','ru'=>'До окончания оплаты осталось менее 2 часов','zh'=>'代理账单将在两小时内到期'];
        $res=sendmessage($item['uid'],($msg[$item['lang']]??$msg['fa'])."\n<code>".$item['ref'].'</code>',na3_markup([[na3_btn('🧾 '.number_format($item['amount']),'na3_track')]]),'HTML');
        if(!empty($res['ok']))na3_query('UPDATE nuro12_orders SET reminded=? WHERE ref=?',[time(),$item['ref']]);
    }
}

function nxBadge($count){
    $badge=na3_badge($count);
    if(nuroUiLanguage()!=='fa')return $badge;
    return preg_replace('/([۰-۹]+\/[۰-۹]+)/u',"\u{2066}$1\u{2069}",mb_substr($badge,2)).' '.mb_substr($badge,0,1);
}
