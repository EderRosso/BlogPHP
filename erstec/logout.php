<?php
require_once __DIR__ . '/includes/funcoes.php';

// Limpa todas as variáveis de sessão
$_SESSION = array();

// Se é preciso destruir a sessão completamente, apague também o cookie da sessão
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Por fim, destrói a sessão
session_destroy();

// Redireciona para o login
header("Location: login.php");
exit;
