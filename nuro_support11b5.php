<?php
// NURO 0.9.0-beta.11B.5 — ticket priority and assignment operations.
// Loaded after beta.11B.3 so all shared ticket helpers are available.
function ns115_q($pdo,$sql,$args=[]){$q=$pdo->prepare($sql);$q->execute($args);return $q;}
function ns115_h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function ns115_priority_label($priority){return [1=>'فوری',2=>'عادی',3=>'کم‌اهمیت'][(int)$priority]??'عادی';}
function ns115_route($pdo,$id,$chat,$mid,$cb){
 if($chat!=='private')return false;
 $cb=(string)$cb;
 if(!str_starts_with($cb,'ns115_'))return false;
 if(!preg_match('/^ns115_(priority|take):([1-9][0-9]{0,15})(?::([123]))?$/D',$cb,$m)){
  sendmessage($id,'درخواست مدیریتی معتبر نیست؛ دوباره صفحه را باز کنید.',null,'HTML');return true;
 }
 $ticketId=(int)$m[2];
 $ticket=ns113_ticket($pdo,$ticketId);
 if(!$ticket){sendmessage($id,'درخواست پشتیبانی پیدا نشد.',null,'HTML');return true;}
 $role=ns113_role($pdo,$id);
 $isAdmin=$role==='administrator';
 $isStaff=ns113_staff_ok($pdo,$id,$ticket);
 if(!$isStaff){sendmessage($id,'دسترسی به مدیریت این درخواست مجاز نیست.',null,'HTML');return true;}
 try{
  $pdo->beginTransaction();
  $locked=ns115_q($pdo,'SELECT * FROM nuro_support_ticket WHERE id=? FOR UPDATE',[$ticketId])->fetch(PDO::FETCH_ASSOC);
  if(!$locked)throw new DomainException('ticket_missing');
  if(!ns113_staff_ok($pdo,$id,$locked))throw new DomainException('permission_changed');
  if($m[1]==='priority'){
   if(!isset($m[3]))throw new DomainException('priority_missing');
   ns115_q($pdo,'UPDATE nuro_support_ticket SET priority=?,updated_at=NOW() WHERE id=?',[(int)$m[3],$ticketId]);
   $notice='اولویت درخواست به «'.ns115_priority_label($m[3]).'» تغییر کرد.';
  }else{
   $current=(string)($locked['assigned_admin_id']??'');
   if(!$isAdmin && $current!=='' && $current!==(string)$id){
    throw new DomainException('already_assigned');
   }
   ns115_q($pdo,'UPDATE nuro_support_ticket SET assigned_admin_id=?,updated_at=NOW() WHERE id=?',[(string)$id,$ticketId]);
   $notice='این درخواست به شما واگذار شد.';
  }
  $pdo->commit();
 }catch(DomainException $e){
  if($pdo->inTransaction())$pdo->rollBack();
  $messages=[
   'ticket_missing'=>'درخواست پشتیبانی دیگر وجود ندارد.',
   'permission_changed'=>'دسترسی شما تغییر کرده است؛ صفحه را دوباره باز کنید.',
   'already_assigned'=>'این درخواست به پشتیبان دیگری واگذار شده است. فقط مدیر می‌تواند واگذاری را تغییر دهد.',
   'priority_missing'=>'اولویت انتخاب‌شده معتبر نیست.'
  ];
  sendmessage($id,$messages[$e->getMessage()]??'عملیات انجام نشد.',null,'HTML');return true;
 }catch(Throwable $e){
  if($pdo->inTransaction())$pdo->rollBack();
  error_log('NURO 11B.5 ticket operation: '.$e->getMessage());
  sendmessage($id,'ذخیره تغییرات انجام نشد؛ لطفاً دوباره تلاش کنید.',null,'HTML');return true;
 }
 sendmessage($id,$notice,null,'HTML');
 ns113_detail($pdo,$id,$ticketId,true,(int)$mid);
 return true;
}
