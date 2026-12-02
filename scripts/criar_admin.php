#!/usr/bin/env php
<?php
/*
 * Cria ou troca a senha do usuário admin. Roda no SRV-WEB via Ansible:
 *   ansible web -b -m script -a "scripts/criar_admin.php USUARIO 'SENHA'"
 * Fica fora de app/ de propósito: não pode ser acessado pelo navegador.
 */
if (PHP_SAPI !== 'cli') exit(1);

require '/var/www/loja/lib/conexao.php';

[$_, $usuario, $senha] = $argv + [null, null, null];

if (!$usuario || !$senha) {
    fwrite(STDERR, "Uso: criar_admin.php USUARIO SENHA\n");
    exit(1);
}
if (!preg_match('/^[a-z0-9_.-]{3,40}$/i', $usuario)) {
    fwrite(STDERR, "Usuário: 3 a 40 caracteres (letras, números, . _ -)\n");
    exit(1);
}
if (strlen($senha) < 10) {
    fwrite(STDERR, "Senha fraca: use pelo menos 10 caracteres.\n");
    exit(1);
}

$hash = password_hash($senha, PASSWORD_DEFAULT);
conectar()->prepare('INSERT INTO usuarios (usuario, senha_hash) VALUES (?, ?)
                     ON DUPLICATE KEY UPDATE senha_hash = VALUES(senha_hash)')
          ->execute([$usuario, $hash]);

echo "Usuário '$usuario' pronto. Entre em /admin/login.php\n";
