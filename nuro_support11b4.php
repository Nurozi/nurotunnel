<?php
// NURO 0.9.0-beta.11B.4 — secure Telegram media support for tickets.
function ns114_q($pdo,$sql,$args=[]){$q=$pdo->prepare($sql);$q->execute($args);return $q;}
function ns114_h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function ns114_role($pdo,$id){return (string)(ns114_q($pdo,'SELECT rule FROM admin WHERE id_admin=?',[(string)$id])->fetchColumn()?:'');}
function ns114_staff_ok($pdo,$id,$t){
 $r=ns114_role($pdo,$id);
 return $r==='administrator'||($r==='support'&&((string)$t['recipient_id']===(string)$id||(string)$t['assigned_admin_id']===(string)$id));
}
function ns114_kb($ticketId){
 return json_encode(['inline_keyboard'=>[[['text'=>'مشاهده و پاسخ','callback_data'=>'ns113_open:'.(int)$ticketId]]]],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
}
function ns114_media($m){
 $map=[
  'photo'=>['type'=>'photo','key'=>'photo','method'=>'sendPhoto'],
  'video'=>['type'=>'video','key'=>'video','method'=>'sendVideo'],
  'document'=>['type'=>'document','key'=>'document','method'=>'sendDocument'],
  'audio'=>['type'=>'audio','key'=>'audio','method'=>'sendAudio'],
  'voice'=>['type'=>'voice','key'=>'voice','method'=>'sendVoice'],
  'animation'=>['type'=>'animation','key'=>'animation','method'=>'sendAnimation'],
  'sticker'=>['type'=>'sticker','key'=>'sticker','method'=>'sendSticker']
 ];
 foreach($map as $v){
  if(!isset($m[$v['key']])||!is_array($m[$v['key']]))continue;
  $obj=$m[$v['key']];
  if($v['type']==='photo'){
   $obj=end($obj);
   if(!is_array($obj))continue;
  }
  if(empty($obj['file_id']))continue;
  return [
   'type'=>$v['type'],'file_id'=>(string)$obj['file_id'],
   'unique_id'=>(string)($obj['file_unique_id']??''),
   'mime'=>isset($obj['mime_type'])?(string)$obj['mime_type']:null,
   'name'=>isset($obj['file_name'])?(string)$obj['file_name']:null,
   'size'=>isset($obj['file_size'])?(int)$obj['file_size']:null,
   'method'=>$v['method']
  ];
 }
 return null;
}
function ns114_send_media($chat,$media,$caption=''){
 if(!$media||empty($media['file_id']))return false;
 $field=[
  'photo'=>'photo','video'=>'video','document'=>'document','audio'=>'audio',
  'voice'=>'voice','animation'=>'animation','sticker'=>'sticker'
  ][$media['type']]??null;
 if(!$field)return false;
 $args=['chat_id'=>$chat,$field=>$media['file_id']];
 if($media['type']!=='sticker'&&$caption!=='')$args['caption']=mb_substr($caption,0,900);
 $r=telegram($media['method'],$args);
 return is_array($r)?(!empty($r['ok'])):true;
}
function ns114_route($pdo,$id,$chat,$mid,$text,$user,$message){
 if($chat!=='private'||!is_array($message))return false;
 $media=ns114_media($message);
 if(!$media)return false;
 $step=(string)($user['step']??'');
 if(!in_array($step,['nuro_ticket_first','ns113_reply'],true))return false;
 $caption=trim((string)($message['caption']??''));
 if(mb_strlen($caption)>9000){sendmessage($id,'توضیح رسانه بیش از حد مجاز است. لطفاً کوتاه‌تر ارسال کنید.',null,'HTML');return true;}
 $draft=json_decode((string)($user['Processing_value']??''),true);
 if(!is_array($draft)){sendmessage($id,'فرم درخواست معتبر نیست؛ دوباره از پشتیبانی شروع کنید.',null,'HTML');return true;}
 $isNew=$step==='nuro_ticket_first';
 $ticket=null;$staff=false;
 if($isNew){
  if(empty($draft['department_id'])||empty($draft['recipient_id'])){
   ns114_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=?",[(string)$id]);
   if(function_exists('clearSelectCache'))clearSelectCache('user');
   sendmessage($id,'فرم درخواست منقضی شده است. دوباره از پشتیبانی شروع کنید.',null,'HTML');return true;
  }
 }else{
  $ticket=ns114_q($pdo,'SELECT * FROM nuro_support_ticket WHERE id=?',[(int)($draft['ticket_id']??0)])->fetch(PDO::FETCH_ASSOC);
  if(!$ticket){ns114_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=?",[(string)$id]);sendmessage($id,'درخواست پیدا نشد؛ دوباره آن را باز کنید.',null,'HTML');return true;}
  $staff=ns114_staff_ok($pdo,$id,$ticket);
  if(!$staff&&(string)$ticket['user_id']!==(string)$id){sendmessage($id,'دسترسی به این درخواست مجاز نیست.',null,'HTML');return true;}
  if($ticket['status']==='closed'){sendmessage($id,'این درخواست بسته شده است و امکان ارسال پیام ندارد.',null,'HTML');return true;}
 }
 try{
  $pdo->beginTransaction();
  if($isNew){
   $code=null;
   for($i=0;$i<8;$i++){
    $candidate=strtoupper(bin2hex(random_bytes(6)));
    if(!(int)ns114_q($pdo,'SELECT COUNT(*) FROM nuro_support_ticket WHERE tracking_code=?',[$candidate])->fetchColumn()){$code=$candidate;break;}
   }
   if($code===null)throw new RuntimeException('tracking code generation failed');
   $subject=$caption!==''?$caption:'درخواست دارای پیوست';
   $priority=(int)($draft['priority']??2);
   if(!in_array($priority,[1,2,3],true))$priority=2;
   ns114_q($pdo,"INSERT INTO nuro_support_ticket (tracking_code,user_id,department_id,department_name,recipient_id,status,priority,subject) VALUES (?,?,?,?,?,'waiting_staff',?,?)",[$code,(string)$id,(int)$draft['department_id'],(string)$draft['department_name'],(string)$draft['recipient_id'],$priority,mb_substr($subject,0,180)]);
   $tid=(int)$pdo->lastInsertId();$senderRole='user';
  }else{
   $tid=(int)$ticket['id'];
   $senderRole=$staff?(ns114_role($pdo,$id)==='administrator'?'admin':'staff'):'user';
  }
  ns114_q($pdo,'INSERT INTO nuro_support_ticket_message (ticket_id,sender_id,sender_role,message_type,body,telegram_file_id,telegram_file_unique_id,mime_type,file_name,file_size,telegram_message_id) VALUES (?,?,?,?,?,?,?,?,?,?,?)',[
   $tid,(string)$id,$senderRole,$media['type'],$caption,$media['file_id'],
   $media['unique_id']?:null,$media['mime'],$media['name'],$media['size'],
   isset($message['message_id'])?(int)$message['message_id']:null
  ]);
  if(!$isNew)ns114_q($pdo,'UPDATE nuro_support_ticket SET status=?,last_message_at=NOW(),updated_at=NOW() WHERE id=?',[$staff?'waiting_user':'waiting_staff',$tid]);
  $pdo->commit();
 }catch(Throwable $e){
  if($pdo->inTransaction())$pdo->rollBack();
  $telegramMid=(int)($message['message_id']??0);
  if($telegramMid>0 && (string)$e->getCode()==='23000'){
   $existing=ns114_q($pdo,'SELECT t.id,t.tracking_code FROM nuro_support_ticket_message m JOIN nuro_support_ticket t ON t.id=m.ticket_id WHERE m.sender_id=? AND m.telegram_message_id=? LIMIT 1',[(string)$id,$telegramMid])->fetch(PDO::FETCH_ASSOC);
   if($existing){
    ns114_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    sendmessage($id,'این پیوست قبلاً ثبت شده است. کد پیگیری: <code>'.ns114_h($existing['tracking_code']).'</code>',ns114_kb((int)$existing['id']),'HTML');
    return true;
   }
  }
  error_log('NURO 11B.4 media ticket: '.$e->getMessage());
  sendmessage($id,'ثبت رسانه انجام نشد. لطفاً دوباره تلاش کنید.',null,'HTML');return true;
 }
 ns114_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=?",[(string)$id]);
 if(function_exists('clearSelectCache'))clearSelectCache('user');
 if($isNew){
  $dest=(string)$draft['recipient_id'];
  $priorityLabel=[1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][(int)($draft['priority']??2)]??'عادی';
  $note="📎 <b>درخواست پشتیبانی جدید</b>\nکد پیگیری: <code>".ns114_h($code)."</code>\nکاربر: <code>".ns114_h($id)."</code>\nبخش: ".ns114_h($draft['department_name'])."\nاولویت: <b>".$priorityLabel."</b>";
 }else{
  $dest=$staff?(string)$ticket['user_id']:(string)((string)($ticket['assigned_admin_id']??'')!==''?$ticket['assigned_admin_id']:$ticket['recipient_id']);
  $note="📎 <b>پیوست جدید در درخواست پشتیبانی</b>\nکد پیگیری: <code>".ns114_h($ticket['tracking_code'])."</code>";
 }
 $sent=ns114_send_media($dest,$media,$caption);
 sendmessage($dest,$note,ns114_kb($tid),'HTML');
 if($isNew){
  $priorityLabel=[1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][(int)($draft['priority']??2)]??'عادی';
  sendmessage($id,"✅ درخواست شما ثبت شد.\nکد پیگیری: <code>".ns114_h($code)."</code>\nاولویت: <b>".$priorityLabel."</b>\nپیوست شما ذخیره و ارسال شد.",ns114_kb($tid),'HTML');
 }else{
  sendmessage($id,$sent?'پیوست شما ثبت و ارسال شد.':'پیوست ثبت شد، اما ارسال آن به گیرنده ناموفق بود.',ns114_kb($tid),'HTML');
  if(function_exists('ns113_detail'))ns113_detail($pdo,$id,$tid,$staff);
 }
 return true;
}
