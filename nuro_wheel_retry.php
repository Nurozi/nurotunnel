<?php
require_once __DIR__.'/nuro_wheel_monitor.php';
// Pure PDO helpers. No Telegram requests and no changes to wallet or spin logic.
function nw7fQuery(PDO $pdo, string $sql, array $args=[]): PDOStatement {
    $q=$pdo->prepare($sql);
    if (!$q || !$q->execute($args)) throw new RuntimeException('wheel retry query failed');
    return $q;
}
function nw7fEnqueue(PDO $pdo,string $key,string $uid,int $qty): void {
    if (!preg_match('/^(buy:[a-f0-9]{8,15}|renew:[0-9]{1,32}|referral:[0-9]{1,32})$/D',$key)
        || !preg_match('/^[0-9]{1,32}$/D',$uid) || $qty<1 || $qty>5) {
        throw new InvalidArgumentException('wheel retry invalid event');
    }
    // Existing ledger records must never be awarded again, even if queue is empty.
    nw7fQuery($pdo,"INSERT INTO nuro_wheel_bonus_queue(event_key,user_id,quantity)
        SELECT ?,?,? FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM nuro_wheel_chance WHERE event_key=?)
        ON DUPLICATE KEY UPDATE event_key=nuro_wheel_bonus_queue.event_key",[$key,$uid,$qty,$key]);
    if (!$pdo->inTransaction()) nw7fProcess($pdo,$key,$uid);
}
function nw7fProcess(PDO $pdo,string $key,string $uid): bool {
    if ($pdo->inTransaction()) return false;
    $lock='nuro-wheel-'.hash('sha1',$uid); $held=false; $started=false;
    try {
        $held=(int)nw7fQuery($pdo,'SELECT GET_LOCK(?,0)',[$lock])->fetchColumn()===1;
        if (!$held) { nw7f2Record($pdo,$key,'busy'); return false; }
        if (!$pdo->beginTransaction()) throw new RuntimeException('wheel retry transaction failed');
        $started=true;
        $r=nw7fQuery($pdo,'SELECT user_id,quantity,done_at FROM nuro_wheel_bonus_queue WHERE event_key=? FOR UPDATE',[$key])->fetch(PDO::FETCH_ASSOC);
        if (!$r || $r['done_at']!==null) {
            if (!$pdo->commit()) throw new RuntimeException('wheel retry commit failed');
            $started=false; return true;
        }
        if ($r['user_id']!==$uid || (int)$r['quantity']<1 || (int)$r['quantity']>5) {
            throw new RuntimeException('wheel retry invalid queue row');
        }
        $old=nw7fQuery($pdo,'SELECT event_key FROM nuro_wheel_chance WHERE event_key=?',[$key])->fetchColumn();
        if ($old===false) {
            $balance=max(0,(int)nw7fQuery($pdo,'SELECT COALESCE(SUM(delta),0) FROM nuro_wheel_chance WHERE user_id=?',[$uid])->fetchColumn());
            $delta=max(0,min((int)$r['quantity'],100-$balance));
            // A zero award is a deliberate terminal event at the existing cap.
            nw7fQuery($pdo,'INSERT INTO nuro_wheel_chance(event_key,user_id,delta,actor) VALUES (?,?,?,?)',[$key,$uid,$delta,'system']);
        }
        nw7fQuery($pdo,'UPDATE nuro_wheel_bonus_queue SET done_at=CURRENT_TIMESTAMP WHERE event_key=? AND done_at IS NULL',[$key]);
        if (!$pdo->commit()) throw new RuntimeException('wheel retry commit failed');
        $started=false; nw7f2Record($pdo,$key,'done'); return true;
    } catch (Throwable $e) {
        if ($started && $pdo->inTransaction()) $pdo->rollBack();
        nw7f2Record($pdo,$key,'error');
        error_log('NURO wheel retry failed: '.get_class($e));
        return false;
    } finally {
        if ($held) {
            try { nw7fQuery($pdo,'SELECT RELEASE_LOCK(?)',[$lock])->fetchColumn(); }
            catch (Throwable $e) { error_log('NURO wheel retry release failed'); }
        }
    }
}
function nw7fDrain(PDO $pdo,int $limit=20): array {
    $limit=max(1,min(100,$limit));
    $rows=nw7fQuery($pdo,"SELECT event_key,user_id FROM nuro_wheel_bonus_queue WHERE done_at IS NULL AND next_attempt<=CURRENT_TIMESTAMP ORDER BY next_attempt,event_key LIMIT $limit")->fetchAll(PDO::FETCH_ASSOC);
    $done=0; $pending=0;
    foreach ($rows as $r) {
        // Reserve a retry window before processing; a killed worker becomes eligible again.
        $q=nw7fQuery($pdo,'UPDATE nuro_wheel_bonus_queue SET attempts=LEAST(attempts+1,4294967295),next_attempt=TIMESTAMPADD(SECOND,60,CURRENT_TIMESTAMP) WHERE event_key=? AND done_at IS NULL AND next_attempt<=CURRENT_TIMESTAMP',[$r['event_key']]);
        if ($q->rowCount()!==1) continue;
        if (nw7fProcess($pdo,$r['event_key'],$r['user_id'])) $done++; else $pending++;
    }
    return ['done'=>$done,'pending'=>$pending];
}
function nw7fStatus(PDO $pdo): array {
    return nw7fQuery($pdo,"SELECT COALESCE(SUM(done_at IS NULL),0) pending,COALESCE(SUM(done_at IS NOT NULL),0) done,COALESCE(SUM(done_at IS NULL AND created_at<TIMESTAMPADD(MINUTE,-10,CURRENT_TIMESTAMP)),0) AS `delayed` FROM nuro_wheel_bonus_queue")->fetch(PDO::FETCH_ASSOC);
}
function nw7fCheck(PDO $pdo): void {
    $q=nw7fQuery($pdo,"SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('nuro_wheel_chance','nuro_wheel_bonus_queue')");
    $tables=$q->fetchAll(PDO::FETCH_KEY_PAIR);
    foreach (['nuro_wheel_chance','nuro_wheel_bonus_queue'] as $name)
        if (strtolower($tables[$name]??'')!=='innodb') throw new RuntimeException('wheel tables must be InnoDB');
    nw7fStatus($pdo);
    // Check worker grants without making any writes.
    nw7fQuery($pdo,"UPDATE nuro_wheel_bonus_queue SET attempts=attempts WHERE 1=0");
    nw7fQuery($pdo,"INSERT INTO nuro_wheel_bonus_queue(event_key,user_id,quantity) SELECT 'renew:0','0',1 FROM DUAL WHERE 1=0");
    nw7fQuery($pdo,"INSERT INTO nuro_wheel_chance(event_key,user_id,delta,actor) SELECT 'renew:0','0',0,'system' FROM DUAL WHERE 1=0");
}
