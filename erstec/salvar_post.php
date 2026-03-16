<?php
require_once __DIR__ . '/includes/funcoes.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = htmlspecialchars(trim($_POST['titulo'] ?? ''), ENT_QUOTES, 'UTF-8');
    $resumo = htmlspecialchars(trim($_POST['resumo'] ?? ''), ENT_QUOTES, 'UTF-8');
    
    // O conteúdo recebe tags do editor, então removemos scripts maliciosos (XSS) mas mantemos formatação
    $conteudoCru = trim($_POST['conteudo'] ?? '');
    $conteudo = strip_tags($conteudoCru, '<p><br><h1><h2><h3><h4><h5><h6><strong><b><em><i><u><ul><ol><li><a><img><blockquote><table><thead><tbody><tr><td><th><span><div>');
    
    // Configurações do upload
    $diretorioUploads = __DIR__ . '/assets/img/posts/';
    $imagemUrl = '';

    // Verifica se a pasta existe, senão cria
    if (!is_dir($diretorioUploads)) {
        mkdir($diretorioUploads, 0755, true);
    }
    
    // Tratamento do Upload
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $arquivoTmp = $_FILES['imagem']['tmp_name'];
        $nomeArquivoFisico = $_FILES['imagem']['name'];
        
        $extensao = strtolower(pathinfo($nomeArquivoFisico, PATHINFO_EXTENSION));
        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($extensao, $extensoesPermitidas)) {
            // Renomeia o arquivo
            $novoNome = 'post_' . time() . '_' . rand(100, 999) . '.' . $extensao;
            $caminhoFinal = $diretorioUploads . $novoNome;
            
            if (move_uploaded_file($arquivoTmp, $caminhoFinal)) {
                $imagemUrl = 'assets/img/posts/' . $novoNome;
            } else {
                header("Location: admin.php?msg=erro");
                exit;
            }
        } else {
            // Formato de arquivo não suportado
            header("Location: admin.php?msg=erro");
            exit;
        }
    }

    if (!$titulo || !$resumo || !$conteudo || !$imagemUrl) {
        header("Location: admin.php?msg=erro");
        exit;
    }
    
    $arquivo = __DIR__ . '/data/posts.json';
    $posts = lerJSON($arquivo);
    
    $novoId = getMaxId($posts) + 1;
    
    $novoPost = [
        'id' => (string)$novoId,
        'titulo' => $titulo,
        'imagem' => $imagemUrl,
        'conteudo' => $conteudo, 
        'resumo' => $resumo,
        'data' => date('Y-m-d')
    ];
    
    $posts[] = $novoPost;
    
    salvarJSON($arquivo, $posts);
    
    header("Location: admin.php?msg=sucesso_post");
    exit;
}
header("Location: admin.php");
exit;
