<?php
require_once __DIR__ . '/includes/funcoes.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''), ENT_QUOTES, 'UTF-8');
    $link = filter_var(trim($_POST['link'] ?? ''), FILTER_SANITIZE_URL);
    $descricao = htmlspecialchars(trim($_POST['descricao'] ?? ''), ENT_QUOTES, 'UTF-8');
    
    if (!$nome || !$link || !$descricao) {
        header("Location: admin.php?msg=erro");
        exit;
    }
    
    $arquivo = __DIR__ . '/data/produtos.json';
    $produtos = lerJSON($arquivo);
    
    $novoId = getMaxId($produtos) + 1;
    
    $novoProduto = [
        'id' => (string)$novoId,
        'nome' => $nome,
        'descricao' => $descricao,
        'link' => $link,
        'data' => date('Y-m-d')
    ];
    
    $produtos[] = $novoProduto;
    
    salvarJSON($arquivo, $produtos);
    
    header("Location: admin.php?msg=sucesso_produto");
    exit;
}
header("Location: admin.php");
exit;
