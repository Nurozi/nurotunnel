<?php

declare(strict_types=1);

$cronbotDir = __DIR__;
chdir($cronbotDir);
ini_set('error_log', 'error_log');
date_default_timezone_set('Asia/Tehran');

require_once $cronbotDir . '/jobs.php';

$lockFh = fopen($cronbotDir . '/.run.lock', 'c+');
if ($lockFh === false) {
    exit(1);
}
if (!flock($lockFh, LOCK_EX | LOCK_NB)) {
    fclose($lockFh);
    exit(0);
}

$slotFh = mirza_cron_try_host_slot(3, 2);
$cronStatusFile = dirname($cronbotDir) . '/storage/cron_status.json';
$decoded = json_decode((string) @file_get_contents($cronStatusFile), true);
$cronStatus = is_array($decoded) ? $decoded : [];
if (!is_array($cronStatus['jobs'] ?? null)) {
    $cronStatus['jobs'] = [];
}
$cronStatus['dispatcher'] = time();
$dispatchNow = new DateTimeImmutable('now');
$cronStatus['php_cli'] = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;
$cronStatus['pdo_mysql'] = extension_loaded('pdo_mysql');
$cronStatus['can_start_jobs'] = function_exists('proc_open');

try {
    mirza_cron_write_status($cronStatusFile, $cronStatus);
    if (!$cronStatus['pdo_mysql'] || !$cronStatus['can_start_jobs']) {
        error_log('mirza cron: PHP CLI, pdo_mysql and proc_open are required');
        return;
    }
    foreach (mirza_cron_jobs() as $job) {
        $name = $job['job'];
        if (!mirza_cron_is_due($job['schedule'], $dispatchNow)) {
            continue;
        }
        $minute = $dispatchNow->getTimestamp() - (int)$dispatchNow->format('s');
        $previous = $cronStatus['jobs'][$name] ?? [];
        if (($previous['scheduled_at'] ?? null) === $minute
            || (!isset($previous['scheduled_at']) && date('YmdHi', (int)($previous['time'] ?? 0)) === $dispatchNow->format('YmdHi'))) {
            continue;
        }

        $script = $cronbotDir . '/' . $name . '.php';
        $jobStart = time();
        try {
            $jobError = mirza_cron_run_job($script);
        } catch (Throwable $e) {
            $jobError = get_class($e);
        }
        if ($jobError !== null) {
            error_log('mirza cron: ' . $name . ': ' . $jobError);
        }
        $cronStatus['jobs'][$name] = ['time' => $jobStart, 'scheduled_at' => $minute, 'error' => $jobError];
        mirza_cron_write_status($cronStatusFile, $cronStatus);
    }
} finally {
    mirza_cron_release_host_slot($slotFh);
    flock($lockFh, LOCK_UN);
    fclose($lockFh);
}

function mirza_cron_run_job(string $script): ?string
{
    if (!is_file($script)) return 'Missing script';
    $php = mirza_cron_php_binary();
    $descriptors = [
        0 => ['file', '/dev/null', 'r'],
        1 => ['file', '/dev/null', 'a'],
        2 => ['file', dirname($script) . '/error_log', 'a'],
    ];
    $process = proc_open([$php, $script], $descriptors, $pipes, dirname($script));
    if (!is_resource($process)) return 'Unable to start PHP process';
    $status = proc_close($process);
    return $status === 0 ? null : 'PHP exit code ' . $status;
}

function mirza_cron_write_status(string $file, array $status): void
{
    $dir = dirname($file);
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        error_log('mirza cron: cannot create status directory');
        return;
    }
    $temp = @tempnam($dir, '.cron-status-');
    if ($temp === false) {
        error_log('mirza cron: cannot create temporary status file');
        return;
    }
    try {
        $mode = is_file($file) ? (@fileperms($file) & 0777) : 0644;
        if (@file_put_contents($temp, json_encode($status, JSON_THROW_ON_ERROR)) === false
            || !@chmod($temp, $mode ?: 0644) || !@rename($temp, $file)) {
            error_log('mirza cron: cannot save status');
        }
    } finally {
        if (is_file($temp)) @unlink($temp);
    }
}

/** @return resource|null */
function mirza_cron_try_host_slot(int $maxSlots, int $waitSeconds)
{
    $dir = '/tmp/mirza-cron-slots';
    if ((!is_dir($dir) && !@mkdir($dir, 0777, true) && !is_dir($dir)) || !is_writable($dir)) {
        return null;
    }

    $deadline = microtime(true) + $waitSeconds;
    do {
        for ($i = 0; $i < $maxSlots; $i++) {
            $path = $dir . '/slot-' . $i . '.lock';
            $fh = @fopen($path, 'c+');
            if ($fh === false) {
                continue;
            }
            if (flock($fh, LOCK_EX | LOCK_NB)) {
                return $fh;
            }
            fclose($fh);
        }
        usleep(200000);
    } while (microtime(true) < $deadline);

    return null;
}

/** @param resource|null $slotFh */
function mirza_cron_release_host_slot($slotFh): void
{
    if ($slotFh === null || !is_resource($slotFh)) {
        return;
    }
    flock($slotFh, LOCK_UN);
    fclose($slotFh);
}

function mirza_cron_is_due(string $expression, ?DateTimeInterface $now = null): bool
{
    $now = $now ?? new DateTimeImmutable('now');
    $parts = preg_split('/\s+/', trim($expression));
    if ($parts === false || count($parts) !== 5) {
        return false;
    }

    [$minute, $hour, $day, $month, $weekday] = $parts;
    $values = [
        (int) $now->format('i'),
        (int) $now->format('G'),
        (int) $now->format('j'),
        (int) $now->format('n'),
        (int) $now->format('w'),
    ];
    $fields = [$minute, $hour, $day, $month, $weekday];
    $mins = [0, 0, 1, 1, 0];

    for ($i = 0; $i < 5; $i++) {
        if (!mirza_cron_field_matches($fields[$i], $values[$i], $mins[$i])) {
            return false;
        }
    }

    return true;
}

function mirza_cron_field_matches(string $field, int $value, int $min): bool
{
    foreach (explode(',', $field) as $piece) {
        $piece = trim($piece);
        if ($piece === '') {
            continue;
        }

        $step = 1;
        if (strpos($piece, '/') !== false) {
            [$piece, $stepRaw] = explode('/', $piece, 2);
            $step = max(1, (int) $stepRaw);
        }

        if ($piece === '*' || $piece === '') {
            if ($step === 1 || ($value - $min) % $step === 0) {
                return true;
            }
            continue;
        }

        if (strpos($piece, '-') !== false) {
            [$start, $end] = array_map('intval', explode('-', $piece, 2));
            if ($value >= $start && $value <= $end && ($step === 1 || ($value - $start) % $step === 0)) {
                return true;
            }
            continue;
        }

        $exact = (int) $piece;
        if ($value === $exact && ($step === 1 || ($value - $min) % $step === 0)) {
            return true;
        }
    }

    return false;
}
