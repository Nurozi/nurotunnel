<?php
function ns8bNavigation(?string $parent = null): array
{
    $home = ['text' => '🏠 منوی اصلی', 'callback_data' => 'nuro_stats_back'];
    return $parent === null ? [$home] : [
        ['text' => '↩️ صفحه قبل', 'callback_data' => $parent], $home,
    ];
}

function ns8bMainMenu(bool $detailed, bool $isRoot = true): string
{
    $rows = [];
    if ($detailed) {
        $rows[] = [ns8bButton('🔄 گزارش تمدید','nrr1_report'), ns8bButton('🧾 گزارش تخصصی','ns8b_users_all')];
        $rows[] = [ns8bButton('📊 نمای کلی','stat_all_bot'), ns8bButton('🕐 یک ساعت اخیر','hoursago_stat')];
        $rows[] = [ns8bButton('☀️ امروز','today_stat'), ns8bButton('🌙 دیروز','yesterday_stat')];
        $rows[] = [ns8bButton('🗓 ماه جاری','month_current_stat'), ns8bButton('📆 ماه قبل','month_old_stat')];
        $rows[] = [ns8bButton('🔎 بازه دلخواه','view_stat_time')];
    }
    $rows[] = ns8bNavigation($isRoot ? null : 'stat_all_bot');
    return json_encode(['inline_keyboard' => $rows], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

function ns8bDateRange(string $column, int $start, int $end): array
{
    // Both Gregorian datetime spellings were written by existing order flows.
    $condition = "((REPLACE($column, '/', '-') >= ? AND REPLACE($column, '/', '-') < ?)
        OR ($column REGEXP '^[0-9]{9,11}$' AND CAST($column AS UNSIGNED) >= ? AND CAST($column AS UNSIGNED) < ?))";
    return [$condition, [date('Y-m-d H:i:s', $start), date('Y-m-d H:i:s', $end), $start, $end]];
}

function ns8bButton($text,$cb,$icon=null,$style=null){$b=['text'=>$text,'callback_data'=>$cb];if($icon)$b['icon_custom_emoji_id']=$icon;if($style)$b['style']=$style;return $b;}
function ns8bMenu($period='all',$page='users'){
 $b=fn($t,$p,$i=null,$s=null)=>ns8bButton($t,'ns8b_'.$p.'_'.$period,$i,$s);
 return json_encode(['inline_keyboard'=>[
 [$b('کاربران','users','5778325820376355739'),$b('فروش','sales','5431615341321012110')],[$b('مالی','finance','5431615341321012110'),$b('سرویس‌ها','services','5778325820376355739')],[$b('نمایندگان','agents'),$b('پنل‌ها','panels')],[$b('رشد','growth'),$b('خروجی CSV','csv','5431638229201731931')],
 [ns8bButton('کل دوره','ns8b_'.$page.'_all'),ns8bButton('امروز','ns8b_'.$page.'_day')],[ns8bButton('۷ روز','ns8b_'.$page.'_week'),ns8bButton('۳۰ روز','ns8b_'.$page.'_month')],[$b('به‌روزرسانی',$page,'5429363197909942892','success')],ns8bNavigation('stat_all_bot')]],JSON_UNESCAPED_UNICODE);
}
function ns8bRange($period,$now){return match($period){'all'=>0,'day'=>strtotime('today',$now),'week'=>$now-7*86400,'month'=>$now-30*86400,default=>throw new InvalidArgumentException('period')};}
function ns8bRows(PDO $pdo,$period,$now){
 $start=ns8bRange($period,$now);$end=$now+1;
 $q=function($sql,$args=[])use($pdo){$s=$pdo->prepare($sql);$s->execute($args);return $s->fetchAll(PDO::FETCH_ASSOC);};
 $range='CAST(%s AS UNSIGNED) >= ? AND CAST(%s AS UNSIGNED) < ?';
 $ir=sprintf($range,'time_sell','time_sell');$ur=sprintf($range,'register','register');[$pr,$dateArgs]=ns8bDateRange('time',$start,$end);
 $paid="Status IN ('active','sendedwarn','end_of_time','end_of_volume','send_on_hold') AND CAST(price_product AS DECIMAL(20,2)) > 0";
 $args=[$start,$end];$r=[];
 $add=function($section,$label,$value)use(&$r){$r[]=[$section,$label,$value??0];};
 $u=$q("SELECT COUNT(*) n, COALESCE(SUM(Balance),0) bal, SUM(User_Status='block') blocked FROM user")[0];
 $add('users','کل کاربران',$u['n']);$add('users','مسدود (فعلی)',$u['blocked']);$add('users','ثبت‌نام در بازه',$q("SELECT COUNT(*) n FROM user WHERE $ur",$args)[0]['n']);
 $s=$q("SELECT COUNT(*) n, COUNT(DISTINCT id_user) buyers, COALESCE(SUM(CAST(price_product AS DECIMAL(20,2))),0) total FROM invoice WHERE $paid AND $ir",$args)[0];
 $add('sales','خریدهای دارای مبلغ و وضعیت معتبر',$s['n']);$add('sales','خریداران یکتا',$s['buyers']);$add('sales','ارزش اسمی خرید (تومان)',$s['total']);
 foreach(['extend_user'=>'تمدید','extra_user'=>'حجم اضافه','extra_time_user'=>'زمان اضافه','change_location'=>'تغییر لوکیشن'] as $type=>$label){$x=$q("SELECT COUNT(*) n, COALESCE(SUM(CAST(price AS DECIMAL(20,2))),0) total FROM service_other WHERE (status='paid' OR (type IN ('extra_user','extra_time_user') AND COALESCE(status,'')='')) AND type IN (?,?) AND $pr",[$type,$type==='extend_user'?'extends_not_user':$type,...$dateArgs])[0];$add('sales',$label.' - تعداد',$x['n']);$add('sales',$label.' - تومان',$x['total']);}
 $add('finance','موجودی فعلی کیف پول‌ها (تومان)',$u['bal']);
 foreach($q("SELECT COALESCE(payment_Status,'unknown') st, COUNT(*) n, COALESCE(SUM(CAST(price AS DECIMAL(20,2))),0) total FROM payment_report WHERE COALESCE(Payment_Method,'') NOT IN ('add balance by admin','low balance by admin') AND $pr GROUP BY payment_Status",$dateArgs) as $x){$add('finance','وضعیت '.$x['st'].' - تعداد',$x['n']);$add('finance','وضعیت '.$x['st'].' - مبلغ ثبت‌شده',$x['total']);}
 foreach($q('SELECT COALESCE(Status,\'unknown\') st, COUNT(*) n FROM invoice GROUP BY Status') as $x)$add('services','وضعیت فعلی '.$x['st'],$x['n']);
 foreach($q("SELECT agent, COUNT(*) n FROM user WHERE agent <> 'f' GROUP BY agent") as $x)$add('agents','نوع فعلی '.$x['agent'],$x['n']);
 foreach($q("SELECT COALESCE(Service_location,'نامشخص') loc, COUNT(*) n, COALESCE(SUM(CAST(price_product AS DECIMAL(20,2))),0) total FROM invoice WHERE $paid AND $ir GROUP BY Service_location ORDER BY n DESC LIMIT 50",$args) as $x){$add('panels',$x['loc'].' - خرید',$x['n']);$add('panels',$x['loc'].' - ارزش اسمی',$x['total']);}
 $add('panels','پنل ثبت‌شده',$q('SELECT COUNT(*) n FROM marzban_panel')[0]['n']);$add('panels','پنل فعال در دیتابیس',$q("SELECT COUNT(*) n FROM marzban_panel WHERE status='active'")[0]['n']);
 foreach([0,1] as $i){$a=$now-($i+1)*7*86400;$z=$now-$i*7*86400;$x=$q("SELECT COUNT(*) n FROM invoice WHERE $paid AND $ir",[$a,$z])[0];$add('growth',$i?'خرید ۷ روز پیشین':'خرید ۷ روز اخیر',$x['n']);$add('growth',$i?'ثبت‌نام ۷ روز پیشین':'ثبت‌نام ۷ روز اخیر',$q("SELECT COUNT(*) n FROM user WHERE $ur",[$a,$z])[0]['n']);}
 return $r;
}
function ns8bSafe($v){$v=(string)$v;return preg_match('/^[\s\x00-\x1f]*[=+@-]/u',$v)?"'".$v:$v;}
function ns8bDispatch(PDO $pdo,$id,$mid,$cb){
 if(!preg_match('/^ns8b_(users|sales|finance|services|agents|panels|growth|csv)_(all|day|week|month)$/D',$cb,$m))return;
 $page=$m[1];$period=$m[2];$rows=ns8bRows($pdo,$period,time());$labels=['users'=>'کاربران','sales'=>'فروش','finance'=>'مالی','services'=>'سرویس‌ها','agents'=>'نمایندگان','panels'=>'پنل‌ها','growth'=>'رشد'];$periods=['all'=>'کل دوره','day'=>'امروز','week'=>'۷ روز اخیر','month'=>'۳۰ روز اخیر'];
 if($page==='csv'){$tmp=tempnam(sys_get_temp_dir(),'nurostat_');if($tmp===false)throw new RuntimeException('temp');try{$f=fopen($tmp,'wb');if(!$f)throw new RuntimeException('open');fwrite($f,"\xEF\xBB\xBF");fputcsv($f,['بخش','شاخص','مقدار','بازه انتخابی'],',','"','');foreach($rows as $r)fputcsv($f,array_map('ns8bSafe',[$labels[$r[0]],$r[1],$r[2],$periods[$period]]),',','"','');fclose($f);$res=telegram('sendDocument',['chat_id'=>$id,'document'=>new CURLFile($tmp,'text/csv','NURO-statistics.csv'),'caption'=>'گزارش تجمیعی نوروتونل؛ شاخص‌های فعلی و رشد مستقل از بازه هستند.']);if(!($res['ok']??false))throw new RuntimeException('send');}finally{unlink($tmp);}return;}
 $body='<b>گزارش '.$labels[$page].'</b>\nبازه: '.$periods[$period]."\n\n";$body=str_replace('\\n',"\n",$body);$n=0;
 foreach($rows as $r){if($r[0]!==$page)continue;if(++$n>20){$body.="\nموارد بیشتر در CSV.";break;}$line=htmlspecialchars(mb_substr((string)$r[1],0,90),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').' : <b>'.number_format((float)$r[2],2,'.',',').'</b>\n';$body.=str_replace('\\n',"\n",$line);}
 $body.="\nآمار بر اساس داده ثبت‌شده است؛ ارزش اسمی فروش معادل وجه دریافتی نیست.";
 if(in_array($page,['services','agents','growth'],true))$body.="\nاین گزارش مستقل از بازه انتخابی است.";
 Editmessagetext($id,$mid,$body,ns8bMenu($period,$page),'HTML');
}
