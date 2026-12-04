-- Esquema limpo do pacote (estado final das migracoes sql/001 a 007).
-- O MariaDB roda este arquivo sozinho na PRIMEIRA vez que o volume do banco e criado.
-- Colecao comeca VAZIA: as cartas de exemplo sao opcionais (tela de primeiro acesso).
SET NAMES utf8mb4;

-- Cartas (colecao, wishlist, dropados)
CREATE TABLE IF NOT EXISTS jogos (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome              VARCHAR(120) NOT NULL,
    franquia          VARCHAR(80)  NULL,
    plataforma        VARCHAR(40)  NOT NULL,
    genero            VARCHAR(40)  NOT NULL,
    nota              DECIMAL(3,1) NULL,
    vezes_zerado      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ultimo_ano_jogado SMALLINT UNSIGNED NULL,
    status            ENUM('zerado','jogando','dropado','wishlist') NOT NULL DEFAULT 'zerado',
    hype              TINYINT UNSIGNED NULL,
    progresso         TINYINT UNSIGNED NULL,
    online            TINYINT(1) NOT NULL DEFAULT 0,
    comentario        TEXT NULL,
    imagem            VARCHAR(255) NULL,
    link_video        VARCHAR(255) NULL,
    criado_em         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_nota CHECK (nota IS NULL OR nota BETWEEN 0 AND 11),
    INDEX idx_nota (nota)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bio da home (uma linha so, id = 1; criada na tela de primeiro acesso)
CREATE TABLE IF NOT EXISTS perfil (
    id        TINYINT UNSIGNED PRIMARY KEY,
    nome      VARCHAR(80)  NOT NULL,
    cargo     VARCHAR(120) NOT NULL,
    bio       TEXT         NULL,
    tags      VARCHAR(255) NULL,
    linkedin  VARCHAR(255) NULL,
    github    VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Playlist do player (videos do YouTube)
CREATE TABLE IF NOT EXISTS musicas (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo      VARCHAR(120) NOT NULL,
    jogo        VARCHAR(120) NULL,
    youtube_id  CHAR(11)     NOT NULL,
    ordem       SMALLINT     NOT NULL DEFAULT 0,
    criado_em   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Login do admin (senha so como hash)
CREATE TABLE IF NOT EXISTS usuarios (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario       VARCHAR(40)  NOT NULL UNIQUE,
    senha_hash    VARCHAR(255) NOT NULL,
    ultimo_login  TIMESTAMP    NULL,
    criado_em     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Freio contra forca bruta no login
CREATE TABLE IF NOT EXISTS login_tentativas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip         VARCHAR(45) NOT NULL,
    criado_em  TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip_data (ip, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
