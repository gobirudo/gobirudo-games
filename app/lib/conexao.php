<?php
/*
 * Modo produto (pacote Docker): APP_MODO=produto e APP_MARCA vem do docker-compose.
 * Sem essas variaveis (servidor da AWS) tudo continua como antes.
 */
define('MODO_PRODUTO', getenv('APP_MODO') === 'produto');
define('MARCA', getenv('APP_MARCA') ?: 'Gobirudo Games');

function conectar(): PDO
{
    // No Docker o banco vem das variaveis DB_*; no servidor, do arquivo em /etc
    $cfg = getenv('DB_HOST')
        ? ['host' => getenv('DB_HOST'), 'banco' => getenv('DB_NAME'), 'usuario' => getenv('DB_USER'), 'senha' => getenv('DB_PASS')]
        : require '/etc/gobirudo-games/db.php';
    $dsn = "mysql:host={$cfg['host']};dbname={$cfg['banco']};charset=utf8mb4";

    return new PDO($dsn, $cfg['usuario'], $cfg['senha'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
