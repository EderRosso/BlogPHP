<?php
require_once __DIR__ . '/includes/funcoes.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$posts = getPosts();
$artigoAtual = null;

foreach ($posts as $post) {
    if ((int)$post['id'] === $id) {
        $artigoAtual = $post;
        break;
    }
}

if (!$artigoAtual) {
    die("Artigo não encontrado! <a href='index.php'>Voltar para a página inicial</a>");
}

$siteTitle = $artigoAtual['titulo'] . " - ERSTEC";
$siteDesc = strip_tags($artigoAtual['resumo']);
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 50px;">
    <div class="main-wrapper">
        <main class="main-content">
            <header class="article-header">
                <span style="color:var(--primary-color); font-weight: bold; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 1px;">Tecnologia</span>
                <h1><?= htmlspecialchars($artigoAtual['titulo']) ?></h1>
                <p class="article-date">Publicado em <?= formatarData($artigoAtual['data']) ?> por Redação ERSTEC</p>
            </header>
            
            <?php if (!empty($artigoAtual['imagem'])): ?>
                <img src="<?= htmlspecialchars($artigoAtual['imagem']) ?>" alt="Capa do Artigo" style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <?php endif; ?>
            
            <article class="article-content" style="margin-bottom: 40px;">
                <!-- O conteúdo é gravado com HTML pelo painel e deve ser exibido como está (mas podemos usar nl2br se não tiver tags HTML prontas) -->
                <?= $artigoAtual['conteudo'] ?>
            </article>

            <div style="margin-top: 50px; background: #f8f9fa; padding: 25px; border-radius: 8px; border: 1px solid #e0e0e0; display: flex; align-items: center; gap: 20px;">
                <img src="assets/img/logo-erstec.png" alt="ERSTEC" style="height: 50px;">
                <div>
                    <h3 style="margin-bottom: 5px; color: var(--secondary-color);">Redação ERSTEC</h3>
                    <p style="color: var(--text-light); font-size: 0.95rem;">Equipe focada em trazer os melhores conteúdos sobre tecnologia, simplificando o mundo digital para você.</p>
                </div>
            </div>

            <h2 class="section-title" style="margin-top: 50px;">Artigos Relacionados</h2>
            <div class="articles-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                <?php 
                $relacionados = array_slice($posts, 0, 3);
                foreach ($relacionados as $rel): 
                    if ($rel['id'] == $id) continue;
                ?>
                    <article class="card">
                        <h4 class="card-title" style="font-size: 1rem;">
                            <a href="artigo/<?= $rel['id'] ?>/<?= gerarSlug($rel['titulo']) ?>"><?= htmlspecialchars($rel['titulo']) ?></a>
                        </h4>
                        <a href="artigo/<?= $rel['id'] ?>/<?= gerarSlug($rel['titulo']) ?>" style="font-size: 0.9rem;">Ler mais &rarr;</a>
                    </article>
                <?php endforeach; ?>
            </div>
            
        </main>

        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3>Recomendados</h3>
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">Apoie o nosso trabalho comprando através dos nossos links afiliados Amazon:</p>
                <div class="products-grid" style="grid-template-columns: 1fr; gap: 15px;">
                    <?php 
                    $produtosWidget = array_slice(getProdutos(), 0, 3);
                    foreach ($produtosWidget as $produto): 
                    ?>
                        <div class="card" style="padding: 15px;">
                            <h4 class="card-title" style="font-size: 1rem;"><?= htmlspecialchars($produto['nome']) ?></h4>
                            <p class="card-desc" style="font-size: 0.85rem; margin-bottom: 10px;"><?= htmlspecialchars($produto['descricao']) ?></p>
                            <a href="<?= htmlspecialchars($produto['link']) ?>" target="_blank" rel="noopener noreferrer" class="btn-primary" style="font-size: 0.8rem; padding: 5px 10px; display: block; text-align: center;">Ver na Amazon</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
