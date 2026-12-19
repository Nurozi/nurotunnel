<?php

return static function (PDO $pdo, Schema $schema): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS nuro_miniapp_orders (
    user_id VARCHAR(32) NOT NULL,
    request_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    state VARCHAR(16) NOT NULL,
    invoice_id VARCHAR(64) NULL,
    service_username VARCHAR(191) NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, request_id),
    KEY nmp_user_state (user_id, state)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
};
