<?php
require_once __DIR__ . '/funcoes.php';
$siteTitle = $siteTitle ?? 'ERSTEC - Tecnologia, Informática e Conhecimento Digital';
$siteDesc = $siteDesc ?? 'ERSTEC - Seu portal de tecnologia, tutoriais de informática, hardware e notícias do mundo digital.';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($siteDesc) ?>">
    <base href="<?= BASE_URL ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <div class="container">
        <div class="logo-container">
            <a href="index.php">
                <img src="assets/img/logo-erstec.png" alt="Logo ERSTEC">
            </a>
        </div>
        
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="index.php">Início</a></li>
                <li><a href="artigos.php">Artigos</a></li>
                <li><a href="produtos.php">Recomendações</a></li>
                <li><a href="admin.php">Painel Admin</a></li>
            </ul>
        </nav>

        <div class="search-form">
            <form action="buscar.php" method="GET">
                <input type="text" name="q" class="search-input" placeholder="Buscar artigos..." required>
                <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
    </div>
</header>
