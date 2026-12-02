<?php
require __DIR__ . '/lib/conexao.php';
require __DIR__ . '/lib/cartas.php';
require __DIR__ . '/lib/site.php';

$pdo      = conectar();
$jogos    = listarJogos($pdo);
$perfil   = perfil($pdo);
$musicas  = musicas($pdo);

$colecao  = array_values(array_filter($jogos, fn($j) => in_array($j['status'], ['zerado', 'jogando'], true)));
$stats    = estatisticas($colecao);
$top      = topColecao($jogos);
$wish     = topWishlist($jogos);
$agora    = jogandoAgora($jogos);
$qtdWish  = count(array_filter($jogos, fn($j) => $j['status'] === 'wishlist'));
$tags     = array_filter(array_map('trim', explode(',', (string) $perfil['tags'])));

/* Capa pequena com arte gerada como reserva */
function miniCapa(array $j, string $classe = ''): string
{
    $cor = CATEGORIAS[$j['categoria']]['cor'];
    $img = capaUrl($j['imagem']);
    $h   = '<div class="mini-capa ' . $classe . ($img ? '' : ' sem-imagem') . '" style="--cat:' . $cor
         . ($img ? ";--capa:url('" . $img . "')" : '') . '">';
    if ($img) {
        $h .= '<img src="' . $img . '" alt="Capa de ' . e($j['nome']) . '" loading="lazy" decoding="async">';
    }
    $h .= '<span class="mini-iniciais" aria-hidden="true">' . e(iniciais($j['nome'])) . '</span></div>';
    return $h;
}

$titulo   = 'Home';
$ativo    = 'home';
$cssExtra = ['/css/home.css'];
require __DIR__ . '/partials/topo.php';
?>

<div class="home">

    <aside class="home-lateral">
        <section class="bloco bio">
            <div class="avatar">
                
                <span><?= e(iniciais($perfil['nome'])) ?></span>
            </div>
            <h1 class="bio-nome"><?= e($perfil['nome']) ?></h1>
            <p class="bio-cargo"><?= e($perfil['cargo']) ?></p>
            <?php if ($perfil['bio']): ?><p class="bio-texto"><?= nl2br(e($perfil['bio'])) ?></p><?php endif; ?>
            <?php if ($tags): ?>
                <div class="bio-tags"><?php foreach ($tags as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
            <?php endif; ?>
            <div class="bio-links">
                <?php if ($perfil['linkedin']): ?><a href="<?= e($perfil['linkedin']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a><?php endif; ?>
                <?php if ($perfil['github']): ?><a href="<?= e($perfil['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub</a><?php endif; ?>
            </div>
            <div class="bio-stats">
                <div><strong data-alvo="<?= $stats['total'] ?>">0</strong><span>Cartas</span></div>
                <div class="ouro"><strong data-alvo="<?= $stats['lendarias'] ?>">0</strong><span>Lendárias</span></div>
                <div><strong data-alvo="<?= $stats['zeradas'] ?>">0</strong><span>Zeradas</span></div>
                <div><strong data-alvo="<?= $stats['media'] ?>" data-casas="1">0</strong><span>Nota média</span></div>
            </div>
        </section>

        <section class="bloco player" id="player">
            <div class="bloco-cab"><h2>♪ Trilha do momento</h2></div>
            <?php if ($musicas): ?>
                <div class="player-agora">
                    <div class="disco" aria-hidden="true"></div>
                    <div>
                        <strong id="player-titulo"><?= e($musicas[0]['titulo']) ?></strong>
                        <small id="player-jogo"><?= e($musicas[0]['jogo']) ?></small>
                    </div>
                </div>
                <div class="player-video"><div id="yt"></div></div>
                <div class="player-ctrl">
                    <button type="button" data-acao="anterior" aria-label="Anterior">⏮</button>
                    <button type="button" data-acao="tocar" class="play" aria-label="Tocar ou pausar">▶</button>
                    <button type="button" data-acao="proxima" aria-label="Próxima">⏭</button>
                    <button type="button" data-acao="lista" class="btn-lista" aria-label="Ver lista de músicas" title="Lista de músicas">☰</button>
                </div>
                <div class="player-lista" id="player-lista" aria-hidden="true">
                <div class="player-lista-cab"><strong>♪ Playlist · <?= count($musicas) ?></strong><button type="button" data-acao="lista" aria-label="Fechar lista">✕</button></div>
                <ol class="player-fila">
                    <?php foreach ($musicas as $i => $m): ?>
                        <li><button type="button" data-faixa="<?= $i ?>" data-yt="<?= e($m['youtube_id']) ?>"
                                    data-titulo="<?= e($m['titulo']) ?>" data-jogo="<?= e($m['jogo']) ?>">
                            <span><?= e($m['titulo']) ?></span><small><?= e($m['jogo']) ?></small>
                        </button></li>
                    <?php endforeach; ?>
                </ol>
                </div>
            <?php else: ?>
                <p class="vazio-bloco">Nenhuma música ainda. Adicione pelo painel admin.</p>
            <?php endif; ?>
        </section>
    </aside>

    <main class="home-principal">
        <section class="bloco agora-destaque">
            <div class="bloco-cab"><h2>🎮 Jogando agora</h2><a href="/colecao.php">coleção</a></div>
            <?php if ($agora): ?>
                <div class="agora agora-grande" style="--cat:<?= CATEGORIAS[$agora['categoria']]['cor'] ?><?= capaUrl($agora['imagem']) ? ";--capa:url('" . capaUrl($agora['imagem']) . "')" : '' ?>">
                    <?= miniCapa($agora, 'capa-agora') ?>
                    <div class="agora-info">
                        <span class="etiqueta-viva">● Em andamento</span>
                        <h3><?= e($agora['nome']) ?></h3>
                        <small><?= e($agora['plataforma']) ?> · <?= e($agora['genero']) ?> · <?= e($agora['franquia']) ?></small>
                        <?php if ($agora['progresso'] !== null): ?>
                            <div class="progresso"><i style="width:<?= (int) $agora['progresso'] ?>%"></i></div>
                            <small class="progresso-txt"><?= (int) $agora['progresso'] ?>% concluído</small>
                        <?php endif; ?>
                        <?php if ($agora['comentario']): ?><p class="citacao">“<?= e($agora['comentario']) ?>”</p><?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <p class="vazio-bloco">Nenhum jogo em andamento.</p>
            <?php endif; ?>
        </section>

        <section class="bloco">
            <div class="bloco-cab"><h2>🏆 Top 10 da coleção</h2><a href="/colecao.php">ver todas as <?= count($colecao) ?> →</a></div>
            <div class="top10">
                <?php foreach ($top as $i => $j): ?>
                    <a class="mini raridade-<?= $j['raridade'] ?><?= $i < 3 ? ' podio podio-' . ($i + 1) : '' ?>" href="/colecao.php" title="<?= e($j['nome']) ?>">
                        <?php if ($i < 3): ?><span class="medalha" aria-hidden="true"><?= ['🥇', '🥈', '🥉'][$i] ?></span><?php endif; ?>
                        <?= miniCapa($j) ?>
                        <span class="mini-linha">
                            <span class="mini-pos">#<?= $i + 1 ?></span>
                            <?= seloNota($j['nota'], $j['raridade'], 'selo-mini' . ($i < 3 ? ' selo-podio' : '')) ?>
                        </span>
                        <strong><?= e($j['nome']) ?></strong>
                        <small><?= e($j['plataforma']) ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <?php
        /* Raio-X: distribuição da coleção (preenche o espaço e dá uma visão geral) */
        $porCat = []; $porRar = []; $porPlat = [];
        foreach ($colecao as $j) {
            $porCat[$j['categoria']]   = ($porCat[$j['categoria']] ?? 0) + 1;
            $porRar[$j['raridade']]    = ($porRar[$j['raridade']] ?? 0) + 1;
            $porPlat[$j['plataforma']] = ($porPlat[$j['plataforma']] ?? 0) + 1;
        }
        arsort($porCat); arsort($porPlat);
        $maxCat = $porCat ? max($porCat) : 1;
        ?>
        <section class="bloco raiox">
            <div class="bloco-cab"><h2>📊 Raio-X da coleção</h2><a href="/colecao.php">explorar →</a></div>
            <div class="raiox-grade">
                <div class="raiox-col">
                    <h3>Por categoria</h3>
                    <?php foreach ($porCat as $c => $n): ?>
                        <div class="barra-cat" style="--cat:<?= CATEGORIAS[$c]['cor'] ?>">
                            <span><?= e(CATEGORIAS[$c]['nome']) ?></span>
                            <div class="barra"><i style="width:<?= round($n / $maxCat * 100) ?>%"></i></div>
                            <b><?= $n ?></b>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="raiox-col">
                    <h3>Raridade</h3>
                    <div class="raiox-rar">
                        <?php foreach (['lendario', 'epico', 'raro', 'comum'] as $r): if (empty($porRar[$r])) continue; ?>
                            <span class="chip-rar chip-<?= $r ?>"><b><?= $porRar[$r] ?></b> <?= RARIDADE_NOME[$r] ?></span>
                        <?php endforeach; ?>
                    </div>
                    <h3>Plataformas</h3>
                    <div class="raiox-plat">
                        <?php foreach (array_slice($porPlat, 0, 8, true) as $pl => $n): ?>
                            <span><?= e($pl) ?> <b><?= $n ?></b></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <aside class="home-wish">
        <section class="bloco bloco-wish">
            <div class="bloco-cab"><h2>✨ Wishlist</h2><a href="/wishlist.php">ver todas (<?= $qtdWish ?>) →</a></div>
            <div class="wish">
                <?php foreach ($wish as $j): ?>
                    <div class="wish-item">
                        <?= miniCapa($j, 'capa-wish') ?>
                        <div>
                            <strong><?= e($j['nome']) ?></strong>
                            <small><?= e($j['plataforma']) ?></small>
                            <?php if ($j['link_video']): ?>
                                <a href="<?= e($j['link_video']) ?>" target="_blank" rel="noopener noreferrer">▶ vídeo</a>
                            <?php endif; ?>
                        </div>
                        <span class="hype" title="Hype <?= (int) $j['hype'] ?> de 5"><?= chamas($j['hype'] !== null ? (int) $j['hype'] : null) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php for ($v = count($wish); $v < 8; $v++): ?>
                    <div class="wish-item wish-vaga" aria-hidden="true"><span class="capa-wish"></span><small>Vaga livre</small></div>
                <?php endfor; ?>
            </div>
        </section>
    </aside>
</div>

<?php
$jsExtra = $musicas ? ['/js/player.js'] : [];
require __DIR__ . '/partials/rodape.php';
