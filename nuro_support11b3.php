<?php
// NURO 0.9.0-beta.11B.3 — two-way support ticket conversations.
function ns113_q($pdo,$sql,$args=[]){$q=$pdo->prepare($sql);$q->execute($args);return $q;}
function ns113_h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function ns113_fa($v){return strtr((string)$v,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);}
function ns113_btn($label,$data){
 if(strlen($data)>64)throw new LogicException('callback too long');
 return ['text'=>$label,'callback_data'=>$data];
}
function ns113_kb($rows){return json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);}
function ns113_ticket($pdo,$id){return ns113_q($pdo,'SELECT * FROM nuro_support_ticket WHERE id=?',[(int)$id])->fetch(PDO::FETCH_ASSOC)?:null;}
function ns113_role($pdo,$id){return (string)(ns113_q($pdo,'SELECT rule FROM admin WHERE id_admin=?',[(string)$id])->fetchColumn()?:'');}
function ns113_staff_ok($pdo,$id,$t){
 $role=ns113_role($pdo,$id);
 return $role==='administrator'||($role==='support'&&((string)$t['recipient_id']===(string)$id||(string)$t['assigned_admin_id']===(string)$id));
}
function ns113_user_state($pdo,$id,$step,$value='0'){
 ns113_q($pdo,'UPDATE user SET step=?,Processing_value=? WHERE id=?',[$step,$value,(string)$id]);
 if(function_exists('clearSelectCache'))clearSelectCache('user');
}
function ns113_messages($pdo,$tid){
 return ns113_q($pdo,'SELECT sender_role,body,message_type,telegram_file_id,file_name,created_at FROM (SELECT id,sender_role,body,message_type,telegram_file_id,file_name,created_at FROM nuro_support_ticket_message WHERE ticket_id=? ORDER BY id DESC LIMIT 40) recent ORDER BY id ASC',[(int)$tid])->fetchAll(PDO::FETCH_ASSOC);
}
function ns113_detail($pdo,$id,$tid,$staff,$mid=0){
 $t=ns113_ticket($pdo,$tid);if(!$t)return false;
 $isStaff=ns113_staff_ok($pdo,$id,$t);
 if(!$isStaff&&(string)$t['user_id']!==(string)$id)return false;
 $status=['open'=>'باز','waiting_staff'=>'در انتظار پشتیبانی','waiting_user'=>'در انتظار کاربر','closed'=>'بسته‌شده'][$t['status']]??'نامشخص';
 $priorityLabel=[1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][(int)($t['priority']??2)]??'عادی';
 $assignee=(string)($t['assigned_admin_id']??'');
 $body="<b>🎫 درخواست پشتیبانی</b>\nکد پیگیری: <code>".ns113_h($t['tracking_code'])."</code>\nبخش: ".ns113_h($t['department_name'])."\nوضعیت: <b>{$status}</b>\nاولویت: <b>{$priorityLabel}</b>\n".($isStaff?('مسئول: '.($assignee!==''?'<code>'.ns113_h($assignee).'</code>':'تعیین‌نشده')."\n\n"):"\n");
 foreach(ns113_messages($pdo,$tid) as $m){
  $who=['user'=>'کاربر','staff'=>'پشتیبان','admin'=>'مدیر','system'=>'سامانه'][$m['sender_role']]??'پشتیبانی';
  $mediaLabel=['photo'=>'تصویر','video'=>'ویدئو','document'=>'سند','audio'=>'صدا','voice'=>'پیام صوتی','animation'=>'پویانمایی','sticker'=>'برچسب','location'=>'موقعیت','other'=>'رسانه'][$m['message_type']]??'';
  $mediaNote=($mediaLabel!==''&& !empty($m['telegram_file_id']))?"\n📎 پیوست: ".$mediaLabel.(!empty($m['file_name'])?" — ".ns113_h($m['file_name']):''):'';
  $body.="<b>". $who."</b> | ".ns113_h($m['created_at'])."\n".ns113_h($m['body']??'').$mediaNote."\n\n";
 }
 $rows=[];
 if($t['status']!=='closed')$rows[]=[ns113_btn('ارسال پاسخ','ns113_reply:'.$tid)];
 if($isStaff){
  $rows[]=[ns113_btn($t['status']==='closed'?'بازگشایی درخواست':'بستن درخواست','ns113_toggle:'.$tid)];
  $rows[]=[ns113_btn('فهرست درخواست‌ها','ns113_list:0')];
 }else{
  $rows[]=[ns113_btn('درخواست‌های من','ns113_mine:0')];
 }
 if($isStaff){
  $rows[]=[
   ns113_btn('فوری','ns115_priority:'.$tid.':1'),
   ns113_btn('عادی','ns115_priority:'.$tid.':2'),
   ns113_btn('کم‌اهمیت','ns115_priority:'.$tid.':3')
  ];
  if($assignee==='' || $assignee===(string)$id || ns113_role($pdo,$id)==='administrator'){
   $rows[]=[ns113_btn('واگذاری به من','ns115_take:'.$tid)];
  }
 }
 $kb=ns113_kb($rows);
 if($mid>0){
  $r=Editmessagetext($id,$mid,$body,$kb,'HTML');
  if(!empty($r['ok']))return true;
 }
 sendmessage($id,$body,$kb,'HTML');return true;
}
function ns113_list($pdo,$id,$staff,$page=0){
 $page=max(0,min(10000,(int)$page));$off=$page*6;
 if($staff){
  $sql="SELECT t.* FROM nuro_support_ticket t WHERE (?='administrator' OR t.recipient_id=? OR t.assigned_admin_id=?) ORDER BY t.last_message_at DESC LIMIT 6 OFFSET ".$off;
  $role=ns113_role($pdo,$id);
  $rows=ns113_q($pdo,$sql,[$role,(string)$id,(string)$id])->fetchAll(PDO::FETCH_ASSOC);
 }else{
  $rows=ns113_q($pdo,'SELECT * FROM nuro_support_ticket WHERE user_id=? ORDER BY last_message_at DESC LIMIT 6 OFFSET '.$off,[(string)$id])->fetchAll(PDO::FETCH_ASSOC);
 }
 $body=$staff?'<b>📥 درخواست‌های پشتیبانی</b>':'<b>🎫 درخواست‌های من</b>';
 $kb=[];foreach($rows as $t){
  $priorityLabel=[1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][(int)($t['priority']??2)]??'عادی';
  $label=mb_substr($t['tracking_code'].' | '.$priorityLabel.' | '.$t['department_name'],0,55);
  $kb[]=[ns113_btn($label,'ns113_open:'.$t['id'])];
 }
 if(!$rows)$body.="\n\nدرخواستی برای نمایش وجود ندارد.";
 $kb[]=[ns113_btn('به‌روزرسانی','ns113_'.($staff?'list':'mine').':'.$page)];
 if($page>0)$kb[]=[ns113_btn('صفحه قبل','ns113_'.($staff?'list':'mine').':'.($page-1))];
 $kb[]=[ns113_btn('بازگشت','ns113_home')];
 sendmessage($id,$body,ns113_kb($kb),'HTML');
}
function ns113_route($pdo,$id,$chat,$mid,$cb,$text,$user,$photo=null,$photoid=null,$video=null,$videoid=null,$caption=''){
 if($chat!=='private')return false;
 $cb=(string)$cb;$step=(string)($user['step']??'');
 $isCb=str_starts_with($cb,'ns113_');
 // Handle cancellation before consuming the reply draft; otherwise /cancel is saved as a ticket message.
 if($step==='ns113_reply' && preg_match('/^\\/cancel(?:@\\w+)?$/i',trim((string)$text))){
  ns113_user_state($pdo,$id,'home');
  sendmessage($id,'ارسال پاسخ لغو شد؛ هیچ پیامی به درخواست اضافه نشد.',ns113_kb([[ns113_btn('درخواست‌های من','ns113_mine:0')]]),'HTML');
  return true;
 }
 $draft=null;
 if($step==='ns113_reply'){
  $draft=json_decode((string)($user['Processing_value']??''),true);
  if(!is_array($draft)||empty($draft['ticket_id'])){ns113_user_state($pdo,$id,'home');sendmessage($id,'فرم پاسخ معتبر نیست؛ دوباره درخواست را باز کنید.',null,'HTML');return true;}
  $t=ns113_ticket($pdo,$draft['ticket_id']);
  if(!$t||(!ns113_staff_ok($pdo,$id,$t)&&(string)$t['user_id']!==(string)$id)){ns113_user_state($pdo,$id,'home');sendmessage($id,'دسترسی به این درخواست مجاز نیست.',null,'HTML');return true;}
  if($t['status']==='closed'){ns113_user_state($pdo,$id,'home');sendmessage($id,'این درخواست بسته شده است و امکان پاسخ ندارد.',null,'HTML');return true;}
  $body=trim((string)$text);if($body===''&&$caption!=='')$body=trim((string)$caption);
  if($body===''||mb_strlen($body)>10000){sendmessage($id,'متن پاسخ را ارسال کنید؛ حداکثر ۱۰ هزار نویسه.',null,'HTML');return true;}
  $staff=ns113_staff_ok($pdo,$id,$t);$role=$staff?(ns113_role($pdo,$id)==='administrator'?'admin':'staff'):'user';
  try{
   $pdo->beginTransaction();
   ns113_q($pdo,'INSERT INTO nuro_support_ticket_message (ticket_id,sender_id,sender_role,message_type,body,telegram_message_id) VALUES (?,?,?,?,?,?)',[(int)$t['id'],(string)$id,$role,'text',$body,$mid>0?(int)$mid:null]);
   ns113_q($pdo,'UPDATE nuro_support_ticket SET status=?,last_message_at=NOW(),updated_at=NOW() WHERE id=?',[$staff?'waiting_user':'waiting_staff',(int)$t['id']]);
   $pdo->commit();
  }catch(Throwable $e){
   if($pdo->inTransaction())$pdo->rollBack();
   // Telegram may redeliver the same update. The unique message key makes this idempotent.
   if($mid>0 && (string)$e->getCode()==='23000'){
    $already=(bool)ns113_q($pdo,'SELECT 1 FROM nuro_support_ticket_message WHERE sender_id=? AND telegram_message_id=? LIMIT 1',[(string)$id,(int)$mid])->fetchColumn();
    if($already){
     ns113_user_state($pdo,$id,'home');
     sendmessage($id,'این پیام قبلاً در درخواست ثبت شده است.',ns113_kb([[ns113_btn('مشاهده درخواست','ns113_open:'.$t['id'])]]),'HTML');
     return true;
    }
   }
   error_log('NURO 11B.3 reply: '.$e->getMessage());
   sendmessage($id,'ثبت پاسخ انجام نشد؛ دوباره تلاش کنید.',null,'HTML');return true;
  }
  ns113_user_state($pdo,$id,'home');
  $assigned=(string)($t['assigned_admin_id']??'');
  $dest=$staff?(string)$t['user_id']:($assigned!==''?$assigned:(string)$t['recipient_id']);
  $who=$staff?'پشتیبانی':'کاربر';
  if((string)$dest!==(string)$id){
   sendmessage($dest,"💬 <b>پاسخ جدید در درخواست</b>\nکد پیگیری: <code>".ns113_h($t['tracking_code'])."</code>\nفرستنده: {$who}\n\n".ns113_h($body),ns113_kb([[ns113_btn('مشاهده و پاسخ','ns113_open:'.$t['id'])]]),'HTML');
  }
  sendmessage($id,'پاسخ شما ثبت شد؛ تاریخچه درخواست به‌روزرسانی شد.',ns113_kb([[ns113_btn('درخواست‌های من','ns113_mine:0')]]),'HTML');
  ns113_detail($pdo,$id,$t['id'],$staff);
  return true;
 }
 if(!$isCb)return false;
 if($cb==='ns113_home'){
  $role=ns113_role($pdo,$id);$staff=in_array($role,['administrator','support'],true);
  if($staff)ns113_list($pdo,$id,true,0);else ns113_list($pdo,$id,false,0);
  return true;
 }
 if(preg_match('/^ns113_(list|mine):([0-9]{1,6})$/D',$cb,$m)){
  $role=ns113_role($pdo,$id);$staff=in_array($role,['administrator','support'],true);
  if(($m[1]==='list'&&!$staff)||($m[1]==='mine'&&$staff))return true;
  ns113_list($pdo,$id,$m[1]==='list',(int)$m[2]);return true;
 }
 if(preg_match('/^ns113_(open|reply|toggle):([1-9][0-9]{0,15})$/D',$cb,$m)){
  $t=ns113_ticket($pdo,$m[2]);if(!$t){sendmessage($id,'درخواست پیدا نشد.',null,'HTML');return true;}
  $staff=ns113_staff_ok($pdo,$id,$t);$owner=(string)$t['user_id']===(string)$id;
  if(!$staff&&!$owner){sendmessage($id,'دسترسی مجاز نیست.',null,'HTML');return true;}
  if($m[1]==='open'){ns113_detail($pdo,$id,$t['id'],$staff,$mid);return true;}
  if($m[1]==='reply'){
   if($t['status']==='closed'){sendmessage($id,'این درخواست بسته شده است.',null,'HTML');return true;}
   ns113_user_state($pdo,$id,'ns113_reply',json_encode(['ticket_id'=>(int)$t['id']],JSON_UNESCAPED_UNICODE));
   sendmessage($id,'پاسخ خود را در یک پیام ارسال کنید. برای لغو، /cancel را بفرستید.',null,'HTML');return true;
  }
  if($m[1]==='toggle'&&$staff){
   $new=$t['status']==='closed'?'open':'closed';
   ns113_q($pdo,'UPDATE nuro_support_ticket SET status=?,updated_at=NOW() WHERE id=?',[$new,(int)$t['id']]);
   sendmessage($id,$new==='closed'?'درخواست بسته شد.':'درخواست بازگشایی شد.',null,'HTML');
   ns113_detail($pdo,$id,$t['id'],true);return true;
  }
 }
 return false;
}
