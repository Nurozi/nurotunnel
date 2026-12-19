<?php
// NURO Premium UI. Presentation only: callback data, commands, copy values and URLs are untouched.
function nuroUiCatalog(): array {
    static $catalog;
    if ($catalog === null) $catalog = require __DIR__.'/nuro_premium_catalog.php';
    return $catalog;
}
function nuroUiPattern(): string {
    return '/(?:[\x{1F1E6}-\x{1F1FF}]{1,2}|[0-9#*]\x{FE0F}?\x{20E3}|\p{Extended_Pictographic}(?:[\x{FE0E}\x{FE0F}\x{1F3FB}-\x{1F3FF}]|[\x{E0020}-\x{E007F}])*(?:\x{200D}\p{Extended_Pictographic}[\x{FE0E}\x{FE0F}\x{1F3FB}-\x{1F3FF}]*)*)/u';
}
function nuroUiEmojiKey(string $glyph): string {
    return preg_replace('/[\x{FE0E}\x{FE0F}\x{1F3FB}-\x{1F3FF}]/u','',$glyph) ?? $glyph;
}
function nuroUiGlyph(string $glyph): array {
    $catalog = nuroUiCatalog()['icons'];
    $key = nuroUiEmojiKey($glyph);
    if (isset($catalog[$key])) return $catalog[$key];
    if (preg_match('/[\x{1F1E6}-\x{1F1FF}]/u',$key)) return $catalog['🌐'];
    return $catalog['💠'] ?? $catalog['⭐'];
}
function nuroUiFirstGlyph(string $text): string {
    return preg_match(nuroUiPattern(),$text,$m) ? $m[0] : '';
}
function nuroUiStripTags(string $s): string {
    $s = preg_replace('#<tg-emoji\b[^>]*>(.*?)</tg-emoji>#isu','$1',$s) ?? $s;
    return preg_replace('#</?tg-emoji\b[^>]*>#iu','',$s) ?? $s;
}
function nuroUiPlain(string $s): string {
    $s = nuroUiStripTags($s);
    $s = preg_replace(nuroUiPattern(),'',$s) ?? $s;
    // Remove orphan variation selectors, emoji tags and joiners left by unusual sequences.
    // Persian ZWNJ (U+200C) is intentionally retained.
    $s = preg_replace('/[\x{FE0E}\x{FE0F}\x{200D}\x{20E3}\x{1F3FB}-\x{1F3FF}\x{E0020}-\x{E007F}]/u','',$s) ?? $s;
    return trim(preg_replace('/[\p{Zs}\t]+/u',' ',$s) ?? $s);
}
function nuroUiSameLabel($a,$b): bool {
    if (!is_string($a) || !is_string($b)) return $a === $b;
    if ($a === $b) return true;
    // Exact restored labels remain distinct even if their old icons differ.
    if (nuroUiFirstGlyph($a)!=='' && nuroUiFirstGlyph($b)!=='') return false;
    $aa=nuroUiPlain($a); $bb=nuroUiPlain($b);
    return $aa!=='' && $aa===$bb;
}
function nuroUiInLabels($needle,array $labels): bool {
    foreach ($labels as $label) if (is_string($label) && nuroUiSameLabel($needle,$label)) return true;
    return false;
}
function nuroUiLanguage(): string {
    $lang = $GLOBALS['user']['lang'] ?? $GLOBALS['users']['lang'] ?? 'fa';
    return in_array($lang,['fa','en','ru','zh'],true) ? $lang : 'fa';
}
function nuroUiEmptyButton(string $glyph): string {
    $key=nuroUiEmojiKey($glyph);
    $kind=match ($key) {
        '✅','✔','👍'=>'yes', '❌','✖','👎'=>'no', '⬅','↩','◀','🔙'=>'back', '➡','▶'=>'next',
        '🏠'=>'home', '🔄','♻'=>'refresh', '+','➕'=>'add', '➖'=>'minus',
        default=>'option',
    };
    $labels = [
        'fa'=>['yes'=>'تأیید','no'=>'لغو','back'=>'بازگشت','next'=>'بعدی','home'=>'منوی اصلی','refresh'=>'به‌روزرسانی','add'=>'افزودن','minus'=>'کاهش','option'=>'انتخاب'],
        'en'=>['yes'=>'Confirm','no'=>'Cancel','back'=>'Back','next'=>'Next','home'=>'Home','refresh'=>'Refresh','add'=>'Add','minus'=>'Decrease','option'=>'Select'],
        'ru'=>['yes'=>'Подтвердить','no'=>'Отмена','back'=>'Назад','next'=>'Далее','home'=>'Главная','refresh'=>'Обновить','add'=>'Добавить','minus'=>'Уменьшить','option'=>'Выбрать'],
        'zh'=>['yes'=>'确认','no'=>'取消','back'=>'返回','next'=>'下一步','home'=>'主页','refresh'=>'刷新','add'=>'添加','minus'=>'减少','option'=>'选择'],
    ];
    return $labels[nuroUiLanguage()][$kind];
}
function nuroUiRouteGlyph(string $callback,string $label): string {
    $routes = [
        '/^(?:backuser|neu_exit|start)$/i'=>'🏠',
        '/^(?:buyback|backproduct|backorder|nuro_stats_back|paygwback|nt_return)/i'=>'↩️',
        '/^(?:buy|nt_buy|prodcutservice|product_|categorynames_|productmonth_|producttime_)/i'=>'🛍',
        '/^(?:extend|nrplans|nrr|Extra_time|Extra_volume)/i'=>'🔄',
        '/^(?:wallet_history|referral_stats|nr9|nrr1_report)/i'=>'📊',
        '/^(?:wallet_home|Add_Balance|account$|wallet_amount)/i'=>'👛',
        '/^(?:confirmandgetservice|confirm_pay|zarinpal|aqayepardakht|cart_to_|variza|payment)/i'=>'💳',
        '/^(?:nsp_|supportbtn|nt_support|ns11|Responsesupport)/i'=>'🎧',
        '/^(?:helpbtn|neu_|nt_help|helpctg|helpos)/i'=>'📖',
        '/^(?:wheel_luck|nw6_spin|nw6_home)/i'=>'🎯',
        '/^(?:nw6_prizes|nw6_more|Discount|aptdc|get_gift)/i'=>'🎁',
        '/^(?:na3_|agentpanel|requestagent)/i'=>'💼',
        '/^(?:setlang|nuro_language_menu)/i'=>'🌐',
        '/^(?:location_|locationtest_)/i'=>'🌐',
        '/^(?:subscriptionurl_|config_)/i'=>'🔗',
        '/^(?:delete|remove|reject|ban)/i'=>'❌',
        '/^(?:admin|manage_)/i'=>'⚙️',
        '/(?:copy|clipboard)/i'=>'📋',
    ];
    foreach ($routes as $pattern=>$glyph) if (preg_match($pattern,$callback)) return $glyph;
    $words=[
        '/(?:صفحه قبل|بازگشت|قبلی|\bback\b|назад|返回)/iu'=>'↩️',
        '/(?:منوی اصلی|\bhome\b|главная|主页)/iu'=>'🏠',
        '/(?:بعدی|\bnext\b|далее|下一)/iu'=>'➡️',
        '/(?:حذف|لغو|رد درخواست|مسدود|\bdelete\b|\bcancel\b|удал|отмена|删除|取消)/iu'=>'❌',
        '/(?:تأیید|تایید|ثبت نهایی|\bconfirm\b|подтверд|确认)/iu'=>'✅',
        '/(?:خرید|فروشگاه|\bbuy\b|purchase|купить|购买)/iu'=>'🛍',
        '/(?:کیف پول|موجودی|شارژ|wallet|balance|кошел|余额|钱包)/iu'=>'👛',
        '/(?:پرداخت|درگاه|فاکتور|payment|invoice|плат|付款|支付)/iu'=>'💳',
        '/(?:تمدید|renew|продл|续费)/iu'=>'🔄',
        '/(?:اشتراک|سرویس|پلن|subscription|service|подпис|订阅)/iu'=>'📦',
        '/(?:پشتیبانی|تیکت|support|поддерж|客服|支持)/iu'=>'🎧',
        '/(?:آموزش|راهنما|guide|help|инструк|帮助|教程)/iu'=>'📖',
        '/(?:زبان|language|язык|语言)/iu'=>'🌐',
        '/(?:هدیه|جایزه|تخفیف|gift|reward|discount|подар|скид|礼|优惠)/iu'=>'🎁',
        '/(?:گزارش|آمار|تاریخچه|report|statistics|history|отчёт|истори|报告|记录)/iu'=>'📊',
        '/(?:پیام|message|сообщ|消息)/iu'=>'💬',
        '/(?:دانلود|download|скач|下载)/iu'=>'📥',
        '/(?:تنظیمات|مدیریت|setting|manage|настрой|设置|管理)/iu'=>'⚙️',
        '/(?:افزودن|\badd\b|добав|添加)/iu'=>'➕',
        '/(?:ویرایش|\bedit\b|редакт|编辑)/iu'=>'✏️',
        '/(?:جستجو|جست‌وجو|search|поиск|搜索)/iu'=>'🔎',
        '/(?:لینک|link|ссыл|链接)/iu'=>'🔗',
    ];
    foreach ($words as $pattern=>$glyph) if (preg_match($pattern,$label)) return $glyph;
    return '';
}
function nuroUiDecode($v) {
    return is_string($v) ? json_decode($v,true) : $v;
}
function nuroUiMarkup($markup,bool $premium=true,?array &$replyMap=null) {
    $m=nuroUiDecode($markup);
    if (!is_array($m)) return $markup;
    $all=[]; $taken=[];
    foreach (['keyboard','inline_keyboard'] as $type) {
        if (!isset($m[$type]) || !is_array($m[$type])) continue;
        if ($type==='keyboard') $replyMap=[];
        foreach ($m[$type] as $i=>$row) {
            if (!is_array($row)) continue;
            foreach ($row as $j=>$b) {
                if (is_string($b)) $b=['text'=>$b];
                if (!is_array($b) || !is_string($b['text']??null)) continue;
                $original=$b['text'];
                $label=nuroUiPlain($original);
                $glyph=nuroUiFirstGlyph(nuroUiStripTags($original));
                $oldId=(string)($b['icon_custom_emoji_id']??'');
                $known=nuroUiCatalog()['known'];
                if ($glyph==='' && isset($known[$oldId])) $glyph=$known[$oldId];
                $callback=(string)($b['callback_data']??'');
                if ($type==='inline_keyboard' && preg_match('/^(?:na3_|ns11_|nsp_|neu_|nw6_|nr9_|ns8b_|nrr|wallet_home$|wallet_history$|referral_stats$)/D',$callback)) $label=nuroUiDirectLabel($label);
                if ($glyph==='') $glyph=nuroUiRouteGlyph($callback,$label);
                if ($glyph==='') $glyph='💠';
                if ($label==='' && preg_match('/^([0-9#*])\x{FE0F}?\x{20E3}$/u',$glyph,$keycap)) $label=$keycap[1];
                if ($label==='') $label=nuroUiEmptyButton($glyph);
                if ($type==='keyboard') {
                    // Distinct original reply values cannot share the same displayed text.
                    $base=$label; $suffix=2;
                    while (isset($taken[$label]) && $taken[$label]!==$original) $label=$base.' · '.$suffix++;
                    $taken[$label]=$original;
                    $replyMap[$label]=$original;
                }
                $b['text']=$label;
                unset($b['icon_custom_emoji_id']);
                if ($premium && empty($b['pay']) && !isset($b['callback_game']))
                    $b['icon_custom_emoji_id']=nuroUiGlyph($glyph)[0];
                if (!isset($b['style']) && !isset($b['pay']) && !isset($b['callback_game'])) {
                    if (preg_match('/^(?:حذف|لغو|رد درخواست|مسدودسازی|Delete|Cancel|Удалить|Отмена|删除|取消)/iu',$label)) $b['style']='danger';
                    elseif (preg_match('/^(?:تأیید|تایید|ثبت نهایی|پرداخت کردم|Confirm|Подтвердить|确认)/iu',$label) || preg_match('/^nw6_spin(?::\d+)?$/D',$callback)) $b['style']='success';
                }
                $m[$type][$i][$j]=$b;
            }
        }
    }
    return json_encode($m,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE) ?: $markup;
}
function nuroUiUtf16(string $s): int {
    if (function_exists('mb_convert_encoding')) return intdiv(strlen(mb_convert_encoding($s,'UTF-16LE','UTF-8')),2);
    return intdiv(strlen(iconv('UTF-8','UTF-16LE',$s)),2);
}
function nuroUiHtml(string $text,bool $premium): string {
    // Existing custom emojis are replaced by the selected library. Never nest tg-emoji.
    $text=preg_replace_callback('#<tg-emoji\b[^>]*>(.*?)</tg-emoji>#isu',function($m)use($premium){
        $glyph=nuroUiFirstGlyph(strip_tags(html_entity_decode($m[1],ENT_QUOTES|ENT_HTML5,'UTF-8')));
        if ($glyph==='') return strip_tags($m[1]);
        return $premium ? $glyph : '';
    },$text) ?? $text;
    $parts=preg_split('#(<(?:code|pre)\b[^>]*>.*?</(?:code|pre)>|<[^>]*>|https?://[^\s<>]+|(?:vless|vmess|trojan|ss|wg)://[^\s<>]+)#isu',$text,-1,PREG_SPLIT_DELIM_CAPTURE);
    if ($parts===false) return $text;
    foreach ($parts as $i=>$part) {
        if ($i%2) continue;
        $parts[$i]=preg_replace_callback(nuroUiPattern(),function($m)use($premium){
            if (!$premium) return '';
            [$id,$glyph]=nuroUiGlyph($m[0]);
            return '<tg-emoji emoji-id="'.$id.'">'.htmlspecialchars($glyph,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'</tg-emoji>';
        },$part) ?? $part;
    }
    return implode('',$parts);
}
function nuroUiPlainEntities(string $text,$input,bool $premium): array {
    $entities=nuroUiDecode($input);
    if (!is_array($entities)) $entities=[];
    // Existing entities keep their UTF-16 offsets; no text mutation in this path.
    $out=[]; $blocked=[]; $icons=[];
    foreach ($entities as $e) {
        if (!is_array($e) || !isset($e['offset'],$e['length'])) continue;
        $type=$e['type']??'';
        $start=(int)$e['offset']; $end=$start+(int)$e['length'];
        if ($type==='custom_emoji') continue;
        $out[]=$e;
        if (in_array($type,['code','pre','url','text_link','email','phone_number','bot_command','mention'],true)) $blocked[]=[$start,$end];
    }
    if ($premium && preg_match_all(nuroUiPattern(),$text,$matches,PREG_OFFSET_CAPTURE)) {
        foreach ($matches[0] as [$glyph,$byte]) {
            $start=nuroUiUtf16(substr($text,0,$byte)); $length=nuroUiUtf16($glyph);
            $hit=false; foreach ($blocked as [$a,$b]) if ($start<$b && $start+$length>$a) {$hit=true;break;}
            if ($hit) continue;
            $out[]=['type'=>'custom_emoji','offset'=>$start,'length'=>$length,'custom_emoji_id'=>nuroUiGlyph($glyph)[0]];
        }
    }
    usort($out,fn($a,$b)=>($a['offset']<=>$b['offset']) ?: ($b['length']<=>$a['length']));
    return $out;
}
function nuroUiEntityFallback(string $text,$input): array {
    $in=nuroUiDecode($input);
    if (!is_array($in)) $in=[];
    $blocked=[];
    foreach ($in as $e) if (is_array($e) && in_array($e['type']??'',['code','pre','url','text_link','email','phone_number'],true))
        $blocked[]=[(int)($e['offset']??0),(int)($e['offset']??0)+(int)($e['length']??0)];
    $removed=[]; $clean=''; $last=0;
    if (preg_match_all(nuroUiPattern(),$text,$matches,PREG_OFFSET_CAPTURE)) foreach ($matches[0] as [$glyph,$byte]) {
        $start=nuroUiUtf16(substr($text,0,$byte)); $end=$start+nuroUiUtf16($glyph);
        $hit=false; foreach ($blocked as [$a,$b]) if ($start<$b && $end>$a) {$hit=true;break;}
        if ($hit) continue;
        $clean.=substr($text,$last,$byte-$last);$last=$byte+strlen($glyph);$removed[]=[$start,$end];
    }
    $clean.=substr($text,$last);
    $translate=static function(int $pos)use($removed):int {
        $n=$pos;foreach($removed as [$a,$b]) $n-=max(0,min($pos,$b)-$a);
        return max(0,$n);
    };
    $out=[];
    foreach ($in as $e) {
        if (!is_array($e) || ($e['type']??'')==='custom_emoji' || !isset($e['offset'],$e['length'])) continue;
        $a=$translate((int)$e['offset']);$b=$translate((int)$e['offset']+(int)$e['length']);
        if ($b>$a) {$e['offset']=$a;$e['length']=$b-$a;$out[]=$e;}
    }
    return [$clean,$out];
}
function nuroUiPayload(array $p,string $method,bool $premium=true,?array &$replyMap=null,bool $nested=false): array {
    $method=strtolower($method);
    $fields=['caption'=>['parse_mode','caption_entities'],'message_text'=>['parse_mode','entities'],
        'question'=>['question_parse_mode','question_entities'],'explanation'=>['explanation_parse_mode','explanation_entities']];
    if (!in_array($method,['answercallbackquery','answerinlinequery','setmydescription','setmyshortdescription','setmyname'],true)) $fields['text']=['parse_mode','entities'];
    elseif ($method==='answercallbackquery' && is_string($p['text']??null)) $p['text']=nuroUiPlain($p['text']);
    foreach ($fields as $field=>[$modeKey,$entityKey]) {
        if (!is_string($p[$field]??null)) continue;
        $mode=strtolower((string)($p[$modeKey]??''));
        if ($mode==='html') {
            $p[$field]=nuroUiHtml($p[$field],$premium);
        } elseif ($mode==='' && !empty($p[$entityKey])) {
            if ($premium) $entities=nuroUiPlainEntities($p[$field],$p[$entityKey],true);
            else [$p[$field],$entities]=nuroUiEntityFallback($p[$field],$p[$entityKey]);
            $p[$entityKey]=$nested ? $entities : json_encode($entities,JSON_UNESCAPED_UNICODE);
        } elseif ($mode==='') {
            // Escape plain input before putting it into HTML mode. No formatting is lost.
            if (preg_match(nuroUiPattern(),$p[$field]) || stripos($p[$field],'<tg-emoji')!==false) {
                $p[$field]=nuroUiHtml(htmlspecialchars(nuroUiStripTags($p[$field]),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'),$premium);
                $p[$modeKey]='HTML';
            }
        }
        if (!$premium && $field==='text' && trim(strip_tags($p[$field]))==='') {
            $p[$field]=nuroUiEmptyButton('💠');
            unset($p[$entityKey]);
        }
        // Legacy Markdown is left untouched instead of breaking user-supplied markup.
    }
    if (isset($p['reply_markup'])) {
        $p['reply_markup']=nuroUiMarkup($p['reply_markup'],$premium,$replyMap);
        if ($nested) $p['reply_markup']=nuroUiDecode($p['reply_markup']);
    }
    if (isset($p['input_message_content']) && is_array($p['input_message_content'])) {
        $nestedMap=null;
        $p['input_message_content']=nuroUiPayload($p['input_message_content'],'sendmessage',$premium,$nestedMap,true);
    }
    foreach (['media','results'] as $key) {
        $items=nuroUiDecode($p[$key]??null);
        if (!is_array($items)) continue;
        if (array_is_list($items)) {
            foreach ($items as &$item) if (is_array($item)) { $nestedMap=null; $item=nuroUiPayload($item,'sendmessage',$premium,$nestedMap,true); }
            unset($item);
        } else { $nestedMap=null; $items=nuroUiPayload($items,'sendmessage',$premium,$nestedMap,true); }
        $p[$key]=json_encode($items,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    }
    // A remove_keyboard update invalidates an earlier reply keyboard mapping.
    $markup=nuroUiDecode($p['reply_markup']??null);
    if (is_array($markup) && !empty($markup['remove_keyboard'])) $replyMap=[];
    return $p;
}
function nuroUiRetryable(array $r): bool {
    if (!empty($r['ok']) || (int)($r['error_code']??0)!==400) return false;
    $d=strtolower((string)($r['description']??''));
    return preg_match('/(?:custom[ _-]?emoji|emoji[ _-]?id|icon_custom_emoji|button.*emoji|premium.*emoji|emoji.*premium|entity.*emoji|tg-emoji|emoji.*invalid|button_type_invalid)/i',$d)===1;
}
function nuroUiReplyFile($chat,string $token): ?string {
    if (!is_scalar($chat) || !preg_match('/^-?[0-9]+$/D',(string)$chat) || $token==='') return null;
    $app=hash('sha256',__DIR__);
    $uid=function_exists('posix_geteuid') ? posix_geteuid() : getmyuid();
    $dir=rtrim(sys_get_temp_dir(),DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'nuro-reply-'.$uid.'-'.substr($app,0,20);
    if (!is_dir($dir)) @mkdir($dir,0700);
    if (!is_dir($dir) || is_link($dir) || !is_writable($dir)) return null;
    if (function_exists('posix_geteuid') && fileowner($dir)!==posix_geteuid()) return null;
    if ((fileperms($dir)&0077)!==0) return null;
    return $dir.DIRECTORY_SEPARATOR.hash('sha256',$token."\0".(string)$chat).'.json';
}
function nuroUiRememberReply($chat,string $token,?array $map): void {
    if ($map===null) return;
    $file=nuroUiReplyFile($chat,$token);
    if ($file===null || is_link($file)) return;
    if (!$map) { @unlink($file);return; }
    $json=json_encode(['saved'=>time(),'labels'=>$map],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    if (!is_string($json) || strlen($json)>65536) return;
    $temp=@tempnam(dirname($file),'kb-');
    if ($temp===false) return;
    @chmod($temp,0600);
    if (@file_put_contents($temp,$json,LOCK_EX)!==false) @rename($temp,$file);
    if (is_file($temp)) @unlink($temp);
}
function nuroUiRestoreReply($text,$chat,string $token) {
    if (!is_string($text) || $text==='') return $text;
    $file=nuroUiReplyFile($chat,$token);
    if ($file===null || !is_file($file) || is_link($file) || filesize($file)>65536) return $text;
    $record=json_decode((string)@file_get_contents($file),true);
    if (!is_array($record) || !is_array($record['labels']??null)) return $text;
    $labels=$record['labels'];
    // Reply keyboards persist until Telegram replaces/removes them.
    return $labels[$text] ?? $labels[nuroUiPlain($text)] ?? $text;
}

function nuroUiDirectCatalog(): array {
    static $table;
    if ($table===null) $table=is_file(__DIR__.'/nuro_direct_text.php') ? require __DIR__.'/nuro_direct_text.php' : [];
    return $table;
}
function nuroUiDirectLabel(string $label): string {
    $entry=nuroUiDirectCatalog()[nuroUiPlain($label)]??null;
    return is_array($entry) ? ($entry[nuroUiLanguage()]??$label) : $label;
}
function nuroUiDirectText(string $body): string {
    // Apply only in the known bot-generated screen renderers; never to forwarded messages.
    // The match is a complete label/heading or a fixed label followed by a colon.
    $lang=nuroUiLanguage();$table=nuroUiDirectCatalog();
    return preg_replace_callback('/(^|\n)([^\n]*)(?=\n|$)/u',function($m)use($table,$lang){
        $line=$m[2];
        if (stripos($line,'<code>')===0 || stripos($line,'<pre>')===0) return $m[0];
        $plain=nuroUiPlain(strip_tags($line));
        foreach ($table as $old=>$values) {
            if ($plain===$old || str_starts_with($plain,$old.':') || str_starts_with($plain,$old.' :') || str_starts_with($plain,$old.' ·')) {
                $new=$values[$lang]??$old;
                return $m[1].preg_replace('/'.preg_quote($old,'/').'/u',$new,$line,1);
            }
        }
        return $m[0];
    },$body) ?? $body;
}

function nuroUiLegacyMainReply($text) {
    if (!is_string($text) || $text==='') return $text;
    static $table;
    if ($table===null) $table=is_file(__DIR__.'/nuro_legacy_labels.php') ? require __DIR__.'/nuro_legacy_labels.php' : [];
    return $table[nuroUiLanguage()][$text]??$text;
}
