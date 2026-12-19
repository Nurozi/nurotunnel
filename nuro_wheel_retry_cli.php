<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
try {
    chdir(__DIR__);
    require_once __DIR__.'/config.php';
    require_once __DIR__.'/nuro_wheel_retry.php';
    if (!isset($pdo) || !($pdo instanceof PDO)) throw new RuntimeException('PDO unavailable');
    if (($argv[1]??'') === '--check') { nw7fCheck($pdo); nw7f2Check($pdo); echo "NURO_WHEEL_MONITOR_READY\n"; exit(0); }
    $lock='nuro-wheel-monitor-worker';
    if ((int)nw7fQuery($pdo,'SELECT GET_LOCK(?,0)',[$lock])->fetchColumn()!==1) exit(0);
    $result=null;
    try {
        nw7f2Begin($pdo);
        try { $result=nw7fDrain($pdo); }
        finally { nw7f2Finish($pdo,$result); }
    } catch (Throwable $e) { error_log('NURO wheel monitor worker failed'); }
    finally {
        nw7f2Alert($pdo,static function(string $id,string $body): bool {
            require_once __DIR__.'/botapi.php';
            $response=telegram('sendMessage',['chat_id'=>$id,'text'=>$body,'parse_mode'=>'HTML']);
            return is_array($response)&&($response['ok']??false)===true;
        });
        nw7fQuery($pdo,'SELECT RELEASE_LOCK(?)',[$lock])->fetchColumn();
    }
    if ($result===null) exit(1);
    echo 'done='.$result['done'].' pending='.$result['pending'].PHP_EOL;
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR,"NURO wheel worker error: ".get_class($e).PHP_EOL); exit(1);
}
