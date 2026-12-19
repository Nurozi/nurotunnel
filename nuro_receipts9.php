<?php
function nr9e($v): string {return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function nr9b($text,$cb,$icon='6034969813032374911'): array {return ['text'=>$text,'callback_data'=>$cb,'icon_custom_emoji_id'=>$icon]+(str_starts_with($cb,'nr9_w_')?['style'=>'primary']:(str_starts_with($cb,'nr9_p_')?['style'=>'success']:(str_starts_with($cb,'nr9_r_')?['style'=>'danger']:[])));}
function nr9menu(PDO $pdo,string $action): array {
 $statuses=['w'=>'waiting','p'=>'paid','r'=>'reject'];
 $parent = $action === 'nr9_home' ? null : 'nr9_home';
 $rows=[]; $body='<b>نوروتونل | مرکز بررسی رسیدها</b>';
 $q=$pdo->query("SELECT payment_Status, COUNT(*) n FROM payment_report WHERE Payment_Method='cart to cart' GROUP BY payment_Status");
 $counts=$q->fetchAll(PDO::FETCH_KEY_PAIR);
 $body.="\n\nدر انتظار: ".($counts['waiting']??0)."\nتأیید شده: ".($counts['paid']??0)."\nرد شده: ".($counts['reject']??0);
 if(str_starts_with($action,'nr9_search:')){
  $term=substr($action,11);
  $body.="\n\n<b>جستجوی رسید</b>";
  if(!preg_match('/^[A-Za-z0-9_-]{1,80}$/D',$term)){$body.="\nبرای جستجو، دستور /nrreceipt را همراه شناسه کاربر یا تراکنش ارسال کنید.";}else{
   $q=$pdo->prepare("SELECT id,id_user,id_order,price FROM payment_report WHERE Payment_Method='cart to cart' AND (id_order=? OR id_user=?) ORDER BY id DESC LIMIT 10");$q->execute([$term,$term]);$found=$q->fetchAll(PDO::FETCH_ASSOC);
   $body.="\n".($found?'حداکثر ۱۰ نتیجه اخیر:':'رسیدی یافت نشد.');
   foreach($found as $p)$rows[]=[nr9b(mb_substr((string)$p['id_order'],0,24).' | '.number_format((float)$p['price']).' تومان','nr9_d_'.$p['id'])];
  }
 }elseif(preg_match('/^nr9_d_([0-9]{1,10})(?:_([wpr])_([0-9]{1,6}))?$/D',$action,$m)){
  if (isset($m[3])) $parent='nr9_'.$m[2].'_'.$m[3];
  $q=$pdo->prepare("SELECT id_order,id_user,price,payment_Status,dec_not_confirmed,time FROM payment_report WHERE id=? AND Payment_Method='cart to cart'");$q->execute([$m[1]]);$p=$q->fetch(PDO::FETCH_ASSOC);
  if(!$p){$body.="\n\nرسید یافت نشد.";}else{
   $body.="\n\n<b>جزئیات رسید</b>\nشناسه: <code>".nr9e($p['id_order'])."</code>\nکاربر: <code>".nr9e($p['id_user'])."</code>\nمبلغ: ".number_format((float)$p['price'])." تومان\nوضعیت: ".nr9e(array_search($p['payment_Status'],$statuses,true)===false?$p['payment_Status']:['waiting'=>'در انتظار','paid'=>'تأیید شده','reject'=>'رد شده'][$p['payment_Status']])."\nزمان ثبت: ".nr9e($p['time']);
   if($p['payment_Status']==='reject')$body.="\nدلیل: ".nr9e(mb_substr((string)$p['dec_not_confirmed'],0,500));
   if($p['payment_Status']==='waiting')$body.="\n\nبرای بررسی تصویر و تأیید مالی، از پیام اصلی رسید که برای مدیر ارسال شده استفاده کنید.";
  }
 }elseif(preg_match('/^nr9_([wpr])_([0-9]{1,6})$/D',$action,$m)){
  $status=$statuses[$m[1]];$total=(int)($counts[$status]??0);$page=min((int)$m[2],max(0,(int)ceil($total/5)-1));$offset=$page*5;
  $q=$pdo->prepare("SELECT id,id_user,price FROM payment_report WHERE Payment_Method='cart to cart' AND payment_Status=? ORDER BY id DESC LIMIT 5 OFFSET $offset");$q->execute([$status]);
  $body.=$total>5?"\n\nصفحه ".($page+1)." از ".(int)ceil($total/5):"\n";
  if(!$total)$body.="\nرسیدی در این بخش وجود ندارد.";
  foreach($q->fetchAll(PDO::FETCH_ASSOC) as $p)$rows[]=[nr9b('کاربر '.$p['id_user'].' | '.number_format((float)$p['price']).' تومان','nr9_d_'.$p['id'].'_'.$m[1].'_'.$page)];
  $nav=[];if($page>0)$nav[]=nr9b('قبلی','nr9_'.$m[1].'_'.($page-1),'5960671702059848143');if(($page+1)*5<$total)$nav[]=nr9b('بعدی','nr9_'.$m[1].'_'.($page+1),'5895383238473421210');if($nav)$rows[]=$nav;
 }else{$body.="\n\n".(!empty($counts['waiting'])?'برای مشاهده رسیدها یک بخش را انتخاب کنید.':'در حال حاضر رسیدی در انتظار بررسی نیست.');}
 $rows[]=[nr9b('در انتظار بررسی','nr9_w_0','5891211339170326418'),nr9b('تأیید شده','nr9_p_0','5774022692642492953')];
 $rows[]=[nr9b('رد شده','nr9_r_0','6030757850274336631'),nr9b('به‌روزرسانی','nr9_home','5769248574499983619')];
 $rows[]=[nr9b('جستجوی رسید','nr9_search:','5778325820376355739')];
 $rows[]=nuroAdminNavigation($parent);
 return [$body,json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)];
}
