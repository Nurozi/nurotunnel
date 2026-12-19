<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
chdir(dirname(__DIR__));
require './db/bootstrap.php';
$secret = (string) (config_all('setting')['webhook_secret'] ?? '');
if ($secret === '') {
    $secret = bin2hex(random_bytes(24));
    config_set('setting', 'webhook_secret', $secret);
}
$result = telegram('setWebhook', ['url' => "https://$domainhosts/index.php?secret=$secret"]);
if (empty($result['ok'])) {
    fwrite(STDERR, "Telegram rejected webhook registration. Check the token, domain and TLS.\n");
    exit(1);
}
if (!activecron()) {
    fwrite(STDERR, "Webhook registered, but cron registration failed.\n");
    exit(1);
}
echo "Telegram webhook and cron registered.\n";
