<?php
require_once __DIR__ . '/includes/funcoes.php';
requireLogin();

$siteTitle = "Painel Administrativo - ERSTEC";
require_once __DIR__ . '/includes/header.php';

$posts = getPosts();
$produtos = getProdutos();
$ads = getAds();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 50px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 class="section-title" style="margin-bottom: 0;">Painel Administrativo</h1>
        <a href="logout.php" class="btn-danger" style="padding: 10px 20px; text-decoration: none;"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
    </div>
    
    <?php if ($msg === 'sucesso_post'): ?>
        <p style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">Artigo salvo com sucesso!</p>
    <?php elseif ($msg === 'sucesso_produto'): ?>
        <p style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">Produto salvo com sucesso!</p>
    <?php elseif ($msg === 'sucesso_ad'): ?>
        <p style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">Parceria (AD) salva com sucesso!</p>
    <?php elseif ($msg === 'excluido'): ?>
        <p style="background: #f8ffff; color: #004085; padding: 10px; border-radius: 4px; border: 1px solid #b8daff; margin-bottom: 20px;">Item excluído com sucesso!</p>
    <?php elseif ($msg === 'erro'): ?>
        <p style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">Ocorreu um erro na solicitação.</p>
    <?php endif; ?>

    <div class="main-wrapper" style="grid-template-columns: 1fr 1fr 1fr; align-items: start; gap: 20px;">
        
        <!-- Formulário Artigo -->
        <div class="admin-container" style="margin-top: 0;">
            <div class="admin-header">
                <h3 style="color: var(--secondary-color);">Cadastrar Novo Artigo</h3>
            </div>
            <form action="salvar_post.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Resumo (Pequeno texto de chamada):</label>
                    <input type="text" name="resumo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Imagem de Capa (.jpg, .png, .webp):</label>
                    <input type="file" name="imagem" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Conteúdo do Artigo:</label>
                    <textarea id="editorConteudo" name="conteudo" class="form-control" style="min-height: 200px;"></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; font-size: 1.1rem; padding: 12px;">Publicar Artigo</button>
            </form>
        </div>

        <!-- Formulário Produto -->
        <div class="admin-container" style="margin-top: 0;">
            <div class="admin-header">
                <h3 style="color: var(--secondary-color);">Cadastrar Produto Afiliado</h3>
            </div>
            <form action="salvar_produto.php" method="POST">
                <div class="form-group">
                    <label>Nome do Produto:</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Link da Amazon (URL Completa):</label>
                    <input type="url" name="link" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Breve Descrição:</label>
                    <textarea name="descricao" class="form-control" style="min-height: 80px;" required></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; font-size: 1.1rem; padding: 12px; background: #e67e22;">Cadastrar Produto</button>
            </form>
        </div>
        
        <!-- Formulário Ad -->
        <div class="admin-container" style="margin-top: 0;">
            <div class="admin-header">
                <h3 style="color: var(--secondary-color);">Cadastrar Patrocínio (AD)</h3>
            </div>
            <form action="salvar_ad.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Título (Marca/Serviço):</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Link de Destino:</label>
                    <input type="url" name="link" class="form-control" placeholder="https://" required>
                </div>
                <div class="form-group">
                    <label>Imagem do Banner (.jpg, .png...):</label>
                    <input type="file" name="imagem" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Descrição:</label>
                    <textarea name="descricao" class="form-control" style="min-height: 80px;" required></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; font-size: 1.1rem; padding: 12px; background: #6f42c1;">Cadastrar Apoio</button>
            </form>
        </div>
    </div>

    <!-- Listagem de Artigos -->
    <div class="admin-container">
        <div class="admin-header">
            <h3>Artigos Publicados</h3>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Data</th>
                        <th>Capa</th>
                        <th>Título</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($posts)): ?>
                        <?php foreach($posts as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= formatarData($p['data']) ?></td>
                            <td>
                                <?php if(!empty($p['imagem'])): ?>
                                    <img src="<?= htmlspecialchars($p['imagem']) ?>" style="height: 30px; width: 40px; object-fit: cover; border-radius: 4px;" alt="Capa">
                                <?php else: ?>
                                    <span style="font-size: 0.8rem; color: #999;">Sem Capa</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['titulo']) ?></td>
                            <td>
                                <a href="artigo/<?= $p['id'] ?>/<?= gerarSlug($p['titulo']) ?>" target="_blank" class="btn-primary" style="padding: 4px 8px; font-size: 0.8rem; background: #28a745;">Ver</a>
                                <a href="excluir_post.php?id=<?= $p['id'] ?>" class="btn-danger" onclick="return confirm('Tem certeza que deseja excluir o artigo?');">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">Nenhum artigo publicado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Listagem de Produtos -->
    <div class="admin-container">
        <div class="admin-header">
            <h3>Produtos Afiliados</h3>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Link Amazon</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produtos)): ?>
                        <?php foreach($produtos as $prod): ?>
                        <tr>
                            <td><?= $prod['id'] ?></td>
                            <td><?= htmlspecialchars($prod['nome']) ?></td>
                            <td><a href="<?= htmlspecialchars($prod['link']) ?>" target="_blank" style="font-size: 0.9rem;">Visitar &rarr;</a></td>
                            <td>
                                <a href="excluir_produto.php?id=<?= $prod['id'] ?>" class="btn-danger" onclick="return confirm('Tem certeza que deseja excluir o produto?');">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">Nenhum produto cadastrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Listagem de Ads -->
    <div class="admin-container">
        <div class="admin-header">
            <h3>Patrocinadores Ativos na Home</h3>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Marca</th>
                        <th>Imagem</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($ads)): ?>
                        <?php foreach($ads as $ad): ?>
                        <tr>
                            <td><?= $ad['id'] ?></td>
                            <td><?= htmlspecialchars($ad['titulo']) ?></td>
                            <td><img src="<?= htmlspecialchars($ad['imagem']) ?>" style="height: 30px; border-radius: 4px;" alt="Ad banner"></td>
                            <td>
                                <a href="excluir_ad.php?id=<?= $ad['id'] ?>" class="btn-danger" onclick="return confirm('Tem certeza que deseja remover este patrocinador?');">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">Nenhum patrocinador cadastrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Inicializa o Editor de Texto Enriquecido -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#editorConteudo',
    plugins: 'lists link image code table wordcount',
    toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link',
    menubar: false,
    language: 'pt_BR'
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
