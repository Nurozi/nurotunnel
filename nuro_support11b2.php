<?php
// NURO 0.9.0-beta.11B.2 — create support ticket and tracking code.
function ns112_q($pdo,$sql,$args=[]){$q=$pdo->prepare($sql);$q->execute($args);return $q;}
function ns112_fa($s){return strtr((string)$s,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);}
function ns112_code($pdo){
  for($i=0;$i<8;$i++){
    $c=strtoupper(bin2hex(random_bytes(6)));
    if(!(int)ns112_q($pdo,'SELECT COUNT(*) FROM nuro_support_ticket WHERE tracking_code=?',[$c])->fetchColumn())return $c;
  }
  throw new RuntimeException('tracking code generation failed');
}
function ns112_route($pdo,$id,$chat,$mid,$cb,$text,$user,$photo=null,$photoid=null,$video=null,$videoid=null,$caption=''){
  if($chat!=='private')return false;
  $cb=(string)$cb;$step=(string)($user['step']??'');
  // Select department from the existing support department keyboard.
  if(preg_match('/^departman_([1-9][0-9]{0,9})$/D',$cb,$m)){
    $d=ns112_q($pdo,'SELECT id,idsupport,name_departman FROM departman WHERE id=?',[$m[1]])->fetch(PDO::FETCH_ASSOC);
    if(!$d)return false;
    ns112_q($pdo,"UPDATE user SET step='nuro_ticket_priority',Processing_value=? WHERE id=?",[json_encode(['department_id'=>(int)$d['id'],'recipient_id'=>(string)$d['idsupport'],'department_name'=>(string)$d['name_departman'],'priority'=>2],JSON_UNESCAPED_UNICODE),(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    if($mid>0)deletemessage($id,$mid);
    $kb=['inline_keyboard'=>[
      [['text'=>'🔴 فوری','callback_data'=>'ns112_priority:1'],['text'=>'🟡 عادی','callback_data'=>'ns112_priority:2']],
      [['text'=>'🟢 کم‌اهمیت','callback_data'=>'ns112_priority:3']]
    ]];
    sendmessage($id,'اولویت درخواست را انتخاب کنید:',$kb,'HTML');
    return true;
  }
  if(preg_match('/^ns112_priority:([123])$/D',$cb,$m)){
    if($step!=='nuro_ticket_priority')return true;
    $draft=json_decode((string)($user['Processing_value']??''),true);
    if(!is_array($draft)||empty($draft['department_id'])||empty($draft['recipient_id'])){
      ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
      if(function_exists('clearSelectCache'))clearSelectCache('user');
      sendmessage($id,'فرم درخواست منقضی شده است. دوباره از بخش پشتیبانی شروع کنید.',$GLOBALS['keyboard']??null,'HTML');
      return true;
    }
    $draft['priority']=(int)$m[1];
    ns112_q($pdo,"UPDATE user SET step='nuro_ticket_first',Processing_value=? WHERE id=?",[json_encode($draft,JSON_UNESCAPED_UNICODE),(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    sendmessage($id,'📝 اولویت «'.([1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][(int)$m[1]]).'» ثبت شد. حالا پیام درخواست یا فایل موردنظر را ارسال کنید. برای لغو /cancel را بفرستید.',$GLOBALS['backuser']??null,'HTML');
    return true;
  }
  if($step==='nuro_ticket_priority' && preg_match('/^\\/cancel(?:@\\w+)?$/i',trim((string)$text))){
    ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    sendmessage($id,'ثبت درخواست لغو شد.',$GLOBALS['keyboard']??null,'HTML');
    return true;
  }
  if($step==='nuro_ticket_first' && preg_match('/^\\/cancel(?:@\\w+)?$/i',trim((string)$text))){
    ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    sendmessage($id,'ثبت درخواست لغو شد.',$GLOBALS['keyboard']??null,'HTML');
    return true;
  }
  if($step==='nuro_ticket_priority'){
    $kb=['inline_keyboard'=>[
      [['text'=>'🔴 فوری','callback_data'=>'ns112_priority:1'],['text'=>'🟡 عادی','callback_data'=>'ns112_priority:2']],
      [['text'=>'🟢 کم‌اهمیت','callback_data'=>'ns112_priority:3']]
    ]];
    sendmessage($id,'لطفاً ابتدا اولویت درخواست را با یکی از دکمه‌ها انتخاب کنید. برای لغو /cancel را بفرستید.',$kb,'HTML');
    return true;
  }
  if($step!=='nuro_ticket_first')return false;
  $draft=json_decode((string)($user['Processing_value']??''),true);
  if(!is_array($draft)||empty($draft['department_id'])||empty($draft['recipient_id'])) {
    ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
    if(function_exists('clearSelectCache'))clearSelectCache('user');
    sendmessage($id,'فرم درخواست منقضی شده است. دوباره از بخش پشتیبانی شروع کنید.',$GLOBALS['keyboard']??null,'HTML');
    return true;
  }
  $body=trim((string)$text);
  if($body==='' && $caption!=='')$body=trim((string)$caption);
  if($body==='' || mb_strlen($body)>10000){
    sendmessage($id,'لطفاً متن درخواست را ارسال کنید (حداکثر ۱۰ هزار نویسه).',$GLOBALS['backuser']??null,'HTML');
    return true;
  }
  if($mid>0){
    $existing=ns112_q($pdo,'SELECT t.id,t.tracking_code FROM nuro_support_ticket_message m JOIN nuro_support_ticket t ON t.id=m.ticket_id WHERE m.sender_id=? AND m.telegram_message_id=? LIMIT 1',[(string)$id,(int)$mid])->fetch(PDO::FETCH_ASSOC);
    if($existing){
      ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
      if(function_exists('clearSelectCache'))clearSelectCache('user');
      sendmessage($id,'این پیام قبلاً ثبت شده است. کد پیگیری: <code>'.htmlspecialchars((string)$existing['tracking_code'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'</code>',function_exists('ns113_kb')?ns113_kb([[ns113_btn('مشاهده درخواست','ns113_open:'.$existing['id'])]]):null,'HTML');
      return true;
    }
  }
  try{
    $pdo->beginTransaction();
    $code=ns112_code($pdo);
    $priority=(int)($draft['priority']??2);
    if(!in_array($priority,[1,2,3],true))$priority=2;
    $ticketId=ns112_q($pdo,"INSERT INTO nuro_support_ticket (tracking_code,user_id,department_id,department_name,recipient_id,status,priority,subject) VALUES (?,?,?,?,?,'waiting_staff',?,?)",[$code,(string)$id,(int)$draft['department_id'],(string)$draft['department_name'],(string)$draft['recipient_id'],$priority,mb_substr($body,0,180)])->rowCount();
    $ticketId=(int)$pdo->lastInsertId();
    ns112_q($pdo,"INSERT INTO nuro_support_ticket_message (ticket_id,sender_id,sender_role,message_type,body,telegram_message_id) VALUES (?,?,'user','text',?,?)",[$ticketId,(string)$id,$body,$mid>0?(int)$mid:null]);
    $pdo->commit();
  }catch(Throwable $e){
    if($pdo->inTransaction())$pdo->rollBack();
    if($mid>0 && (string)$e->getCode()==='23000'){
      $existing=ns112_q($pdo,'SELECT t.id,t.tracking_code FROM nuro_support_ticket_message m JOIN nuro_support_ticket t ON t.id=m.ticket_id WHERE m.sender_id=? AND m.telegram_message_id=? LIMIT 1',[(string)$id,(int)$mid])->fetch(PDO::FETCH_ASSOC);
      if($existing){
        ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
        if(function_exists('clearSelectCache'))clearSelectCache('user');
        sendmessage($id,'این پیام قبلاً ثبت شده است. کد پیگیری: <code>'.htmlspecialchars((string)$existing['tracking_code'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'</code>',function_exists('ns113_kb')?ns113_kb([[ns113_btn('مشاهده درخواست','ns113_open:'.$existing['id'])]]):null,'HTML');
        return true;
      }
    }
    error_log('NURO 11B.2 create ticket: '.$e->getMessage());
    sendmessage($id,'ثبت درخواست انجام نشد. لطفاً کمی بعد دوباره تلاش کنید.',$GLOBALS['keyboard']??null,'HTML');return true;
  }
  ns112_q($pdo,"UPDATE user SET step='home',Processing_value='0' WHERE id=? ",[(string)$id]);
  if(function_exists('clearSelectCache'))clearSelectCache('user');
  $priorityLabel=[1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][$priority]??'عادی';
  $notice="📩 <b>درخواست پشتیبانی جدید</b>\nکد پیگیری: <code>{$code}</code>\nکاربر: <code>".htmlspecialchars((string)$id,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8')."</code>\nبخش: ".htmlspecialchars((string)$draft['department_name'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8')."\nاولویت: <b>{$priorityLabel}</b>\n\n".htmlspecialchars($body,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
  sendmessage((string)$draft['recipient_id'],$notice,function_exists('ns113_kb')?ns113_kb([[ns113_btn('مشاهده درخواست','ns113_open:'.$ticketId)]]):null,'HTML');
  sendmessage($id,"✅ درخواست شما ثبت شد.\n\nکد پیگیری: <code>{$code}</code>\nاولویت: <b>{$priorityLabel}</b>\nوضعیت: در انتظار پاسخ پشتیبانی\nبرای مشاهده و پاسخ به درخواست از دکمه زیر استفاده کنید.",function_exists('ns113_kb')?ns113_kb([[ns113_btn('درخواست‌های من','ns113_mine:0')]]):($GLOBALS['keyboard']??null),'HTML');
  return true;
}
