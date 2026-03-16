<?php
require_once __DIR__ . '/includes/funcoes.php';

if (isLoggedIn()) {
    header("Location: admin.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    // Credenciais hardcoded para facilidade inicial (em um projeto real, estariam no banco)
    if ($usuario === 'admin' && $senha === 'admin123') {
        $_SESSION['admin_logado'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $erro = 'Usuário ou senha incorretos.';
    }
}

$siteTitle = "Login - ERSTEC";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 60px; margin-bottom: 80px; display: flex; justify-content: center;">
    <div class="card" style="width: 100%; max-width: 400px; padding: 40px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: var(--secondary-color);">Área Restrita</h2>
            <p style="color: var(--text-light);">Acesse o Painel Administrativo</p>
        </div>
        
        <?php if ($erro): ?>
            <p style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 0.95rem;"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Usuário:</label>
                <input type="text" name="usuario" class="form-control" style="width: 100%; padding: 10px;" required autofocus>
            </div>
            
            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Senha:</label>
                <input type="password" name="senha" class="form-control" style="width: 100%; padding: 10px;" required>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-size: 1.1rem;">Entrar</button>
        </form>
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="font-size: 0.9rem; color: var(--text-light);"><i class="fa-solid fa-arrow-left"></i> Voltar ao site</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
