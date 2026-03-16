<?php
require_once __DIR__ . '/includes/funcoes.php';
requireLogin();

$id = isset($_GET['id']) ? (string)$_GET['id'] : '';

if ($id !== '') {
    $arquivo = __DIR__ . '/data/posts.json';
    $posts = lerJSON($arquivo);
    
    $filtrados = [];
    $excluido = false;
    
    foreach ($posts as $post) {
        if ($post['id'] === $id) {
            $excluido = true;
            $imagemApagar = $post['imagem'] ?? '';
            // Tenta deletar a imagem fisicamente caso seja do diretório uploads
            if (strpos($imagemApagar, 'assets/img/posts/') === 0) {
                $caminhoFisico = __DIR__ . '/' . $imagemApagar;
                if(file_exists($caminhoFisico) && is_file($caminhoFisico)) {
                    unlink($caminhoFisico);
                }
            }
            continue;
        }
        $filtrados[] = $post;
    }
    
    if ($excluido) {
        salvarJSON($arquivo, $filtrados);
        header("Location: admin.php?msg=excluido");
        exit;
    }
}

header("Location: admin.php?msg=erro");
exit;
