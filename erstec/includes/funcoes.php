<?php
session_start();

// Mapeia automaticamente a URL de instalação principal do projeto
$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$pastaBase = dirname($_SERVER['SCRIPT_NAME']);
// Evita conflitos na pasta includes pegando a base da raiz
$pastaBase = str_replace(DIRECTORY_SEPARATOR . 'includes', '', $pastaBase);
// Aumentar a versatilidade: se o acesso não veio do root, a str_replace remove, caso contrário mantem limpa.
if (strpos($pastaBase, '\\') !== false) {
    $pastaBase = str_replace('\\', '/', $pastaBase);
}
// O base do site
define('BASE_URL', rtrim($protocolo . $_SERVER['HTTP_HOST'] . $pastaBase, '/') . '/');

// /includes/funcoes.php

// Função para ler dados JSON
function lerJSON($arquivo) {
    if (file_exists($arquivo)) {
        $conteudo = file_get_contents($arquivo);
        return json_decode($conteudo, true) ?: [];
    }
    return [];
}

// Função para salvar dados JSON
function salvarJSON($arquivo, $dados) {
    $json = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($arquivo, $json);
}

// Função para formatar data (ex: 2026-03-13 para 13/03/2026)
function formatarData($dataStr) {
    $date = date_create($dataStr);
    return date_format($date, 'd/m/Y');
}

// Função para ordenar arrays por data decrescente
function ordenarPorDataDesc($a, $b) {
    return strtotime($b['data']) - strtotime($a['data']);
}

// Ler posts e retornar ordenado
function getPosts() {
    $posts = lerJSON(__DIR__ . '/../data/posts.json');
    usort($posts, 'ordenarPorDataDesc');
    return $posts;
}

// Ler produtos e retornar ordenado
function getProdutos() {
    $produtos = lerJSON(__DIR__ . '/../data/produtos.json');
    usort($produtos, 'ordenarPorDataDesc');
    return $produtos;
}

// Ler ads e retornar ordenado
function getAds() {
    $ads = lerJSON(__DIR__ . '/../data/ads.json');
    usort($ads, 'ordenarPorDataDesc');
    return $ads;
}

// Buscar o id máximo em um array multidimensional
function getMaxId($array) {
    $max = 0;
    foreach ($array as $item) {
        if (isset($item['id']) && (int)$item['id'] > $max) {
            $max = (int)$item['id'];
        }
    }
    return $max;
}

// Gerar URL amigável (slug)
function gerarSlug($string) {
    if (!$string) return '';
    $string = mb_strtolower($string, 'UTF-8');
    $string = preg_replace('/[aáàãâä]/u', 'a', $string);
    $string = preg_replace('/[eéèêë]/u', 'e', $string);
    $string = preg_replace('/[iíìîï]/u', 'i', $string);
    $string = preg_replace('/[oóòõôö]/u', 'o', $string);
    $string = preg_replace('/[uúùûü]/u', 'u', $string);
    $string = preg_replace('/[ç]/u', 'c', $string);
    $string = preg_replace('/[^a-z0-9]/i', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}

// Funções de Autenticação
function isLoggedIn() {
    return isset($_SESSION['admin_logado']) && $_SESSION['admin_logado'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}
?>
