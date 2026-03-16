<?php
require_once __DIR__ . '/includes/funcoes.php';
$siteTitle = "Produtos Recomendados - ERSTEC";
require_once __DIR__ . '/includes/header.php';

$produtos = getProdutos();
?>

<div class="container" style="margin-top: 40px; margin-bottom: 50px;">
    <h1 class="section-title">Recomendações da Amazon</h1>
    <p style="margin-bottom: 30px; font-size: 1.1rem; color: #555;">Confira nossa lista de produtos recomendados para melhorar o seu setup de tecnologia. Comprando pelos nossos links você ajuda o ERSTEC a crescer sem pagar nada a mais por isso.</p>
    
    <div class="products-grid">
        <?php if (!empty($produtos)): ?>
            <?php foreach ($produtos as $produto): ?>
                <div class="card" style="display: flex; flex-direction: column;">
                    <h3 class="card-title"><?= htmlspecialchars($produto['nome']) ?></h3>
                    <p class="card-desc" style="flex-grow: 1;"><?= htmlspecialchars($produto['descricao']) ?></p>
                    <a href="<?= htmlspecialchars($produto['link']) ?>" target="_blank" rel="noopener noreferrer" class="btn-primary" style="text-align: center; margin-top: 15px;">Ver Oferta na Amazon &rarr;</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Ainda não há produtos recomendados cadastrados.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
