<?php
// NURO 0.9.0-beta.11A — admin support centre, existing database schema.
function ns11_q($pdo,$sql,$args=[]){$q=$pdo->prepare($sql);$q->execute($args);return $q;}
function ns11_one($pdo,$sql,$args=[]){return ns11_q($pdo,$sql,$args)->fetchColumn();}
function ns11_h($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function ns11_fa($s){return strtr((string)$s,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);}
function ns11_num($n){return ns11_fa(number_format((int)$n));}
function ns11_btn($label,$action,$icon='5960671702059848143'){
    if(strlen($action)>64)throw new LogicException('callback length');
    return ['text'=>$label,'callback_data'=>$action,'icon_custom_emoji_id'=>$icon];
}
function ns11_homebtn(){return ns11_btn('بازگشت به مرکز پشتیبانی','ns11_home');}
function ns11_adminbtn(){return ns11_btn('بازگشت به مدیریت','ns11_exit');}
function ns11_role($pdo,$id){return ns11_one($pdo,'SELECT rule FROM admin WHERE id_admin=?',[(string)$id]);}
function ns11_dept($pdo,$id,$lock=false){
    return ns11_q($pdo,'SELECT id,idsupport,name_departman FROM departman WHERE id=?'.($lock?' FOR UPDATE':''),[(string)$id])->fetch(PDO::FETCH_ASSOC)?:null;
}
function ns11_counts($pdo,$dept=null){
    $sql='SELECT status,COUNT(*) AS n FROM support_message';$args=[];
    if($dept!==null){$sql.=' WHERE BINARY name_departman=? AND BINARY idsupport=?';$args=[$dept['name_departman'],$dept['idsupport']];}
    $r=ns11_q($pdo,$sql.' GROUP BY status',$args)->fetchAll(PDO::FETCH_KEY_PAIR);
    $out=['Unseen'=>0,'Pending'=>0,'Customerresponse'=>0,'Answered'=>0,'close'=>0];
    foreach($r as $k=>$n)$out[$k]=(int)$n;
    return $out;
}
function ns11_waiting($c){return ($c['Unseen']??0)+($c['Pending']??0)+($c['Customerresponse']??0);}
function ns11_countbody($c){
    return "📥 پیام جدید: ".ns11_num($c['Unseen'])."\n⏳ در انتظار بررسی: ".ns11_num($c['Pending'])."\n💬 پاسخ کاربر: ".ns11_num($c['Customerresponse'])."\n✅ پاسخ‌داده‌شده: ".ns11_num($c['Answered'])."\n🔒 بسته‌شده: ".ns11_num($c['close']);
}
function ns11_config($pdo,$key,$lock=false){
    $v=ns11_one($pdo,"SELECT value FROM config WHERE scope='setting' AND name=?".($lock?' FOR UPDATE':''),[$key]);
    return $v===false?null:(string)$v;
}
function ns11_username($s){
    $s=trim((string)$s);
    $s=preg_replace('~^(?:https://t\.me/|@)~i','',$s);
    return preg_match('/^[A-Za-z][A-Za-z0-9_]{4,31}$/D',$s)?$s:null;
}
function ns11_recipient($pdo,$id){
    if(!preg_match('/^[1-9][0-9]{0,15}$/D',(string)$id))return false;
    return in_array(ns11_role($pdo,$id),['administrator','support'],true)
      && (bool)ns11_one($pdo,'SELECT 1 FROM user WHERE id=? LIMIT 1',[(string)$id]);
}
function ns11_name($s){
    $s=trim((string)$s);
    if($s===''||mb_strlen($s)>60||preg_match('/[\p{Cc}\x{202A}-\x{202E}\x{2066}-\x{2069}]/u',$s)||str_contains($s,'<')||str_contains($s,'>'))return null;
    return $s;
}
function ns11_id($s){
    $s=strtr(trim((string)$s),['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
    return preg_match('/^[1-9][0-9]{0,15}$/D',$s)?$s:null;
}
function ns11_snapshot($r){return $r===null?null:hash('sha256',json_encode([(string)$r['id'],(string)$r['idsupport'],(string)$r['name_departman']],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));}
function ns11_draft($pdo,$id){
    $r=ns11_q($pdo,'SELECT step,Processing_value FROM user WHERE id=?',[(string)$id])->fetch(PDO::FETCH_ASSOC);
    if(!$r||!in_array($r['step'],['ns11_input','ns11_confirm'],true))return [];
    $d=json_decode($r['Processing_value'],true);
    return is_array($d)&&isset($d['token'],$d['kind'],$d['expires'])&&$d['expires']>=time()?$d:[];
}
function ns11_save($pdo,$id,$d,$step){
    ns11_q($pdo,'UPDATE user SET step=?,Processing_value=? WHERE id=?',[$step,json_encode($d,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
}
function ns11_clear($pdo,$id){
    ns11_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? AND step IN ('ns11_input','ns11_confirm','idsupportset','getidadmindep','getdeparteman','getremovedep')",[(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
}
function ns11_newdraft($kind,$mid,$extra=[]){
    return array_merge(['kind'=>$kind,'token'=>bin2hex(random_bytes(8)),'expires'=>time()+900,'mid'=>(int)$mid],$extra);
}
function ns11_page($n,$total,$size=6){return min(max(0,(int)$n),max(0,(int)ceil($total/$size)-1));}
function ns11_nav($p,$total,$route,$size=6){
    $a=[];if($p>0)$a[]=ns11_btn('قبلی',$route.($p-1));
    if(($p+1)*$size<$total)$a[]=ns11_btn('بعدی',$route.($p+1),'5895383238473421210');
    return $a;
}
function ns11_mode($v){return $v==='onpvsupport'?'گفت‌وگوی مستقیم':'ارسال پیام از ربات';}
function ns11_screen($pdo,$a){
    $rows=[];$home=ns11_homebtn();$body='';
    if($a==='ns11_home'){
        $c=ns11_counts($pdo);
        $deps=ns11_one($pdo,'SELECT COUNT(*) FROM departman');
        $staff=ns11_one($pdo,"SELECT COUNT(DISTINCT NULLIF(idsupport,'')) FROM departman");
        $body="<b>🎧 نوروتونل | مرکز پشتیبانی</b>\nمدیریت مسیر ارتباط کاربران با تیم پاسخ‌گویی\n\n📂 دپارتمان‌ها: <b>".ns11_num($deps)."</b>\n👥 مقاصد پاسخ‌گویی: <b>".ns11_num($staff)."</b>\n📥 پیام‌های نیازمند رسیدگی: <b>".ns11_num(ns11_waiting($c))."</b>\n\nروش ارتباط: ".ns11_mode(ns11_config($pdo,'statussupportpv'));
        $rows=[
            [ns11_btn('دپارتمان‌ها','ns11_deps:0','6039630677182254664'),ns11_btn('تیم پشتیبانی','ns11_team:0','6032609071373226027')],
            [ns11_btn('گزارش پیام‌ها','ns11_report','5936143551854285132'),ns11_btn('تنظیمات ارتباط','ns11_settings','5904258298764334001')],
            [ns11_btn('به‌روزرسانی','ns11_home','5769248574499983619'),ns11_adminbtn()]
        ];
    }elseif($a==='ns11_report'){
        $c=ns11_counts($pdo);
        $body="<b>📊 گزارش پشتیبانی</b>\n\n".ns11_countbody($c)."\n\nکل پیام‌های ثبت‌شده: <b>".ns11_num(array_sum($c))."</b>\nاین آمار شمار پیام‌هاست، نه تعداد پرونده‌های مستقل.";
        $rows=[[ns11_btn('به‌روزرسانی','ns11_report','5769248574499983619'),$home]];
    }elseif(preg_match('/^ns11_deps:([0-9]{1,6})$/D',$a,$m)){
        $n=(int)ns11_one($pdo,'SELECT COUNT(*) FROM departman');$p=ns11_page($m[1],$n);$o=$p*6;
        $list=ns11_q($pdo,'SELECT id,name_departman FROM departman ORDER BY id LIMIT 6 OFFSET '.$o)->fetchAll(PDO::FETCH_ASSOC);
        $body="<b>📂 مدیریت دپارتمان‌ها</b>\n".ns11_num($n)." دپارتمان ثبت‌شده | صفحه ".ns11_num($p+1);
        if(!$list)$body.="\n\nهنوز دپارتمانی ثبت نشده است.";
        $pair=[];foreach($list as $r){
            $b=ns11_btn(mb_substr($r['name_departman'],0,28),'ns11_dep:'.$r['id'].':'.$p,'6039630677182254664');
            $pair[]=$b;if(count($pair)===2){$rows[]=$pair;$pair=[];}
        }if($pair)$rows[]=$pair;
        $nav=ns11_nav($p,$n,'ns11_deps:');if($nav)$rows[]=$nav;
        $rows[]=[ns11_btn('ایجاد دپارتمان','ns11_new','6032924188828767321'),$home];
    }elseif(preg_match('/^ns11_dep:([1-9][0-9]{0,9}):([0-9]{1,6})$/D',$a,$m)){
        $r=ns11_dept($pdo,$m[1]);$back=ns11_btn('بازگشت به دپارتمان‌ها','ns11_deps:'.$m[2]);
        if(!$r)return ['دپارتمان پیدا نشد یا حذف شده است.',[[$back,$home]]];
        $c=ns11_counts($pdo,$r);$valid=ns11_recipient($pdo,$r['idsupport']);
        $body="<b>📂 ".ns11_h($r['name_departman'])."</b>\n\nمسئول فعلی: <code>".ns11_h($r['idsupport'])."</code>\n".($valid?'✅ مسئول ثبت‌شده و دارای نقش پشتیبانی است.':'❗ مقصد قدیمی یا بدون نقش معتبر؛ بررسی کنید.')."\n\nپیام‌های نیازمند رسیدگی: ".ns11_num(ns11_waiting($c))."\nکل پیام‌ها با عنوان و مسئول فعلی: ".ns11_num(array_sum($c))."\n\nتغییر مسئول یا عنوان فقط بر پیام‌های جدید اثر دارد.";
        $suffix=$m[1].':'.$m[2];
        $rows=[[ns11_btn('ویرایش نام','ns11_rename:'.$suffix,'6039779802741739617'),ns11_btn('تغییر مسئول','ns11_assign:'.$suffix,'6032994772321309200')],[ns11_btn('حذف دپارتمان','ns11_delete:'.$suffix,'6039522349517115015')],[$back,$home]];
    }elseif(preg_match('/^ns11_team:([0-9]{1,6})$/D',$a,$m)){
        $n=(int)ns11_one($pdo,"SELECT COUNT(DISTINCT NULLIF(idsupport,'')) FROM departman");$p=ns11_page($m[1],$n);$o=$p*6;
        $list=ns11_q($pdo,"SELECT idsupport,COUNT(*) n FROM departman WHERE idsupport<>'' GROUP BY idsupport ORDER BY idsupport LIMIT 6 OFFSET ".$o)->fetchAll(PDO::FETCH_ASSOC);
        $body="<b>👥 تیم پشتیبانی</b>\nمقاصد فعلی دپارتمان‌ها: ".ns11_num($n)."\n\n";
        foreach($list as $r){
            $role=ns11_role($pdo,$r['idsupport']);
            $label=$role==='administrator'?'مدیر':($role==='support'?'پشتیبان':'مقصد قدیمی');
            $body.="<code>".ns11_h(mb_substr($r['idsupport'],0,50))."</code> | ".$label."\n".ns11_num($r['n'])." دپارتمان\n";
        }
        if(!$list)$body.='هنوز مسئولی به دپارتمان‌ها اختصاص نیافته است.';
        $nav=ns11_nav($p,$n,'ns11_team:');if($nav)$rows[]=$nav;
        $rows[]=[ns11_btn('مدیریت دپارتمان‌ها','ns11_deps:0','6039630677182254664'),$home];
    }elseif($a==='ns11_settings'){
        $name=ns11_config($pdo,'id_support');$mode=ns11_config($pdo,'statussupportpv');
        $body="<b>⚙ تنظیمات ارتباط</b>\n\nروش فعلی: ".ns11_mode($mode)."\nشناسه پشتیبانی مستقیم: <code>".ns11_h($name===null||$name===''?'تنظیم نشده':mb_substr($name,0,100))."</code>\n\nشناسه بالا برای مسیر پشتیبانی مستقیم ربات است. مسیر گفت‌وگوی آنلاین نوروتل در بخش کاربر جداگانه مدیریت خواهد شد.";
        $rows=[[ns11_btn('تغییر شناسه','ns11_username','6032994772321309200'),ns11_btn('تغییر روش ارتباط','ns11_mode','5904258298764334001')],[$home]];
    }else return ['این بخش در دسترس نیست.',[[$home]]];
    return [$body,$rows];
}
function ns11_markup($rows){return json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);}
function ns11_render($id,$mid,$body,$rows){
    $body = nuroUiDirectText((string)$body);
    $markup=ns11_markup($rows);$mid=(int)$mid;
    if($mid>0){
        $r=Editmessagetext($id,$mid,$body,$markup,'HTML');
        if(!empty($r['ok'])||str_contains(strtolower((string)($r['description']??'')),'message is not modified'))return $mid;
        telegram('editMessageReplyMarkup',['chat_id'=>$id,'message_id'=>$mid,'reply_markup'=>ns11_markup([])]);
    }
    $r=sendmessage($id,$body,$markup,'HTML');return (int)($r['result']['message_id']??0);
}
function ns11_show($pdo,$id,$mid,$action,$notice=''){
    [$body,$rows]=ns11_screen($pdo,$action);
    if($notice!=='')$body=ns11_h($notice)."\n\n".$body;
    return ns11_render($id,$mid,$body,$rows);
}
function ns11_backroute($d){
    if(isset($d['target']))return 'ns11_dep:'.$d['target'].':'.($d['page']??0);
    return in_array($d['kind']??'',['username','mode'],true)?'ns11_settings':'ns11_deps:0';
}
function ns11_prompt($d){
    return match($d['field']??''){
        'name'=>'نام دپارتمان را وارد کنید؛ حداکثر ۶۰ نویسه.',
        'recipient'=>'شناسه عددی تلگرام پشتیبان را ارسال کنید. فرد باید ربات را استارت کرده و نقش مدیر یا پشتیبان داشته باشد.',
        'username'=>'نام کاربری تلگرام مقصد پشتیبانی را وارد کنید. بدون نیاز به علامت @.',
        default=>'اطلاعات فرم در دسترس نیست.'
    };
}
function ns11_preview($d){
    $h="<b>📄 بررسی نهایی</b>\n";
    switch($d['kind']){
        case 'new':$h.="ایجاد دپارتمان «".ns11_h($d['name'])."»\nمسئول: <code>".ns11_h($d['recipient'])."</code>";break;
        case 'rename':$h.="عنوان جدید: <b>".ns11_h($d['name'])."</b>\nسوابق قدیمی تغییر نمی‌کنند.";break;
        case 'assign':$h.="مسئول جدید: <code>".ns11_h($d['recipient'])."</code>\nپیام‌های قبلی نزد مسئول قبلی باقی می‌مانند.";break;
        case 'delete':$h.="حذف دپارتمان «".ns11_h($d['label'])."»؟\nاگر پیام نیازمند رسیدگی داشته باشد حذف نمی‌شود. سوابق پیام‌ها محفوظ می‌مانند.";break;
        case 'username':$h.="شناسه جدید: <code>@".ns11_h($d['username'])."</code>";break;
        case 'mode':$h.="روش جدید ارتباط: ".ns11_mode($d['newmode']);break;
    }
    return $h;
}
function ns11_form($pdo,$id,$d,$ready,$notice=''){
    $body=$ready?ns11_preview($d):"<b>📝 تنظیم دپارتمان / ارتباط</b>\n".ns11_prompt($d);
    if($notice!=='')$body=ns11_h($notice)."\n\n".$body;
    $cancel=ns11_btn('انصراف','ns11_cancel:'.$d['token']);
    $rows=$ready?[[ns11_btn($d['kind']==='delete'?'حذف دپارتمان':'تأیید و ذخیره','ns11_ok:'.$d['token'],$d['kind']==='delete'?'6039522349517115015':'5774022692642492953'),$cancel]]:[[$cancel]];
    $d['mid']=ns11_render($id,$d['mid'],$body,$rows);
    ns11_save($pdo,$id,$d,$ready?'ns11_confirm':'ns11_input');
}
function ns11_begin($pdo,$id,$mid,$a){
    if($a==='ns11_new'){$d=ns11_newdraft('new',$mid,['field'=>'name']);$ready=false;}
    elseif($a==='ns11_username'){$d=ns11_newdraft('username',$mid,['field'=>'username','old'=>ns11_config($pdo,'id_support')]);$ready=false;}
    elseif($a==='ns11_mode'){$old=ns11_config($pdo,'statussupportpv');$d=ns11_newdraft('mode',$mid,['old'=>$old,'newmode'=>$old==='onpvsupport'?'offpvsupport':'onpvsupport']);$ready=true;}
    elseif(preg_match('/^ns11_(rename|assign|delete):([1-9][0-9]{0,9}):([0-9]{1,6})$/D',$a,$m)){
        $r=ns11_dept($pdo,$m[2]);if(!$r)throw new DomainException('دپارتمان پیدا نشد.');
        $d=ns11_newdraft($m[1],$mid,['target'=>$m[2],'page'=>(int)$m[3],'snapshot'=>ns11_snapshot($r),'label'=>$r['name_departman'],'field'=>$m[1]==='rename'?'name':'recipient']);$ready=$m[1]==='delete';
    }else return false;
    ns11_form($pdo,$id,$d,$ready);return true;
}
function ns11_input($pdo,$id,$text,$d){
    $field=$d['field']??'';$text=(string)$text;$ready=true;$error='';
    if($field==='name'){
        $v=ns11_name($text);
        if($v===null)$error='نام نامعتبر است؛ دوباره وارد کنید.';
        else{$d['name']=$v;if($d['kind']==='new'){$d['field']='recipient';$ready=false;}}
    }elseif($field==='recipient'){
        $v=ns11_id($text);
        if($v===null||!ns11_recipient($pdo,$v))$error='این شناسه در ربات ثبت نشده یا نقش لازم را ندارد.';
        else $d['recipient']=$v;
    }elseif($field==='username'){
        $v=ns11_username($text);if($v===null)$error='نام کاربری تلگرام معتبر وارد کنید.';else $d['username']=$v;
    }else $error='ورودی معتبر نیست.';
    ns11_form($pdo,$id,$d,$error===''&&$ready,$error);
}
// Transactional, single-use confirmation. The webhook already holds a per-user lock.
function ns11_commit($pdo,$id,$token){
    if(ns11_role($pdo,$id)!=='administrator')throw new DomainException('دسترسی مجاز نیست.');
    if((int)ns11_one($pdo,"SELECT GET_LOCK('nuro_support11_settings',3)")!==1)throw new DomainException('مدیر دیگری در حال ذخیره است؛ دوباره تلاش کنید.');
    try{
        $pdo->beginTransaction();
        $state=ns11_q($pdo,'SELECT step,Processing_value FROM user WHERE id=? FOR UPDATE',[(string)$id])->fetch(PDO::FETCH_ASSOC);
        $d=$state?json_decode($state['Processing_value'],true):null;
        if(!$state||$state['step']!=='ns11_confirm'||!is_array($d)||($d['expires']??0)<time()||!hash_equals((string)($d['token']??''),(string)$token))throw new DomainException('این تأیید منقضی یا قبلاً انجام شده است.');
        if(ns11_role($pdo,$id)!=='administrator')throw new DomainException('دسترسی مجاز نیست.');
        $kind=$d['kind'];$target=$d['target']??null;$r=$target?ns11_dept($pdo,$target,true):null;
        if($target&&(!$r||!hash_equals((string)$d['snapshot'],ns11_snapshot($r))))throw new DomainException('دپارتمان در این فاصله تغییر کرده است. دوباره بررسی کنید.');
        if(in_array($kind,['new','rename'],true)){
            $name=ns11_name($d['name']??'');if($name===null)throw new DomainException('نام معتبر نیست.');
            if(ns11_one($pdo,'SELECT id FROM departman WHERE name_departman=? AND id<>? LIMIT 1',[$name,$target??0]))throw new DomainException('دپارتمانی با این نام وجود دارد.');
        }
        if(in_array($kind,['new','assign'],true)&&!ns11_recipient($pdo,$d['recipient']??''))throw new DomainException('پشتیبان دیگر نقش لازم را ندارد.');
        if($kind==='new'){
            ns11_q($pdo,'INSERT INTO departman (idsupport,name_departman) VALUES (?,?)',[$d['recipient'],$name]);
            $route='ns11_dep:'.$pdo->lastInsertId().':0';
        }elseif($kind==='rename'){
            ns11_q($pdo,'UPDATE departman SET name_departman=? WHERE id=?',[$name,$target]);$route=ns11_backroute($d);
        }elseif($kind==='assign'){
            ns11_q($pdo,'UPDATE departman SET idsupport=? WHERE id=?',[$d['recipient'],$target]);$route=ns11_backroute($d);
        }elseif($kind==='delete'){
            if(ns11_waiting(ns11_counts($pdo,$r))>0)throw new DomainException('ابتدا پیام‌های نیازمند رسیدگی این دپارتمان را بررسی کنید.');
            if(ns11_config($pdo,'statussupportpv')!=='onpvsupport'&&(int)ns11_one($pdo,'SELECT COUNT(*) FROM departman')<=1)throw new DomainException('حداقل یک دپارتمان برای مسیر پیام داخل ربات لازم است.');
            ns11_q($pdo,'DELETE FROM departman WHERE id=?',[$target]);$route='ns11_deps:'.($d['page']??0);
        }elseif(in_array($kind,['username','mode'],true)){
            $key=$kind==='username'?'id_support':'statussupportpv';
            if(ns11_config($pdo,$key,true)!==$d['old'])throw new DomainException('تنظیمات تغییر کرده است؛ دوباره بررسی کنید.');
            $value=$kind==='username'?ns11_username($d['username']??''):($d['newmode']??null);
            if($kind==='username'&&$value===null)throw new DomainException('نام کاربری معتبر نیست.');
            if($kind==='mode'){
                if(!in_array($value,['onpvsupport','offpvsupport'],true))throw new DomainException('روش نامعتبر است.');
                if($value==='onpvsupport'){ $dest=ns11_config($pdo,'id_support'); if(!$dest||ns11_username($dest)!==$dest)throw new DomainException('ابتدا نام کاربری پشتیبانی را به شکل معتبر ذخیره کنید.'); }
                if($value==='offpvsupport'&&!(int)ns11_one($pdo,'SELECT COUNT(*) FROM departman'))throw new DomainException('ابتدا یک دپارتمان ایجاد کنید.');
            }
            ns11_q($pdo,"INSERT INTO config (scope,name,value) VALUES ('setting',?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)",[$key,$value]);$route='ns11_settings';
        }else throw new DomainException('عملیات نامعتبر است.');
        ns11_clear($pdo,$id);$pdo->commit();
        if(function_exists('clearSelectCache')){clearSelectCache('departman');clearSelectCache('user');}
        if(function_exists('config_all'))config_all('setting',true);
        return $route;
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    finally{ns11_one($pdo,"SELECT RELEASE_LOCK('nuro_support11_settings')");}
}
function ns11_route($pdo,$id,$chat,$mid,$cb,$text,$user,$adminIds,$lang,$adminKeyboard,$callbackId){
    $cb=(string)$cb;$text=(string)$text;$s=$user['step']??'';
    $isCallback=str_starts_with($cb,'ns11_');
    $isOwn=in_array($s,['ns11_input','ns11_confirm'],true);
    $legacy=in_array($s,['idsupportset','getidadmindep','getdeparteman','getremovedep'],true);
    $isAdmin=in_array($id,$adminIds);
    $action=null;
    if($isAdmin&&$cb===''){
        $map=['supportSection'=>'ns11_home','addDepartment'=>'ns11_new','deleteDepartment'=>'ns11_deps:0','setSupportId'=>'ns11_settings'];
        foreach($map as $key=>$a){$label=$lang['keyboard'][$key]??'';if($label!==''&&nuroPlainIcons($label)===nuroPlainIcons($text)){$action=$a;break;}}
    }
    if(!$isCallback&&!$isOwn&&!($isAdmin&&($legacy||$action!==null)))return false;
    try{$allowed=$chat==='private'&&$isAdmin&&ns11_role($pdo,$id)==='administrator';}catch(Throwable $e){error_log('NURO support 11A role: '.get_class($e));$allowed=false;}
    if(!$allowed){
        if($isCallback&&$callbackId)telegram('answerCallbackQuery',['callback_query_id'=>$callbackId,'text'=>'دسترسی مجاز نیست.','show_alert'=>true]);
        if($isOwn&&$chat==='private')ns11_clear($pdo,$id);
        return $isCallback||$isOwn; // Never fall through a forged callback.
    }
    if($isCallback&&$callbackId)telegram('answerCallbackQuery',['callback_query_id'=>$callbackId]);
    try{
        $d=ns11_draft($pdo,$id);
        if(!$isCallback&&$action===null&&($isOwn||$legacy)){
            $plain=nuroPlainIcons($text);
            if(in_array($text,['/start','/panel','panel',$lang['Admin']['panelAdmin']??''],true)
               ||in_array($plain,[nuroPlainIcons($lang['Admin']['backAdminBtn']??''),nuroPlainIcons($lang['Admin']['backMenuBtn']??'')],true)){
                if(!empty($d['mid']))telegram('editMessageReplyMarkup',['chat_id'=>$id,'message_id'=>$d['mid'],'reply_markup'=>ns11_markup([])]);
                ns11_clear($pdo,$id);return false;
            }
            if($cb!==''){ns11_clear($pdo,$id);return false;}
            if(!$d||$legacy){ns11_clear($pdo,$id);ns11_show($pdo,$id,0,'ns11_home','فرم قبلی بسته شد؛ دوباره انتخاب کنید.');return true;}
            if($s==='ns11_confirm'){ns11_form($pdo,$id,$d,true,'برای ذخیره، دکمه تأیید را انتخاب کنید.');return true;}
            ns11_input($pdo,$id,$text,$d);return true;
        }
        $a=$isCallback?$cb:$action;$panel=$isCallback?(int)$mid:0;
        if($a==='ns11_exit'){
            ns11_clear($pdo,$id);
            ns11_q($pdo,"UPDATE user SET step='home' WHERE id=?",[(string)$id]);if(function_exists('clearSelectCache'))clearSelectCache('user');
            if($panel){telegram('editMessageReplyMarkup',['chat_id'=>$id,'message_id'=>$panel,'reply_markup'=>ns11_markup([])]);telegram('deleteMessage',['chat_id'=>$id,'message_id'=>$panel]);}
            sendmessage($id,$lang['Admin']['report']['adminMenuHint']??'<b>نوروتونل | مرکز مدیریت</b>',$adminKeyboard,'HTML');return true;
        }
        if(preg_match('/^ns11_(ok|cancel):([a-f0-9]{16})$/D',$a,$m)){
            if(!$d||!hash_equals($d['token'],$m[2])){ns11_show($pdo,$id,$panel,'ns11_home','این فرم دیگر معتبر نیست.');return true;}
            if($m[1]==='cancel'){ns11_clear($pdo,$id);ns11_show($pdo,$id,$panel,ns11_backroute($d),'عملیات لغو شد.');return true;}
            $route=ns11_commit($pdo,$id,$m[2]);ns11_show($pdo,$id,$panel,$route,'تغییرات ذخیره شد.');return true;
        }
        ns11_clear($pdo,$id);
        if($action!==null){ns11_q($pdo,"UPDATE user SET step='home' WHERE id=?",[(string)$id]);if(function_exists('clearSelectCache'))clearSelectCache('user');}
        if(ns11_begin($pdo,$id,$panel,$a))return true;
        ns11_show($pdo,$id,$panel,$a);return true;
    }catch(Throwable $e){
        if(!($e instanceof DomainException))error_log('NURO support 11A: '.get_class($e));
        $notice=$e instanceof DomainException?$e->getMessage():'دریافت یا ذخیره اطلاعات ناموفق بود. دوباره تلاش کنید.';
        try{ns11_show($pdo,$id,$isCallback?(int)$mid:(int)($d['mid']??0),'ns11_home',$notice);}
        catch(Throwable $ignored){sendmessage($id,ns11_h($notice),ns11_markup([[ns11_homebtn(),ns11_adminbtn()]]),'HTML');}
        return true;
    }
}
