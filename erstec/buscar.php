<?php
require_once __DIR__ . '/includes/funcoes.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$siteTitle = "Busca por '$q' - ERSTEC";
require_once __DIR__ . '/includes/header.php';

$posts = getPosts();
$resultados = [];

if ($q !== '') {
    foreach ($posts as $post) {
        if (stripos($post['titulo'], $q) !== false || stripos($post['conteudo'], $q) !== false) {
            $resultados[] = $post;
        }
    }
}
?>

<div class="container" style="margin-top: 40px; margin-bottom: 50px; min-height: 50vh;">
    <h1 class="section-title">Resultados da Busca</h1>
    <p style="margin-bottom: 25px;">Você buscou por: <strong><?= htmlspecialchars($q) ?></strong></p>

    <div class="articles-grid">
        <?php if (!empty($resultados)): ?>
            <?php foreach ($resultados as $post): ?>
                <article class="card">
                    <h2 class="card-title">
                        <a href="artigo.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['titulo']) ?></a>
                    </h2>
                    <span class="card-date"><?= formatarData($post['data']) ?></span>
                    <p class="card-desc"><?= htmlspecialchars($post['resumo']) ?></p>
                    <a href="artigo.php?id=<?= $post['id'] ?>" class="btn-primary" style="padding: 6px 12px; font-size: 0.9rem;">Ler Artigo</a>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column: 1 / -1; color: #dc3545; font-weight: 600;">Nenhum artigo encontrado para esta pesquisa.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
