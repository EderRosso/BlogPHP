<?php
require_once __DIR__ . '/includes/funcoes.php';
requireLogin();

$id = isset($_GET['id']) ? (string)$_GET['id'] : '';

if ($id !== '') {
    $arquivo = __DIR__ . '/data/produtos.json';
    $produtos = lerJSON($arquivo);
    
    $filtrados = [];
    $excluido = false;
    
    foreach ($produtos as $produto) {
        if ($produto['id'] === $id) {
            $excluido = true;
            continue;
        }
        $filtrados[] = $produto;
    }
    
    if ($excluido) {
        salvarJSON($arquivo, $filtrados);
        header("Location: admin.php?msg=excluido");
        exit;
    }
}

header("Location: admin.php?msg=erro");
exit;
