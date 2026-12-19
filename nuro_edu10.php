<?php
require_once __DIR__.'/nuro_edu_meta.php';
function ne10_button($text,$cb,$icon=null,$style=null) {
    $b=['text'=>$text,'callback_data'=>$cb];
    if($icon) $b['icon_custom_emoji_id']=$icon;
    if($style) $b['style']=$style;
    return $b;
}
function ne10_escape($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function ne10_show($pdo,$id,$mid,$action,$adminKeyboard=null){
    $parent = $action === 'ne10_home' ? null : 'ne10_home';
    $rows=[];
    try {
        if($action==='ne10_exit'){
            telegram('editMessageReplyMarkup',['chat_id'=>$id,'message_id'=>$mid,'reply_markup'=>json_encode(['inline_keyboard'=>[]])]);
            deletemessage($id,$mid); step('home',$id);
            sendmessage($id,'<b>نوروتونل | مرکز مدیریت</b>',$adminKeyboard,'HTML'); return;
        }
        if($action==='ne10_home'){
            $count=(int)$pdo->query('SELECT COUNT(*) FROM help')->fetchColumn();
            $body="<b>نوروتونل | مرکز مدیریت آموزش</b>\n\nتعداد آموزش‌ها: $count\nمدیریت محتوای راهنمای کاربران";
            $rows[]=[ne10_button('فهرست آموزش‌ها','ne10_list:0','5431638229201731931'),ne10_button('به‌روزرسانی','ne10_home','5429363197909942892')];
            $rows[]=[ne10_button('ایجاد آموزش','ne10_xnew',null,'success'),ne10_button('ادامه پیش‌نویس','ne10_xresume')];
        } elseif($action==='ne10_legacy'){
            global $keyboardhelpadmin;
            telegram('editMessageReplyMarkup',['chat_id'=>$id,'message_id'=>$mid,'reply_markup'=>json_encode(['inline_keyboard'=>[]])]);
            deletemessage($id,$mid); step('home',$id);
            sendmessage($id,'ابزارهای فعلی ایجاد و ویرایش آموزش',$keyboardhelpadmin,'HTML'); return;
        } elseif(preg_match('/^ne10_list:([0-9]{1,6})$/D',$action,$m)){
            $page=(int)$m[1]; $count=(int)$pdo->query('SELECT COUNT(*) FROM help')->fetchColumn();
            $page=min($page,max(0,(int)ceil($count/6)-1)); $offset=$page*6;
            $items=$pdo->query('SELECT id,name_os FROM help ORDER BY id LIMIT 6 OFFSET '.$offset)->fetchAll(PDO::FETCH_ASSOC);
            $body='<b>فهرست آموزش‌ها</b>\n'; $body=str_replace('\\n',"\n",$body)."\nتعداد: $count";
            foreach($items as $r) $rows[]=[ne10_button(mb_substr((string)$r['name_os'],0,45),'ne10_view:'.$r['id'])];
            $nav=[]; if($page>0)$nav[]=ne10_button('قبلی','ne10_list:'.($page-1)); if($offset+6<$count)$nav[]=ne10_button('بعدی','ne10_list:'.($page+1)); if($nav)$rows[]=$nav;

        } elseif(preg_match('/^ne10_view:([1-9][0-9]{0,9})$/D',$action,$m)){
            $q=$pdo->prepare('SELECT * FROM help WHERE id=?');$q->execute([$m[1]]);$r=$q->fetch(PDO::FETCH_ASSOC);
            $body=$r?'<b>'.ne10_escape($r['name_os'])."</b>\n\nدسته: ".ne10_escape($r['category'])."\nرسانه: ".(!empty($r['Media_os'])?'ثبت شده':'ندارد')."\n\n".ne10_escape(mb_substr((string)$r['Description_os'],0,1500)):'آموزش یافت نشد.';
            if($r){$meta=nefinal_meta($r['id']);$body.="\n\nوضعیت: ".(!empty($meta['hidden'])?'غیرفعال':'منتشر شده');$rows[]=[ne10_button(!empty($meta['hidden'])?'انتشار مجدد':'غیرفعال کردن','ne10_xtoggle:'.$r['id']),ne10_button('لینک دانلود','ne10_xurl:'.$r['id'])];foreach(['name_os'=>'عنوان','category'=>'دسته','Description_os'=>'متن','media'=>'رسانه'] as $f=>$label)$rows[]=[ne10_button('ویرایش '.$label,'ne10_xedit:'.$r['id'].':'.$f)];$rows[]=[ne10_button('حذف آموزش','ne10_xdelete:'.$r['id'],null,'danger')];}$parent='ne10_list:0';
        } else return;
    } catch(Throwable $e){error_log('NURO education: '.get_class($e));$body='دریافت اطلاعات آموزش ناموفق بود.';$rows=[];}
    $rows[]=nuroAdminNavigation($parent);
    $kb=json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE);
    if($mid) Editmessagetext($id,$mid,$body,$kb); else sendmessage($id,$body,$kb,'HTML');
}
function ne102_draft($id){return json_decode((string)config_get('nuro_edu_draft',(string)$id,'{}'),true) ?: [];}
function ne102_save($id,$d){config_set('nuro_edu_draft',(string)$id,$d);}
function ne102_get($pdo,$id){$q=$pdo->prepare('SELECT * FROM help WHERE id=?');$q->execute([$id]);return $q->fetch(PDO::FETCH_ASSOC);}
function ne102_panel($id,$mid,$body,$rows){$kb=json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE);if($mid)Editmessagetext($id,$mid,$body,$kb);else sendmessage($id,$body,$kb,'HTML');}
function ne102_action($pdo,$id,$mid,$a,$kb){
 if(!str_starts_with($a,'ne10_x'))return false;
 try {
 $d=ne102_draft($id);$cancel=ne10_button('انصراف','ne10_xcancel','5963223853231509569');
 if($a==='ne10_xcancel'){ne102_save($id,[]);step('home',$id);ne10_show($pdo,$id,$mid,'ne10_home',$kb);return true;}
 if(preg_match('/^ne10_xtoggle:([1-9][0-9]{0,9})$/D',$a,$m)){if(!ne102_get($pdo,$m[1]))throw new RuntimeException();$v=nefinal_meta($m[1]);$v['hidden']=empty($v['hidden']);config_set('nuro_edu_meta',$m[1],$v);ne10_show($pdo,$id,$mid,'ne10_view:'.$m[1],$kb);return true;}
 if(preg_match('/^ne10_xurl:([1-9][0-9]{0,9})$/D',$a,$m)){if(!ne102_get($pdo,$m[1]))throw new RuntimeException();ne102_save($id,['mode'=>'url','target'=>$m[1],'field'=>'url']);step('ne102_input',$id);ne102_panel($id,$mid,'لینک HTTPS دانلود را بفرستید؛ برای حذف /none.',[[$cancel]]);return true;}
 if($a==='ne10_xnew'){$d=['mode'=>'new','field'=>'name_os','row'=>['name_os'=>'','category'=>'0','Description_os'=>'','Media_os'=>'','type_Media_os'=>'']];}
 elseif(preg_match('/^ne10_xedit:([1-9][0-9]{0,9}):(name_os|category|Description_os|media)$/D',$a,$m)){$r=ne102_get($pdo,$m[1]);if(!$r)throw new RuntimeException();$d=['mode'=>'edit','field'=>$m[2],'row'=>$r,'original'=>$r];}
 elseif($a==='ne10_xresume'){if(empty($d['row']))throw new RuntimeException();}
 elseif($a==='ne10_xsave'){
 if(empty($d['ready'])||empty($d['row']))throw new RuntimeException();$r=$d['row'];
 if(trim($r['name_os'])===''||trim($r['Description_os'])==='')throw new RuntimeException();
 $pdo->beginTransaction();try{
 $q=$pdo->prepare('SELECT id FROM help WHERE name_os=? AND id<>? LIMIT 1');$q->execute([$r['name_os'],$r['id']??0]);if($q->fetchColumn())throw new RuntimeException('duplicate');
 if($d['mode']==='new'){$q=$pdo->prepare('INSERT INTO help (name_os,category,Description_os,Media_os,type_Media_os) VALUES (?,?,?,?,?)');$q->execute([$r['name_os'],$r['category'],$r['Description_os'],$r['Media_os'],$r['type_Media_os']]);$rid=$pdo->lastInsertId();}
 else{$q=$pdo->prepare('SELECT * FROM help WHERE id=? FOR UPDATE');$q->execute([$r['id']]);if($q->fetch(PDO::FETCH_ASSOC)!=$d['original'])throw new RuntimeException('stale');$q=$pdo->prepare('UPDATE help SET name_os=?,category=?,Description_os=?,Media_os=?,type_Media_os=? WHERE id=?');$q->execute([$r['name_os'],$r['category'],$r['Description_os'],$r['Media_os'],$r['type_Media_os'],$r['id']]);$rid=$r['id'];}
 $pdo->prepare("DELETE FROM config WHERE scope='nuro_edu_draft' AND name=?")->execute([(string)$id]);$pdo->commit();}catch(Throwable $e){$pdo->rollBack();throw $e;}
 step('home',$id);ne10_show($pdo,$id,$mid,'ne10_view:'.$rid,$kb);return true;
 } elseif(preg_match('/^ne10_xdelete:([1-9][0-9]{0,9})$/D',$a,$m)){$r=ne102_get($pdo,$m[1]);if(!$r)throw new RuntimeException();ne102_save($id,['delete'=>$r]);ne102_panel($id,$mid,'حذف آموزش «'.ne10_escape($r['name_os']).'»؟',[[ne10_button('تأیید حذف','ne10_xdelok',null,'danger'),$cancel]]);return true;}
 elseif($a==='ne10_xdelok'){if(empty($d['delete']))throw new RuntimeException();$r=$d['delete'];$q=$pdo->prepare('DELETE FROM help WHERE id=? AND BINARY name_os=? AND BINARY category=? AND BINARY Description_os=? AND BINARY Media_os=? AND BINARY type_Media_os=?');$q->execute([$r['id'],$r['name_os'],$r['category'],$r['Description_os'],$r['Media_os'],$r['type_Media_os']]);ne102_save($id,[]);step('home',$id);ne10_show($pdo,$id,$mid,'ne10_list:0',$kb);return true;}
 else return true;
 ne102_save($id,$d);if(!empty($d['ready'])){ne102_preview($id,$mid,$d);return true;}step('ne102_input',$id);ne102_panel($id,$mid,ne102_prompt($d['field']),[[$cancel]]);
 }catch(Throwable $e){error_log('NURO education edit: '.get_class($e));ne102_panel($id,$mid,'عملیات انجام نشد. عنوان تکراری یا تغییر هم‌زمان را بررسی کنید.',[[ne10_button('بازگشت','ne10_home')]]);}return true;
}
function ne102_prompt($f){return ['name_os'=>'عنوان آموزش را بفرستید.','category'=>'نام دسته را بفرستید؛ برای بدون دسته 0.','Description_os'=>'متن آموزش را بفرستید (متن ساده).','media'=>'تصویر، ویدیو یا فایل را بفرستید؛ برای حذف رسانه /none.'][$f]??'محتوا را بفرستید.';}
function ne102_preview($id,$mid,$d){$r=$d['row'];ne102_panel($id,$mid,"<b>پیش‌نمایش پیش‌نویس</b>\n".ne10_escape($r['name_os'])."\n\n".ne10_escape(mb_substr(html_entity_decode(strip_tags($r['Description_os'])),0,1800)),[[ne10_button('ذخیره و انتشار','ne10_xsave',null,'success'),ne10_button('انصراف','ne10_xcancel')]]);}
function ne102_input($pdo,$id,$text,$photo,$video,$file,$kb){
 $d=ne102_draft($id);if(($d['mode']??'')==='url'){if(in_array($text,['/start','/panel','panel'],true)){step('home',$id);return false;}if($text!=='/none'&&!nefinal_url(trim($text))){sendmessage($id,'لینک HTTPS معتبر بفرستید.',null,'HTML');return true;}$target=$d['target'];if(ne102_get($pdo,$target)){$v=nefinal_meta($target);$v['url']=$text==='/none'?'':trim($text);config_set('nuro_edu_meta',$target,$v);}ne102_save($id,[]);step('home',$id);ne10_show($pdo,$id,0,'ne10_view:'.$target,$kb);return true;}if(empty($d['field'])||!empty($d['ready'])){step('home',$id);return false;}
 if(in_array($text,['/start','/panel','panel'],true)){step('home',$id);return false;}
 $f=$d['field'];$r=$d['row'];$text=trim((string)$text);
 if($f==='media'){if($text==='/none'){$r['Media_os']='';$r['type_Media_os']='';}elseif($photo||$video||$file){$r['Media_os']=$photo?:($video?:$file);$r['type_Media_os']=$photo?'photo':($video?'video':'document');}else{sendmessage($id,ne102_prompt($f),null,'HTML');return true;}}
 else{if($text===''||mb_strlen($text)>($f==='Description_os'?($r['Media_os']?900:3000):100)){sendmessage($id,'متن نامعتبر یا بیش از حد طولانی است.',null,'HTML');return true;}$r[$f]=$f==='Description_os'?ne10_escape($text):$text;}
 if($r['Media_os']&&mb_strlen(html_entity_decode(strip_tags($r['Description_os'])))>900){sendmessage($id,'برای رسانه، متن آموزش باید حداکثر ۹۰۰ نویسه باشد.',null,'HTML');return true;}
 $d['row']=$r;if($d['mode']==='new'&&$f!=='media'){$d['field']=['name_os'=>'category','category'=>'Description_os','Description_os'=>'media'][$f];ne102_save($id,$d);sendmessage($id,ne102_prompt($d['field']),null,'HTML');}else{$d['ready']=true;ne102_save($id,$d);step('home',$id);ne102_preview($id,0,$d);}return true;
}
