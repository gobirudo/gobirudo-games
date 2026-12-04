# Gobirudo Games

Minha coleção pessoal de jogos em formato de **cartas colecionáveis**: cada jogo vira uma carta com capa, nota, raridade, plataforma, gênero e um comentário no verso.

---

## Por que este projeto existe

Este repositório é a **aplicação** de um laboratório de estudos de **DevOps**.

A ideia é simular o dia a dia real: um "time de desenvolvimento" entrega esta aplicação, e o meu papel como DevOps é fazê-la **rodar, ser entregue automaticamente, ter backup, ser monitorada e ser segura**, usando as ferramentas do mercado:

- **Linux** (Ubuntu), **Apache**, **Nginx**, **PHP-FPM**, **MariaDB**
- **Git** com **GitFlow**
- **Ansible** (infraestrutura como código)
- **Docker** e **Docker Compose**
- **Jenkins** (CI/CD)
- **AWS** (EC2, VPC, S3, RDS, CloudWatch, Backup)
- **Monitoramento e segurança** (Zabbix, Datadog, Wazuh)

A aplicação é propositalmente simples. O foco do lab é a **infraestrutura e a esteira de entrega** em volta dela.

---

## Arquitetura atual do lab

```mermaid
flowchart LR
    DEV["Você<br/>git push"] --> GH["GitHub<br/>gobirudo-games"]
    GH --> MGMT

    U["Internet<br/>visitante"] -->|HTTP| EDGE

    subgraph VPC["AWS VPC 10.10.0.0/16 · us-east-2"]
        MGMT["SRV-MGMT · 10.10.10.10<br/>Ansible · Jenkins"]
        EDGE["SRV-EDGE · 10.10.10.11<br/>Nginx reverse proxy"]
        WEB["SRV-WEB · 10.10.10.12<br/>Apache + PHP-FPM"]
        DB[("SRV-DB · 10.10.10.13<br/>MariaDB")]
    end

    EDGE -->|:8082| WEB
    WEB -->|:3306| DB
    MGMT -.->|SSH| EDGE
    MGMT -.->|SSH · deploy de app/| WEB
    MGMT -.->|SSH| DB
```

- **Linha cheia**: o caminho do visitante (Internet → EDGE → WEB → DB).
- **Linha tracejada**: administração e entrega, sempre via SSH a partir do SRV-MGMT.

| Onde | O que tem | Papel |
|---|---|---|
| GitHub | Repositório completo | Fonte da verdade: histórico e versões |
| SRV-MGMT | Clone do repositório | Estação de trabalho e ponto de entrega (Ansible, Jenkins) |
| SRV-WEB | Só a cópia de `app/` | Onde a aplicação roda. Sem Git e sem acesso ao GitHub |
| SRV-EDGE | Nada da aplicação | Recebe o visitante e repassa ao WEB |
| SRV-DB | Banco `db_loja` | Dados das cartas |

> Esta é a arquitetura **atual** do lab. A aplicação não depende dela (ver o contrato abaixo): o mesmo código roda num servidor só ou em containers.

---

## O contrato da aplicação (o que ela exige para rodar)

A aplicação **não depende** de uma arquitetura específica. Ela roda num servidor só, em vários, ou em containers, desde que o ambiente cumpra estes requisitos:

| Requisito | Detalhe |
|---|---|
| PHP | 8.x, com a extensão `pdo_mysql` (e `gd` quando houver painel de upload) |
| Banco | MariaDB ou MySQL, com um banco criado (ex.: `db_loja`) e um usuário com acesso a ele |
| Servidor web | Apache **ou** Nginx, servindo a pasta `app/` como raiz do site e encaminhando `.php` ao PHP-FPM |
| Capas | A URL `/uploads/` deve apontar para uma pasta **fora** do código (ex.: `/var/www/uploads_loja`) |
| Configuração | Arquivo `/etc/gobirudo-games/db.php` (formato abaixo), **fora** da pasta do site |

### Formato do arquivo de configuração

`/etc/gobirudo-games/db.php` (dono `root`, grupo do usuário do PHP, permissão `0640`):

```php
<?php
return [
    'host'    => 'IP_OU_NOME_DO_BANCO',
    'banco'   => 'db_loja',
    'usuario' => 'USUARIO',
    'senha'   => 'SENHA',
];
```

> ⚠️ Este arquivo **nunca** entra no Git. Ele é gerado no servidor (manualmente ou pelo Ansible, com a senha no Ansible Vault).

---

## Estrutura do repositório

```
app/                    ← a única pasta que vai para o servidor
├── index.php           ← página com as cartas
├── health.php          ← health check em JSON (usado por Jenkins e monitoramento)
├── lib/
│   ├── conexao.php     ← conexão PDO; lê /etc/gobirudo-games/db.php
│   └── cartas.php      ← regras: listar jogos, raridade, formatação, escape anti-XSS
├── css/cartas.css      ← visual (tilt 3D, foil holográfico, brilho por raridade)
└── js/cartas.js        ← inclinação pelo mouse e virar a carta
sql/
├── 001_criar_tabela_jogos.sql     ← estrutura (idempotente)
├── 002_cartas_iniciais.sql        ← carga inicial (rodar UMA vez)
└── 003_mais_cartas_e_capas.sql    ← mais cartas (rodar UMA vez)
dados/
└── capas.txt           ← lista "arquivo.jpg URL" para baixar as capas
```

**Por que só `app/` vai para o servidor?** Se o repositório inteiro fosse copiado, a pasta `.git` ficaria acessível pela web e qualquer pessoa poderia baixar o código e todo o histórico.

---

## Como subir em qualquer servidor (passo a passo genérico)

1. **Banco:** criar o banco e o usuário, e rodar os scripts em ordem: `001`, `002`, `003`.
2. **Código:** copiar o **conteúdo** de `app/` para a raiz do site (ex.: `/var/www/loja`), com dono `root` e permissão de leitura para o servidor web. O servidor web só precisa **ler** o código.
3. **Configuração:** criar `/etc/gobirudo-games/db.php` no formato acima.
4. **Capas:** criar a pasta de uploads (dono = usuário do servidor web), configurar o alias `/uploads/` e baixar as imagens:
   ```bash
   cd /var/www/uploads_loja
   while read -r arquivo url; do
       curl -fsSL -A "GobirudoGames/1.0 (lab pessoal)" -o "$arquivo" "$url" || echo "FALHOU: $arquivo"
   done < capas.txt
   ```
   Na pasta de uploads, **bloqueie a execução de `.php`** e desative a listagem de arquivos.
5. **Validar:** `curl -s http://SERVIDOR/health.php` deve responder
   `{"status":"ok","cartas":10,"php":"8.x.x"}`.

---

## Health check

`GET /health.php`

| Situação | HTTP | Corpo |
|---|---|---|
| Tudo certo | `200` | `{"status":"ok","cartas":N,"php":"..."}` |
| Banco inacessível | `503` | `{"status":"erro","detalhe":"banco indisponivel"}` |

A mensagem de erro é genérica de propósito: nunca expor detalhes internos ao público.

---

## Regras da coleção

- **Nota** de 0 a 10, com uma exceção: Final Fantasy VI tem nota **11** (fora da escala, de propósito).
- **Raridade** é **calculada** pela nota, não fica salva no banco:

  | Nota | Raridade |
  |---|---|
  | ≥ 9.8 | Lendário (borda holográfica animada) |
  | ≥ 9.5 | Épico |
  | ≥ 9.0 | Raro |
  | < 9.0 | Comum |
  | sem nota | Sem nota |

- **Ordem**: maior nota primeiro, empate por nome, jogos sem nota no fim.
- **Status**: `zerado`, `jogando`, `dropado` ou `na_fila` (os três últimos aparecem como faixa na carta).

---

## O que NÃO fica no Git (e por quê)

| Item | Motivo | Como recuperar |
|---|---|---|
| Senha do banco | Segredo | Recriar o `db.php` / Ansible Vault |
| Imagens das capas | São dados, não código (e pertencem às editoras dos jogos) | `dados/capas.txt` |
| Dados novos cadastrados depois | Mudam com o uso | Backup do banco (`mysqldump`), que será enviado ao S3 |

---

## Fluxo de trabalho (GitFlow)

| Branch | Papel |
|---|---|
| `main` | Produção: o que está no ar. Só recebe o que foi testado. |
| `develop` | Integração das funcionalidades. |
| `feature/*` | Uma branch por funcionalidade, criada a partir da `develop`. |

Merges com `--no-ff`, para o histórico mostrar onde cada feature começou e terminou.
Commits no padrão **Conventional Commits**: `feat:`, `fix:`, `chore:`, `docs:`.

---

## Roteiro do laboratório

1. Linux: administração, serviços, logs, rede, disco
2. Web stack na mão: Nginx, Apache, PHP-FPM, reverse proxy
3. Git e GitFlow
4. Ansible: reconstruir tudo do zero com um comando
5. Docker e Docker Compose
6. Jenkins: pipeline de entrega
7. AWS: S3, IAM, RDS, CloudWatch, Backup
8. Monitoramento e segurança: Zabbix, Datadog, Wazuh, hardening

Segurança básica (chaves SSH, privilégio mínimo, segredos fora do Git) faz parte de **todas** as etapas; a fase 8 trata das ferramentas especializadas.

## Versão para baixar (Docker)

Quer o Dashboard Gamer no seu computador, com a sua coleção? Veja **[INSTALAR.md](INSTALAR.md)**:
um comando (`docker compose up -d`) e abre em http://localhost:8080. Uso pessoal conforme [LICENSE.txt](LICENSE.txt).
