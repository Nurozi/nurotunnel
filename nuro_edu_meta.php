<?php
function nefinal_meta($id){$v=json_decode((string)config_get('nuro_edu_meta',(string)$id,'{}'),true);return is_array($v)?$v:[];}
function nefinal_url($v){return strlen($v)<=1000 && filter_var($v,FILTER_VALIDATE_URL) && strtolower((string)parse_url($v,PHP_URL_SCHEME))==='https' && !parse_url($v,PHP_URL_USER) && !parse_url($v,PHP_URL_PASS);}
function nefinal_links($r){$m=nefinal_meta($r['id']);if(array_key_exists('url',$m))return nefinal_url($m['url'])?$m['url']:'';$legacy='https://github.com/hiddify/hiddify-app/releases';return str_contains((string)($r['Description_os']??''),$legacy)?$legacy:'';}
