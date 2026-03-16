<?php
$siteTitle = "ERSTEC - Página Inicial";
require_once __DIR__ . '/includes/funcoes.php';

$posts = getPosts();
$produtos = getProdutos();
$ads = getAds();

$destaques = array_slice($posts, 0, 3);
$ultimosArtigos = count($posts) > 0 ? array_slice($posts, count($destaques), 4) : [];
$populares = array_slice($posts, 0, 3); // Simulado como populares

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    
    <?php if (!empty($destaques)): ?>
    <section class="hero-carousel" style="position: relative; overflow: hidden; border-radius: 16px; margin: 30px 0 40px; box-shadow: var(--shadow);">
        <div class="carousel-container" style="display: flex; transition: transform 0.5s ease-in-out;">
            <?php foreach ($destaques as $index => $destaque): 
                $bgImg = !empty($destaque['imagem']) ? htmlspecialchars($destaque['imagem']) : ''; // Fallback removido prático
                $styleBg = $bgImg ? "background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)), url('$bgImg') center/cover no-repeat;" : '';
            ?>
            <div class="carousel-slide hero-gradient" style="min-width: 100%; box-sizing: border-box; padding: 50px 40px; display: flex; align-items: center; <?= $styleBg ?>">
                <div class="hero-content" style="max-width: 100%;">
                    <span class="badge badge-primary">Destaque <?= $index + 1 ?></span>
                    <h1 style="color: #ffffff; font-size: 2.8rem; font-weight: 800; line-height: 1.2; margin-bottom: 20px;"><?= htmlspecialchars($destaque['titulo']) ?></h1>
                    <p style="color: #cbd5e1; font-size: 1.1rem; margin-bottom: 20px;"><?= htmlspecialchars($destaque['resumo']) ?></p>
                    <a href="artigo/<?= $destaque['id'] ?>/<?= gerarSlug($destaque['titulo']) ?>" class="btn-primary" style="margin-top: 15px;">Ler Artigo Completo</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="carousel-nav" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); display: flex; gap: 10px;">
            <?php foreach ($destaques as $index => $destaque): ?>
            <button class="carousel-dot <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>" style="width: 12px; height: 12px; border-radius: 50%; border: none; background: rgba(255,255,255,0.4); cursor: pointer; padding: 0; outline: none; transition: background 0.3s;"></button>
            <?php endforeach; ?>
        </div>
        
        <!-- Controles laterais -->
        <button id="prevBtn" onmouseover="this.style.background='rgba(0,0,0,0.6)'" onmouseout="this.style.background='rgba(0,0,0,0.3)'" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.3); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: background 0.3s;"><i class="fa-solid fa-chevron-left"></i></button>
        <button id="nextBtn" onmouseover="this.style.background='rgba(0,0,0,0.6)'" onmouseout="this.style.background='rgba(0,0,0,0.3)'" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.3); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: background 0.3s;"><i class="fa-solid fa-chevron-right"></i></button>
    </section>
    <?php endif; ?>

    <div class="main-wrapper">
        <main class="main-content">
            <h2 class="section-title">Últimos Artigos</h2>
            
            <div class="articles-grid">
                <?php if (!empty($ultimosArtigos)): ?>
                    <?php foreach ($ultimosArtigos as $post): ?>
                        <article class="card" style="display: flex; flex-direction: column;">
                            <?php if(!empty($post['imagem'])): ?>
                                <img src="<?= htmlspecialchars($post['imagem']) ?>" alt="Capa" style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px 8px 0 0; margin: -25px -25px 15px -25px; max-width: none; width: calc(100% + 50px);">
                            <?php endif; ?>
                            <h3 class="card-title">
                                <a href="artigo/<?= $post['id'] ?>/<?= gerarSlug($post['titulo']) ?>"><?= htmlspecialchars($post['titulo']) ?></a>
                            </h3>
                            <span class="card-date"><?= formatarData($post['data']) ?></span>
                            <p class="card-desc" style="flex-grow: 1;"><?= htmlspecialchars($post['resumo']) ?></p>
                            <a href="artigo/<?= $post['id'] ?>/<?= gerarSlug($post['titulo']) ?>" class="btn-read-more" style="margin-top: auto;">Ler Artigo Completo &rarr;</a>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum artigo encontrado.</p>
                <?php endif; ?>
            </div>
            
            <div style="margin-top: 30px;">
                <h2 class="section-title">Produtos Recomendados</h2>
                <div class="products-grid">
                    <?php 
                    $produtosDestaque = array_slice($produtos, 0, 2);
                    foreach ($produtosDestaque as $produto): 
                    ?>
                        <div class="card">
                            <h4 class="card-title"><?= htmlspecialchars($produto['nome']) ?></h4>
                            <p class="card-desc"><?= htmlspecialchars($produto['descricao']) ?></p>
                            <a href="<?= htmlspecialchars($produto['link']) ?>" target="_blank" rel="noopener noreferrer" class="btn-primary" style="font-size: 0.9rem; padding: 5px 10px;">Ver na Amazon</a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top: 15px; text-align: right;">
                    <a href="produtos.php" style="font-weight: 600;">Ver todos os produtos &rarr;</a>
                </div>
            </div>

        </main>

        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3>Posts Populares</h3>
                <ul class="sidebar-list">
                    <?php foreach ($populares as $pop): ?>
                        <li>
                            <a href="artigo/<?= $pop['id'] ?>/<?= gerarSlug($pop['titulo']) ?>"><?= htmlspecialchars($pop['titulo']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="sidebar-widget">
                <h3>Siga o ERSTEC</h3>
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <a href="#" style="flex: 1; text-align: center; background: #1da1f2; color: #fff; padding: 10px; border-radius: var(--border-radius); font-weight: bold;">Twitter</a>
                    <a href="#" style="flex: 1; text-align: center; background: #e1306c; color: #fff; padding: 10px; border-radius: var(--border-radius); font-weight: bold;">Instagram</a>
                    <a href="#" style="flex: 1; text-align: center; background: #ff0000; color: #fff; padding: 10px; border-radius: var(--border-radius); font-weight: bold;">YouTube</a>
                </div>
            </div>
            
            <?php if (!empty($ads)): ?>
                <?php foreach($ads as $ad): ?>
                <div class="sidebar-widget">
                    <h3 style="display: flex; justify-content: space-between; align-items: center;">
                        Apoio
                        <span class="badge" style="background: #e2e8f0; color: #64748b; font-size: 0.65rem; padding: 3px 8px; margin: 0;">AD</span>
                    </h3>
                    <div class="sponsor-card" style="text-align: center; margin-top: 15px;">
                        <a href="<?= htmlspecialchars($ad['link']) ?>" target="_blank" style="display: block; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                            <img src="<?= htmlspecialchars($ad['imagem']) ?>" alt="Sponsor" style="border-radius: 8px; width: 100%; object-fit: cover; box-shadow: var(--shadow);">
                        </a>
                        <div style="margin-top: 15px;">
                            <h4 style="color: var(--secondary-color); margin-bottom: 5px;"><?= htmlspecialchars($ad['titulo']) ?></h4>
                            <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 15px;"><?= htmlspecialchars($ad['descricao']) ?></p>
                            <a href="<?= htmlspecialchars($ad['link']) ?>" target="_blank" class="btn-primary" style="display: inline-block; width: 100%; padding: 8px 0; border-radius: 8px; font-size: 0.95rem;">Aproveitar a Oferta</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div class="sidebar-widget newsletter-widget hero-gradient">
                <h3 style="color: #fff; border-bottom-color: rgba(255,255,255,0.2);">Newsletter</h3>
                <p style="margin-bottom: 15px; font-size: 0.95rem; color: #e2e8f0;">Receba as melhores dicas de tecnologia no seu email:</p>
                <form action="#" method="POST">
                    <input type="email" placeholder="Seu email..." class="form-control" style="margin-bottom: 10px;" required>
                    <button type="button" class="btn-primary btn-block" style="width: 100%; background: #fff; color: var(--secondary-color);">Assinar</button>
                </form>
            </div>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.carousel-container');
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    if (!container || slides.length <= 1) {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
        if (document.querySelector('.carousel-nav')) document.querySelector('.carousel-nav').style.display = 'none';
        return;
    }
    
    let currentIndex = 0;
    const totalSlides = slides.length;
    let autoPlayInterval;
    
    // Inicializa background do dot ativo
    if(dots.length > 0) dots[0].style.background = '#ffffff';
    
    function updateCarousel() {
        container.style.transform = `translateX(-${currentIndex * 100}%)`;
        
        dots.forEach(dot => {
            dot.style.background = 'rgba(255,255,255,0.4)';
        });
        if(dots[currentIndex]) dots[currentIndex].style.background = '#ffffff';
    }
    
    function nextSlide() {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarousel();
    }
    
    function prevSlide() {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }
    
    function startAutoPlay() {
        autoPlayInterval = setInterval(nextSlide, 5000); // 5 segundos
    }
    
    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        startAutoPlay();
    }
    
    nextBtn.addEventListener('click', () => { nextSlide(); resetAutoPlay(); });
    prevBtn.addEventListener('click', () => { prevSlide(); resetAutoPlay(); });
    
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentIndex = index;
            updateCarousel();
            resetAutoPlay();
        });
    });
    
    // Inicia a reprodução automática
    startAutoPlay();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
