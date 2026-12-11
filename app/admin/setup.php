<?php
/*
 * Primeiro acesso do pacote: cria o admin e, se marcado, carrega cartas de exemplo.
 * So funciona em MODO_PRODUTO e enquanto nao existir nenhum admin.
 */
require_once __DIR__ . '/../lib/conexao.php';
require_once __DIR__ . '/../lib/cartas.php';
require_once __DIR__ . '/../lib/auth.php';

header('X-Frame-Options: DENY');
header('Cache-Control: no-store');

const ARQUIVO_EXEMPLO = '/opt/dashboard/exemplo.sql';

iniciarSessao();   // abre a sessao antes do HTML (o token CSRF precisa do cookie)
$pdo = conectar();
if (!MODO_PRODUTO || (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() > 0) {
    header('Location: /admin/login.php');
    exit;
}

$erros   = [];
$usuario = '';
$nome    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $nome    = trim((string) ($_POST['nome'] ?? ''));
    $senha   = (string) ($_POST['senha'] ?? '');
    $senha2  = (string) ($_POST['senha2'] ?? '');

    if (!preg_match('/^[a-z0-9_.-]{3,40}$/i', $usuario)) $erros[] = 'Usuário: 3 a 40 caracteres (letras, números, . _ -).';
    if (strlen($senha) < 10) $erros[] = 'Senha: pelo menos 10 caracteres.';
    if ($senha !== $senha2)  $erros[] = 'As duas senhas não são iguais.';

    if (!$erros) {
        $pdo->prepare('INSERT INTO usuarios (usuario, senha_hash) VALUES (?, ?)')
            ->execute([$usuario, password_hash($senha, PASSWORD_DEFAULT)]);

        $pdo->prepare('INSERT INTO perfil (id, nome, cargo, bio, tags) VALUES (1, ?, \'\', \'\', \'\')
                       ON DUPLICATE KEY UPDATE nome = VALUES(nome)')
            ->execute([$nome !== '' ? $nome : 'Jogador']);

        if (!empty($_POST['exemplo']) && is_readable(ARQUIVO_EXEMPLO)) {
            $pdo->exec(file_get_contents(ARQUIVO_EXEMPLO));
        }

        entrar($usuario);
        header('Location: /admin/');
        exit;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Primeiro acesso · <?= e(MARCA) ?></title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="tela-login">
<form method="post" class="caixa-login" autocomplete="off">
    <span class="marca"><?= e(MARCA) ?></span>
    <span class="sub">Primeiro acesso: crie seu admin</span>

    <?php if ($erros): ?>
        <div class="flash flash-erro"><?php foreach ($erros as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div>
    <?php endif; ?>

    <?= campoCsrf() ?>
    <label>Seu nome (aparece na home) <input name="nome" maxlength="80" value="<?= e($nome) ?>" autofocus></label>
    <label>Usuário <input name="usuario" required maxlength="40" value="<?= e($usuario) ?>" autocomplete="username"></label>
    <label>Senha (mín. 10) <input type="password" name="senha" required minlength="10" autocomplete="new-password"></label>
    <label>Repita a senha <input type="password" name="senha2" required minlength="10" autocomplete="new-password"></label>
    <label class="check"><input type="checkbox" name="exemplo" value="1" checked> Começar com 10 cartas de exemplo</label>
    <button type="submit" class="btn pri">Criar e entrar</button>
</form>
</body>
</html>
