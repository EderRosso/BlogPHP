<?php
require_once __DIR__ . '/includes/funcoes.php';
$siteTitle = "Artigos - ERSTEC";
require_once __DIR__ . '/includes/header.php';

$posts = getPosts();
?>

<div class="container" style="margin-top: 40px; margin-bottom: 50px;">
    <h1 class="section-title">Todos os Artigos</h1>
    
    <div class="articles-grid">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <article class="card" style="display: flex; flex-direction: column;">
                    <?php if(!empty($post['imagem'])): ?>
                        <img src="<?= htmlspecialchars($post['imagem']) ?>" alt="Capa" style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px 8px 0 0; margin: -25px -25px 15px -25px; max-width: none; width: calc(100% + 50px);">
                    <?php endif; ?>
                    <h2 class="card-title">
                        <a href="artigo/<?= $post['id'] ?>/<?= gerarSlug($post['titulo']) ?>"><?= htmlspecialchars($post['titulo']) ?></a>
                    </h2>
                    <span class="card-date"><?= formatarData($post['data']) ?></span>
                    <p class="card-desc" style="flex-grow: 1;"><?= htmlspecialchars($post['resumo']) ?></p>
                    <a href="artigo/<?= $post['id'] ?>/<?= gerarSlug($post['titulo']) ?>" class="btn-primary" style="padding: 6px 12px; font-size: 0.9rem; align-self: flex-start; margin-top: auto;">Ler Artigo Completo</a>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Ainda não há artigos publicados.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
