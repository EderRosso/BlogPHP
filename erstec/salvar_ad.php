<?php
require_once __DIR__ . '/includes/funcoes.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = htmlspecialchars(trim($_POST['titulo'] ?? ''), ENT_QUOTES, 'UTF-8');
    $link = filter_var(trim($_POST['link'] ?? ''), FILTER_SANITIZE_URL);
    $descricao = htmlspecialchars(trim($_POST['descricao'] ?? ''), ENT_QUOTES, 'UTF-8');
    
    // Configurações do upload
    $diretorioUploads = __DIR__ . '/assets/img/ads/';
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
            // Renomeia o arquivo para evitar conflitos (ex: ad_123456789.png)
            $novoNome = 'ad_' . time() . '_' . rand(100, 999) . '.' . $extensao;
            $caminhoFinal = $diretorioUploads . $novoNome;
            
            if (move_uploaded_file($arquivoTmp, $caminhoFinal)) {
                $imagemUrl = 'assets/img/ads/' . $novoNome;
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

    if (!$titulo || !$link || !$imagemUrl || !$descricao) {
        header("Location: admin.php?msg=erro");
        exit;
    }
    
    $arquivoJson = __DIR__ . '/data/ads.json';
    $ads = lerJSON($arquivoJson);
    
    $novoId = getMaxId($ads) + 1;
    
    $novoAd = [
        'id' => (string)$novoId,
        'titulo' => $titulo,
        'descricao' => $descricao,
        'link' => $link,
        'imagem' => $imagemUrl,
        'data' => date('Y-m-d')
    ];
    
    $ads[] = $novoAd;
    salvarJSON($arquivoJson, $ads);
    
    header("Location: admin.php?msg=sucesso_ad");
    exit;
}

header("Location: admin.php");
exit;
